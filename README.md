# Portal de Gestión de Voluntariado

Sistema web donde las organizaciones publican convocatorias de voluntariado y gestionan las postulaciones, la asistencia y las constancias de participación.

## Tecnologías

- Laravel 13 (PHP 8.4)
- Livewire, Flux y Fortify para el inicio de sesión
- MySQL 8
- Tailwind CSS y Vite

## Tipos de usuario

| Rol | Qué puede hacer |
| --- | --- |
| Administrador | Registra organizaciones y coordinadores, y administra las habilidades e intereses. |
| Coordinador | Publica convocatorias, evalúa postulaciones y registra la asistencia. |
| Voluntario | Completa su perfil, postula a convocatorias y genera sus constancias. |
| Invitado | Ve la página de inicio y puede verificar una constancia con su código. |

## Instalación con Docker

1. Copiar el archivo de entorno:

   ```bash
   cp .env.example .env
   ```

2. Levantar los contenedores:

   ```bash
   docker compose up -d --build
   ```

3. Instalar las dependencias y generar la clave:

   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   ```

4. Crear las tablas con los datos de prueba:

   ```bash
   docker compose exec app php artisan migrate --seed
   ```

5. Compilar los estilos:

   ```bash
   docker compose run --rm node sh -c "npm install && npm run build"
   ```

6. Abrir <http://localhost:8080>

## Instalación con Laragon

1. Clonar el proyecto dentro de `C:\laragon\www`.
2. Copiar `.env.example` a `.env` y cambiar `DB_HOST=127.0.0.1`, `DB_USERNAME=root` y `DB_PASSWORD=` (vacío).
3. Crear la base de datos `portal_voluntariado`.
4. Ejecutar `composer install`, `php artisan key:generate` y `php artisan migrate --seed`.
5. Ejecutar `npm install` y `npm run build`.
6. Ejecutar `php artisan serve` y abrir <http://127.0.0.1:8000>

## Usuarios de prueba

Todos tienen la contraseña `password`.

| Rol | Correo |
| --- | --- |
| Administrador | admin@voluntariado.test |
| Coordinador de Cruz Roja Huanuco | coordinador@voluntariado.test |
| Coordinador de ONG Manos Unidas | coordinador2@voluntariado.test |
| Voluntario | voluntario@voluntariado.test |
| Otros voluntarios | ana@voluntariado.test, luis@voluntariado.test, rosa@voluntariado.test |

Los usuarios que se registran desde el formulario quedan con el rol de voluntario.

## Comandos útiles

| Acción | Comando |
| --- | --- |
| Reiniciar la base de datos | `docker compose exec app php artisan migrate:fresh --seed` |
| Ejecutar las pruebas | `docker compose exec app php artisan test` |
| Limpiar la caché | `docker compose exec app php artisan optimize:clear` |
| Detener los contenedores | `docker compose down` |

## Documentación

- `docs/bitacora/bitacora.md`: bitácora y control de versiones por hito.
- `docs/hito2/` y `docs/hito3/`: avance, casos de prueba, errores corregidos, plan y capturas de cada hito.
