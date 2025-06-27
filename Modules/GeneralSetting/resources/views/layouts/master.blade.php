@inject('siteSetting', 'App\Models\GeneralSetting')
@php
    $siteSetting = $siteSetting->where('category', 'site_settings')->first();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>GeneralSetting Module - {{ config('app.name', 'Laravel') }}</title>

    <meta name="description" content="{{ $description ?? '' }}">
    <meta name="keywords" content="{{ $keywords ?? '' }}">
    <meta name="author" content="{{ $author ?? '' }}">
    @if ($siteSetting && isset($siteSetting->payload['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ Storage::disk('wasabi')->temporaryUrl($siteSetting->payload['favicon'], now()->addMinutes(30)) }}">
    @else
        <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('images/masaya-favicon.png', false) }}">
    @endif
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Vite CSS --}}
    {{-- {{ module_vite('build-generalsetting', 'resources/assets/sass/app.scss', storage_path('vite.hot')) }} --}}
</head>

<body>
    @yield('content')

    {{-- Vite JS --}}
    {{-- {{ module_vite('build-generalsetting', 'resources/assets/js/app.js', storage_path('vite.hot')) }} --}}
</body>
