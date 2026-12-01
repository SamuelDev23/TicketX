# Aplicación de escritorio - EventikDesktop

## Propósito

EventikDesktop es la aplicación de venta presencial en taquilla de TicketX. Permite iniciar sesión con una cuenta de trabajador, seleccionar un evento y su tarifa, indicar la cantidad de entradas, calcular el importe y confirmar el cobro en efectivo.

Tras registrar la operación en el backend, la aplicación genera los códigos QR de las entradas recibidas y los imprime en una impresora térmica USB.

La interfaz está orientada a realizar ventas consecutivas con pocas pulsaciones. No integra pagos con tarjeta, datáfonos, Redsys ni PayPal. El empleado confirma manualmente que ha recibido el efectivo.

## Tecnología

- C++17.
- Qt `6.10` o superior.
- Qt Quick y QML para la interfaz.
- Qt Quick Controls con estilo `Basic`.
- Qt Network para las peticiones HTTP.
- CMake `3.18` o superior para configurar y compilar el proyecto.
- libusb para la comunicación directa con la impresora.
- Comandos ESC/POS para imprimir texto e imágenes.
- QR Code Generator de Project Nayuki para generar los QR en C++.

La aplicación se ha compilado y ejecutado en macOS y Windows. También se ha comprobado la impresión USB en ambos sistemas con la unidad utilizada durante el desarrollo. Estas pruebas no garantizan la compatibilidad con cualquier modelo de impresora o configuración de equipo.

Los archivos `qrcodegen.hpp` y `qrcodegen.cpp` pertenecen a la biblioteca de Project Nayuki, distribuida bajo licencia MIT. Deben conservarse sus avisos de licencia y autoría.

## Estructura

```text
EventikDesktop/
├── .gitignore          Exclusiones de Git
├── CMakeLists.txt      Configuración, recursos y dependencias
├── apiconfig.h         URL base compartida de la API
├── main.cpp            Inicio de la aplicación y conexión de servicios
├── Main.qml            Ventana, login, navegación y coordinación de la venta
├── EventsPage.qml      Selección del evento
├── SalePage.qml        Tarifas, cantidad, total y confirmación del cobro
├── authservice.h       Declaración del servicio de autenticación
├── authservice.cpp     Login y conservación del token en memoria
├── eventservice.h      Declaración del servicio de eventos
├── eventservice.cpp    Consultas de eventos, tarifas y Health
├── saleservice.h       Declaración del servicio de ventas
├── saleservice.cpp     Envío de la venta y lectura de las entradas recibidas
├── qrgenerator.h       Declaración del generador de imágenes QR
├── qrgenerator.cpp     Conversión de codigo_qr a QImage
├── qrcodegen.hpp       Encabezado de la biblioteca de QR
├── qrcodegen.cpp       Implementación de la biblioteca de QR
├── usbprinter.h        Declaración del servicio de impresión
└── usbprinter.cpp      Preparación del ticket y envío USB
```

Si `eventos.json` y `qr-prueba.png` siguen declarados como recursos en CMake, deben conservarse para compilar. Se utilizaron en las pruebas iniciales, pero el flujo integrado utiliza los eventos del backend y genera el QR de cada entrada recibida.

## Interfaz y funcionamiento

La aplicación muestra un diálogo de acceso y dos pantallas principales:

| Pantalla | Función |
| --- | --- |
| Acceso | Solicita el correo y la contraseña de un empleado o administrador. |
| Eventos | Presenta los eventos disponibles mediante botones y permite actualizar los datos y comprobar la API. |
| Venta | Muestra las tarifas del evento seleccionado, la cantidad, el total y la confirmación del cobro. |

El flujo de trabajo es:

1. Iniciar sesión con una cuenta autorizada.
2. Seleccionar un evento.
3. Seleccionar un tipo de entrada.
4. Elegir entre 1 y 10 entradas.
5. Comprobar el importe y recibir el efectivo del cliente.
6. Pulsar **Confirmar cobro e imprimir**.
7. Esperar a que el backend cree las entradas y devuelva sus códigos.
8. Generar e imprimir un QR por cada entrada recibida.
9. Comprobar que los tickets han salido correctamente.

Después de completar el envío USB de todos los tickets, se conserva el evento y la tarifa seleccionados, la cantidad vuelve a 1 y el botón queda preparado para la siguiente venta. No es necesario pulsar un botón de nueva venta.

Durante el registro y la impresión se bloquean los controles de la operación. Ante un error, se conserva el bloqueo para evitar repetir una venta cuyo resultado deba revisarse.

## Datos y cálculo del importe

Los eventos y sus tipos de entrada se representan mediante listas que QML utiliza para generar los botones dinámicamente. Las tarifas se distribuyen en dos columnas de igual ancho.

Cada tipo de entrada aporta su identificador, nombre y precio. Para calcular el importe mostrado se convierte el precio unitario a céntimos:

```text
Total en céntimos = precio unitario en céntimos × cantidad
```

