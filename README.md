<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## API de usuarios y calificaciones

Configura la conexión a la base de datos en `.env`. Si `APP_KEY` está vacía, ejecuta `php artisan key:generate`. Define `JWT_SECRET` en `.env` con un secreto aleatorio de al menos 32 bytes. Puedes generar uno con `php -r 'echo bin2hex(random_bytes(32));'`. Aplica el esquema y crea la primera cuenta administrativa desde una terminal interactiva.

```sh
php artisan migrate
php artisan api:create-admin admin "Administrador inicial" admin@example.test
php artisan serve
```

El comando pide la contraseña de forma oculta. Los ejemplos siguientes apuntan a Render. Para probar la API local, cambia el origen de cada URL por `http://localhost:8000`.

### 1. Estructura de las operaciones

Las rutas se agregan a la URL base de la API, que termina en `/api/v1`. El registro (`POST /users`), el inicio de sesión (`POST /login`) y la documentación son públicos. Para consultar o modificar usuarios, gestionar calificaciones y consultar el estado de la API, envía `Authorization: Bearer <JWT>` con el token de una cuenta activa. Los ejemplos de la API JSON usan `Accept: application/json` y las solicitudes con cuerpo también envían `Content-Type: application/json`.

| Entidad | Operación | Método y ruta | Cuerpo JSON | Respuesta |
| --- | --- | --- | --- | --- |
| Usuarios | Listar | `GET /users` | — | `200`, lista en `data` |
| Usuarios | Registrar (público) | `POST /users` | `id`, `name`, `email`, `password` | `201`, objeto en `data` |
| Usuarios | Consultar | `GET /users/{user}` | — | `200`, objeto en `data` |
| Usuarios | Actualizar | `PUT /users/{user}` | Campos de usuario a modificar | `200`, objeto en `data` |
| Usuarios | Actualizar | `PATCH /users/{user}` | Campos de usuario a modificar | `200`, objeto en `data` |
| Usuarios | Eliminar | `DELETE /users/{user}` | — | `204`, sin cuerpo |
| Calificaciones | Listar | `GET /calificaciones` | — | `200`, lista en `data` |
| Calificaciones | Crear | `POST /calificaciones` | `id` y todos los campos de la calificación | `201`, objeto en `data` |
| Calificaciones | Consultar | `GET /calificaciones/{calificacion}` | — | `200`, objeto en `data` |
| Calificaciones | Actualizar | `PUT /calificaciones/{calificacion}` | Todos los campos de la calificación excepto `id` | `200`, objeto en `data` |
| Calificaciones | Actualizar | `PATCH /calificaciones/{calificacion}` | Todos los campos de la calificación excepto `id` | `200`, objeto en `data` |
| Calificaciones | Eliminar | `DELETE /calificaciones/{calificacion}` | — | `204`, sin cuerpo |
| Autenticación | Iniciar sesión (público) | `POST /login` | `email`, `password` | `200`, token Bearer y duración |
| Estado | Consultar con JWT | `GET /health` | — | `200`, `{"status":"ok"}` |
| Documentación | Abrir Swagger (público) | `GET /docs` | — | `200`, interfaz Swagger UI |
| Documentación | Consultar OpenAPI (público) | `GET /docs/openapi.json` | — | `200`, especificación JSON |

- **Usuarios.** `{user}` es el identificador de texto del usuario (de 1 a 100 caracteres, sin barras ni caracteres nulos). Los ejemplos usan un UUID válido. `PUT` y `PATCH` aceptan `name`, `email` y `password`. El titular puede editar su propio perfil. Un administrador puede editar cualquier perfil, cambiar `role` o `status` y eliminar usuarios.
- **Calificaciones.** `{calificacion}` es un entero no negativo. Los campos obligatorios de creación y actualización son `estudiante`, `docente`, `asignatura`, `carrera`, `universidad`, `periodo`, `actividadEvaluada` y `nota`. Los campos distintos de la nota y el identificador son cadenas. Estudiante y docente requieren al menos 3 bytes después de quitar espacios de los extremos. El período requiere de 1 a 20 caracteres. La nota es un número de 0 a 5 con hasta dos decimales. En la creación también se envía `id`.

### 2. Ejemplos en cURL

