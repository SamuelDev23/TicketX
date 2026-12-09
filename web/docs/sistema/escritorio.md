# Estructura del sistema Eventik Desktop

**Arquitectura de la aplicación de taquilla**  
**Revisión:** 9 de diciembre de 2026

## 1. Alcance

Eventik Desktop es el cliente de taquilla de TicketX. La aplicación está escrita en C++17 con Qt Quick/QML. Su flujo activo permite iniciar sesión como empleado o administrador, consultar eventos y tarifas, registrar una venta en efectivo con el backend e imprimir un ticket con QR por cada entrada.

La aplicación no se conecta directamente a MySQL. La API de TicketX gestiona la autenticación y registra las entradas; el cliente genera el QR a partir de los códigos devueltos y los envía a la impresora USB.

## 2. Arquitectura general

```text
┌──────────────────────────────────────────────┐
│ Interfaz Qt Quick / QML                     │
│ Main.qml · EventsPage.qml · SalePage.qml      │
└──────────────────────┬───────────────────────┘
                       │ propiedades y señales QML
┌──────────────────────▼───────────────────────┐
│ Servicios C++                                │
│ AuthService · EventService · SaleService      │
└─────────────┬─────────────────────┬──────────┘
              │ Qt Network          │ resultado con códigos QR
              ▼                     ▼
       API TicketX             UsbPrinter
       JSON / Bearer           │
                               ├── QrGenerator ── qrcodegen
                               └── ESC/POS ────── libusb
                                                  │
                                                  ▼
                                      Impresora térmica USB
```

`main.cpp` crea `AuthService`, `EventService`, `SaleService` y `UsbPrinter`. Expone esos objetos al motor QML mediante `QQmlContext`. Cuando termina el login, copia el token a los servicios de eventos y venta y solicita la carga de eventos.

## 3. Estructura real del módulo

Los archivos de producto están en `escritorio/`. La carpeta `build/` y los archivos generados por CMake son resultados locales de compilación, no código fuente.

```text
escritorio/
├── CMakeLists.txt
├── apiconfig.h
├── main.cpp
├── Main.qml
├── EventsPage.qml
├── SalePage.qml
├── PaymentPage.qml
├── authservice.h / authservice.cpp
├── eventservice.h / eventservice.cpp
├── saleservice.h / saleservice.cpp
├── usbprinter.h / usbprinter.cpp
├── qrgenerator.h / qrgenerator.cpp
├── qrcodegen.hpp / qrcodegen.cpp
├── .gitignore
├── importedcontent/        contenido opcional
└── build/                  archivos generados; no es fuente
```

| Archivo o grupo | Responsabilidad |
| --- | --- |
| `main.cpp` | Inicializa Qt, crea los servicios, conecta el login con la carga de eventos y arranca QML. |
| `Main.qml` | Ventana, navegación entre eventos y venta, estado de operación, cobro e impresión. |
| `EventsPage.qml` | Lista eventos, muestra el estado de API y permite actualizar o comprobar la conexión. |
| `SalePage.qml` | Muestra las tarifas, permite seleccionar cantidad de 1 a 10, calcula el total y confirma efectivo. |
| `authservice.*` | Envía credenciales, comprueba los roles permitidos y mantiene el token en memoria. |
| `eventservice.*` | Consulta salud, eventos y tipos de entrada; valida respuestas y publica el catálogo cargado. |
| `saleservice.*` | Envía la venta y comprueba que la respuesta incluya los códigos QR solicitados. |
| `usbprinter.*` | Construye el ticket ESC/POS y transmite sus datos a la impresora mediante libusb. |
| `qrgenerator.*`, `qrcodegen.*` | Genera una imagen QR a partir del código devuelto por la API. |
| `apiconfig.h` | Define la URL base de la API utilizada por los servicios C++. |
| `CMakeLists.txt` | Declara el ejecutable, el módulo QML, los componentes de Qt y la dependencia de libusb. |

`PaymentPage.qml` existe en el directorio, pero actualmente no se incluye en `QML_FILES` de CMake ni se conecta desde `Main.qml`. Por tanto, no forma parte del flujo compilado. La pantalla activa `SalePage.qml` opera solo con efectivo; el código de pago simulado de `PaymentPage.qml` no representa una integración real con datáfono.

## 4. Flujo de datos en ejecución

1. **Autenticación:** `AuthService` envía correo y contraseña a `POST /api/v1/auth/login`. Solo acepta roles `empleado` y `administrador`; conserva el token en memoria.
2. **Carga:** `EventService` consulta `/api/v1/health`, `/api/v1/eventos` y `/api/v1/eventos/{id}/tipos-entrada`. La nueva lista se entrega a la interfaz cuando todos los eventos tienen sus tarifas verificadas.
3. **Selección:** QML mantiene el evento, tipo de entrada y cantidad. El total se calcula en céntimos para evitar errores de redondeo en la interfaz.
4. **Venta:** `SaleService` envía `POST /api/v1/entradas/vender` con `id_evento`, `tipo_id` y `cantidad`, usando el token Bearer.
5. **Comprobación:** el servicio valida que la respuesta corresponda al evento, tipo y cantidad pedidos, y que cada entrada tenga un código QR distinto.
6. **Impresión:** `Main.qml` pasa cada código a `UsbPrinter`; este usa `QrGenerator` y manda texto e imagen al dispositivo USB.

Si la respuesta de venta o la impresión falla, la interfaz conserva el estado pendiente para evitar repetir una operación que quizá ya quedó registrada. El personal debe comprobar el resultado en el backend o con un responsable antes de iniciar otra venta.

## 5. Integraciones externas

### API TicketX

La URL base se centraliza en `apiconfig.h`. El cliente usa JSON y estas rutas:

| Método | Ruta | Función |
| --- | --- | --- |
| `GET` | `/api/v1/health` | Comprueba que responde el servicio. |
| `POST` | `/api/v1/auth/login` | Inicia sesión y entrega un token. |
| `GET` | `/api/v1/eventos` | Obtiene eventos. |
| `GET` | `/api/v1/eventos/{id}/tipos-entrada` | Obtiene las tarifas de un evento. |
| `POST` | `/api/v1/entradas/vender` | Registra la venta presencial. |

Las operaciones protegidas envían `Authorization: Bearer <token>`. El token no se guarda en disco y la aplicación no accede directamente a la base de datos.

### QR e impresora

`qrcodegen` codifica el valor exacto del QR recibido. `QrGenerator` lo dibuja en blanco y negro con margen, y `UsbPrinter` convierte la imagen a raster ESC/POS.

La unidad probada se identifica con VID `0416` y PID `5011`; se reclama la interfaz USB `0` y se envía por el endpoint de salida `0x06` en bloques. La compatibilidad con otros modelos requiere pruebas específicas. En Windows, el acceso directo con libusb depende de que el dispositivo use el controlador WinUSB adecuado.

## 6. Construcción

`CMakeLists.txt` configura C++17, Qt 6.10 o superior (`Quick`, `Network` y `QuickControls2`), el módulo QML `EventikDesktop` y el ejecutable `appEventikDesktop`. También localiza las cabeceras y la biblioteca de libusb.

Las carpetas de compilación y los binarios —por ejemplo `build/`, `appEventikDesktop.exe` y los archivos de CMake— son generados y no sustituyen los fuentes. Para distribuir la aplicación se prepara un paquete con el ejecutable, las bibliotecas de Qt y libusb correspondientes al sistema operativo.