El total se presenta en euros con dos decimales. Este cálculo en el cliente no sustituye las comprobaciones que deba realizar el servidor.

Según el diseño actual del backend, el aforo pertenece al evento. La comprobación de disponibilidad y la prevención de ventas por encima del aforo deben realizarse en el backend; no se consideran garantizadas únicamente por el cálculo o los controles de Qt.

## Relación con el backend

La aplicación de escritorio consume JSON del backend TicketX. No se conecta directamente a MySQL ni utiliza las vistas HTML o las sesiones de la web como contrato de integración.

Las rutas utilizadas en el flujo actual son:

| Método | Ruta | Función |
| --- | --- | --- |
| `GET` | `/api/v1/health` | Comprueba que el servicio responde. |
| `POST` | `/api/v1/auth/login` | Inicia sesión y obtiene un token. |
| `GET` | `/api/v1/eventos` | Obtiene la lista de eventos. |
| `GET` | `/api/v1/eventos/{id}/tipos-entrada` | Obtiene los tipos de entrada del evento. |
| `POST` | `/api/v1/entradas/vender` | Registra las entradas de la operación de taquilla. |

> [!NOTE]
> Este apartado describe el contrato utilizado en la integración actual. Debe actualizarse si el equipo de backend modifica las rutas, los permisos o las estructuras JSON.

### Autenticación

El login envía `correo` y `password` en un cuerpo JSON. El backend comprueba las credenciales y permite el acceso a los roles `empleado` o `administrador`.

El token recibido se conserva en memoria. Las consultas protegidas y el registro de entradas incluyen:

```http
Authorization: Bearer <token>
```

El cliente envía el token original; el backend guarda y comprueba su hash. Las contraseñas y los tokens no deben incluirse en el repositorio ni escribirse en los registros de depuración.

El inicio de sesión web no sustituye la autenticación de la aplicación de escritorio. La gestión completa de caducidad y cierre de sesión desde la interfaz sigue pendiente.

### Carga de eventos

`EventService` consulta la lista de eventos y después los tipos de entrada de cada uno. Combina las respuestas en una estructura con `tipos_entrada` dentro de cada evento para que QML pueda mostrar las tarifas.

La nueva lista se publica cuando termina la carga completa. Si falla una consulta, se muestra el error y se conserva la última lista cargada correctamente.

### Registro de entradas

La petición de venta utiliza la siguiente estructura:

```json
{
  "id_evento": 1,
  "entradas": [
    {
      "tipo_id": 2,
      "cantidad": 1
    }
  ]
}
```

Los identificadores y la cantidad se envían como números. La aplicación actual selecciona una tarifa por operación, aunque el cuerpo del endpoint admite una lista.

El controlador asigna las entradas al usuario genérico cuyo nombre es `TAQUILLA`. Este usuario debe existir en la base de datos del servidor y no sustituye la cuenta de empleado utilizada para iniciar sesión.

La respuesta contiene un objeto `entradas` con el evento, el total y una lista también llamada `entradas`. Cada elemento incluye su propio `codigo_qr`:

```json
{
  "correcto": true,
  "mensaje": "Entradas procesadas correctamente",
  "entradas": {
    "entradas": [
      {
        "tipo_id": 2,
        "codigo_qr": "codigo-unico-generado-por-el-backend",
        "created_at": "2026-12-01 12:00:00"
      }
    ],
    "id_evento": 1,
    "total_entradas": 1
  }
}
```

`SaleService` comprueba la respuesta y entrega la lista recibida a QML. Solo después de recibir una respuesta correcta comienza la impresión. No se vuelve a crear la venta para generar los QR.

## Configuración del servidor

La URL base se centraliza en `apiconfig.h`, compartido por los servicios de autenticación, eventos y ventas.

Configuración del servidor remoto de pruebas:

```cpp
inline const QString BASE_URL =
    QStringLiteral("https://ifc302.iatic.es/api/v1");
```

Configuración local:

```cpp
inline const QString BASE_URL =
    QStringLiteral("http://localhost:8080/api/v1");
```

Los cambios requieren recompilar. `localhost` corresponde al equipo donde se ejecuta Eventik; para un backend alojado en otro ordenador debe utilizarse una dirección accesible desde el cliente.

El botón **Comprobar API** muestra el resultado del Health. Una respuesta correcta confirma que ese endpoint responde, pero no garantiza el funcionamiento de la base de datos ni de las operaciones protegidas.

Las pruebas de venta contra el servidor remoto crean entradas en su base de datos. Deben realizarse con cuentas y eventos destinados a pruebas.

## Generación de QR e impresión

El backend crea y guarda el código único de cada entrada. Qt genera la imagen QR codificando exactamente ese valor, sin añadir texto ni modificar su contenido.

`QrGenerator` dibuja el código en negro sobre blanco, mantiene un margen de cuatro módulos y utiliza un número entero de puntos por módulo para evitar bordes suavizados.

