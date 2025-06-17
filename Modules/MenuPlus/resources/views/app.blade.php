<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>


        @vite(["Modules/MenuPlus/resources/assets/js/app.js", "Modules/MenuPlus/resources/js/Pages/{$page['component']}.vue"])

        @inertiaHead
    </head>
@routes
   <body class="font-sans antialiased">

    @inertia
</body>
</html>
