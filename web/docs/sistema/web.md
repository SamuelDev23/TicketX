# Sistema web TicketX: arquitectura y estructura

**Documento técnico**  
**Revisión:** 9 de diciembre de 2026

## 1. Vista general

TicketX Web es una aplicación PHP basada en CodeIgniter 4. Una única aplicación backend sirve la web pública, el panel ERP y la API versionada. Las tres áreas reutilizan modelos, reglas de negocio y la base de datos MySQL/MariaDB.

```text
┌──────────────────────┐   HTML / sesión   ┌──────────────────────────┐
│ Navegador asistente  │ ─────────────────► │                          │
└──────────────────────┘                    │ CodeIgniter 4             │
┌──────────────────────┐   HTML / sesión   │ Controladores, modelos,  │
│ Navegador ERP        │ ─────────────────► │ filtros y servicios      │
└──────────────────────┘                    │                          │
┌──────────────────────┐   JSON / Bearer   │ Web pública · ERP · API  │
│ Android / cliente API│ ─────────────────► │                          │
└──────────────────────┘                    └────────────┬─────────────┘
                                                         │
                                           ┌─────────────▼────────────┐
                                           │ MySQL / MariaDB          │
                                           │ usuarios · eventos       │
                                           │ entradas · reservas ... │
                                           └──────────────────────────┘
                                      Redsys / PayPal ↔ Checkout
```

Los navegadores reciben páginas HTML renderizadas desde vistas PHP, junto con CSS y JavaScript estáticos. Android y otros clientes externos usan JSON bajo `/api/v1`; no deben acceder directamente a MySQL ni depender de las vistas web.

## 2. Organización del código

La aplicación está en `web/`.

| Ruta | Función |
| --- | --- |
| `app/Config/Routes.php` | Rutas de la web pública, ERP y API. |
| `app/Controllers/` | Controladores de inicio, eventos, autenticación, perfil, pagos y contacto. |
| `app/Controllers/Erp/` | Autenticación y operaciones del panel interno. |
| `app/Controllers/Api/V1/` | Controladores JSON de salud, autenticación, eventos, tipos y entradas. |
| `app/Models/` | Acceso a entidades de la aplicación. |
| `app/Libraries/` | Catálogo de eventos, integración con pasarelas y correo de compra. |
| `app/Filters/` | Filtros de autorización de API y ERP. |
| `app/Database/Migrations/` y `Seeds/` | Evolución del esquema y datos iniciales o de prueba. |
| `app/Views/` | Plantillas PHP de web, ERP, checkout, autenticación y perfil. |
| `public/assets/` | CSS, JavaScript, imágenes, fuentes y punto público. |
| `tests/` | Pruebas automatizadas del backend. |
| `writable/` | Logs, caché, sesiones y archivos temporales. |

Las páginas públicas son renderizadas por el servidor. JavaScript mejora la búsqueda, los selectores de cantidad, el checkout y la presentación de entradas; no sustituye las comprobaciones del backend.

## 3. Áreas funcionales y rutas

### Web pública

- `/`: portada y catálogo.
- `/eventos`, `/eventos/{slug}`: catálogo y ficha de evento.
- `/registro`, `/login`, `/logout`: cuentas y sesión web.
- `/perfil`, `/perfil/entradas`, `/perfil/configuracion`: perfil, QR, ajustes y contraseña.
- `/checkout/{id}` y `/pago/*`: flujo de pago y resultado.
- `/contacto`: formulario de contacto.

El catálogo `EventCatalog` obtiene de la base de datos eventos publicados, con capacidad restante y cuya fecha de fin no haya pasado, junto con sus tipos de entrada e imágenes. El detalle y el checkout usan el mismo filtro; el historial y los enlaces de entradas del perfil incluyen también eventos finalizados.

### Panel ERP

Las rutas `/erp/dashboard`, `/erp/eventos`, `/erp/empleados` y `/erp/tickets` se gestionan bajo `app/Controllers/Erp`. El filtro `erpAdmin` protege las operaciones internas; las escrituras POST aplican además CSRF. El servidor debe comprobar permisos aunque una opción no se muestre en la interfaz.

### API `/api/v1`

`Routes.php` define, entre otras, estas operaciones:

