<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    {{-- <link rel="shortcut icon" href="{{ URL::asset('assets/images/favicon.ico') }}"> --}}
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/masaya-favicon.png', false) }}">
    @yield('headerStyle')

    <!-- App css -->
    <link href="{{ URL::asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/css/metisMenu.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @vite(['resources/css/navigation.css', 'resources/js/navigation.js'])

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

        /* body,
        html {
            height: 100%;
            margin: 0;
        }

        .layout-container {
            display: flex;
            height: 100vh;
        }

        .content {
            flex: 1 1 0%;
            padding: 24px;
            margin-left: 250px;
            margin-top: 56px;
            min-height: calc(100vh - 56px);
            background: #f7f7f7;
        } */
    </style>
</head>

<body class="@yield('customBodyClass')">

    {{-- @if ($pageType != 'noHeader')
    @endif --}}
    {{-- @include('restaurant-manager.layout.nav') --}}

    <!-- content -->
    @include('restaurant-manager.layout.topbar') <!-- Topbar -->
    @yield('content')

    <!-- jQuery  -->
    {{-- <script src="{{ URL::asset('assets/js/jquery.min.js') }}"></script> --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/metismenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/waves.js') }}"></script>
    <script src="{{ asset('assets/js/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}"></script>
    {{--        <script src="{{ URL::asset('plugins/apexcharts/apexcharts.min.js') }}"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Chart Script -->
    @livewireChartsScripts
    <!-- footerScript -->
    @yield('customPageJS')
    @stack('js')

    <!-- App js -->
    <script src="{{ URL::asset('assets/js/app.js') }}"></script>
</body>

</html>
