<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
    <link rel="dns-prefetch" href="https://chat.mix-chat.com">
    <link rel="dns-prefetch" href="https://www.google-analytics.com">

    
    <meta property="og:title" content="<?php echo e($generalSetting['tagline'] ?? 'Masaya Trip'); ?>">
    <meta property="og:description"
        content="<?php echo e($generalSetting['meta_description'] ??
            'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!'); ?>">

    <title><?php echo e($generalSetting['site_name'] ?? 'Masaya Trip'); ?></title>
    <meta name="description"
        content="<?php echo e($generalSetting['meta_description'] ??
            'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!'); ?>">
    <meta name="keywords" content="<?php echo e($generalSetting['meta_tags'] ?? 'Tour, Travel, Masaya Trip PH'); ?>">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>



    <!-- Favicon -->
    <?php if(isset($generalSetting) && !empty($generalSetting['favicon'])): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo e(\App\Services\StorageService::getTemporaryUrl($generalSetting['favicon'])); ?>">
    <?php else: ?>
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(URL::asset('images/masaya-favicon.png')); ?>">
    <?php endif; ?>

    <!-- CSS - Preload critical, defer non-critical -->
    <link rel="preload" href="<?php echo e(asset('customer/css/bootstrap.min.css')); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?php echo e(asset('customer/css/bootstrap.min.css')); ?>"></noscript>
    
    <link rel="stylesheet" href="<?php echo e(asset('customer/css/style.css')); ?>">
    
    <link rel="preload" href="<?php echo e(asset('customer/css/plugin.css')); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?php echo e(asset('customer/css/plugin.css')); ?>"></noscript>
    
    <link rel="preload" href="<?php echo e(asset('customer/css/giftvoucher.css')); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?php echo e(asset('customer/css/giftvoucher.css')); ?>"></noscript>
    
    <!-- Font Awesome - Use subset or defer -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"></noscript>
    
    <link rel="preload" href="<?php echo e(asset('css/cookiealert.css')); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?php echo e(asset('css/cookiealert.css')); ?>"></noscript>

    <?php echo $__env->yieldContent('customPageCSS'); ?>

    <style>
        *{
            scroll-behavior: unset !important;
        }
    </style>


</head>

<body>
<?php if (isset($component)) { $__componentOriginal84bc13f46ede078ae58666238de3da00 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal84bc13f46ede078ae58666238de3da00 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.loading','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('loading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal84bc13f46ede078ae58666238de3da00)): ?>
<?php $attributes = $__attributesOriginal84bc13f46ede078ae58666238de3da00; ?>
<?php unset($__attributesOriginal84bc13f46ede078ae58666238de3da00); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal84bc13f46ede078ae58666238de3da00)): ?>
<?php $component = $__componentOriginal84bc13f46ede078ae58666238de3da00; ?>
<?php unset($__componentOriginal84bc13f46ede078ae58666238de3da00); ?>
<?php endif; ?>
<!-- Preloader -->
<div id="preloader">
    <div id="status"></div>
</div>
<?php if (isset($component)) { $__componentOriginal115f0f10f008b95f284ff3f8b3b5bd67 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal115f0f10f008b95f284ff3f8b3b5bd67 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.development','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('development'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal115f0f10f008b95f284ff3f8b3b5bd67)): ?>
<?php $attributes = $__attributesOriginal115f0f10f008b95f284ff3f8b3b5bd67; ?>
<?php unset($__attributesOriginal115f0f10f008b95f284ff3f8b3b5bd67); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal115f0f10f008b95f284ff3f8b3b5bd67)): ?>
<?php $component = $__componentOriginal115f0f10f008b95f284ff3f8b3b5bd67; ?>
<?php unset($__componentOriginal115f0f10f008b95f284ff3f8b3b5bd67); ?>
<?php endif; ?>

<!-- Preloader Ends -->
<?php if(!Auth::user()): ?>
    <?php echo $__env->make('customer.login', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
<?php echo $__env->make('customer.language', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('customer.currency', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('customer.forgotPassword', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('customer.components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->yieldContent('content'); ?>

<?php echo $__env->make('customer.components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="alert text-center cookiealert" role="alert">
    <b>Cookies alert</b> &#x1F36A; We use cookies to ensure you get the best experience on our website. By continuing to use our website, you agree to use our cookies <a href="/privacy-policy" target="_blank">Learn more</a>

    <button type="button" class="btn btn-primary btn-sm acceptcookies">
        I Agree
    </button>
</div>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>



<script type='text/javascript'>
    // Defer chat widget loading
    window.addEventListener('load', function() {
        setTimeout(function() {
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
        }, 3000); // Load after 3 seconds
    });
</script>


<script src="<?php echo e(asset('js/cookiealert.js')); ?>" defer></script>


<?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js'], 'build-root'); ?>


<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            var script = document.createElement('script');
            script.async = true;
            script.src = 'https://www.googletagmanager.com/gtag/js?id=G-EM1YPLKZ85';
            document.head.appendChild(script);
            
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-EM1YPLKZ85');
        }, 2000); // Load after 2 seconds
    });
</script>


<script src="<?php echo e(asset('customer/js/jquery-3.5.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('customer/js/bootstrap.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('customer/js/plugin.js')); ?>" defer></script>

<?php echo $__env->yieldContent('jsPlugin'); ?>
<script src="<?php echo e(asset('customer/js/main.js')); ?>" defer></script>
<script src="<?php echo e(asset('customer/js/custom-swiper.js')); ?>" defer></script>
<script src="<?php echo e(asset('customer/js/custom-nav.js')); ?>" defer></script>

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

        // Profile dropdown (same animation as Masaya Plus)
        $("#masaya_profile").click(function(e) {
            e.stopPropagation();

            $("#masaya_profile_list").toggleClass("masaya_show");

            $(this).find(".profile-arrow").toggleClass("icon_rotate");
        });
    

    });

</script>
<?php echo $__env->yieldContent('customPageJS'); ?>

</body>

</html>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/components/layout.blade.php ENDPATH**/ ?>