# Module Manager Installation Guide for Laravel

Follow these steps to install the Module Manager into your Laravel project:

## 1. Copy Files
Copy the entire `ModuleManager` directory into your Laravel project, preferably under `packages/ModuleManager` or another suitable location.

## 2. Register the Service Provider
Open `config/app.php` and add the following to the `providers` array:

```
App\Providers\ModuleManagerServiceProvider::class,
```

If your namespace is different, adjust accordingly.

## 3. Publish Configuration and Assets
Run the following command to publish configuration, views, and assets:

```
php artisan vendor:publish --provider="App\Providers\ModuleManagerServiceProvider"
```

## 4. Run Migrations and Seeders
Run the migrations and seeders provided by the module:

```
php artisan migrate
php artisan db:seed --class=ModuleManagerDatabaseSeeder
```

## 5. Install Frontend Dependencies
If the module uses Vue or other frontend assets, run:

```
npm install
npm run dev
```

Or, if using Vite:

```
npm run build
```

## 6. Configure Routes
Check the `routes/web.php` and `routes/api.php` files in the module. Merge or reference them in your main project’s routes as needed.

## 7. Additional Configuration
Review `config/config.php` and `module.json` for any additional settings or instructions.

---

If you encounter any issues, check the module's code or documentation for more details.
