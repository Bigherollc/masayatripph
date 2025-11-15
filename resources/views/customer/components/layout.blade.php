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
        <link rel="icon" type="image/x-icon" href="{{ \App\Services\StorageService::getTemporaryUrl($generalSetting['favicon']) }}">
    @else
        <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('images/masaya-favicon.png') }}">
    @endif

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('customer/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/plugin.css') }}">
    <link rel="stylesheet" href="{{ asset('customer/css/giftvoucher.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/cookiealert.css') }}">

    @yield('customPageCSS')

    <style>
        *{
            scroll-behavior: unset !important;
        }
    </style>

    {{-- WebP optimization script --}}
    <script>
        (function() {
            const APP_URL = '{{ env("APP_URL") }}';
            
            // Check if URL is local (relative or same domain)
            function isLocalImage(url) {
                if (!url) return false;
                // Relative URLs
                if (!url.startsWith('http://') && !url.startsWith('https://') && !url.startsWith('//')) return true;
                // Same domain URLs
                if (url.startsWith(APP_URL)) return true;
                if (url.startsWith(window.location.origin)) return true;
                return false;
            }
            
            // Replace image extension with WebP
            function replaceWithWebP(originalUrl) {
                if (!originalUrl || !isLocalImage(originalUrl)) return originalUrl;
                if (!originalUrl.match(/\.(jpg|jpeg|png)$/i)) return originalUrl;
                return originalUrl.replace(/\.(jpg|jpeg|png)$/i, '.webp');
            }
            
            // Process background images
            function processBackgroundImages() {
                document.querySelectorAll('[style*="background-image"]').forEach(element => {
                    if (element.dataset.webpProcessed) return;
                    
                    const style = element.getAttribute('style');
                    if (!style) return;
                    
                    const urlMatch = style.match(/background-image\s*:\s*url\s*\(['"]?([^'"\)]+)['"]?\)/);
                    
                    if (urlMatch && urlMatch[1]) {
                        const originalUrl = urlMatch[1].trim();
                        
                        if (isLocalImage(originalUrl) && originalUrl.match(/\.(jpg|jpeg|png)$/i)) {
                            const webpUrl = replaceWithWebP(originalUrl);
                            const newStyle = style.replace(originalUrl, webpUrl);
                            element.setAttribute('style', newStyle);
                            element.dataset.webpProcessed = 'true';
                        }
                    }
                });
            }
            
            // Process img tags
            function processImages() {
                document.querySelectorAll('img[src]').forEach(img => {
                    if (img.dataset.webpProcessed || img.parentElement.tagName === 'PICTURE') return;
                    
                    const originalSrc = img.getAttribute('src');
                    
                    if (isLocalImage(originalSrc) && originalSrc.match(/\.(jpg|jpeg|png)$/i)) {
                        const webpSrc = replaceWithWebP(originalSrc);
                        
                        // Create picture element
                        const picture = document.createElement('picture');
                        
                        // WebP source
                        const source = document.createElement('source');
                        source.srcset = webpSrc;
                        source.type = 'image/webp';
                        
                        // Clone original img as fallback
                        const fallbackImg = img.cloneNode(true);
                        fallbackImg.dataset.webpProcessed = 'true';
                        
                        // Build picture element
                        picture.appendChild(source);
                        picture.appendChild(fallbackImg);
                        
                        // Copy attributes
                        if (img.className) picture.className = img.className;
                        if (img.id) picture.id = img.id;
                        
                        // Replace
                        img.parentNode.replaceChild(picture, img);
                    }
                });
            }
            
            // Run immediately and on load
            function runProcessing() {
                processBackgroundImages();
                processImages();
            }
            
            // Execute multiple times to catch all images
            runProcessing();
            document.addEventListener('DOMContentLoaded', runProcessing);
            window.addEventListener('load', runProcessing);
            
            // Watch for dynamic content
            const observer = new MutationObserver(function(mutations) {
                let shouldProcess = false;
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if (node.tagName === 'IMG' || node.querySelector?.('img') || 
                                (node.style && node.style.backgroundImage)) {
                                shouldProcess = true;
                            }
                        }
                    });
                });
                if (shouldProcess) runProcessing();
            });
            
            if (document.body) {
                observer.observe(document.body, { childList: true, subtree: true });
            } else {
                document.addEventListener('DOMContentLoaded', function() {
                    observer.observe(document.body, { childList: true, subtree: true });
                });
            }
        })();
    </script>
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

{{-- Load Vite assets last to avoid Alpine.js conflicts --}}
@vite(['resources/css/app.css', 'resources/js/app.js'], 'build-root')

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
<script src="{{ asset('customer/js/plugin.js') }}" defer></script>
<script src="{{ asset('customer/js/particles.js') }}"></script>
<script src="{{ asset('customer/js/particlerun.js') }}"></script>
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
