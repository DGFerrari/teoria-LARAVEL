# Proyecto demo: rutas API en Laravel

Biblioteca mínima con **2 tablas** (`autores` 1 — N `libros`) para explicar rutas y probarlas con Postman.

## 1. Crear el proyecto

```bash
composer create-project laravel/laravel rutas-api
cd rutas-api
```

Copia encima del proyecto las carpetas de este paquete (`bootstrap/`, `routes/`, `app/`, `database/`), aceptando sobrescribir `bootstrap/app.php` y `DatabaseSeeder.php`.

## 2. Dejar solo dos tablas

Borra las migraciones que trae Laravel por defecto (`users`, `cache`, `jobs`):

```bash
rm database/migrations/0001_01_01_*
```

En `.env` pon (para que no se necesiten tablas de sesión/caché/colas):

```
DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

> Si `database/database.sqlite` no existe: `touch database/database.sqlite`

## 3. Arrancar

```bash
php artisan migrate --seed
php artisan route:list      # <- ¡ideal para proyectarlo en clase!
php artisan serve           # http://127.0.0.1:8000
```

## 4. Postman

Importa `postman/rutas-api.postman_collection.json`. Todas las peticiones llevan `Accept: application/json`
(imprescindible para que los errores 404/422 se devuelvan en JSON y no en HTML).

## 5. Qué conceptos cubre (orden sugerido para la clase)

| # | Concepto | Ruta de ejemplo |
|---|----------|-----------------|
| 1 | Ruta básica con closure | `GET /api/saludo` |
| 2 | Parámetro obligatorio | `GET /api/saludo/{nombre}` |
| 3 | Parámetro opcional | `GET /api/despedida/{nombre?}` |
| 4 | Verbos HTTP sobre la misma URL | `GET/POST /api/metodo` |
| 5 | Middleware (`throttle`) | `GET /api/limitada` |
| 6 | Grupos: `prefix` y `name` | `/api/v1/...` |
| 6.1 | Restricciones `where` | `GET /api/v1/libros/anio/{anio}` |
| 6.2 | Orden de definición de rutas | `GET /api/v1/libros/recientes` |
| 6.3 | Rutas anidadas + route model binding | `GET /api/v1/autores/{autor}/libros` |
| 6.4 | `apiResource` (CRUD en 1 línea) | `/api/v1/autores`, `/api/v1/libros` |
| 7 | `fallback` | cualquier URL inexistente |

### Ejercicios sugeridos para los alumnos
- Mover `libros/recientes` debajo del `apiResource` y ver qué ocurre (¡lo interpreta como `{libro}`!).
- Añadir una ruta `GET /api/v1/autores/nacionalidad/{pais}`.
- Proteger el grupo `v1` con otro middleware.
- Cambiar `throttle:5,1` y comprobar el error 429.
