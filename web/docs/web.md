# Web pública

## Propósito

La web pública permite descubrir eventos, registrarse, iniciar sesión, consultar el perfil y comenzar el proceso de compra de entradas.

## Rutas principales

| Método | Ruta | Función |
| --- | --- | --- |
| `GET` | `/` | Portada. |
| `GET` | `/eventos` | Listado de eventos. |
| `GET` | `/eventos/{slug}` | Detalle de evento. |
| `GET` | `/registro` | Registro de usuario. |
| `GET/POST` | `/login` | Inicio de sesión. |
| `POST` | `/logout` | Cierre de sesión. |
| `GET` | `/perfil` | Perfil del usuario. |
| `GET` | `/perfil/entradas` | Entradas del usuario. |
| `POST` | `/perfil` | Actualización del perfil. |
| `GET` | `/checkout/{slug}` | Inicio del checkout. |
| `POST` | `/checkout/{slug}/redsys` | Inicio de pago con Redsys. |
| `POST` | `/checkout/{slug}/paypal/order` | Creación de orden PayPal. |
| `POST` | `/checkout/{slug}/paypal/capture` | Captura de orden PayPal. |
| `GET/POST` | `/pago/confirmado` | Resultado correcto del pago. |
| `GET/POST` | `/pago/cancelado` | Resultado cancelado del pago. |
| `GET` | `/contacto` | Formulario de contacto. |

## Componentes

- Vistas PHP en `app/Views`.
- Layouts reutilizables en `app/Views/layouts`.
- Componentes en `app/Views/components`.
- JavaScript y CSS en `public/assets`.
- Imágenes públicas en `public/assets/images`.

## Seguridad

Los formularios que cambian datos deben usar CSRF. Las sesiones deben mantenerse en el servidor y las credenciales nunca deben guardarse en texto plano. Los pagos deben validar la notificación del proveedor antes de considerar una compra confirmada.

## Relación con Android y el programa

La web pública no es la API. Android y el programa deben usar `/api/v1`, recibir JSON y manejar los códigos HTTP documentados. La web puede compartir la misma base de datos y backend, pero su HTML, sesiones y navegación no deben tratarse como un contrato para clientes externos.

