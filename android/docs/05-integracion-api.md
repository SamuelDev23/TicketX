# Integración con la API

## Configuración de URL

La URL se inyecta como `BuildConfig.API_BASE_URL` desde `app/build.gradle.kts`.

- `debug`: `http://10.0.2.2:8080` por defecto.
- `release`: vacía si no se proporciona configuración.
- URL personalizada: `-PTICKETX_API_BASE_URL=https://tu-servidor.example`.

Cuando se proporciona explícitamente, la propiedad debe ser HTTPS, no puede contener credenciales, consulta ni fragmento.

## Endpoint implementado

```http
GET /api/v1/health
```

Respuesta esperada:

```json
{
  "service": "TicketX",
  "status": "ok"
}
```

Retrofit deserializa la respuesta en `HealthResponseDto`. `HealthRepositoryImpl` convierte la respuesta en `HealthCheckResult.Available` o `Unavailable` y captura errores de red y de parseo JSON.

## Seguridad de red

La aplicación declara `INTERNET` y bloquea tráfico HTTP claro por defecto. La configuración de `debug` permite HTTP únicamente hacia `10.0.2.2` para desarrollo local. Las builds de producción deben utilizar HTTPS.

## Contratos pendientes

Todavía deben definirse e implementarse los endpoints y DTOs de:

- autenticación de empleados;
- consulta de eventos;
- validación y consumo de entradas;
- sesión, expiración y cierre de sesión.
