# TicketX Android

Abre esta carpeta (`apps/android`) como proyecto en Android Studio. La aplicación es nativa en Kotlin y usa el Gradle Wrapper del repositorio.

## Requisitos y compilación

Usa JDK 17 o 21, instala Android SDK Platform 36 y selecciona un emulador o dispositivo con API 24 o superior. Desde `apps/android`, ejecuta:

```sh
./gradlew :app:assembleDebug :app:lintDebug
```

En PowerShell usa `.\gradlew.bat :app:assembleDebug :app:lintDebug`. El APK de depuración se genera en `app/build/outputs/apk/debug/`.

## Conexión con la API

1. Arranca CodeIgniter en el puerto 8080 según la [guía web](../web/README.md).
2. Ejecuta la variante `debug` en el emulador de Android.
3. Pulsa **Comprobar conexión**. Si el servidor responde a `GET /api/v1/health`, la app muestra **API disponible**.

En el emulador, `debug` usa `http://10.0.2.2:8080` para llegar al equipo anfitrión. Para un servidor accesible desde un dispositivo o emulador, puedes compilar con `-PTICKETX_API_BASE_URL=https://tu-servidor.example`. La variante `release` requiere configurar esa URL HTTPS para poder conectar con la API.

## Código de la app

- [`MainActivity.kt`](app/src/main/java/com/ticketx/app/MainActivity.kt) contiene la pantalla inicial y la comprobación de conectividad.
- [`app/build.gradle.kts`](app/build.gradle.kts) fija las versiones y define la URL de la API por variante.
- [`app/src/debug`](app/src/debug) permite HTTP hacia el anfitrión del emulador solo en compilaciones de depuración.

[Vuelve a la arquitectura de TicketX](../../README.md).
