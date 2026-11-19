# Bitácora de desarrollo

Proyecto: Portal de Gestión de Voluntariado

## Control de versiones

| Versión | Hito | Fecha | Cambios principales |
| --- | --- | --- | --- |
| 1.0 | Hito 1 | 05/11/2026 | Proyecto base con Laravel, migraciones, login y registro, menú por rol y vistas con datos de ejemplo. |
| 2.0 | Hito 2 | 10/11/2026 | Modelos con relaciones, datos de prueba y módulo del voluntario conectado a la base de datos. |
| 2.1 | Hito 3 | 12/11/2026 | Perfil del voluntario, gestión de convocatorias y postulaciones del coordinador, asistencia y constancias. |
| 3.0 | Hito 3 | 17/11/2026 | Módulos de voluntario, coordinador y administrador completos. |

## Hito 1 - Estructura y vistas (versión 1.0)

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| --- | --- | --- | --- |
| 05/11/2026 | Creación del proyecto Laravel, conexión a MySQL, idioma y zona horaria | 1 h | - |
| 05/11/2026 | Migraciones de organizaciones, coordinadores, voluntarios, habilidades, intereses, convocatorias y postulaciones | 2 h | Las tablas pivote tenían un id que no se usaba. Se quitó y se dejó una clave primaria compuesta. |
| 05/11/2026 | Login y registro con el starter kit de Livewire y configuración con Docker | 2 h | - |
| 05/11/2026 | Seeder con un usuario por rol | 30 min | - |
| 05/11/2026 | Vistas de administrador, coordinador y voluntario con datos de ejemplo | 3 h | - |
| 05/11/2026 | Menú por rol, middleware de permisos y paleta de colores | 2 h | - |
| 05/11/2026 | Pruebas automáticas en GitHub | 1 h | En GitHub no hay Docker con MySQL. Para las pruebas se usó SQLite. |

## Hito 2 - Módulo del voluntario con base de datos (versión 2.0)

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| --- | --- | --- | --- |
| 10/11/2026 | Modelos con relaciones y seeders de organizaciones, convocatorias y catálogos | 2 h | Laravel buscaba la tabla `organizacions`. Se indicó el nombre de la tabla en cada modelo. |
| 10/11/2026 | Listado de convocatorias con filtros y registro de postulaciones | 3 h | El controlador se copió en la carpeta de Coordinador y daba error. Se restauró el archivo y se colocó en Voluntario. |
| 10/11/2026 | Mis postulaciones desde la base de datos | 1 h | Los voluntarios registrados desde el formulario no tenían fila en `voluntarios`. Se crea la fila cuando hace falta. |
| 12/11/2026 | Presentación del Hito 2 | - | - |

## Hito 3 - Coordinador, constancias y administrador (versiones 2.1 y 3.0)

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| --- | --- | --- | --- |
| 12/11/2026 | Perfil del voluntario guardado en la base de datos | 1 h | Los mensajes de validación salían en inglés. Se agregó el archivo de mensajes en español. |
| 12/11/2026 | Coordinador: crear, editar, publicar y cancelar convocatorias | 3 h | El campo de fecha y hora salía vacío al editar. Se dio el formato que pide el campo. |
| 12/11/2026 | Coordinador: aprobar y rechazar postulaciones con control de cupos | 2 h | Se podía aprobar a más voluntarios que cupos. Ahora se cuentan los aprobados antes de aprobar. |
| 12/11/2026 | Registro de asistencia y horas | 2 h | Al guardar dos veces se duplicaban los registros. Ahora se actualiza el registro que ya existe. |
| 12/11/2026 | Constancias con código y verificación pública | 2 h | Al agregar el enlace en la página de inicio se borró "Ir a mi panel". Se restauró y se agregó el enlace en otro lugar. |
| 17/11/2026 | Voluntario: detalle de convocatoria, cancelar postulación y control de cupos | 2 h | Se podía postular a una convocatoria de una organización desactivada. Se agregó esa validación. |
| 17/11/2026 | Coordinador: perfil del postulante | 2 h | Se podían aprobar postulaciones de convocatorias finalizadas. Ahora solo se evalúan las publicadas. |
| 17/11/2026 | Administrador: organizaciones, coordinadores, habilidades, intereses y voluntarios | 4 h | La migración de coordinadores fallaba. La columna nueva se agregó en una migración aparte. |
| 17/11/2026 | Se quitó la verificación de correo al registrarse | 15 min | No se cuenta con un correo real para las pruebas. |
| 17/11/2026 | Error de caché de vistas | 30 min | Se mezclaron comandos del equipo y de Docker. Se borró la caché y los comandos se ejecutan dentro de Docker. |
| 18/11/2026 | Documentación del Hito 2 y del Hito 3 | 2 h | - |
