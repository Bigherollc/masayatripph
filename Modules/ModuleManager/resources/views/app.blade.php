<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>


        @vite(["Modules/ModuleManager/resources/assets/js/app.js", "Modules/ModuleManager/resources/js/Pages/{$page['component']}.vue"])

        @inertiaHead
    </head>
   <body class="font-sans antialiased">

    @inertia
</body>
</html>
