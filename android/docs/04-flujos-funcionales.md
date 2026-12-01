# Flujos funcionales

## Inicio

La pantalla splash se muestra durante aproximadamente 1,2 segundos y después navega a bienvenida eliminándose del historial.

## Bienvenida y salud de API

La pantalla permite:

- Ir al acceso de empleados.
- Solicitar una comprobación de API.
- Mostrar estado disponible, error o configuración incompleta.

La respuesta válida debe ser HTTP exitosa y contener `service = "TicketX"` y `status = "ok"`.

## Acceso de empleados

En `debug`, se aceptan las credenciales locales configuradas en `BuildConfig`. Si son correctas, se navega a eventos. En `release`, el formulario no autentica contra backend: informa de que falta el endpoint real.

## Selección de eventos

En `debug` se muestran cuatro eventos de demostración con identificador, nombre, fecha, lugar y hora de entrada opcional. En `release`, la pantalla informa de que todavía no existe endpoint para consultar eventos.

## Lector

El lector acepta texto introducido manualmente o enviado por un lector HID como teclado. El comportamiento actual es:

- Código vacío: solicita introducir un código.
- `TICKET-VALIDO-001`: muestra entrada válida.
- Cualquier otro código: muestra entrada no válida.

Este resultado es local y no implica validación contra el backend. La interfaz también contempla el estado de validación pendiente de API.
