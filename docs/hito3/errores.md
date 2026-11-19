# Hito 3 - Registro de errores corregidos

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Pull request |
| --- | --- | --- | --- | --- |
| 1 | Los mensajes de validación salían en inglés | Al guardar el perfil con un teléfono inválido | No existía el archivo de mensajes en español. Se agregó `lang/es/validation.php`. | PR #8 |
| 2 | El usuario con sesión perdió el enlace "Ir a mi panel" en la página de inicio | Al revisar la página de inicio con la sesión iniciada | Se reemplazó ese enlace en lugar de agregar el de "Verificar constancia". Se restauró el archivo y se agregó el enlace nuevo aparte. | PR #8 |
| 3 | Se podía postular a una convocatoria de una organización desactivada | Con la página de convocatorias abierta se postuló después de desactivar la organización | Al postular no se revisaba si la organización estaba activa. Se agregó esa validación. | PR #10 |
| 4 | Se podían aprobar postulaciones de una convocatoria finalizada | Después de registrar la asistencia seguía apareciendo el botón Aprobar | Solo se bloqueaban las convocatorias canceladas. Ahora solo se evalúan postulaciones de convocatorias publicadas. | PR #10 |
| 5 | La migración de coordinadores fallaba | Al ejecutar `migrate:fresh --seed` salió FAIL | Se agregó la columna `activo` dentro de la migración que crea la tabla, con una opción que solo sirve para modificar tablas. La columna se agregó en una migración nueva. | PR #10 |
