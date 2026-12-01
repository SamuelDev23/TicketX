# Estado actual y trabajo pendiente

## Implementado

- Arranque de aplicación y tema visual.
- Navegación completa del recorrido de demostración.
- Comprobación de salud del backend.
- Login local restringido a `debug`.
- Eventos locales de demostración restringidos a `debug`.
- Entrada de código manual compatible con lectores HID.
- Separación inicial entre UI, dominio y datos.

## Pendiente para una versión real

1. Definir contrato de autenticación y gestionar sesión segura.
2. Implementar consulta de eventos desde API.
3. Definir el modelo real de `Entrada` y la respuesta `ScanResult`.
4. Implementar endpoint de validación QR y conectar el lector.
5. Añadir estados de carga, reintento y errores de negocio consistentes.
6. Persistir sesión y configuración necesaria con DataStore.
7. Añadir tests unitarios de ViewModels, repositorio y casos de uso.
8. Añadir tests de UI y pruebas de integración con staging.
9. Configurar firma, secretos fuera del código y pipeline de release.
10. Revisar textos, codificación UTF-8 y accesibilidad antes de producción.

## Advertencias

`Entrada.kt` es actualmente una clase vacía y no debe utilizarse para interpretar respuestas. `RetrofitClient.kt` existe como cliente auxiliar, pero la aplicación inicializa el repositorio de salud desde `TicketXApplication`; conviene consolidar el punto de creación del cliente antes de ampliar la API.
