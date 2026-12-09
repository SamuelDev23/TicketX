# Eventik

Eventik es la base de una plataforma de gestión de tickets con una web, una app Android y un panel ERP para operaciones internas. El monorepo permite revisar juntos los cambios de la API y de sus clientes.

---

## Índice

1. [Introducción y visión general](#introducción-y-visión-general)
2. [Objetivo del proyecto](#objetivo-del-proyecto)
3. [Entradas del proyecto](#entradas-del-proyecto)
4. [Arquitectura del sistema](#arquitectura-del-sistema)
5. [Alcance funcional actual](#alcance-funcional-actual)
6. [Módulos y componentes](#módulos-y-componentes)
7. [Stack tecnológico](#stack-tecnológico)
8. [Guía rápida de inicio](#guía-rápida-de-inicio)
9. [Flujo de datos y rutas principales](#flujo-de-datos-y-rutas-principales)
10. [Hoja de ruta (próximos pasos)](#hoja-de-ruta-próximos-pasos)
11. [Conclusión](#conclusión)

---

## Introducción y visión general

Eventik nace como una base unificada para gestionar la venta y distribución de tickets de eventos. El proyecto está organizado como un **monorepo**, lo que significa que la API, la aplicación web, el panel de operaciones internas (ERP) y la aplicación móvil viven en un mismo repositorio. Esta disposición facilita revisar de forma conjunta los cambios de la API y de sus clientes, manteniendo la consistencia entre todos los canales de acceso.

La plataforma contempla tres puntos de entrada principales:

- **Web:** sitio público para la consulta y gestión de tickets.
- **Panel ERP:** entorno interno destinado a las operaciones del equipo organizador.
- **App Android:** aplicación nativa que permite al usuario final interactuar con el servicio desde su dispositivo móvil.
- **Escritorio:** aplicación de punto de venta y gestión local construida con Qt.

## Objetivo del proyecto

El objetivo central de Eventik es ofrecer una solución completa de gestión de tickets y eventos que cubra tanto la experiencia del usuario final como las necesidades operativas internas de la organización.

Específicamente, el proyecto busca:

- Centralizar la venta y distribución de tickets en una única plataforma.
- Proveer un canal web accesible desde cualquier navegador.
- Brindar un panel ERP para la gestión interna de operaciones, inventario de tickets y reportes.
- Ofrecer una app Android nativa que permita consultar eventos y tickets desde el móvil.
- Mantener una API REST común que sirva como backend para todos los clientes (web, Android y escritorio).

## Entradas del proyecto

Según el área en la que vayas a trabajar, abre el módulo correspondiente y consulta su guía asociada:

| Si vas a trabajar en… | Abre | Guía |
| --- | --- | --- |
| Android | `android` en Android Studio | [Android y Gradle](android/README.md) |
| Web, API o ERP | `web` en tu editor PHP | [CodeIgniter 4 y ERP](web/README.md) |

> Estos enlaces apuntan directamente a los apartados originales del repositorio: **Entradas del proyecto**, **Arquitectura** y **Alcance inicial**.

## Arquitectura del sistema

TicketX está estructurado como un monorepo con tres carpetas principales:

```text
TicketX/
├── android/                 App nativa Kotlin y Gradle Wrapper
│   └── app/src/             Pantalla principal y configuración por variante
├── web/                     Aplicación CodeIgniter 4
│   ├── app/Controllers/     Web, ERP y API v1
│   ├── app/Views/           Portada y vistas del ERP
│   ├── public/              Punto de entrada HTTP y archivos públicos
│   └── tests/               Pruebas PHP
├── escritorio/              Aplicación de escritorio con Qt, C++ y QML
│   ├── main.cpp             Punto de entrada de la aplicación
│   ├── Main.qml             Interfaz principal
│   ├── eventservice.cpp     Servicios de eventos
│   ├── saleservice.cpp      Servicios de ventas
│   ├── authservice.cpp      Servicios de autenticación
│   ├── usbprinter.cpp       Impresión de tickets por USB
│   └── qrcodegen.*          Generación de códigos QR
└── README.md
```

### Comunicación entre módulos

CodeIgniter sirve tres puntos de entrada desde la aplicación web:

- `/` — Portada pública
- `/erp` — Panel de operaciones internas (ERP)
- `/api/v1` — API REST versión 1

La aplicación Android se compila de forma independiente y se comunica con la API REST. Su pantalla inicial comprueba la conectividad con el servidor mediante `GET /api/v1/health`. Cada cliente puede desplegarse y ejecutarse de manera autónoma.

## Alcance funcional actual

Esta base incluye los siguientes elementos funcionales:

- **Navegación web:** portada pública accesible desde el navegador.
- **Panel ERP inicial:** vistas internas para operaciones del equipo organizador.
- **App Android:** aplicación nativa que comprueba el estado del servidor al iniciarse.

### Rutas disponibles sin base de datos

Las tres rutas principales pueden ejecutarse sin necesidad de una base de datos configurada:

| Ruta | Descripción |
| --- | --- |
| `GET /` | Portada pública de la web |
| `GET /erp` | Panel ERP inicial |
| `GET /api/v1/health` | Endpoint de salud; verifica que el servidor responde |

### Qué queda pendiente

El desarrollo funcional completo comenzará una vez se definan:

- El **ciclo de vida de los tickets** (creación, reserva, venta, anulación, uso).
- Los **perfiles de acceso** (usuario final, administrador ERP, operador de taquilla).
- El **modelo de datos** de la plataforma.
- Las **reglas de negocio**, **migraciones** y la **autorización**, implementadas en CodeIgniter para que web, Android y ERP compartan el mismo comportamiento.

## Módulos y componentes

### 6.1 Web (CodeIgniter 4)
Aplicación PHP basada en CodeIgniter 4. Incluye:

- `app/Controllers/` — controladores para la web, el ERP y la API v1.
- `app/Views/` — vistas de la portada y del panel ERP.
- `public/` — punto de entrada HTTP y archivos públicos estáticos.
- `tests/` — pruebas automatizadas en PHP.

### 6.2 Panel ERP
Entorno interno accesible en `/erp`, destinado a las operaciones del equipo organizador. Permite gestionar la parte administrativa de la plataforma de tickets.

### 6.3 API REST v1
Backend expuesto en `/api/v1` que actúa como contrato entre el servidor y todos los clientes (web, Android y escritorio). Incluye al menos el endpoint de salud (`GET /health`) para verificar conectividad.

### 6.4 App Android (Kotlin + Gradle)
Aplicación nativa desarrollada en Kotlin y compilada con Gradle Wrapper. Características:

- Pantalla principal de bienvenida.
- Comprobación de conectividad con el servidor (`GET /api/v1/health`).
- Soporte para variantes de compilación.
- Configuración mediante `gradle.properties`, `local.properties` y `settings.gradle.kts`.

### 6.5 Escritorio (Qt, C++ y QML)
Aplicación de escritorio para punto de venta y gestión local, construida con el framework Qt. Incluye:

- `main.cpp` — punto de entrada de la aplicación.
- `Main.qml` — interfaz principal.
- `EventsPage.qml`, `SalePage.qml`, `PaymentPage.qml` — pantallas de eventos, ventas y pagos.
- `eventservice.cpp/h`, `saleservice.cpp/h`, `authservice.cpp/h` — servicios de lógica de negocio.
- `usbprinter.cpp/h` — integración con impresora de tickets por USB.
- `qrcodegen.cpp/hpp` y `qrgenerator.cpp/h` — generación de códigos QR para tickets.

## Stack tecnológico

| Capa | Tecnología |
| --- | --- |
| Backend / Web / ERP / API | PHP + CodeIgniter 4 |
| App móvil | Kotlin + Gradle (Android) |
| Escritorio | C++ + Qt + QML |
| Pruebas backend | PHPUnit |
| Gestión de dependencias PHP | Composer |
| Gestión de dependencias Android | Gradle Wrapper |

## Guía rápida de inicio

### Para trabajar en Android
1. Abre la carpeta `android` en **Android Studio**.
2. Consulta la guía [Android y Gradle](android/README.md).
3. Compila con el **Gradle Wrapper** (`gradlew` o `gradlew.bat`).

### Para trabajar en Web, API o ERP
1. Abre la carpeta `web` en tu **editor PHP**.
2. Consulta la guía [CodeIgniter 4 y ERP](web/README.md).
3. Instala dependencias con **Composer** (`composer install`).
4. Ejecuta el servidor con `php spark serve`.

### Verificación rápida
Desde cualquier cliente, comprueba que la API responde visitando:

```
GET /api/v1/health
```

## Flujo de datos y rutas principales

El flujo de datos entre los clientes y el servidor sigue este esquema:

1. **Cliente (Web / Android / Escritorio)** realiza una petición HTTP.
2. **CodeIgniter 4** recibe la petición en el controlador correspondiente.
3. La **API REST v1** (`/api/v1`) procesa la solicitud y devuelve una respuesta JSON.
4. El **Panel ERP** (`/erp`) y la **portada web** (`/`) renderizan las vistas correspondientes.

### Tabla de rutas principales

| Ruta | Método | Destino | Descripción |
| --- | --- | --- | --- |
| `/` | GET | Web | Portada pública |
| `/erp` | GET | ERP | Panel de operaciones internas |
| `/api/v1/health` | GET | API | Comprobación de salud del servidor |
| `/api/v1` | Varios | API | Endpoints REST para clientes |

## Hoja de ruta (próximos pasos)

El equipo de desarrollo priorizará los siguientes hitos:

1. **Definición del ciclo de vida de los tickets:** estados, transiciones y reglas de vencimiento.
2. **Perfiles de acceso:** roles de usuario y niveles de permiso para web, ERP y app móvil.
3. **Modelo de datos:** diseño de tablas y relaciones en la base de datos.
4. **Migraciones y reglas de negocio:** implementación en CodeIgniter para garantizar que web, Android y ERP compartan el mismo comportamiento.
5. **Autorización:** control de acceso basado en roles en todos los canales.

## Conclusión

Eventik representa una base sólida y escalable para una plataforma de gestión de tickets multiplataforma. Gracias a su arquitectura de monorepo, la API, la web, el ERP y la app Android evolucionan de forma coordinada, reduciendo inconsistencias y acelerando el desarrollo. Con los cimientos ya establecidos —arquitectura, puntos de entrada y verificación de conectividad— el proyecto está listo para avanzar hacia la implementación completa del ciclo de vida de los tickets, los perfiles de acceso y la autorización compartida entre todos los canales.