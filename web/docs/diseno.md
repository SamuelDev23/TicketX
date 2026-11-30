# Diseño y arquitectura

## Arquitectura general

```text
                    HTTPS
┌──────────────┐                  ┌─────────────────────┐
│ Web pública  │ ──────────────── │                     │
└──────────────┘                  │                     │
┌──────────────┐   JSON/HTTPS    │ TicketX Backend    │
│ App Android  │ ──────────────── │ CodeIgniter 4      │
└──────────────┘                  │                     │
┌──────────────┐                  │                     │
│ Programa     │ ──────────────── │                     │
└──────────────┘                  └──────────┬──────────┘
                                             │
                                             ▼
                                      Base de datos MySQL
```

El servidor principal es el backend TicketX. Centraliza reglas de negocio, autenticación, validaciones y acceso a datos. Android y el programa son clientes; no necesitan tener el mismo código, pero sí deben respetar el contrato de la API.

## Contrato compartido

Los clientes deben coincidir en:

- URL base y versión de la API.
- Métodos HTTP y rutas.
- Nombres, tipos y obligatoriedad de los campos.
- Formato JSON de éxito y error.
- Autenticación mediante `Authorization: Bearer <token>` cuando el endpoint la requiera.
- Interpretación de códigos HTTP.

## Flujo de autenticación

1. El cliente envía correo y contraseña a `/api/v1/auth/login`.
2. El backend valida al usuario y su rol.
3. El backend genera un token y almacena únicamente su hash.
4. El cliente conserva el token de forma segura.
5. En cada operación protegida, el cliente envía el token como Bearer.
6. Al cerrar sesión se revoca el token.

## Base de datos compartida

La web, el ERP y la API utilizan las mismas entidades principales: usuarios, eventos, tipos de entrada, entradas, imágenes de eventos y tokens de acceso. Esto permite que una operación realizada en el ERP esté disponible para la web y los clientes API, siempre que se apliquen correctamente las reglas de permisos.

## Decisiones recomendadas

- Mantener la API bajo `/api/v1` para poder crear una futura `/api/v2` sin romper Android.
- No devolver contraseñas ni hashes en ninguna respuesta.
- Validar permisos en el servidor, aunque el cliente oculte opciones de interfaz.
- Usar HTTPS en cualquier entorno accesible fuera de la máquina local.
- Mantener respuestas JSON estables y documentar cualquier cambio incompatible.

