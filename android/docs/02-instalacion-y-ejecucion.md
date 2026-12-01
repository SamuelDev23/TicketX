# Instalación y ejecución

## Abrir el proyecto

Abrir la carpeta `android` en Android Studio. El proyecto incluye Gradle Wrapper, por lo que no es necesario instalar Gradle manualmente.

## Compilación y lint

Desde la carpeta `android`:

```powershell
.\gradlew.bat :app:assembleDebug :app:lintDebug
```

El APK generado se encuentra en `app/build/outputs/apk/debug/`.

## Ejecutar con backend local

1. Arrancar el backend CodeIgniter en el puerto `8080`.
2. Ejecutar la variante `debug` en el emulador.
3. Pulsar **Comprobar conexión** en la pantalla de bienvenida.
4. La app considera disponible el backend cuando responde correctamente a `GET /api/v1/health`.

En el emulador Android, `10.0.2.2` apunta al equipo anfitrión. Por eso la variante `debug` usa por defecto `http://10.0.2.2:8080`.

## Ejecutar sin backend

La variante `debug` incluye una cuenta local de demostración:

- Usuario: `empleado`
- Contraseña: `TicketXLocal2026!`

Permite recorrer login, selección de evento y lector. No representa autenticación real ni debe distribuirse como credencial de producción.
