<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- OG Tags --}}
    <meta property="og:title" content="{{ $generalSetting['tagline'] ?? 'Masaya Trip' }}">
    <meta property="og:description"
        content="{{ $generalSetting['meta_description'] ?? 'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!' }}">
    <title>{{ $generalSetting['site_name'] ?? 'Masaya Trip' }}</title>
    <meta name="description"
        content="{{ $generalSetting['meta_description'] ?? 'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!' }}">
    <meta name="keywords" content="{{ $generalSetting['meta_tags'] ?? 'Tour, Travel, Masaya Trip PH' }}">

    @livewireStyles


    @if (isset($generalSetting) && !empty($generalSetting['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ Storage::disk('wasabi')->temporaryUrl($generalSetting['favicon'], now()->addHour()) }}">
    @else
        <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('images/masaya-favicon.png') }}">
    @endif

    <link rel="preload" href="{{ asset('customer/css/bootstrap.min.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('customer/css/bootstrap.min.css') }}"></noscript>

    <link rel="preload" href="{{ asset('customer/css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('customer/css/style.css') }}"></noscript>

    <link href="{{ asset('customer/css/plugin.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('customer/css/giftvoucher.css') }}" rel="stylesheet" type="text/css">

    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"></noscript>

    <link rel="stylesheet" href="{{ asset('css/cookiealert.css') }}" type="text/css">

    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build-root')
    @yield('customPageCSS')

    <style>
        /* This style block should be minimal and ONLY contain critical CSS and necessary overrides */
        * {
            scroll-behavior: unset !important;
        }
    </style>
</head>

<body>
<x-loading />
<div id="preloader">
    <div id="status"></div>
</div>
<x-development />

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

<script src="{{ asset('customer/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('customer/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('customer/js/main.js') }}"></script>
@yield('jsPlugin')


<script>
    // This logic ensures the loader hides only after ALL resources (including images) are loaded.
    // This is typically the logic found in main.js, now running synchronously.
    $(window).on('load', function() {
        $('#status').fadeOut();
        $('#preloader').delay(350).fadeOut('slow');
        $('body').delay(350).css({'overflow': 'visible'});
    });
</script>


<script type='text/javascript' defer>
    // MixDesk chat script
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

<script defer src={{asset('js/cookiealert.js')}}></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-EM1YPLKZ85"></script>
<script defer>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-EM1YPLKZ85');
</script>

<script defer src="{{ asset('customer/js/particles.js') }}"></script>
<script defer src="{{ asset('customer/js/particlerun.js') }}"></script>
<script defer src="{{ asset('customer/js/custom-swiper.js') }}"></script>
<script defer src="{{ asset('customer/js/custom-nav.js') }}"></script>

<script defer>
    $('#forgotPassword').on('click', function() {
        $('#loginModal').modal("hide")
        $('#forgotPasswordModal').modal("show")
    })
    // NOTE: This $(document).ready() block uses jQuery and needs to run AFTER jQuery loads.
    // By keeping it deferred, it runs after the DOM is ready and after the non-deferred jQuery is available.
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
