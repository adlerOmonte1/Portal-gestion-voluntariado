# Portal de Gestión de Voluntariado

Sistema web donde las organizaciones publican convocatorias de voluntariado y gestionan las postulaciones, la asistencia y las constancias de participación.

Curso: Lenguaje de Programación III — Universidad de Huánuco.

## Tecnologías

- Laravel 13 (PHP 8.3 o superior)
- Starter Kit de Livewire (Livewire 4, Flux y Fortify) para la autenticación
- MySQL 8
- Tailwind CSS y Vite

## Tipos de usuario

| Rol | Descripción |
| --- | --- |
| Administrador | Registra organizaciones y coordinadores. |
| Coordinador | Publica convocatorias, aprueba postulaciones y registra la asistencia. |
| Voluntario | Se registra, completa su perfil y postula a convocatorias. |
| Invitado | Solo ve la página de bienvenida, el login y el registro. |

## Instalación con Docker

El proyecto usa tres contenedores: `app` (PHP 8.4), `nginx` y `mysql` (MySQL 8). Además tiene un contenedor `node` para compilar los estilos.

1. Copiar el archivo de entorno:

   ```bash
   cp .env.example .env
   ```

2. Levantar los contenedores:

   ```bash
   docker compose up -d --build
   ```

3. Instalar las dependencias de PHP y generar la clave:

   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   ```

4. Ejecutar las migraciones con los usuarios de prueba:

   ```bash
   docker compose exec app php artisan migrate --seed
   ```

5. Instalar las dependencias de Node y compilar los estilos:

   ```bash
   docker compose run --rm node sh -c "npm install && npm run build"
   ```

6. Abrir el sistema en <http://localhost:8080>.

### Comandos útiles

| Acción | Comando |
| --- | --- |
| Reiniciar la base de datos con los datos de prueba | `docker compose exec app php artisan migrate:fresh --seed` |
| Ejecutar las pruebas | `docker compose exec app php artisan test` |
| Limpiar la caché de Laravel | `docker compose exec app php artisan optimize:clear` |
| Detener los contenedores | `docker compose down` |

MySQL también queda disponible desde el equipo en el puerto `3307` (usuario `voluntariado`, contraseña `secret`).

## Credenciales de prueba

Usuarios creados por `database/seeders/UserSeeder.php`. Son solo datos de prueba.

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | admin@voluntariado.test | password |
| Coordinador | coordinador@voluntariado.test | password |
| Voluntario | voluntario@voluntariado.test | password |

Los usuarios que se registran desde el formulario de registro reciben el rol **voluntario**.
