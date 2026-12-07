# Estructura del proyecto

TicketX está organizado como una aplicación CodeIgniter 4 con una única aplicación backend que expone tres áreas: web pública, ERP y API.

```text
web/
├── app/
│   ├── Config/                 Configuración y rutas
│   ├── Controllers/            Controladores web
│   │   ├── Api/V1/             API versionada
│   │   └── Erp/                Controladores del ERP
│   ├── Database/
│   │   ├── Migrations/         Evolución del esquema de base de datos
│   │   └── Seeds/              Datos iniciales o de prueba
│   ├── Filters/                Filtros de seguridad y permisos
│   ├── Libraries/              Integraciones y librerías propias
│   ├── Models/                 Acceso reutilizable a entidades
│   └── Views/                  Plantillas HTML
├── public/                     Punto público del servidor y recursos estáticos
│   └── assets/                 CSS, JavaScript, imágenes y fuentes
├── tests/                      Pruebas PHPUnit
├── writable/                   Logs, caché, sesiones y subidas
├── composer.json               Dependencias y scripts PHP
├── env                         Plantilla de configuración de entorno
└── spark                       CLI de CodeIgniter
```

## Responsabilidades

| Área | Ubicación principal | Responsabilidad |
| --- | --- | --- |
| Web pública | `app/Controllers`, `app/Views`, `public/assets` | Eventos, usuarios, perfil y compra de entradas. |
| ERP | `app/Controllers/Erp`, `app/Views/erp` | Operaciones internas y administración. |
| API | `app/Controllers/Api/V1` | Comunicación con Android y otros clientes. |
| Persistencia | `app/Models`, `app/Database/Migrations` | Modelos y esquema de base de datos. |
| Seguridad | `app/Filters`, `app/Config/Security.php` | CSRF, sesiones, permisos y configuración de seguridad. |

## Regla de separación

Android y el programa externo deben consumir la API. No deben conectarse directamente a MySQL ni depender de las vistas PHP. La web y el ERP pueden usar controladores y sesiones propias, mientras que los clientes externos deben usar los endpoints documentados en `api.md`.

