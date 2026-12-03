# API de Canciones — Laravel + arquitectura hexagonal

Desarrollo Web · Unidad 4 (examen final) · Ejercicio 20 → entidad **Canción**.
Laravel 12 (PHP 8.2+), MySQL, JWT (`firebase/php-jwt`), Swagger UI, despliegue con Docker en Render.

## 1. Instalación (local)

```bash
composer create-project laravel/laravel canciones-api
cd canciones-api
composer require firebase/php-jwt

# Quitar lo que trae Laravel y no usamos
rm -f database/migrations/* app/Models/User.php database/factories/UserFactory.php \
      database/seeders/DatabaseSeeder.php tests/Feature/ExampleTest.php

# Copiar ENCIMA del proyecto el contenido de este paquete (app/, bootstrap/, config/, database/,
# routes/, docker/, postman/, Dockerfile, .dockerignore, .env.example, README.md)
cp .env.example .env
php artisan key:generate
php -r "echo bin2hex(random_bytes(32));"     # pega el resultado en JWT_SECRET (.env)
```

En `.env` completa `DB_*` (XAMPP: crea antes la base `canciones_db` en phpMyAdmin), `ADMIN_NOMBRE` y `ADMIN_CLAVE`.

```bash
php artisan migrate
php artisan app:crear-admin
php artisan serve
```

- Swagger UI: http://localhost:8000/api/docs
- Contrato OpenAPI: http://localhost:8000/api/docs/openapi.json

## 2. Reglas del caso 

- Canción: `nombre, ritmo, duracion (segundos, 1–7200), album, posicionEnAlbum (≥1), banda, interprete, autor, fechaLanzamiento (AAAA-MM-DD, no futura)`.
- En un mismo álbum no puede haber dos canciones con la misma posición → `409`.
- Usuario: `id, nombre (login, único), clave (hash bcrypt, nunca se devuelve), rol (ADMIN | USER)`.
- `POST /auth/register` siempre crea rol USER; solo un ADMIN crea otros ADMIN.
- Un ADMIN no puede eliminar su propia cuenta.

## 3. Permisos

| Operación | ADMIN | USER |
|---|---|---|
| Login / registro / `GET auth/me` | ✔ | ✔ |
| `GET /canciones`, `GET /canciones/{id}` | ✔ | ✔ |
| `POST/PUT/DELETE /canciones` | ✔ | ✘ 403 |
| CRUD `/usuarios` | ✔ | ✘ 403 |

Enviar el JWT: `Authorization: Bearer <accessToken>` (en Swagger, botón **Authorize**).


## 4. Estructura

```
app/
├─ Domain/            Shared, Usuario, Auth, Cancion  (Model, ValueObject, Exception, Constants, Port/Out, Service)
├─ Application/       Usuario, Auth, Cancion          (Command, Query, Response, Mapper, Port/In, Service)
├─ Adapters/Out/      Persistence/Sql/MySql (Entity, Mapper, Adapter) · Security (Bcrypt, JWT)
├─ EntryPoints/       Rest/V1 (Controller, Request, Resource, Mapper, Middleware, Exception, Docs) · Cli
├─ Common/            Http/RespuestaError
└─ Providers/         HexagonalServiceProvider
```


## 5. Probar con Postman

Importa `postman/API-Canciones.postman_collection.json`, pon en las variables de la colección `baseUrl` (URL de Render), `adminNombre` y `adminClave`, y ejecuta la carpeta 1 en orden (el token se guarda solo). Incluye las pruebas de 401, 403 y 409. Exporta la colección y súbela a tu Drive/GitHub para el PDF.
Las credenciales **no** deben quedar guardadas en la colección que publiques: déjalas vacías antes de exportar.

