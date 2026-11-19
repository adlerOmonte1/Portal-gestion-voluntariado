# Hito 3 - Casos de prueba

Pruebas manuales hechas después de ejecutar `migrate:fresh --seed`. Las capturas están en `docs/hito3/capturas/`.

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
| --- | --- | --- | --- | --- |
| 1 | Crear convocatoria con campos vacíos | Como coordinador abrir Nueva convocatoria y guardar sin llenar nada | Muestra un error en cada campo obligatorio / Se mostraron los errores (23-crear-convocatoria-fallido.png) | Aprobado |
| 2 | Crear convocatoria | Llenar el formulario y guardar como publicada | Mensaje de éxito y la convocatoria aparece en la tabla / Correcto (24-convocatoria-creado.png) | Aprobado |
| 3 | Aprobar postulación | En Postulaciones pulsar Aprobar en un voluntario | El estado cambia a Aprobada / Correcto (27-aprobar-postulacion.png) | Aprobado |
| 4 | Filtrar postulaciones pendientes | Elegir el estado Pendiente y pulsar Filtrar | Solo se ven las pendientes / Correcto (28-filtro-postulacion.png) | Aprobado |
| 5 | Registrar asistencia | Elegir la actividad realizada, escribir las horas, marcar a los asistentes y guardar | Mensaje con el total de asistentes y la convocatoria pasa a Finalizada / Correcto (30-dar-asistencia-voluntario.png) | Aprobado |
| 6 | Ver perfil del postulante | Pulsar el nombre de un postulante | Muestra sus datos, habilidades y cupos disponibles / Correcto (35-coordinador-ver-postulante.png) | Aprobado |
| 7 | Aprobar desde el perfil | Pulsar Aprobar dentro del perfil | Los cupos disponibles bajan de 20 a 19 / Correcto (36-aceptar-postulante.png) | Aprobado |
| 8 | Ver detalle de convocatoria | Como voluntario pulsar el nombre de una actividad | Muestra descripción, perfil requerido y cupos / Correcto (32-convocatoria-detalle.png) | Aprobado |
| 9 | Cancelar postulación pendiente | En Mis postulaciones pulsar Cancelar y confirmar | La postulación se elimina y las aprobadas no tienen el botón / Correcto (33-cancelar-convocatoria.png) | Aprobado |
| 10 | Registrar coordinador | Como administrador llenar Nuevo coordinador y guardar | El coordinador aparece en la lista y puede iniciar sesión / Correcto (42-vista-coordinadores.png) | Aprobado |
| 11 | Habilidad en uso | Revisar el catálogo de habilidades | Solo la habilidad que nadie usa tiene el botón Eliminar / Correcto (44-vista-habilidades.png) | Aprobado |
| 12 | Acceso por rol | Como coordinador escribir en la barra una dirección del administrador | Muestra el error 403 / Correcto | Aprobado |