Ejecuta los comandos en PowerShell. Prueba cada entidad de arriba abajo para trabajar con el registro que acabas de crear. Usa identificadores y correos disponibles en el entorno donde hagas las pruebas. Los ejemplos usan la API desplegada en Render. Pega el valor de `access_token` en lugar de `PEGA_AQUI_EL_JWT` dentro de cada comando protegido. Usa una cuenta administradora activa para ejecutar toda la secuencia de usuarios.

#### Obtener el JWT

Sustituye el correo y la contraseña ficticios por las credenciales de una cuenta activa. La respuesta `200` incluye `access_token`, `token_type` y `expires_in`, la duración del token en segundos. El valor predeterminado es 900 segundos y se configura con `JWT_TTL`.

```powershell
'{"email":"admin@example.com","password":"Demo-Admin-2026!"}' | curl.exe -i -X POST "https://api-php-laravel.onrender.com/api/v1/login" -H "Accept: application/json" -H "Content-Type: application/json" --data-binary "@-"
```

#### Usuarios

##### Listar · `GET /users`

Envía un GET a la colección de usuarios. La respuesta `200` contiene la lista en `data`.

```powershell
curl.exe -i -X GET "https://api-php-laravel.onrender.com/api/v1/users" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT"
```

##### Registrar · `POST /users`

Envía el identificador, nombre, correo y contraseña como JSON. Puedes registrarte sin cuenta previa y sin JWT. La respuesta `201` contiene el usuario creado en `data` con rol `MEMBER` y estado `PENDING`. Si el correo o el identificador ya existe, la API devuelve `409`.

```powershell
'{"id":"fec5901b-9451-432d-a7e5-8bda06dcba04","name":"Ana Perez","email":"ana.perez@example.com","password":"Demo-Ana-2026!"}' | curl.exe -i -X POST "https://api-php-laravel.onrender.com/api/v1/users" -H "Accept: application/json" -H "Content-Type: application/json" --data-binary "@-"
```

##### Consultar · `GET /users/fec5901b-9451-432d-a7e5-8bda06dcba04`

Coloca en la URL el ID del usuario creado. La respuesta `200` contiene su perfil en `data`.

```powershell
curl.exe -i -X GET "https://api-php-laravel.onrender.com/api/v1/users/fec5901b-9451-432d-a7e5-8bda06dcba04" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT"
```

##### Actualizar con PUT · `PUT /users/fec5901b-9451-432d-a7e5-8bda06dcba04`

Coloca el ID en la URL y envía el nuevo nombre y correo en el cuerpo. La respuesta `200` contiene el perfil actualizado.

```powershell
'{"name":"Ana Sofia Perez","email":"ana.sofia@example.com"}' | curl.exe -i -X PUT "https://api-php-laravel.onrender.com/api/v1/users/fec5901b-9451-432d-a7e5-8bda06dcba04" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT" -H "Content-Type: application/json" --data-binary "@-"
```

##### Actualizar con PATCH · `PATCH /users/fec5901b-9451-432d-a7e5-8bda06dcba04`

Con el token de un administrador, envía `status` con el valor `ACTIVE` para habilitar la cuenta. La respuesta `200` contiene el perfil actualizado. Desde ese momento, el usuario puede iniciar sesión con su propio correo y contraseña.

```powershell
'{"status":"ACTIVE"}' | curl.exe -i -X PATCH "https://api-php-laravel.onrender.com/api/v1/users/fec5901b-9451-432d-a7e5-8bda06dcba04" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT" -H "Content-Type: application/json" --data-binary "@-"
```

##### Eliminar · `DELETE /users/fec5901b-9451-432d-a7e5-8bda06dcba04`

Con el token de un administrador, indica en la URL el ID del usuario de prueba que quieres eliminar. La respuesta `204` tiene el cuerpo vacío.

```powershell
curl.exe -i -X DELETE "https://api-php-laravel.onrender.com/api/v1/users/fec5901b-9451-432d-a7e5-8bda06dcba04" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT"
```

#### Calificaciones

##### Listar · `GET /calificaciones`

Envía un GET a la colección de calificaciones. La respuesta `200` contiene la lista en `data`.

