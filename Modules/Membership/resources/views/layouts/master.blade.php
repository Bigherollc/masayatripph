<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- Preconnect to third-party domains --}}
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
    <link rel="dns-prefetch" href="https://chat.mix-chat.com">
    <link rel="dns-prefetch" href="https://www.google-analytics.com">

    <title>Membership Module - {{ config('app.name', 'Laravel') }}</title>

    <meta name="description" content="{{ $description ?? '' }}">
    <meta name="keywords" content="{{ $keywords ?? '' }}">
    <meta name="author" content="{{ $author ?? '' }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @livewireStyles
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('images/masaya-favicon.png') }}">
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('customer/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <!--Custom CSS-->
    <link href="{{ asset('customer/css/style.css') }}" rel="stylesheet" type="text/css">
    <!--Plugin CSS-->
    <link href="{{ asset('customer/css/plugin.css') }}" rel="stylesheet" type="text/css">

    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('customer/fonts/line-icons.css') }}" type="text/css">
    @yield('customPageCSS')
</head>

<body>
    <x-loading />
    <!-- Preloader -->
    <div id="preloader">
        <div id="status"></div>
    </div>
    {{-- <x-development /> --}}

    <!-- Preloader Ends -->
    @if (!Auth::user())
        @include('customer.login')
    @endif
    @include('customer.language')
    @include('customer.currency')
    @include('customer.forgotPassword')
    @include('customer.components.navigation')
    @yield('content')

    @include('customer.components.footer')

    @livewireScripts

    {{-- 3rd Party Chat Widget - Load asynchronously --}}
    <script type='text/javascript'>
        // Defer chat widget loading
        console.log('Membership layout - Chat widget script loading...');
        window.addEventListener('load', function() {
            console.log('Membership layout - Page loaded, initializing chat widget...');
            setTimeout(function() {
                console.log('Membership layout - Executing chat widget initialization...');
                (function(a, b, c, d, e, j, s) {
                    a._t = d;
                    a[d] = a[d] || function() {
                        (a[d].a = a[d].a || []).push(arguments)
                    };
                    j = b.createElement(c),
                        s = b.getElementsByTagName(c)[0];
                    j.async = true;
                    j.charset = 'UTF-8';
                    j.src = 'https://chat.mix-chat.com/entry.js';
                    s.parentNode.insertBefore(j, s);
                })(window, document, 'script', '_MIXDESK');
                _MIXDESK('entId', 'a64a65a10e5c7efa1a22645460a8c905');
                _MIXDESK('language', 'en');
                console.log('Membership layout - Chat widget initialized');
            }, 3000); // Load after 3 seconds
        });
    </script>

    <script src="{{ asset('customer/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('customer/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('customer/js/particles.js') }}"></script>
    <script src="{{ asset('customer/js/particlerun.js') }}"></script>
    <script src="{{ asset('customer/js/main.js') }}"></script>
    <script src="{{ asset('customer/js/custom-swiper.js') }}"></script>
    <script src="{{ asset('customer/js/custom-nav.js') }}"></script>
    @yield('customPageJS')
    <script>
        $('#forgotPassword').on('click', function() {
            $('#loginModal').modal("hide")
            $('#forgotPasswordModal').modal("show")
        })
        $(document).ready(function() {
            var response = <?php echo json_encode(session('response')); ?>;
            if (response !== null) {
                if (response.message == 'Error') {
                    $('#loginModal').modal("show")
                } else if (response.message == 'Registration Error') {
                    $('#registerModal').modal("show")
                }
            }
        })
    </script>





</body>
