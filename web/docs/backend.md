# Backend

## Tecnología

- PHP `8.2` o superior.
- CodeIgniter `4.7`.
- Composer `2`.
- MySQL/MariaDB mediante `MySQLi`.
- PHPUnit para pruebas.
- `chillerlan/php-qrcode` para códigos QR.

## Arranque local

Desde `web`:

```bash
composer install
php spark serve --host 127.0.0.1 --port 8080
```

Para probar desde un móvil en la misma red, el backend debe escuchar en una interfaz accesible y Android debe usar la IP local del ordenador, por ejemplo `http://192.168.1.50:8080`. En producción debe usarse HTTPS.

## Configuración

1. Copiar `env` a `.env`.
2. Configurar `app.baseURL`.
3. Configurar credenciales de la base de datos.
4. Configurar correo, PayPal, Redsys y otros secretos según el entorno.
5. No subir `.env` ni secretos al repositorio.

## Base de datos

Las migraciones se encuentran en `app/Database/Migrations`. Las entidades principales son:

- `usuarios`: identidad, credenciales, contacto y rol.
- `eventos`: información, fechas, lugar y estado.
- `tipos_entrada`: precio y aforo por evento.
- `entradas`: comprador, tipo, código QR y utilización.
- `tokens_acceso`: sesiones API con hash, expiración y revocación.
- `evento_imagenes`: imágenes ordenadas por evento.

Ejecutar migraciones con:

```bash
php spark migrate
```

## Pruebas

```bash
composer test -- --no-coverage
```

Las pruebas utilizan la configuración `tests` y SQLite en memoria cuando el entorno está preparado para ello.

## Despliegue

El document root del servidor web debe apuntar a `public/`. Las peticiones que no correspondan a archivos estáticos deben llegar a `public/index.php`. `writable/` debe tener permisos de escritura para el usuario del servidor.

