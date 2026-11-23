# TicketX Android

Abre esta carpeta (`android`) como proyecto en Android Studio. La aplicación es nativa en Kotlin y usa el Gradle Wrapper del repositorio.

## Requisitos y compilación

Usa JDK 17 o 21, instala Android SDK Platform 36 y selecciona un emulador o dispositivo con API 24 o superior. Desde `android`, ejecuta:

```sh
./gradlew :app:assembleDebug :app:lintDebug
```

En PowerShell usa `.\gradlew.bat :app:assembleDebug :app:lintDebug`. El APK de depuración se genera en `app/build/outputs/apk/debug/`.

## Conexión con la API

1. Arranca CodeIgniter en el puerto 8080 según la [guía web](../web/README.md).
2. Ejecuta la variante `debug` en el emulador de Android.
3. Pulsa **Comprobar conexión**. Si el servidor responde a `GET /api/v1/health`, la app muestra **API disponible**.

Para probar el recorrido sin backend, ejecuta la variante `debug` e inicia sesión con `empleado` / `TicketXLocal2026!`. Es una cuenta de demostración local, compilada sólo para `debug`; permite abrir el evento de prueba y llegar al lector. La validación QR continúa pendiente del endpoint real y no finge resultados. La variante `release` no incluye estas credenciales.

En el emulador, `debug` usa `http://10.0.2.2:8080` para llegar al equipo anfitrión. Para un servidor accesible desde un dispositivo o emulador, puedes compilar con `-PTICKETX_API_BASE_URL=https://tu-servidor.example`. La variante `release` requiere configurar esa URL HTTPS para poder conectar con la API.

## Código de la app

<<<<<<< HEAD
La app sigue una organización MVVM por capas dentro del único módulo `app`:

- `ui/navigation` define el recorrido splash → bienvenida → acceso de personal → eventos → lector.
- `ui/*` contiene las pantallas Compose y sus ViewModels.
- `domain` contiene el caso de uso y el contrato para comprobar la API.
- `data/remote` y `data/repository` implementan la comprobación de salud con Retrofit.
- `MainActivity.kt` inicia Compose y `TicketXApplication.kt` construye la dependencia de salud de la API.

El backend actual sólo publica `GET /api/v1/health`. El acceso y evento locales sirven para probar la navegación en `debug`; para completar el flujo real hacen falta los contratos de autenticación, eventos y validación de entradas. El lector se recibe inicialmente como texto (compatible con un lector USB/Bluetooth HID que emita teclado); la validación real no declara un acceso permitido o denegado hasta conectar su endpoint.

`ScanResult.kt`, `Event.kt` y `Usuario.kt` se conservan. `Entrada.kt` contiene por ahora un tipo vacío para desbloquear la compilación; no modela la respuesta real ni debe usarse para interpretar datos hasta definir el contrato de validación de la API.

=======
- [`MainActivity.kt`](app/src/main/java/com/ticketx/app/MainActivity.kt) contiene la pantalla inicial y la comprobación de conectividad.
>>>>>>> web
- [`app/build.gradle.kts`](app/build.gradle.kts) fija las versiones y define la URL de la API por variante.
- [`app/src/debug`](app/src/debug) permite HTTP hacia el anfitrión del emulador solo en compilaciones de depuración.

[Vuelve a la arquitectura de TicketX](../README.md).
