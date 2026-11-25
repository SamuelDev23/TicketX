# Cambios funcionales implementados

## Eventos

La creación y edición de eventos permite seleccionar hasta cinco imágenes JPG, PNG o WebP, con un máximo de 5 MB por imagen. Se pueden añadir mediante selección o arrastre y eliminar individualmente antes de guardar.

La ficha pública incluye una galería de imágenes, preguntas frecuentes en acordeón con animaciones suaves y un botón para compartir la URL pública del evento. El botón de favoritos fue eliminado.

## Aforo

El aforo pertenece al evento y se almacena en `eventos.aforo`. Los tipos de entrada mantienen el nombre y el precio, pero no gestionan el aforo. Cuando las entradas vendidas alcanzan el aforo, el evento deja de mostrarse públicamente y no permite nuevas compras. El ERP conserva el evento visible para la administración.

## Checkout y pagos

La compra requiere que el usuario esté registrado. El checkout permite utilizar Redsys o PayPal y muestra el panel de PayPal dentro del resumen del pedido con una transición suave.

PayPal registra la compra una sola vez después de una captura `COMPLETED`. La confirmación utiliza un token firmado y la sesión para evitar duplicados o mostrar un error después de un pago correcto. Redsys mantiene su flujo de retorno y notificación validada.

## Mis entradas

Las entradas del mismo evento aparecen agrupadas en una sola tarjeta. El usuario puede seleccionar cada entrada y consultar su tipo, fecha, ciudad y código QR. El QR se genera mediante `chillerlan/php-qrcode`.

La descarga prepara una versión imprimible que puede guardarse como PDF. El botón de compartir copia únicamente una URL firmada de la entrada seleccionada. Esa URL abre la entrada concreta con su código QR, sin exponer un identificador utilizable sin firma.

## Correo de compra

El correo de confirmación incluye el resumen del pedido, la imagen del evento y el código QR debajo del contenedor del evento. La imagen y el QR se envían como recursos inline mediante `Content-ID` para que puedan mostrarse dentro del correo.

## Perfil y experiencia de usuario

El perfil permite consultar entradas, cambiar la contraseña y eliminar la cuenta mediante una modal de confirmación. Los banners de registro desaparecen para usuarios autenticados. Las transiciones y los estados hover se aplican en las vistas principales para suavizar la navegación.
