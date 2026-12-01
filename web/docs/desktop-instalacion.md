
```powershell
$usbRoot = "$env:USERPROFILE\Libraries\libusb-1.0.30"
New-Item -ItemType Directory -Force -Path "$usbRoot\include\libusb-1.0"
Invoke-WebRequest -Uri "https://raw.githubusercontent.com/libusb/libusb/v1.0.30/libusb/libusb.h" -OutFile "$usbRoot\include\libusb-1.0\libusb.h"
```

Para otra versión, obtener su encabezado correspondiente.

#### Si falta la biblioteca de importación

La DLL se utiliza al ejecutar; la biblioteca `.dll.a` permite enlazar con MinGW. Si solo se dispone de la DLL y del `.def` de la misma versión, se utilizó este comando:

```powershell
$usbRoot = "$env:USERPROFILE\Libraries\libusb-1.0.30"
& "C:\Qt\Tools\mingw1510_64\bin\dlltool.exe" -m i386:x86-64 -d "$usbRoot\libusb-1.0.def" -D libusb-1.0.dll -l "$usbRoot\MinGW64\dll\libusb-1.0.dll.a"
```

Adaptar la ruta del compilador a la instalación del equipo.

#### Configurar Qt Creator

1. Abrir el `CMakeLists.txt` extraído.
2. Seleccionar el kit Desktop MinGW64.
3. En **Projects → Build**, establecer una carpeta de compilación separada, como `build-windows`. No utilizar la raíz del código como directorio de compilación.
4. Añadir o editar estas variables CMake:

| Variable | Tipo | Valor |
| --- | --- | --- |
| `LIBUSB_INCLUDE_DIR` | PATH / Directory | Carpeta que contiene `libusb.h`. |
| `LIBUSB_LIBRARY` | FILEPATH / File | Archivo `libusb-1.0.dll.a` de MinGW64. |

Si la interfaz solo ofrece String, se puede escribir la ruta como texto. Usar rutas completas con `/` facilita su introducción en CMake.

5. Ejecutar **Build → Run CMake** desde el menú superior.
6. Compilar el proyecto.
7. Copiar `libusb-1.0.dll` junto al `appEventikDesktop.exe` generado.
8. Ejecutar desde Qt Creator.
9. Configurar WinUSB según la sección 1 antes de imprimir.

**No basta con definir `LIBUSB_ROOT` si el paquete guarda las bibliotecas dentro de `MinGW64/dll`:** en esa estructura, indicar explícitamente las dos variables anteriores.

Si el compilador funciona desde Qt Creator pero falla desde PowerShell, puede faltar el entorno del kit. Para las versiones utilizadas en las pruebas:

```powershell
$env:Path = "C:\Qt\Tools\mingw1510_64\bin;C:\Qt\6.12.1\mingw_64\bin;" + $env:Path
```

Este cambio solo afecta a la terminal actual.

## 3. Configurar el backend de destino

La URL base se centraliza en `apiconfig.h`.

Servidor remoto de pruebas:

```cpp
inline const QString BASE_URL =
    QStringLiteral("https://ifc302.iatic.es/api/v1");
```

Servidor local en el mismo ordenador:

```cpp
inline const QString BASE_URL =
    QStringLiteral("http://localhost:8080/api/v1");
```

Cambiarla requiere recompilar. Si se entrega un ejecutable, el responsable debe prepararlo con la URL correcta.

Para utilizar el servidor remoto **no hay que instalar PHP, Composer, XAMPP ni MySQL en el ordenador de taquilla**. Esas dependencias corresponden al equipo que aloja el backend.

Para pruebas con backend local, seguir su documentación de instalación: configurar `.env`, base de datos y migraciones, instalar las dependencias con `composer install` y arrancar desde `web` con `php spark serve`. La versión de PHP y sus extensiones deben satisfacer el `composer.lock` actual.

La cuenta de empleado debe existir en la base de datos del servidor elegido. El controlador de venta actual también necesita el usuario genérico `TAQUILLA`; su configuración corresponde al backend.

## 4. Primera prueba

1. Conectar y encender la impresora. Comprobar alimentación, papel y tapa.
2. Pulsar FEED: debe avanzar papel.
3. Abrir Eventik e iniciar sesión con una cuenta autorizada.
4. Pulsar **Comprobar API**: debe recibirse HTTP 200 y JSON del Health.
5. Comprobar que aparecen los eventos y sus tarifas.
6. Seleccionar un evento, una tarifa y cantidad **1**.
7. Utilizar un evento de pruebas y pulsar **Confirmar cobro e imprimir**.
8. Comprobar físicamente el ticket y escanear su QR desde Android.
9. Verificar que la cantidad vuelve a 1 y que se mantiene la tarifa.

**Confirmar la operación crea una entrada en el backend seleccionado.** No repetir automáticamente una venta si aparece un error o no sale papel: comprobar antes si quedó registrada.

Leer el QR no demuestra por sí solo que se haya validado el acceso. La aceptación y el rechazo de entradas ya utilizadas se prueban mediante el flujo de validación de Android/backend.

## 5. Problemas frecuentes

| Problema | Qué revisar |
| --- | --- |
| CMake no encuentra `libusb.h` | El archivo debe existir y `LIBUSB_INCLUDE_DIR` debe apuntar a su carpeta. |
| Errores de enlace de libusb | Verificar biblioteca de importación, arquitectura y compilador. |
| No se encuentra `libusb-1.0.dll` | Colocar la DLL correspondiente junto al ejecutable. |
| Faltan bibliotecas de Qt fuera de Creator | Solicitar o preparar el paquete de distribución completo. |
| La impresora está conectada pero no se puede abrir en Windows | Comprobar sus identificadores, WinUSB y que no esté ocupada por otra aplicación. |
| La impresora no aparece por USB | Revisar alimentación, cable de datos, adaptador y puerto. |
| Imprime código en vez del ticket | No usar el controlador PostScript genérico ni enviar un PDF como datos USB sin convertir. |
| Health no conecta | Comprobar red, URL y disponibilidad del backend. |
| La API devuelve HTML | Revisar la URL y el despliegue; el cliente espera JSON. |
| HTTP 401 | Revisar las credenciales, el token y su caducidad. |
| HTTP 500 | Revisar los registros del backend; no se corrige reinstalando Qt. |
| Venta registrada pero no sale papel | No crear otra venta; revisar la impresión y conservar la operación pendiente. |

## 6. Qué no debe instalar el usuario final

Un paquete ejecutable completo no requiere Qt Creator, CMake, MinGW, Python, PyUSB, PHP ni Composer en el equipo de taquilla. Las pruebas antiguas con scripts Python no forman parte del funcionamiento de Eventik.

Sí necesita el acceso al backend, una cuenta autorizada y la configuración USB de la impresora. Las bibliotecas de ejecución de la aplicación deben formar parte del paquete o de sus requisitos de instalación documentados.
