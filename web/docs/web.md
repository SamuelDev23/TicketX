# Web pública

## Propósito

La web pública permite descubrir eventos, registrarse, iniciar sesión, consultar el perfil y comprar entradas.

El catálogo y las fichas públicas solo incluyen eventos publicados, con aforo disponible y cuya fecha de fin no haya pasado. Las entradas ya compradas para eventos anteriores siguen disponibles desde el perfil.

## Checkout, reservas y cancelaciones

El checkout comprueba la disponibilidad y crea una reserva temporal antes de enviar al usuario a Redsys o PayPal. La reserva bloquea las plazas durante 15 minutos.

La compra solo se guarda cuando el pago se confirma correctamente. En ese momento se crean las filas correspondientes en `entradas`, asociadas al usuario, al tipo de entrada y al código QR, y se eliminan la reserva y sus detalles temporales.

Si el usuario cancela el pago, la ruta `/pago/cancelado` elimina la reserva y libera las plazas. Si abandona la pasarela, la reserva se libera automáticamente al caducar. La web no ofrece actualmente una acción para cancelar una compra ya confirmada ni para devolver esas entradas al aforo.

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
| `POST` | `/checkout/{slug}/paypal/cancel` | Libera la reserva de PayPal cancelada. |
| `GET/POST` | `/pago/confirmado` | Resultado correcto del pago. |
| `GET/POST` | `/pago/cancelado` | Resultado cancelado del pago. |
| `GET` | `/contacto` | Formulario de contacto. |

## Rutas API

Todas las rutas utilizan /api/v1

| Método | Ruta | Función | 
| --- | --- | --- | 
| `GET` | /api/v1/health | Comprueba el estado del servicio | 
| `POST` | /api/v1/auth/login | Realiza el inicio de sesión | 
| `GET` | /api/v1/auth/logout | Solicita el cierre de sesión |
| `GET` | /api/v1/eventos | Obtiene el listado de eventos |
| `GET` | /api/v1/eventos/{id} | Consulta un evento por su identificador |
| `GET` | /api/v1/tipos-entrada/{id}/tipos-entrada | Obtiene los tipos de entrada de un evento |
| `GET` | /api/v1/tipos-entrada/{id} | Consulta un tipo de entrada por su identificador |
| `GET` | /api/v1/eventos/{id}/entradas | Consulta las estadísticas de entradas de un evento |
| `POST` | /api/v1/auth/validacionentrada | Endpoint destinado a la validación de entradas | 
| `POST` | /api/v1/entradas/vender | Endpoint para vender entradas |

El parámetro {id} representa el identificador numérico del recurso solicitado.

### Ejemplos de parametros para las rutas POST

#### Login /api/v1/auth/login

```json
{
    "correo": "admin@ticketx.com",
    "password": "123456"
}
```

#### Venta entrada /api/v1/entradas/vender

```json
{
    "id_evento": id,
    "entradas": [
        {"tipo_id":1 , "cantidad": 3 }
    ]
}
```

#### Validacion de entradas /api/v1/auth/validacionentrada

```json
{
    "codigo_qr": string,
    "id_evento": int,
}
```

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

La confirmación de Redsys se procesa mediante el retorno del usuario y la notificación validada de la pasarela. PayPal se considera confirmado después de una captura `COMPLETED`. La interfaz no presenta una compra como confirmada si el pago no ha sido aprobado o si ya no queda aforo suficiente.

## Relación con Android y el programa

La web pública no es la API. Android y el programa deben usar `/api/v1`, recibir JSON y manejar los códigos HTTP documentados. La web puede compartir la misma base de datos y backend, pero su HTML, sesiones y navegación no deben tratarse como un contrato para clientes externos.

## Pruebas 

Las peticiones a la API se comprueban mediante Postman, utilizando la dirección base del servidor local y el prefijo /api/v1.

Las pruebas permiten comprobar los métodos HTTP, las rutas, los datos enviados y las respuestas JSON del servidor.

Durante las pruebas también se comprueba el comportamiento ante recursos inexistentes, como eventos que no están registrados en la base de datos.

Podemos encontrar el archivo json de las pruebas en Postman dentro de web/app/tests/Postman
