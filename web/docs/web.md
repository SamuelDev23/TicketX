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

## Rutas API

Todas las rutas utilizan /api/v1

| Método | Ruta | Función |
| --- | --- | --- |
| `GET` | /api/v1/health | Comprueba el estado del servicio |
| `POST` | /api/v1/auth/login | Realiza el inicio de sesión |
| `POST` | /api/v1/auth/logout | Solicita el cierre de sesión |
| `GET` | /api/v1/eventos | Obtiene el listado de eventos |
| `GET` | /api/v1/eventos/{id} | Consulta un evento por su identificador |
| `GET` | /api/v1/tipos-entrada/{id}/tipos-entrada | Obtiene los tipos de entrada de un evento |
| `GET` | /api/v1/tipos-entrada/{id} | Consulta un tipo de entrada por su identificador |
| `GET` | /api/v1/eventos/{id}/entradas | Consulta las estadísticas de entradas de un evento |
| `POST` | /api/v1/auth/validacionentrada | Endpoint destinado a la validación de entradas |

El parámetro {id} representa el identificador numérico del recurso solicitado.

## Autenticación

El controlador Auth gestiona las operaciones de inicio y cierre de sesión.

- Login: recibe las credenciales del usuario en formato JSON, comprueba sus datos y genera un token de acceso.
- Logout: recibe el token de acceso mediante la cabecera Authorization y solicita revocar el acceso asociado.

## Filtros 

Los filtros de CodeIgniter se configuran en app/Config/Filters.php.

Entre los alias registrados se encuentra apiAuth, asociado al filtro ApiAuthFilter, destinado a gestionar la autenticación de las peticiones a la API.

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

## Pruebas 

Las peticiones a la API se comprueban mediante Postman, utilizando la dirección base del servidor local y el prefijo /api/v1.

Las pruebas permiten comprobar los métodos HTTP, las rutas, los datos enviados y las respuestas JSON del servidor.

Durante las pruebas también se comprueba el comportamiento ante recursos inexistentes, como eventos que no están registrados en la base de datos.

Podemos encontrar el archivo json de las pruebas en Postman dentro de web/app/tests/Postman