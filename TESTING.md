# Verification

The Angular browser and SSR builds passed. The Angular catalogue unit test also passed.

Four Laravel tests passed with 21 assertions against a dedicated PostgreSQL test database. They cover published catalogue data, booking hours, duplicate requests, confirmed seating capacity, role permissions and public updates to menu and music data.

Chrome checks covered the homepage, all seven music entries from the API, menu filtering and browser history, product details, the 3D canvas, reduced motion and layouts at 320, 390, 768, 1024 and 1440 pixels. The public pages and staff endpoints were checked for HTTP status codes. A temporary account and reservation were used to verify sign-in, confirmation and sign-out. Both were removed after the test.

## Repeat the checks

Run Angular checks in `web`.

```powershell
npm run build
npm test -- --watch=false
```

Create a disposable PostgreSQL database named `olive_test`. With its credentials configured, run the following in `api`. The migrations and seeder insert demo records.

```powershell
$env:DB_DATABASE='olive_test'
$env:DB_CONNECTION='pgsql'
php artisan migrate --seed
php artisan test --filter 'RestaurantTest|PublishingTest'
```

An independent Antigravity review, real-device testing and a production deployment were not verified.