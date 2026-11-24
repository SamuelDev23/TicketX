# API TicketX v1

## Datos generales

- Prefijo: `/api/v1`
- Formato: JSON
- Servidor local: `http://127.0.0.1:8080`
- Servidor de producción: debe configurarse como la URL HTTPS pública del backend.
- Cabecera habitual: `Content-Type: application/json`
- Autenticación protegida: `Authorization: Bearer <token>`

## Salud del servicio

### `GET /api/v1/health`

Comprueba que el backend responde.

Respuesta `200`:

```json
{
  "service": "TicketX",
  "status": "ok"
}
```

## Autenticación

### `POST /api/v1/auth/login`

Solicita un token para un usuario autorizado.

Petición:

```json
{
  "correo": "usuario@example.com",
  "password": "contraseña"
}
```

Respuesta correcta `200`:

```json
{
  "mensaje": "Inicio de sesión correcto",
  "token": "TOKEN_DEVUELTO_AL_CLIENTE",
  "expires_at": "YYYY-MM-DD HH:MM:SS",
  "usuario": {
    "id": 1,
    "nombre": "Nombre",
    "apellidos": "Apellidos",
    "correo": "usuario@example.com",
    "rol": "empleado"
  }
}
```

Errores habituales: `400` si faltan datos y `401` si las credenciales o permisos no son válidos.

### `POST /api/v1/auth/logout`

Revoca el token enviado en la cabecera `Authorization`.

Respuesta correcta:

```json
{
  "correcto": true,
  "mensaje": "Sesión cerrada correctamente"
}
```

## Eventos

### `GET /api/v1/eventos`

Devuelve los eventos ordenados por `fecha_inicio`. Cada evento puede incluir `imagenes` con `id`, `evento_id`, `ruta`, `orden` y `url`.

### `GET /api/v1/eventos/{id}`

Devuelve un evento concreto. Si no existe, devuelve `404`.

## Tipos de entrada

### `GET /api/v1/eventos/{eventoId}/tipos-entrada`

Devuelve los tipos de entrada de un evento con `id`, `evento_id`, `nombre`, `precio` y `aforo`.

### `GET /api/v1/tipos-entrada/{id}`

Devuelve un tipo de entrada concreto.

## Estadísticas de entradas

### `GET /api/v1/eventos/{eventoId}/entradas`

Devuelve el evento y un resumen:

```json
{
  "correcto": true,
  "evento": { "id": 1, "nombre": "Evento", "fecha": "..." },
  "resumen": {
    "vendidas": 0,
    "utilizadas": 0,
    "pendientes": 0
  }
}
```

## Validación de entradas

### `POST /api/v1/validacionentrada`

Petición prevista:

```json
{
  "codigo_qr": "CODIGO_DE_LA_ENTRADA",
  "id_evento": 1
}
```

La operación debe comprobar que la entrada existe, pertenece al evento, no ha sido utilizada y registrar la fecha de validación y el usuario que la valida.

## Códigos HTTP

| Código | Uso |
| --- | --- |
| `200` | Operación correcta. |
| `400` | Petición inválida o campos faltantes. |
| `401` | Falta token o no es válido. |
| `403` | Usuario autenticado sin permisos. |
| `404` | Recurso inexistente. |
| `422` | Datos que no superan validación de negocio. |
| `500` | Error interno del servidor. |

## Pendientes antes de producción

- Aplicar un filtro de autenticación a todos los endpoints privados.
- Revisar que la validación QR obtenga correctamente el usuario del token.
- Añadir validación de esquema y pruebas de integración.
- Definir límites de peticiones, auditoría y política de expiración de tokens.
- Publicar la URL HTTPS real y no usar `localhost` desde Android.