```powershell
curl.exe -i -X GET "https://api-php-laravel.onrender.com/api/v1/calificaciones" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT"
```

##### Crear · `POST /calificaciones`

Envía un ID entero disponible y los ocho campos de la calificación como JSON. La respuesta `201` contiene el registro creado en `data`.

```powershell
'{"id":91001,"estudiante":"Lucia Torres","docente":"Mateo Rios","asignatura":"Bases de Datos","carrera":"Ingenieria de Sistemas","universidad":"Universidad Ejemplo","periodo":"2026-2","actividadEvaluada":"Primer parcial","nota":4.25}' | curl.exe -i -X POST "https://api-php-laravel.onrender.com/api/v1/calificaciones" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT" -H "Content-Type: application/json" --data-binary "@-"
```

##### Consultar · `GET /calificaciones/91001`

Coloca en la URL el ID entero de la calificación creada. La respuesta `200` contiene la calificación en `data`.

```powershell
curl.exe -i -X GET "https://api-php-laravel.onrender.com/api/v1/calificaciones/91001" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT"
```

##### Actualizar con PUT · `PUT /calificaciones/91001`

Coloca el ID en la URL y envía los ocho campos en el cuerpo, incluida la nueva nota. La respuesta `200` contiene la calificación actualizada.

```powershell
'{"estudiante":"Lucia Torres","docente":"Mateo Rios","asignatura":"Bases de Datos","carrera":"Ingenieria de Sistemas","universidad":"Universidad Ejemplo","periodo":"2026-2","actividadEvaluada":"Primer parcial","nota":4.5}' | curl.exe -i -X PUT "https://api-php-laravel.onrender.com/api/v1/calificaciones/91001" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT" -H "Content-Type: application/json" --data-binary "@-"
```

##### Actualizar con PATCH · `PATCH /calificaciones/91001`

Coloca el ID en la URL y envía de nuevo los ocho campos. Este ejemplo cambia la actividad evaluada y la nota. La respuesta `200` contiene la calificación actualizada.

```powershell
'{"estudiante":"Lucia Torres","docente":"Mateo Rios","asignatura":"Bases de Datos","carrera":"Ingenieria de Sistemas","universidad":"Universidad Ejemplo","periodo":"2026-2","actividadEvaluada":"Parcial con correccion","nota":4.75}' | curl.exe -i -X PATCH "https://api-php-laravel.onrender.com/api/v1/calificaciones/91001" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT" -H "Content-Type: application/json" --data-binary "@-"
```

##### Eliminar · `DELETE /calificaciones/91001`

Indica en la URL el ID de la calificación de prueba que quieres eliminar. La respuesta `204` tiene el cuerpo vacío.

```powershell
curl.exe -i -X DELETE "https://api-php-laravel.onrender.com/api/v1/calificaciones/91001" -H "Accept: application/json" -H "Authorization: Bearer PEGA_AQUI_EL_JWT"
```

### 3. Cómo probarlos en Swagger

1. Abre [Swagger UI](https://api-php-laravel.onrender.com/api/v1/docs).
2. Para registrar una cuenta, expande `POST /users`, pulsa **Try it out**, completa el JSON y pulsa **Execute**. La cuenta queda en `PENDING`.
3. Para activar la cuenta, usa `POST /login` con credenciales de administrador. Pulsa **Authorize**, pega el `access_token` y ejecuta `PATCH /users/{user}` con el identificador de la cuenta y el cuerpo `{"status":"ACTIVE"}`.
4. Inicia sesión con la cuenta que quieras usar y actualiza su token en **Authorize**. Swagger agrega el prefijo `Bearer`.
5. Expande la operación que quieras probar, pulsa **Try it out** y completa los parámetros. Pulsa **Execute** y compara **Server response** con la tabla. La sección **Curl** muestra el comando equivalente.

Las rutas protegidas devuelven `401` si el token falta, es inválido o venció. El inicio de sesión también devuelve `401` si las credenciales son incorrectas o la cuenta sigue en `PENDING`. Una cuenta activa sin el permiso requerido recibe `403`. Un registro inexistente devuelve `404`, y una solicitud con datos inválidos devuelve `422`.

La definición local de Swagger está en [resources/openapi.json](resources/openapi.json).

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
