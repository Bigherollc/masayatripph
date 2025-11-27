<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title><?php echo $__env->yieldContent('title'); ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="<?php echo e(URL::asset('images/masaya-favicon.png')); ?>">

        <!-- App css -->
        <link href="<?php echo e(URL::asset('assets/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo e(URL::asset('assets/css/jquery-ui.min.css')); ?>" rel="stylesheet">
        <link href="<?php echo e(URL::asset('assets/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo e(URL::asset('assets/css/metisMenu.min.css')); ?>" rel="stylesheet" type="text/css" />
        <link href="<?php echo e(URL::asset('assets/css/app.css')); ?>" rel="stylesheet" type="text/css" />

        <?php echo $__env->yieldContent('headerStyle'); ?>
    </head>
<?php $__env->startSection('body'); ?>
<?php echo $__env->yieldSection(); ?>
    <body class="account-body accountbg">

        <!-- content -->
        <?php echo $__env->yieldContent('content'); ?>

        <!-- jQuery  -->
        <script src="<?php echo e(URL::asset('assets/js/jquery.min.js')); ?>"></script>
        <script src="<?php echo e(URL::asset('assets/js/jquery-ui.min.js')); ?>"></script>
        <script src="<?php echo e(URL::asset('assets/js/bootstrap.bundle.min.js')); ?>"></script>
        <script src="<?php echo e(URL::asset('assets/js/metismenu.min.js')); ?>"></script>
        <script src="<?php echo e(URL::asset('assets/js/waves.js')); ?>"></script>
        <script src="<?php echo e(URL::asset('assets/js/feather.min.js')); ?>"></script>
        <script src="<?php echo e(URL::asset('assets/js/jquery.slimscroll.min.js')); ?>"></script>        

        <!-- App js -->
        <script src="<?php echo e(URL::asset('assets/js/app.js')); ?>"></script>
        <?php echo $__env->yieldContent('customPageJS'); ?>
    </body>

</html><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/layouts/guest.blade.php ENDPATH**/ ?>