La impresora utilizada es una **POS-5890T**, conectada mediante USB y con papel térmico de 58 mm. La aplicación utiliza libusb para enviar comandos ESC/POS directamente, sin pasar por un controlador PostScript.

El proceso de impresión es:

1. Recibir las entradas creadas por el backend.
2. Generar una imagen QR a partir de cada `codigo_qr`.
3. Convertir la imagen a puntos blancos y negros.
4. Añadir el texto del ticket.
5. Abrir la interfaz USB y enviar los datos.
6. Liberar los recursos al terminar.

La unidad probada utiliza estos parámetros:

| Parámetro | Valor |
| --- | --- |
| VID | `0416` |
| PID | `5011` |
| Interfaz USB | `0` |
| Endpoint de salida | `0x06` |

### Contenido actual del ticket

- Cabecera de Eventik e indicación de entrada.
- Nombre del tipo de entrada.
- Precio unitario en euros.
- Fecha y hora de impresión.
- QR generado con el código recibido del backend.
- Texto de conservación de la entrada.

La fecha impresa corresponde a la emisión del ticket, no a la fecha del evento. El ticket actual no incluye automáticamente el nombre, lugar o fecha del evento.

### Errores de impresión

Un envío USB correcto no garantiza que haya salido el papel. El empleado debe comprobar el resultado físico.

Si falla la impresión después de registrar las entradas, estas ya existen en el backend. La aplicación conserva en memoria los códigos y el número de entradas enviadas completamente, y bloquea la operación. No debe repetirse la venta para recuperar un ticket.

La recuperación de entradas después de cerrar la aplicación y la reimpresión desde la interfaz siguen pendientes. El envío USB actual es síncrono y puede bloquear temporalmente la ventana.

## Compilación en macOS

Requisitos:

- Qt para la arquitectura del Mac y kit Desktop configurado en Qt Creator.
- Herramientas de compilación de Apple.
- libusb.

Con Homebrew instalado:

```bash
brew install libusb
```

Abrir `CMakeLists.txt` en Qt Creator, seleccionar el kit y configurar una carpeta de compilación separada del código.

CMake contempla las ubicaciones habituales de Homebrew. Si no encuentra libusb, configurar `LIBUSB_INCLUDE_DIR` y `LIBUSB_LIBRARY` con sus rutas reales.

La impresión utiliza acceso USB directo. No debe configurarse esta unidad como impresora PostScript genérica: durante las pruebas provocó la impresión de código en lugar del ticket.

## Compilación en Windows

La configuración probada utiliza Qt con MinGW de 64 bits y libusb compatible con esa arquitectura.

En Qt Creator deben configurarse:

| Variable CMake | Contenido |
| --- | --- |
| `LIBUSB_INCLUDE_DIR` | Carpeta que contiene `libusb.h`. |
| `LIBUSB_LIBRARY` | Biblioteca de importación de libusb compatible con MinGW64. |

La DLL `libusb-1.0.dll` debe estar disponible al ejecutar la aplicación, por ejemplo junto a `appEventikDesktop.exe`.

No deben mezclarse bibliotecas de 32 y 64 bits ni bibliotecas de enlace de kits distintos. Después de cambiar la configuración, ejecutar CMake y recompilar.

### Controlador de la impresora

En Windows fue necesario configurar **WinUSB** mediante Zadig para permitir el acceso desde libusb.

Antes de reemplazar el controlador, comprobar que el dispositivo seleccionado corresponde a `VID 0416` y `PID 5011`. No modificar el controlador de otro dispositivo USB.

El cambio puede impedir utilizar la impresora mediante la cola convencional de Windows. La configuración debe realizarse en cada ordenador que vaya a imprimir.

## Distribución

Cada sistema necesita su propia compilación:

- **Windows:** carpeta con el ejecutable, bibliotecas de Qt, módulos QML y dependencias de libusb.
- **macOS:** aplicación `.app` con las dependencias necesarias incluidas.

Los usuarios finales no necesitan instalar Qt Creator ni compilar. La configuración del acceso USB sí debe realizarse en el equipo de destino.

Para Windows se utiliza `windeployqt` al preparar las dependencias de Qt; la biblioteca dinámica de libusb también debe incluirse. Copiar únicamente el `.exe` no constituye un paquete completo.

La compilación y ejecución desde Qt Creator ya se han probado. La distribución autónoma debe verificarse en equipos sin el entorno de desarrollo instalado.

## Control de versiones

El repositorio debe incluir el código fuente, CMake, los recursos necesarios, la documentación y los avisos de licencia de las bibliotecas incorporadas.

`.gitignore` se sitúa junto a `CMakeLists.txt`. Debe excluir compilaciones, cachés, archivos personales de Qt Creator, entornos locales y registros. No debe añadirse como recurso de la aplicación.

No deben subirse contraseñas, tokens, archivos `.env`, tickets reales ni datos personales de pruebas. Los paquetes ejecutables pueden distribuirse como archivos de una Release, separados del código fuente.
