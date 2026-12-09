# Sistema Android: arquitectura y estructura

**Documento técnico**  
**Revisión:** 9 de diciembre de 2026

## 1. Alcance y estado

TicketX Android es un cliente nativo Kotlin para personal de acceso. La aplicación presenta una interfaz Jetpack Compose, consulta la API de TicketX y envía códigos QR para su validación. La API y la base de datos son la autoridad para autenticar empleados, listar eventos y marcar entradas utilizadas.

La implementación contiene flujos funcionales conectados a la API, además de un acceso de demostración en `debug`. La cámara no está integrada: el código se escribe manualmente o llega desde un lector externo que emula un teclado.

## 2. Arquitectura lógica

```text
┌───────────────────────────────────────────────┐
│ UI: pantallas Compose y componentes           │
│ Welcome / Login / Events / Scanner             │
└──────────────────────┬────────────────────────┘
                       │ eventos y estado UI
┌──────────────────────▼────────────────────────┐
│ ViewModels                                    │
│ WelcomeViewModel · LoginViewModel              │
│ EventsViewModel · ScannerViewModel             │
└──────────────────────┬────────────────────────┘
                       │ casos de uso / contratos
┌──────────────────────▼────────────────────────┐
│ Domain: modelos y contratos                   │
│ Usuario · Event · ScanResult · repositorios    │
└──────────────────────┬────────────────────────┘
                       │ implementación de datos
┌──────────────────────▼────────────────────────┐
│ Data: Retrofit · DTOs · repositorios          │
│ SessionManager · interceptor Bearer            │
└──────────────────────┬────────────────────────┘
                       │ HTTPS / JSON
┌──────────────────────▼────────────────────────┐
│ TicketX API /api/v1 → CodeIgniter → MySQL     │
└───────────────────────────────────────────────┘
```

La capa UI recoge acciones y representa el estado. Los ViewModels coordinan las llamadas y los estados de carga, error y resultado. Domain concentra los modelos y contratos. Data implementa la comunicación HTTP y adapta las respuestas JSON.

## 3. Estructura del módulo

La aplicación Android se encuentra bajo `android/app/src/main/java/com/ticketx/app/`.

| Paquete o archivo | Responsabilidad |
| --- | --- |
| `MainActivity.kt` | Punto de entrada de la actividad Android. |
| `TicketXApplication.kt` | Inicialización global y comprobación de salud. |
| `ui/navigation` | Rutas y composición del recorrido de pantallas. |
| `ui/splash`, `welcome`, `login`, `events`, `scanner` | Pantallas y ViewModels del flujo principal. |
| `ui/components`, `ui/theme` | Componentes Compose y tema Material 3. |
| `domain/model` | Modelos de usuario, evento, entrada y resultado. |
| `domain/repository`, `domain/usecase` | Contratos de repositorio y caso de uso de salud. |
| `data/remote/api` | Definición Retrofit de las operaciones HTTP. |
| `data/remote/dto` | DTOs serializados desde y hacia JSON. |
| `data/repository` | Implementación de autenticación y salud. |
| `data/local/SessionManager.kt` | Persistencia local de usuario y token. |

La navegación actual es `Splash → Welcome → Login → Events → Scanner(eventId)`. El identificador del evento se transmite como argumento `Long` a la pantalla de lectura.

## 4. Comunicación con el backend

`RetrofitClient` crea el cliente HTTP con la URL de `BuildConfig.API_BASE_URL`. Un interceptor lee el token almacenado y añade `Authorization: Bearer <token>` a las solicitudes posteriores al inicio de sesión.

| Operación | Ruta | Uso |
| --- | --- | --- |
| Salud | `GET /api/v1/health` | Comprueba servicio `TicketX` y estado `ok`. |
| Login | `POST /api/v1/auth/login` | Envía correo y contraseña; recibe token, caducidad y usuario. |
| Eventos | `GET /api/v1/eventos` | Carga eventos disponibles para el usuario autenticado. |
| Validación | `POST /api/v1/validacionentrada` | Envía `codigo_qr` e `id_evento`; el backend comprueba y registra el uso. |

La API debe contestar JSON acorde a los DTOs de `data/remote/dto`. La validación exitosa devuelve el tipo de entrada, el número utilizado y el aforo. Una respuesta no satisfactoria o un error de red se muestra como estado de error en el lector.

## 5. Sesión y variantes

`SessionManager` guarda token y datos básicos en `SharedPreferences` privadas de la aplicación. La dependencia DataStore está declarada, pero la persistencia de sesión actual usa `SharedPreferences`. La pantalla no ofrece todavía un flujo visible de cierre de sesión ni de expiración/renovación.

- **Debug:** añade el sufijo de aplicación `.debug`, usa por defecto `http://10.0.2.2:8080/` para emulador y contiene credenciales locales de demostración. Si el login API falla, la demostración puede dejar avanzar a la interfaz, pero no concede token para endpoints protegidos.
- **Release:** no contiene credenciales de demostración y necesita una URL de API configurada. Para uso real debe emplearse HTTPS.
- **URL personalizada:** propiedad Gradle `TICKETX_API_BASE_URL`; se compone con los segmentos `api/v1/...` definidos por Retrofit.

`10.0.2.2` solo apunta al equipo anfitrión desde el emulador Android. En un teléfono físico se debe configurar una dirección accesible desde la red del dispositivo.

## 6. Validación de entradas

`ScannerViewModel` elimina retornos de carro y saltos de línea recibidos desde lectores HID. Si la lectura termina con uno de esos caracteres, inicia la validación; también puede iniciarse con el botón.

El backend verifica que el código exista, pertenezca al evento seleccionado y no haya sido utilizado. Si es válido, escribe `utilizada_at` y `validada_por`. La respuesta del servidor, no el cliente, determina el resultado definitivo.

La lectura depende de la red. La UI no accede a cámara ni valida una entrada localmente. Ante una interrupción de red durante una solicitud, el operador debe comprobar el estado con el responsable antes de dar acceso.

## 7. Construcción y configuración

Parámetros principales de `app/build.gradle.kts`:

- Android Gradle Plugin `8.13.2`, Kotlin `2.2.20`.
- `compileSdk` y `targetSdk` 36; `minSdk` 24.
- JVM 17.
- Jetpack Compose, Material 3, Navigation Compose, Retrofit, Gson y OkHttp.

Desde `android`, compilar y ejecutar lint con:

```powershell
.\gradlew.bat :app:assembleDebug :app:lintDebug
```

El APK de depuración se genera en `app/build/outputs/apk/debug/`. Una distribución real requiere configurar y probar el backend, firma de release, transporte HTTPS, permisos de empleado, gestión de sesión y pruebas de integración.

## 8. Límites conocidos antes de producción

- No hay captura de QR por cámara; la entrada depende de teclado o lector HID externo.
- El login de demostración `debug` no crea sesión API y no debe distribuirse como autenticación de producción.
- No existe en la UI un cierre de sesión completo ni gestión de token caducado.
- El código de validación puede comunicarse con el servidor, pero una interrupción puede dejar incierto el resultado desde el dispositivo.
- Los contratos de la API y los DTOs deben mantenerse alineados con los cambios del backend.
