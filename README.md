# TicketX

TicketX es la base de una plataforma de gestión de tickets con una web, una app Android y un panel ERP para operaciones internas. El monorepo permite revisar juntos los cambios de la API y de sus clientes.

## Entradas del proyecto

| Si vas a trabajar en… | Abre | Guía |
| --- | --- | --- |
| Android | `apps/android` en Android Studio | [Android y Gradle](apps/android/README.md) |
| Web, API o ERP | `apps/web` en tu editor PHP | [CodeIgniter 4 y ERP](apps/web/README.md) |

## Arquitectura

```text
TicketX/
├── apps/
│   ├── android/                 App nativa Kotlin y Gradle Wrapper
│   │   └── app/src/             Pantalla principal y configuración por variante
│   └── web/                     Aplicación CodeIgniter 4
│       ├── app/Controllers/     Web, ERP y API v1
│       ├── app/Views/           Portada y vistas del ERP
│       ├── public/              Punto de entrada HTTP y archivos públicos
│       └── tests/               Pruebas PHP
└── README.md
```

CodeIgniter sirve la portada en `/`, el ERP en `/erp` y la API en `/api/v1`. Android se compila por separado y llama a la API. La pantalla inicial comprueba la conectividad mediante `GET /api/v1/health`.

## Alcance inicial

Esta base incluye navegación web, un panel ERP inicial y una app Android que comprueba el estado del servidor. Las tres rutas se pueden ejecutar sin base de datos. El endpoint de salud solo comprueba que responde el servidor.

El desarrollo funcional comenzará al definir el ciclo de vida de los tickets, los perfiles de acceso y el modelo de datos. Las reglas de negocio, las migraciones y la autorización se implementarán en CodeIgniter para que web, Android y ERP compartan el mismo comportamiento.
