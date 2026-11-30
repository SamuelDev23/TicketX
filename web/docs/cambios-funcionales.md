# Cambios funcionales implementados

## Eventos

La creación y edición de eventos permite seleccionar hasta cinco imágenes JPG, PNG o WebP, con un máximo de 5 MB por imagen. Se pueden añadir mediante selección o arrastre y eliminar individualmente antes de guardar.

La ficha pública incluye una galería de imágenes, preguntas frecuentes en acordeón con animaciones suaves y un botón para compartir la URL pública del evento. El botón de favoritos fue eliminado.

El ERP permite gestionar las preguntas frecuentes mediante filas repetibles de pregunta y respuesta. Al guardar, se mantienen en el formato compatible con el acordeón público y se pueden editar junto con el resto del evento.

## Aforo

El aforo pertenece al evento y se almacena en `eventos.aforo`. Los tipos de entrada mantienen el nombre y el precio, pero no gestionan el aforo. Cuando las entradas vendidas alcanzan el aforo, el evento deja de mostrarse públicamente y no permite nuevas compras. El ERP conserva el evento visible para la administración.

## Checkout y pagos

La compra requiere que el usuario esté registrado. El checkout permite utilizar Redsys o PayPal y muestra el panel de PayPal dentro del resumen del pedido con una transición suave.

PayPal registra la compra una sola vez después de una captura `COMPLETED`. La confirmación utiliza un token firmado y la sesión para evitar duplicados o mostrar un error después de un pago correcto. Redsys mantiene su flujo de retorno y notificación validada.

El checkout crea una reserva temporal de 15 minutos antes de enviar al usuario a la pasarela. La disponibilidad suma las entradas confirmadas y las reservas pendientes no caducadas.

La cancelación del pago elimina la reserva y libera las plazas. Si el usuario abandona la pasarela, la reserva pasa a caducada cuando supera su fecha límite. El pago confirmado convierte la reserva en entradas persistidas en `entradas` y elimina `reservas` y `reservas_detalle`. Tampoco está implementada la cancelación posterior de una compra confirmada ni la liberación manual de sus entradas.

## Mis entradas

Las entradas del mismo evento aparecen agrupadas en una sola tarjeta. El usuario puede seleccionar cada entrada y consultar su tipo, fecha, ciudad y código QR. El QR se genera mediante `chillerlan/php-qrcode`.

La descarga prepara una versión imprimible que puede guardarse como PDF. El botón de compartir copia únicamente una URL firmada de la entrada seleccionada. Esa URL abre la entrada concreta con su código QR, sin exponer un identificador utilizable sin firma.

## Correo de compra

El correo de confirmación incluye el resumen del pedido, la imagen del evento y el código QR debajo del contenedor del evento. La imagen y el QR se envían como recursos inline mediante `Content-ID` para que puedan mostrarse dentro del correo.

## Perfil y experiencia de usuario

El perfil permite consultar entradas, cambiar la contraseña y eliminar la cuenta mediante una modal de confirmación. Los banners de registro desaparecen para usuarios autenticados. Las transiciones y los estados hover se aplican en las vistas principales para suavizar la navegación.

## empleado que valida una entrada

El endpoint de validación exige un Bearer Token válido. El sistema comprueba que el token exista, no esté caducado ni revocado y que el usuario tenga el rol `empleado` o `administrador`.

Cuando una entrada se valida correctamente, se guarda el identificador del empleado en `entradas.validada_por`. La respuesta también informa del empleado que realizó la validación. Actualmente la autorización se basa en el rol y el token; todavía no se limita la validación a empleados asignados específicamente a un evento.

## librería común de pagos

La lógica de Redsys y PayPal se ha centralizado en `app/Libraries/PaymentService.php`. Esta librería permite comprobar la configuración de cada pasarela, crear y capturar órdenes PayPal, crear redirecciones Redsys, verificar firmas y determinar si un pago fue aprobado.

Los controladores web mantienen sus rutas y respuestas actuales, pero delegan el procesamiento de pagos en `PaymentService`. No se han creado endpoints nuevos para Android. Los controladores API que desarrolle el equipo Android podrán utilizar esta misma librería y compartir la lógica de validación, captura y estados de pago con la web.

La persistencia de las entradas y la protección contra compras duplicadas se mantienen en el flujo existente. La separación permite que la web y Android utilicen el mismo comportamiento sin duplicar la integración con Redsys o PayPal.
