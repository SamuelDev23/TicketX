# TicketX Web, API y ERP

Abre esta carpeta (`web`) para trabajar en CodeIgniter 4. Sirve tanto la web como el panel ERP y la API que consume la app Android.

## Arranque local

Se requiere PHP 8.2 o posterior, Composer 2 y las extensiones PHP `intl` y `mbstring`. Desde `web`, ejecuta:

```sh
composer install
php spark serve --host 127.0.0.1 --port 8080
```

| Método y ruta | Resultado |
| --- | --- |
| `GET /` | Portada [TicketX](http://127.0.0.1:8080/). |
| `GET /erp` | Panel inicial del [ERP](http://127.0.0.1:8080/erp). |
| `GET /api/v1/health` | HTTP 200 con `{"service":"TicketX","status":"ok"}`. |

Comprueba la API con `curl http://127.0.0.1:8080/api/v1/health`. Para ejecutar las pruebas del proyecto, habilita también la extensión PHP `sqlite3` y usa `composer test -- --no-coverage` desde esta carpeta.

Si necesitas cambiar la configuración local, copia `env` a `.env`. Configura `app.baseURL` para tu entorno. En un despliegue, apunta el servidor a `public/` y envía las rutas de la aplicación a `public/index.php`.

## Organización

- [`app/Config/Routes.php`](app/Config/Routes.php) registra las rutas HTTP.
- [`app/Controllers/Erp`](app/Controllers/Erp) y [`app/Views/erp`](app/Views/erp) contienen el panel ERP.
- [`app/Controllers/Api/V1`](app/Controllers/Api/V1) contiene la API versionada.
- `app/Database` es el espacio de CodeIgniter para futuras migraciones y datos de prueba.

El panel ERP inicial solo muestra información estática. Cuando se añadan operaciones o datos internos, sus rutas deberán usar autenticación y permisos.

## Documentación del proyecto

La documentación técnica y funcional está organizada en la carpeta [`docs`](docs/):

- [Índice de documentación](docs/README.md)
- [Estructura del proyecto](docs/estructura.md)
- [Diseño y arquitectura](docs/diseno.md)
- [API y endpoints](docs/api.md)
- [Backend y base de datos](docs/backend.md)
- [ERP](docs/erp.md)
- [Web pública](docs/web.md)

La API es el punto de comunicación entre el backend TicketX, la aplicación Android y otros programas externos. Estos clientes no deben conectarse directamente a la base de datos; deben utilizar los endpoints documentados bajo `/api/v1`.

[Vuelve a la arquitectura de TicketX](../README.md).
