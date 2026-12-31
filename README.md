# Olive & Ember

An Angular restaurant website for exploring the menu, seeing the weekly music programme and requesting a table. Staff use a private dashboard to update the public content and review reservations.

## The problem

Restaurant guests need current prices, opening hours and event details before deciding to visit. When this information is scattered across messages and social posts, planning a visit takes more effort. Staff also need a shared record of table requests and a way to update the menu without editing website code.

## The solution

Olive & Ember brings the menu, weekly music programme and table requests into one website. A Laravel API stores the restaurant data in PostgreSQL. Authorized staff can update public content and review reservations from a private dashboard. Confirmation checks opening hours, visit duration and seating capacity.

## Visitor experience

![Full visitor page showing the dining room hero, About Us, weekly music, favourite dishes, reservation form and location section](docs/images/visitor.webp)

Visitors can:

- Explore the restaurant and select a day to see its music programme.
- Open the full menu, filter by category and availability, and view prices in MAD.
- Inspect dish descriptions, ingredients and configured options.
- Submit a table request with a date, time and party size.
- Read configured opening hours and contact details.

A submitted reservation waits for staff approval. The demo uses sample dishes and events.

## Staff experience

![Staff dashboard showing management navigation, the product catalogue and an editable dish form](docs/images/admin.webp)

Authorized staff can:

- Review reservations and confirm, reject or cancel them.
- Create and edit products, change prices, upload photos and manage availability.
- Organize menu categories and configure product extras.
- Update and publish the weekly music programme.
- Edit restaurant information and opening hours.
- Manage staff accounts and roles when their permissions allow it.

Staff sign in through the configured entry route. The backend checks permissions for each protected action. This screenshot shows product management with demo data.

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
