# Olive & Ember

An Angular restaurant website for exploring the menu, seeing the weekly music programme and requesting a table. Staff use a private dashboard to update the public content and review reservations.

## Run locally

Use Node.js 24, npm, PHP 8.4 with PDO PostgreSQL and GD WebP support, Composer and PostgreSQL. Create an empty PostgreSQL database and configure the credentials in `api/.env`.

```powershell
cd api
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan house:owner
php artisan serve --host=127.0.0.1 --port=8205
```

In a second terminal from the project root:

```powershell
cd web
npm install
npm run build
$env:PORT=4205
node dist/web/server/server.mjs
```

Open http://localhost:4205. The staff entry path comes from `STAFF_ENTRY`. Use HTTPS and set `SESSION_SECURE_COOKIE=true` in production. Serve the frontend and private API through the same origin.

## Demo details

The catalogue, opening hours and music schedule start with sample data. Add verified address, contact and map details from Business Information. A reservation request is pending until staff confirm it. Ordering and payments are disabled. The image manifest lists original generated demo photography and the source of the ember model.