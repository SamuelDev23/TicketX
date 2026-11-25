# Visión general

TicketX Android es una aplicación nativa Kotlin para personal de eventos. Su objetivo es permitir el acceso del empleado, seleccionar un evento y validar entradas desde un lector QR o desde un dispositivo HID que emita teclado.

## Estado actual

- Aplicación nativa en Kotlin.
- Interfaz construida con Jetpack Compose y Material 3.
- Un único módulo Android: `app`.
- Navegación implementada: splash, bienvenida, login, eventos y lector.
- Comprobación real de disponibilidad de la API mediante `GET /api/v1/health`.
- Login y listado de eventos simulados en `debug`.
- Validación de entradas todavía local/de demostración; no existe aún endpoint real de validación.

## Identidad visible

El identificador técnico del paquete es `com.ticketx.app`. La aplicación muestra el nombre `Eventik`, definido en `strings.xml`.

## Requisitos

- Android Studio compatible con el Android Gradle Plugin configurado.
- JDK 17 o 21.
- Android SDK Platform 36.
- Dispositivo o emulador con API 24 o superior.
- Backend de TicketX disponible si se quiere comprobar la conexión real.
