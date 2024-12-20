## Development Procedure
```
cp .env.example .env
( Edit database settings)

composer install
npm install && npm run dev
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve

```
