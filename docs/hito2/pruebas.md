# Hito 2 - Casos de prueba

Pruebas hechas con el usuario `voluntario@voluntariado.test` después de ejecutar `migrate:fresh --seed`.

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
| --- | --- | --- | --- | --- |
| 1 | Listar convocatorias publicadas | Entrar a Convocatorias | Se ven las 4 convocatorias publicadas y no aparece la que está en borrador / Se vieron las 4 (13-voluntario-convocatoria-listado.png) | Aprobado |
| 2 | Filtrar por organización | Elegir ONG Manos Unidas y pulsar Filtrar | Solo aparecen las convocatorias de esa organización / Aparecieron 2 (14-convocatoria-filtro.png) | Aprobado |
| 3 | Filtrar sin resultados | Escribir una ubicación que no existe y pulsar Filtrar | Muestra "No se encontraron convocatorias." / Se mostró el mensaje (15-convocatoria-sin-resultados.png) | Aprobado |
| 4 | Registrar una postulación | Pulsar Postular en la Colecta de sangre | Mensaje de éxito y el botón cambia a "Ya postulaste" / Correcto (18-postulacion-correcta.png) | Aprobado |
| 5 | Evitar postulación duplicada | Volver a Convocatorias después de postular | La convocatoria ya no tiene botón Postular / Correcto (18-postulacion-correcta.png) | Aprobado |
| 6 | Mis postulaciones desde la base de datos | Postular a dos convocatorias y entrar a Mis postulaciones | Se ven las dos con estado Pendiente / Correcto (20-postulacion-pendiente.png) | Aprobado |
| 7 | Cambio de estado | Cambiar en la base de datos el estado de una postulación a aprobada y recargar | La postulación aparece como Aprobada / Correcto (21-postulacion-aprobado.png) | Aprobado |
