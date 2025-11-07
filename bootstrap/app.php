<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web([
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\CheckBirthday::class,
            \App\Http\Middleware\SetGlobalCacheHeaders::class,
        ]);
        $middleware->group('api', [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            // 'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
        $middleware->alias([
            'customer.auth' => \App\Http\Middleware\CustomerAuthenticate::class,
            'admin' => \App\Http\Middleware\Admin::class,
            'customer' => \App\Http\Middleware\CustomerMidleware::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'restaurant_manager' => \Modules\RestaurantManagers\Http\Middleware\RestaurantManagerAuth::class,
            'restaurant_manager_guest' => \App\Http\Middleware\RestaurantManagerGuest::class,
            'throttle' => \App\Http\Middleware\ThrottleRequests::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            '/payment-gateways/stripe/webhook',
        ]);
        $middleware->redirectGuestsTo(function (Request $request) {
            // Store the intended URL before redirecting
            $currentUrl = $request->url();
            session()->put('url.intended', $currentUrl);
            \Log::info('Storing intended URL: ' . $currentUrl);
            return route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
