<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Network performance: preconnect to common CDNs -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    <!-- App favicon -->
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('images/masaya-favicon.png')); ?>">
    <?php echo $__env->yieldContent('headerStyle'); ?>

    <!-- App css -->
    <link href="<?php echo e(URL::asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(URL::asset('assets/css/jquery-ui.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(URL::asset('assets/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(URL::asset('assets/css/metisMenu.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(URL::asset('assets/css/app.min.css')); ?>" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js'], 'build-root'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/navigation.css', 'resources/js/navigation.js'], 'build-root'); ?>

    
    <?php echo $__env->yieldContent('customPageCSS'); ?>
    <?php echo $__env->yieldPushContent('css'); ?>

    <link href=<?php echo e(asset('assets/css/app.css')); ?> rel="stylesheet" type="text/css" />
    <style>
        .email-preview * {
            all: unset !important;
            all: initial !important;
            all: revert !important;
        }
    </style>
</head>

<body class="<?php echo $__env->yieldContent('customBodyClass'); ?>">

    <?php if($pageType != 'noHeader'): ?>
        <?php echo $__env->make('partials.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <!-- content -->
    <?php echo $__env->yieldContent('content'); ?>


    <!-- jQuery  -->
    <script src="<?php echo e(URL::asset('assets/js/jquery.min.js')); ?>" ></script>
    <script src="<?php echo e(URL::asset('assets/js/jquery-ui.min.js')); ?>" defer></script>
    <script src="<?php echo e(URL::asset('assets/js/bootstrap.bundle.min.js')); ?>" defer></script>
    <script src="<?php echo e(URL::asset('assets/js/metismenu.min.js')); ?>" defer></script>
    <script src="<?php echo e(URL::asset('assets/js/waves.js')); ?>" defer></script>
    <script src="<?php echo e(URL::asset('assets/js/feather.min.js')); ?>" defer></script>
    <script src="<?php echo e(URL::asset('assets/js/jquery.slimscroll.min.js')); ?>" defer></script>
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts" defer></script>

    <!-- Chart Script -->
    <script src="https://masayatrip.com/vendor/livewire-charts/app.js"></script>
    <!-- footerScript -->
    <?php echo $__env->yieldContent('customPageJS'); ?>
    <?php echo $__env->yieldPushContent('js'); ?>

    <!-- App js -->
    <script src="<?php echo e(URL::asset('assets/js/app.js')); ?>" defer></script>
</body>

</html>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/layout.blade.php ENDPATH**/ ?>