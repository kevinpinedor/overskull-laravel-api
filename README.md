# API del catálogo

API REST para gestionar productos y categorías con Laravel 12 y MySQL.
Incluye validación de datos, errores en JSON, auditoría con Spatie Activitylog,
observación de peticiones con Laravel Telescope y documentación con Swagger.

## Requisitos

- PHP 8.3 o superior con las extensiones `fileinfo` y `pdo_mysql`
- Composer 2
- Docker Desktop con Docker Compose para ejecutar MySQL

## Instalación en Windows

Abre PowerShell dentro de `laravel-api`. Si es una copia nueva y aún no existe
`.env`, ejecuta:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
docker compose up -d
```

En `.env`, configura la base de datos. Si ya tienes un archivo `.env`,
conserva su clave y revisa solo los valores de conexión.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=catalogo
DB_USERNAME=catalogo
DB_PASSWORD=catalogo_local
```

Cuando MySQL esté listo, ejecuta:

```powershell
php artisan migrate --seed
php artisan serve
```

`migrate --seed` aplica las migraciones pendientes y carga los datos de ejemplo.
Docker Compose inicia MySQL y Laravel se ejecuta con el PHP de Windows.

## Direcciones locales

| Servicio | Dirección |
|---|---|
| Productos | http://127.0.0.1:8000/api/products |
| Categorías | http://127.0.0.1:8000/api/categories |
| Swagger UI | http://127.0.0.1:8000/api/docs |
| OpenAPI en JSON | http://127.0.0.1:8000/api/openapi.json |
| Telescope | http://127.0.0.1:8000/telescope |

En Swagger, abre una operación y selecciona **Try it out → Execute**. En Telescope,
abre **Requests** para inspeccionar las peticiones del entorno local.

## Operaciones

| Acción | Categorías | Productos |
|---|---|---|
| Listar | `GET /api/categories` | `GET /api/products` |
| Crear | `POST /api/categories` | `POST /api/products` |
| Consultar | `GET /api/categories/{id}` | `GET /api/products/{id}` |
| Actualizar | `PUT /api/categories/{id}` | `PATCH /api/products/{id}` |
| Eliminar | `DELETE /api/categories/{id}` | `DELETE /api/products/{id}` |

Un producto tiene nombre, precio, stock y una categoría existente. La descripción
es opcional. La respuesta de productos incluye la información de su categoría.

## Respuestas y errores

Las respuestas exitosas incluyen `success`, `message` y `data`. Los errores
incluyen `success`, `message` y `errors`.

- `201` indica que se creó un registro.
- `404` indica que el recurso solicitado no existe.
- `409` indica que la categoría que se intentó eliminar tiene productos asociados.
- `422` indica que los datos son inválidos. `errors` contiene el detalle por campo.

## Estructura

- `routes/api.php` registra las rutas de la API.
- `app/Http/Controllers` contiene las acciones de categorías y productos.
- `app/Models` contiene los modelos, sus relaciones y la auditoría.
- `database/migrations` define las tablas.
- `database/seeders` carga los datos de ejemplo.

Para revisar las rutas registradas, ejecuta `php artisan route:list --path=api`.
