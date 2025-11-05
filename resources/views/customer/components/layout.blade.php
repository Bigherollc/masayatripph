<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- OG Tags --}}
    <meta property="og:title" content="{{ $generalSetting['tagline'] ?? 'Masaya Trip' }}">
    <meta property="og:description"
        content="{{ $generalSetting['meta_description'] ??
            'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!' }}">

    <title>{{ $generalSetting['site_name'] ?? 'Masaya Trip' }}</title>
    <meta name="description"
        content="{{ $generalSetting['meta_description'] ??
            'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!' }}">
    <meta name="keywords" content="{{ $generalSetting['meta_tags'] ?? 'Tour, Travel, Masaya Trip PH' }}">

    @livewireStyles

    <!-- Favicon -->
    @if (isset($generalSetting) && !empty($generalSetting['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ Storage::disk('wasabi')->temporaryUrl($generalSetting['favicon'], now()->addHour()) }}">
    @else
        <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('images/masaya-favicon.png') }}">
    @endif

    {{-- ===== CRITICAL CSS (Above-the-fold) ===== --}}
    <style>
        /* Critical layout and above-the-fold styles */
        .main_header_area, .header_menu, .navbar, .hero, .hero-video, .search-container {
            opacity: 1;
            visibility: visible;
        }

        /* Header critical styles */
        .header_menu {
            z-index: 1000;
        }
        .navbar-brand img {
            height: 3.7rem;
            max-width: 100%;
        }
        .custom-nav-item {
            color: black !important;
            font-size: 14px !important;
        }

        /* Hero section critical styles */
        .hero {
            position: relative;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 60px;
        }
        .hero-video {
            position: relative;
            height: 70vh;
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .hero-video video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .hero-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 5;
            max-width: 720px;
        }
        .search-container {
            z-index: 10 !important;
            margin-top: 16px;
        }

        /* Search form critical styles */
        .customInput {
            border: 1px solid #dcdcdc !important;
            height: 56.1px !important;
            display: flex;
            align-items: center;
        }
        .customInput:focus {
            border: 1px solid #F614CD !important;
            outline: none;
        }

        /* Loading state */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Basic typography and colors */
        .theme { color: #F614CD; }
        .text-dark { color: #000; }
        .text-white { color: #fff; }
        .bg-theme { background-color: #F614CD; }

        /* Hide video on mobile */
        @media screen and (max-width: 768px) {
            .hero-video { display: none; }
        }

        @media (min-width: 992px) {
            .hero {
                height: 70vh;
                margin-bottom: 120px;
            }
            .search-container {
                margin-top: 0;
                position: absolute;
                top: 100%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
        }

        /* Ensure scroll behavior */
        * { scroll-behavior: unset !important; }
    </style>

    {{-- ===== DEFERRED CSS (Non-critical) ===== --}}
    {{-- Bootstrap --}}
    <link rel="preload" href="{{ asset('customer/css/bootstrap.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('customer/css/bootstrap.min.css') }}"></noscript>

    {{-- Main Styles --}}
    <link rel="preload" href="{{ asset('customer/css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('customer/css/style.css') }}"></noscript>

    {{-- Plugin Styles --}}
    <link rel="preload" href="{{ asset('customer/css/plugin.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('customer/css/plugin.css') }}"></noscript>

    {{-- Gift Voucher Styles --}}
    <link rel="preload" href="{{ asset('customer/css/giftvoucher.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('customer/css/giftvoucher.css') }}"></noscript>

    {{-- Font Awesome --}}
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"></noscript>

    {{-- Cookie Alert --}}
    <link rel="preload" href="{{ asset('css/cookiealert.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('css/cookiealert.css') }}"></noscript>

    {{-- Vite assets with preload --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build-root')

    {{-- Additional non-critical styles --}}
    <style>
        /* These styles can load after initial render */
        .trending, .destination-card, .trend-item, .footer-upper, .footer-copyright {
            opacity: 1;
        }

        .destination-card {
            position: relative;
            width: 100%;
            height: 30rem;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .trend-item {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .rating .fa-star.checked { color: #ffbc00; }
        .rating .fa-star { color: gray; }

        @media (max-width: 768px) {
            .destination-card { height: 20rem; }
        }
    </style>

    @yield('customPageCSS')
</head>

<body>
<x-loading />
<!-- Preloader -->
<div id="preloader">
    <div id="status"></div>
</div>
<x-development />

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

<div class="alert text-center cookiealert" role="alert">
    <b>Cookies alert</b> &#x1F36A; We use cookies to ensure you get the best experience on our website. By continuing to use our website, you agree to use our cookies <a href="/privacy-policy" target="_blank">Learn more</a>

    <button type="button" class="btn btn-primary btn-sm acceptcookies">
        I Agree
    </button>
</div>
@livewireScripts

{{-- <script>
    (function (w, d, e, x) {
    w[e] = function () {
        w.cbk = w.cbk || [];
        w.cbk.push(arguments);
    };
    x = d.createElement('script');
    x.async = true;
    x.id = 'zhichiScript';
    x.src = 'https://sg.sobot.io/chat/frame/v6/entrance.js?sysnum=0c9602d16bab49f3b5f8f859e0fca63a';
    d.body.appendChild(x);
})(window, document, 'zc');
</script> --}}

<script type='text/javascript'>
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
 </script>
{{-- End Cookie Alert --}}
<script src={{asset('js/cookiealert.js')}}></script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-EM1YPLKZ85"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-EM1YPLKZ85');
</script>

{{-- <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"></script> --}}
<script src="{{ asset('customer/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('customer/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('customer/js/particles.js') }}"></script>
<script src="{{ asset('customer/js/particlerun.js') }}"></script>
@yield('jsPlugin')
<script src="{{ asset('customer/js/main.js') }}"></script>
<script src="{{ asset('customer/js/custom-swiper.js') }}"></script>
<script src="{{ asset('customer/js/custom-nav.js') }}"></script>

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

    // Mobile View: Script for showing the navigation
    $(document).ready(function() {
        $(".masaya_menu").click(function() {
            $("#masaya_list").toggleClass('masaya_show');
        });

        $(".masaya_menu").click(function() {
            $(".icon-arrow-down").toggleClass('icon_rotate');
        });

        $("#toggle_nav").click(function() {
            $("#mobile_nav").toggleClass('active');
        });

        $(".close_button").click(function() {
            $("#mobile_nav").toggleClass('active');
        });

    });

</script>
@yield('customPageJS')

</body>

</html>
