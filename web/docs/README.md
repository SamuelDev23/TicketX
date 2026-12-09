# Documentación de TicketX

Esta carpeta contiene la documentación funcional y técnica del proyecto TicketX.

## Documentos

- [Estructura del proyecto](estructura.md): organización de carpetas, componentes y responsabilidades.
- [Diseño y arquitectura](diseno.md): arquitectura general, flujo de comunicación y decisiones de diseño.
- [API](api.md): endpoints versionados, autenticación, formatos de respuesta y consumo desde Android u otros clientes.
- [Backend](backend.md): CodeIgniter 4, configuración, base de datos, migraciones y ejecución local.
- [ERP](erp.md): panel interno para empleados y administración de eventos, tickets y usuarios.
- [Web](web.md): web pública, navegación, autenticación, eventos y checkout.
- [Guía de uso de Android ](pdfs/guia-de-uso/android-guia-de-uso.pdf) · [fuente editable](guia-de-uso/android.md).
- [Guía de uso de la web](pdfs/guia-de-uso/web-guia-de-uso.pdf) · [fuente editable](guia-de-uso/web.md).
- [Arquitectura y estructura de Android ](pdfs/sistema/android-arquitectura-y-estructura.pdf) · [fuente editable](sistema/android.md).
- [Arquitectura y estructura de la web](pdfs/sistema/web-arquitectura-y-estructura.pdf) · [fuente editable](sistema/web.md).
- [Estructura del sistema de escritorio (PDF)](pdfs/sistema/escritorio-estructura.pdf) · [fuente editable](sistema/escritorio.md).
- [Escritorio - Documentación técnica](desktop-tecnico.md): arquitectura, estructura de módulos, flujo de datos, protocolo de impresión ESC/POS y guía de montaje y compilación en Windows de la aplicación de taquilla.
- [Escritorio - Guía de uso](desktop-guia-uso.md): manual de operación para el personal de taquilla: preparación del puesto, inicio de sesión, venta de entradas en efectivo, impresión de tickets con QR y resolución de incidencias.

## Estado actual

El backend sirve actualmente la web, el panel ERP y la API desde la misma aplicación CodeIgniter 4. La API está versionada bajo `/api/v1` y comparte la base de datos con la web y el ERP.

La documentación distingue entre funcionalidades implementadas y puntos pendientes de integración o endurecimiento. Antes de usar la API en producción hay que revisar autenticación, autorización, validación de entradas y pruebas de integración.

## Entorno local

Desde la carpeta `web`:

```bash
composer install
php spark serve --host 127.0.0.1 --port 8080
```

Comprobación rápida:

```bash
curl http://127.0.0.1:8080/api/v1/health
```

