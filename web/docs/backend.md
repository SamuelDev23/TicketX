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
- `reservas`: bloqueos temporales por usuario, evento y proveedor de pago.
- `reservas_detalle`: cantidades reservadas por tipo de entrada.
- `tokens_acceso`: sesiones API con hash, expiración y revocación.
- `evento_imagenes`: imágenes ordenadas por evento.

En el modelo actual, el aforo global se lee de `eventos.aforo`; `tipos_entrada` contiene los tipos y sus precios. Las filas de `entradas` representan entradas ya confirmadas, no reservas temporales.

Ejecutar migraciones con:

```bash
php spark migrate
```

## Flujo backend de compra

1. `Checkout::start()` y `Checkout::paypalCreateOrder()` comprueban que el evento tenga capacidad suficiente y crean una reserva temporal.
2. La reserva se almacena en `reservas` y sus cantidades en `reservas_detalle`; no se inserta todavía ninguna fila en `entradas`.
3. Redsys confirma el pago mediante su respuesta validada y su notificación. PayPal confirma el pago tras una captura `COMPLETED`.
4. `Checkout::recordPurchase()` inserta las entradas confirmadas en `entradas`. El código QR se genera de forma determinista usando la referencia del pago, el usuario, el evento, el tipo y la posición de la entrada, lo que evita duplicar una compra procesada dos veces.
5. La disponibilidad se calcula contando las filas de `entradas` y las cantidades de `reservas_detalle` pendientes y no caducadas, comparándolas con `eventos.aforo`.

### Cancelación y liberación de aforo

El endpoint `Checkout::failure()` elimina la reserva asociada y devuelve la vista de pago no completado. En PayPal, el callback de cancelación también elimina la reserva; si el usuario cierra la ventana sin cancelar, la reserva se marca como caducada al superar `expires_at`.

Actualmente no existe un endpoint de cancelación de una compra confirmada ni una devolución automática del aforo. El borrado de las entradas al eliminar una cuenta pertenece al flujo de eliminación de cuenta y no equivale a una cancelación de compra.

Las reservas caducadas se liberan antes de calcular la disponibilidad. La limpieza se ejecuta durante las operaciones de checkout; no depende de un proceso cron.

## Reservas temporales

La migración `2026-11-30-120000_ReservasTemporales` crea `reservas` y `reservas_detalle`. Una reserva pendiente bloquea capacidad durante 15 minutos, mientras que `entradas` sigue representando únicamente compras confirmadas.

La reserva se crea antes de iniciar Redsys o de continuar con PayPal. La capacidad disponible suma las entradas vendidas y las cantidades de reservas pendientes no caducadas. Al confirmar el pago, el backend inserta las entradas y elimina la reserva y sus detalles dentro de una transacción. Si el usuario cancela, la reserva se elimina; si abandona el pago, pasa a `caducada` cuando se supera `expires_at`.

## Pruebas

```bash
composer test -- --no-coverage
```

Las pruebas utilizan la configuración `tests` y SQLite en memoria cuando el entorno está preparado para ello.

## Despliegue

El document root del servidor web debe apuntar a `public/`. Las peticiones que no correspondan a archivos estáticos deben llegar a `public/index.php`. `writable/` debe tener permisos de escritura para el usuario del servidor.

