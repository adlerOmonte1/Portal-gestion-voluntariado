# Bitácora de desarrollo

Proyecto: Portal de Gestión de Voluntariado

## Hito 1 - Estructura y vistas

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| --- | --- | --- | --- |
| 05/11/2026 | Creación del proyecto Laravel, conexión a MySQL, idioma y zona horaria | 1 h | - |
| 05/11/2026 | Migraciones de organizaciones, coordinadores, voluntarios, habilidades, intereses, convocatorias y postulaciones | 2 h | Las tablas pivote tenían un id que no se usaba. Se quitó y se dejó una clave primaria compuesta. |
| 05/11/2026 | Starter kit de Livewire con Fortify y configuración con Docker | 2 h | - |
| 05/11/2026 | Seeder con un usuario por rol | 30 min | - |
| 05/11/2026 | Vistas de administrador, coordinador y voluntario con datos de ejemplo | 3 h | - |
| 05/11/2026 | Menú por rol, middleware de permisos y paleta de colores | 2 h | - |
| 05/11/2026 | GitHub Actions para las pruebas | 1 h | En GitHub no hay Docker con MySQL. Se usó SQLite solo para las pruebas. |

## Hito 2 - Módulo del voluntario con base de datos

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| --- | --- | --- | --- |
| 10/11/2026 | Modelos con relaciones y seeders de organizaciones, convocatorias y catálogos | 2 h | Laravel buscaba la tabla `organizacions`. Se indicó `protected $table` en cada modelo. |
| 10/11/2026 | Listado de convocatorias con filtros y registro de postulaciones | 3 h | Al principio el controlador se pegó en la carpeta de Coordinador y daba error. Se restauró el archivo y se colocó en Voluntario. |
| 10/11/2026 | Mis postulaciones desde la base de datos | 1 h | Los voluntarios registrados desde el formulario no tenían fila en `voluntarios`. Se usó `firstOrCreate`. |
| 12/11/2026 | Presentación del Hito 2 | - | - |

## Hito 3 - Coordinador, constancias y administrador

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| --- | --- | --- | --- |
| 12/11/2026 | Perfil del voluntario guardado en la base de datos | 1 h | Los mensajes de validación salían en inglés. Se creó `lang/es/validation.php`. |
| 12/11/2026 | Coordinador: crear, editar, publicar y cancelar convocatorias | 3 h | El campo fecha y hora salía vacío al editar. Se dio formato a la fecha para `datetime-local`. |
| 12/11/2026 | Coordinador: aprobar y rechazar postulaciones con control de cupos | 2 h | Se podía aprobar a más voluntarios que cupos. Se cuentan las aprobadas antes de aprobar. |
| 12/11/2026 | Registro de asistencia y horas | 2 h | Al guardar dos veces se duplicaban registros. Se usó `updateOrCreate`. |
| 12/11/2026 | Constancias con código único y verificación pública | 2 h | Al agregar el enlace en la bienvenida se borró "Ir a mi panel". Se restauró el archivo y se agregó el enlace antes de `@auth`. |
| 17/11/2026 | Revisión de los módulos pendientes para el Hito 3 | 1 h | Error de caché de vistas de Livewire al mezclar comandos del Mac y de Docker. Se borró la caché y los comandos se ejecutan solo dentro de Docker. |
| 17/11/2026 | Bitácora y README | 1 h | - |