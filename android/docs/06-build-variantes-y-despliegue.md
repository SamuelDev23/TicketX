# Build, variantes y despliegue

## Configuración Android

- Namespace: `com.ticketx.app`.
- Application ID: `com.ticketx.app`.
- `compileSdk`: 36.
- `targetSdk`: 36.
- `minSdk`: 24.
- Versión: `0.1.0` (`versionCode = 1`).
- Java/Kotlin target: JVM 17.

## Variante debug

La variante `debug` añade el sufijo `.debug`, habilita las credenciales locales de demostración y permite el host HTTP del emulador mediante `network_security_config.xml`.

## Variante release

La variante `release` no incluye credenciales locales. Debe recibir una URL HTTPS válida y no debe depender de tráfico HTTP claro. Antes de publicar hay que configurar firma, endpoint de producción y contratos reales del backend.

## Dependencias principales

- Jetpack Compose y Material 3.
- Navigation Compose.
- Lifecycle ViewModel.
- Retrofit y Gson.
- OkHttp Logging Interceptor.
- DataStore Preferences, preparado para sesión.

## Comprobaciones recomendadas

Ejecutar siempre:

```powershell
.\gradlew.bat :app:assembleDebug :app:lintDebug
```

Antes de publicar, añadir pruebas automatizadas, comprobación de release y validación contra un backend de staging.
