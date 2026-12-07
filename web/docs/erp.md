# ERP

## Propósito

El ERP es el panel interno de TicketX. Se utiliza para gestionar operaciones que no deben estar expuestas a la web pública ni a usuarios finales.

## Rutas actuales

| Método | Ruta | Función |
| --- | --- | --- |
| `GET` | `/erp` | Entrada al inicio de sesión del ERP. |
| `GET` | `/erp/login` | Formulario de acceso. |
| `POST` | `/erp/logout` | Cierre de sesión. |
| `GET` | `/erp/dashboard` | Panel principal. |
| `GET` | `/erp/eventos` | Listado y gestión de eventos. |
| `POST` | `/erp/eventos` | Crear evento. |
| `POST` | `/erp/eventos/{id}` | Actualizar evento. |
| `POST` | `/erp/eventos/{id}/eliminar` | Eliminar evento. |
| `GET` | `/erp/tickets` | Gestión o consulta de tickets. |
| `GET` | `/erp/empleados` | Listado de empleados. |
| `POST` | `/erp/empleados` | Crear empleado. |
| `POST` | `/erp/empleados/{id}` | Actualizar empleado. |
| `POST` | `/erp/empleados/{id}/eliminar` | Eliminar empleado. |

## Seguridad

Las rutas de operación están protegidas por el filtro `erpAdmin` y las operaciones POST usan CSRF. El servidor debe verificar siempre el rol y no confiar únicamente en que una opción no aparezca en la interfaz.

## Relación con la API

El ERP y la API comparten la base de datos. Por ejemplo, un evento creado desde `/erp/eventos` puede ser consultado por `/api/v1/eventos`. Esta relación exige validaciones consistentes y transacciones cuando una operación modifica varias tablas.

## Estado actual

El ERP contiene el panel inicial y operaciones de eventos y empleados. Las funciones de tickets, estadísticas avanzadas, auditoría y permisos granulares deben considerarse ampliaciones si todavía no tienen una implementación completa.

