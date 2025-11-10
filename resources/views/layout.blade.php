<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Network performance: preconnect to common CDNs -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://s3.wasabisys.com" crossorigin>
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//s3.wasabisys.com">

    <!-- App favicon -->
    {{-- <link rel="shortcut icon" href="{{ URL::asset('assets/images/favicon.ico') }}"> --}}
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/masaya-favicon.png') }}">
    @yield('headerStyle')

    <!-- App css -->
    <link href="{{ URL::asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/css/metisMenu.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build-root')
    @vite(['resources/css/navigation.css', 'resources/js/navigation.js'], 'build-root')

    {{-- Additional Page Specific CSS --}}
    @yield('customPageCSS')
    @stack('css')

    <link href={{ asset('assets/css/app.css') }} rel="stylesheet" type="text/css" />
    <style>
        .email-preview * {
            all: unset !important;
            all: initial !important;
            all: revert !important;
        }
    </style>
</head>

<body class="@yield('customBodyClass')">

    @if ($pageType != 'noHeader')
        @include('partials.nav')
    @endif

    <!-- content -->
    @yield('content')


    <!-- jQuery  -->
    <script src="{{ URL::asset('assets/js/jquery.min.js') }}" defer></script>
    <script src="{{ URL::asset('assets/js/jquery-ui.min.js') }}" defer></script>
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ URL::asset('assets/js/metismenu.min.js') }}" defer></script>
    <script src="{{ URL::asset('assets/js/waves.js') }}" defer></script>
    <script src="{{ URL::asset('assets/js/feather.min.js') }}" defer></script>
    <script src="{{ URL::asset('assets/js/jquery.slimscroll.min.js') }}" defer></script>
    {{--        <script src="{{ URL::asset('plugins/apexcharts/apexcharts.min.js') }}"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" defer></script>

    <!-- Chart Script -->
    @livewireChartsScripts
    <!-- footerScript -->
    @yield('customPageJS')
    @stack('js')

    <!-- App js -->
    <script src="{{ URL::asset('assets/js/app.js') }}" defer></script>
</body>

</html>