| Método y ruta | Acceso y finalidad |
| --- | --- |
| `GET /api/v1/health` | Público; estado del servicio. |
| `POST /api/v1/auth/login` | Público; autenticación de clientes API. |
| `GET /api/v1/auth/logout` | Bearer; revoca token. |
| `GET /api/v1/eventos` | Bearer; lista eventos. |
| `GET /api/v1/eventos/{id}` | Bearer; consulta un evento. |
| `GET /api/v1/eventos/{id}/tipos-entrada` | Bearer; tipos de entrada del evento. |
| `GET /api/v1/tipos-entrada/{id}` | Bearer; tipo por identificador. |
| `GET /api/v1/eventos/{id}/entradas` | Bearer; información de entradas del evento. |
| `POST /api/v1/validacionentrada` | Bearer de empleado/administrador; valida y marca entrada utilizada. |
| `POST /api/v1/entradas/vender` | Bearer; registra entradas de taquilla. |

Las rutas bajo el filtro `apiAuth` requieren un token válido y vigente. El login API limita el acceso a roles autorizados para el cliente; la validación de entradas vuelve a comprobar explícitamente los roles `empleado` y `administrador`.

## 4. Datos y relaciones principales

Las migraciones describen las tablas y sus claves:

- `usuarios`: identidad, correo, contraseña cifrada y rol.
- `eventos`: nombre, fechas, lugar, estado y aforo.
- `tipos_entrada`: nombre y precio asociados a un evento.
- `entradas`: comprador, tipo, QR único, fecha de uso y validador.
- `tokens_acceso`: token API, expiración y revocación.
- `evento_imagenes`: imágenes ordenadas de cada evento.
- `reservas` y `reservas_detalle`: cantidades retenidas temporalmente durante el pago.

El aforo es global al evento. Para la compra, la capacidad efectiva considera entradas confirmadas y reservas pendientes no caducadas. Una fila de `entradas` representa una entrada confirmada; una reserva no es aún una entrada vendida.

## 5. Compra y pagos

1. El usuario autenticado selecciona evento, tipos y cantidades.
2. El backend comprueba la selección y la disponibilidad; al iniciar Redsys o PayPal crea una reserva temporal de 15 minutos.
3. El comprador completa el pago en la pasarela.
4. El backend verifica la notificación o captura del proveedor antes de confirmar la compra.
5. `recordPurchase()` registra las entradas y sus QR dentro de una transacción, y elimina la reserva.
6. La página de resultado y el perfil permiten consultar la compra; el correo se envía mediante `PurchaseMailer` si la configuración lo permite.

Si el usuario cancela, la reserva se elimina. Si abandona el pago, caduca y se libera cuando se procesa el checkout. Las entradas confirmadas no tienen actualmente un flujo de cancelación o devolución desde la web.

## 6. Seguridad y configuración

- Configurar `.env` con URL, base de datos y credenciales de Redsys, PayPal, Google u otros servicios; nunca subir secretos.
- Mantener consultas de escritura protegidas por sesión, autorización y CSRF según el tipo de ruta.
- Utilizar HTTPS en despliegues accesibles desde Internet.
- Usar el filtro `apiAuth` para operaciones API protegidas y el filtro `erpAdmin` para el ERP.
- No tratar valores calculados en JavaScript como reglas definitivas; validar datos y aforo en servidor.
- Dirigir el document root del servidor web a `public/`; enviar las rutas dinámicas a `public/index.php`.
- Dar permisos de escritura al usuario del servidor sobre `writable/`.

## 7. Ejecución y mantenimiento

Requisitos documentados: PHP 8.2 o posterior, Composer 2 y MySQL/MariaDB. Desde `web`:

```bash
composer install
php spark serve --host 127.0.0.1 --port 8080
php spark migrate
composer test -- --no-coverage
```

La ejecución local puede comprobarse con `GET /api/v1/health`. Para cambios de API, mantener coordinados las rutas, filtros, controladores, DTOs Android y documentación. Las credenciales y pruebas de pago deben limitarse a entornos de prueba.

## 8. Límites conocidos

- El comportamiento de compra depende de que la pasarela y el correo estén correctamente configurados en el entorno.
- El estado de la API y del ERP debe contrastarse con el código desplegado y sus permisos, no solo con esta descripción.
- No existe en el perfil una cancelación o reembolso de compra confirmada.
- Cualquier ampliación del contrato API debe preservar compatibilidad o versionarse para no romper Android y otros clientes.
