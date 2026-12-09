# Guía de uso de TicketX para Android

**Manual para personal de acceso**  
**Revisión:** 9 de diciembre de 2026

## 1. Para qué sirve

TicketX para Android ayuda al personal autorizado a elegir un evento y comprobar sus entradas. La aplicación consulta el backend de TicketX: necesita conexión a Internet y una cuenta de empleado o administrador activa.

Esta guía describe la versión actual. El lector integrado recibe el código escrito o enviado por un lector QR externo que funcione como teclado; la aplicación no activa la cámara del teléfono para leer códigos.

## 2. Antes de empezar

- Instala la versión de la aplicación que te haya facilitado la organización.
- Comprueba que el teléfono tiene conexión a Internet.
- Solicita al responsable unas credenciales de empleado o administrador. Las cuentas de usuario comprador no tienen permisos de acceso.
- Si estás en una instalación de pruebas, confirma que la aplicación apunta al servidor de pruebas correcto.

La opción **Comprobar conexión** verifica que responde el servicio de salud de la API. Una respuesta correcta confirma que el servicio está accesible, pero no comprueba tus permisos, la carga de eventos ni la lectura de entradas.

> **Importante:** la compilación `debug` incluye un acceso local de demostración para recorrer la interfaz. Ese acceso no crea una sesión válida en el servidor. Para cargar eventos y validar entradas se necesita iniciar sesión con una cuenta autorizada por la API.

## 3. Abrir la aplicación

1. Inicia TicketX. Tras la pantalla inicial aparecerá la pantalla de bienvenida.
2. Si quieres comprobar el servidor, pulsa **Comprobar conexión** y espera el resultado.
3. Pulsa **Acceso de empleados** para abrir el formulario de inicio de sesión.

Si el estado indica que no hay conexión, comprueba la red del dispositivo y vuelve a intentarlo. Si continúa el problema, avisa al responsable del sistema.

## 4. Iniciar sesión

1. Escribe el correo electrónico y la contraseña de tu cuenta de empleado o administrador.
2. Pulsa **Iniciar sesión** y espera a que termine la solicitud.
3. Si aparece un error, revisa que no haya espacios adicionales y vuelve a introducir las credenciales.

La aplicación envía las credenciales al backend. No compartas tu contraseña ni dejes el teléfono desbloqueado en un puesto de acceso. La sesión de API tiene una caducidad configurada por el servidor; si deja de funcionar, solicita al responsable que compruebe la cuenta o vuelve a iniciar sesión cuando la aplicación lo permita.

## 5. Elegir el evento

Después de un acceso correcto, se muestra la lista de eventos disponibles para la cuenta.

1. Localiza el evento comprobando su nombre, fecha y lugar.
2. Pulsa la tarjeta del evento al que vas a dar acceso.
3. En la pantalla del lector, confirma que el identificador de evento mostrado corresponde al evento correcto.

Si la lista no aparece, pulsa **Actualizar**. Si sigue vacía o aparece un error, no valides entradas usando otro evento: comprueba la conexión o pide ayuda al responsable.

## 6. Validar una entrada

La pantalla **Lector de QR** dispone de un campo para introducir el código y un botón para validar.

### Con un lector externo

1. Conecta o empareja el lector según las instrucciones de su fabricante.
2. Asegúrate de que el campo del código está activo.
3. Lee el QR de la entrada. Si el lector funciona como teclado, escribirá el código en el campo y normalmente enviará el carácter de confirmación final.
4. Espera el resultado antes de escanear otra entrada.

### Introducción manual

1. Pulsa el campo de texto e introduce el código completo de la entrada.
2. Pulsa **Validar entrada**.
3. Espera el resultado que devuelve el servidor.

Una validación correcta registra el uso de la entrada en el backend. No aceptes una captura antigua de la pantalla como prueba de una nueva lectura. Una entrada ya utilizada, inexistente o perteneciente a otro evento se rechazará.

## 7. Interpretar el resultado

- **Entrada válida:** el servidor ha aceptado el código para el evento seleccionado. Permite el acceso conforme al procedimiento del recinto.
- **Entrada no válida:** el código no se ha aceptado. Puede no existir, corresponder a otro evento o haber sido utilizado anteriormente. Comprueba el evento y vuelve a leer el QR una sola vez si sospechas un error de lectura.
- **Falta el código:** introduce o lee un código antes de validar.
- **Error de conexión o respuesta:** no queda confirmado en la pantalla si el servidor procesó la solicitud. Comprueba la red y consulta al responsable antes de permitir el acceso o repetir la operación.

Después de revisar un resultado, pulsa **Siguiente lectura** para limpiar el campo y preparar la siguiente entrada.

## 8. Problemas frecuentes

| Situación | Qué hacer |
| --- | --- |
| La API no responde | Comprueba Wi-Fi o datos móviles y vuelve a pulsar **Comprobar conexión**. |
| El acceso falla | Confirma correo, contraseña y que la cuenta tenga rol de empleado o administrador. |
| No aparecen eventos | Actualiza la lista; si persiste, informa al responsable y confirma que la cuenta tiene acceso al servidor correcto. |
| El lector escribe en otro campo | Toca el campo del QR y realiza una nueva lectura. |
| Un código válido parece rechazado | Comprueba que has seleccionado el evento correcto y vuelve a leer el QR. Si el servidor dice que ya se utilizó, deriva el caso al responsable. |
| Se pierde la conexión al validar | No des por válida la entrada. Verifica el resultado con el responsable antes de continuar. |

## 9. Límites y buenas prácticas

- La validación necesita comunicación con el backend; no se ofrece validación sin conexión.
- La aplicación no usa actualmente la cámara del teléfono para leer QR.
- La aceptación definitiva depende de la respuesta del servidor, no de la apariencia del QR.
- Mantén privados los códigos QR, las credenciales y los datos de las personas asistentes.
- La cuenta de demostración de `debug` sirve solo para pruebas y no debe usarse para gestionar accesos reales.
