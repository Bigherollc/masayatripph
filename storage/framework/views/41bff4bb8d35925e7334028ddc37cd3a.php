<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
    <link rel="dns-prefetch" href="https://chat.mix-chat.com">
    <link rel="dns-prefetch" href="https://www.google-analytics.com">

    <title><?php echo $__env->yieldContent('title', 'Masaya Trip'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!'); ?>">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(URL::asset('images/masaya-favicon.png')); ?>">
    <!-- Bootstrap core CSS -->
    <link href="<?php echo e(asset('customer/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css">
    <!--Custom CSS-->
    <link href="<?php echo e(asset('customer/css/style.css')); ?>" rel="stylesheet" type="text/css">
    <!--Plugin CSS-->
    <link href="<?php echo e(asset('customer/css/plugin.css')); ?>" rel="stylesheet" type="text/css">

    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
    <!-- Latest version of Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="<?php echo e(asset('customer/fonts/line-icons.css')); ?>" type="text/css">

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


    <?php echo $__env->yieldContent('customPageCSS'); ?>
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

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>


    
    <script type='text/javascript'>
        // Defer chat widget loading
        console.log('MasayaPoints layout - Chat widget script loading...');
        window.addEventListener('load', function() {
            console.log('MasayaPoints layout - Page loaded, initializing chat widget...');
            setTimeout(function() {
                console.log('MasayaPoints layout - Executing chat widget initialization...');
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
                console.log('MasayaPoints layout - Chat widget initialized');
            }, 3000); // Load after 3 seconds
        });
    </script>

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

    
    <script src="<?php echo e(asset('customer/js/jquery-3.5.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/particles.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/particlerun.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/plugin.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/main.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/custom-swiper.js')); ?>"></script>
    <script src="<?php echo e(asset('customer/js/custom-nav.js')); ?>"></script>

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
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/MasayaPoints/resources/views/layouts/master.blade.php ENDPATH**/ ?>