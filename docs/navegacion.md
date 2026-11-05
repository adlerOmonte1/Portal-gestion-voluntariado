# Matriz de navegación

Portal de Gestión de Voluntariado. Tipos de usuario: **Invitado**, **Administrador**, **Coordinador** y **Voluntario**.

**Leyenda**

- **Sí**: ve la opción en el menú y puede abrir la ruta.
- **Login**: no tiene sesión y el middleware `auth` lo envía a `/login`.
- **403**: tiene sesión, pero el middleware `rol` le niega el acceso.
- **Redirige**: ya inició sesión y se le envía al dashboard.

## Páginas públicas y de autenticación

| Opción | Ruta | Invitado | Administrador | Coordinador | Voluntario |
| --- | --- | --- | --- | --- | --- |
| Bienvenida | `/` | Sí | Sí | Sí | Sí |
| Iniciar sesión | `/login` | Sí | Redirige | Redirige | Redirige |
| Registrarse | `/register` | Sí | Redirige | Redirige | Redirige |
| Dashboard | `/dashboard` | Login | Sí | Sí | Sí |
| Configuración de cuenta | `/settings/profile` | Login | Sí | Sí | Sí |
| Cerrar sesión | `POST /logout` | No | Sí | Sí | Sí |

## Módulo Administrador (`middleware: auth, rol:administrador`)

| Opción | Ruta | Invitado | Administrador | Coordinador | Voluntario |
| --- | --- | --- | --- | --- | --- |
| Organizaciones (tabla) | `/admin/organizaciones` | Login | Sí | 403 | 403 |
| Registrar organización (formulario) | `/admin/organizaciones/create` | Login | Sí | 403 | 403 |
| Coordinadores (tabla) | `/admin/coordinadores` | Login | Sí | 403 | 403 |
| Registrar coordinador (formulario) | `/admin/coordinadores/create` | Login | Sí | 403 | 403 |

## Módulo Coordinador (`middleware: auth, rol:coordinador`)

| Opción | Ruta | Invitado | Administrador | Coordinador | Voluntario |
| --- | --- | --- | --- | --- | --- |
| Convocatorias (tabla) | `/coordinador/convocatorias` | Login | 403 | Sí | 403 |
| Nueva convocatoria (formulario) | `/coordinador/convocatorias/create` | Login | 403 | Sí | 403 |
| Postulaciones (tabla) | `/coordinador/postulaciones` | Login | 403 | Sí | 403 |
| Asistencia (formulario y tabla) | `/coordinador/asistencias` | Login | 403 | Sí | 403 |

## Módulo Voluntario (`middleware: auth, rol:voluntario`)

| Opción | Ruta | Invitado | Administrador | Coordinador | Voluntario |
| --- | --- | --- | --- | --- | --- |
| Mi perfil (formulario) | `/voluntario/perfil/edit` | Login | 403 | 403 | Sí |
| Convocatorias (tabla y filtro) | `/voluntario/convocatorias` | Login | 403 | 403 | Sí |
| Mis postulaciones (tabla) | `/voluntario/postulaciones` | Login | 403 | 403 | Sí |
| Mis constancias (tabla) | `/voluntario/constancias` | Login | 403 | 403 | Sí |

## Cómo se implementa

- **Menús:** en `resources/views/welcome.blade.php` se usan `@auth` y `@guest`. En `resources/views/layouts/app/sidebar.blade.php` cada grupo del menú se muestra según `auth()->user()->rol`.
- **Rutas privadas:** en `routes/web.php` están dentro del grupo `middleware(['auth', 'verified'])`.
- **Rol:** el middleware `app/Http/Middleware/VerificarRol.php`, registrado como `rol` en `bootstrap/app.php`, devuelve 403 si el rol del usuario no coincide.
- **Página 403:** `resources/views/errors/403.blade.php`.
