<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Preconnect / DNS Prefetch to speed up third-party connections -->
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
    <link rel="preconnect" href="https://chat.mix-chat.com" crossorigin>
    <link rel="preconnect" href="https://s3.wasabisys.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="//www.googletagmanager.com">
    <link rel="dns-prefetch" href="//chat.mix-chat.com">
    <link rel="dns-prefetch" href="//s3.wasabisys.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    {{-- OG Tags --}}
    <meta property="og:title" content="{{ $generalSetting['tagline'] ?? 'Masaya Trip' }}">
    <meta property="og:description"
        content="{{ $generalSetting['meta_description'] ??
            'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!' }}">
    {{-- <meta property="og:image" content="https://example.com/job-image.jpg">
    <meta property="og:url" content="https://example.com"> --}}

    {{-- <title>@yield('title', 'Masaya Trip')</title> --}}
    <title>{{ $generalSetting['site_name'] ?? 'Masaya Trip' }}</title>
    {{-- <meta name="description" content="@yield('meta_description', 'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!')"> --}}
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

    {{-- ===== ULTRA-CRITICAL CSS (Above-the-fold - Minimal) ===== --}}
    <style>
        /* Critical: Layout shift prevention only */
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

        /* Critical: Header layout prevention */
        .header_menu {
            position: relative;
            z-index: 1000;
        }

        /* Critical: Hero layout prevention */
        .hero {
            position: relative;
            width: 100%;
        }

        .hero-video {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        /* Critical: Hide preloader after load */
        .loaded #preloader {
            display: none;
        }

        /* Critical: Basic visibility */
        .main_header_area, .navbar, .search-container {
            opacity: 1;
            visibility: visible;
        }
    </style>

    {{-- ===== PRELOAD CRITICAL RESOURCES ===== --}}
    <link rel="preload" href="{{ asset('customer/css/bootstrap.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('customer/css/style.css') }}" as="style">
    <link rel="preload" href="{{ asset('customer/js/jquery-3.5.1.min.js') }}" as="script">

    {{-- ===== NON-BLOCKING CSS LOAD ===== --}}
    <link rel="stylesheet" href="{{ asset('customer/css/bootstrap.min.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('customer/css/style.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('customer/css/plugin.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('customer/css/giftvoucher.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('css/cookiealert.css') }}" media="print" onload="this.media='all'">


    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build-root')
    @yield('customPageCSS')

    <style>
        *{
            scroll-behavior: unset !important;
        }
    </style>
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
    // Defer chat widget until user interaction for better performance
    let chatLoaded = false;
    function loadChatWidget() {
        if (chatLoaded) return;
        chatLoaded = true;
        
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
    }
    
    // Load chat after first user interaction (scroll, click, or touch)
    window.addEventListener('scroll', loadChatWidget, { once: true, passive: true });
    window.addEventListener('click', loadChatWidget, { once: true });
    window.addEventListener('touchstart', loadChatWidget, { once: true, passive: true });
    
    // Fallback: Load after 5 seconds if no interaction
    setTimeout(loadChatWidget, 5000);
 </script>
{{-- End Cookie Alert --}}
<script src={{asset('js/cookiealert.js')}} defer></script>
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
{{-- Critical scripts without defer for carousel and inline code --}}
<script src="{{ asset('customer/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('customer/js/bootstrap.min.js') }}"></script>
{{-- Non-critical scripts with defer --}}
<script src="{{ asset('customer/js/particles.js') }}" defer></script>
<script src="{{ asset('customer/js/particlerun.js') }}" defer></script>
@yield('jsPlugin')
<script src="{{ asset('customer/js/main.js') }}" defer></script>
<script src="{{ asset('customer/js/custom-swiper.js') }}" defer></script>
<script src="{{ asset('customer/js/custom-nav.js') }}" defer></script>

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

        $('contact-submit-btn').click(function() {
            alert('hello');
        })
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
