<?php $__env->startSection('title', 'Hotel - Room'); ?>

<?php $__env->startSection('customPageCSS'); ?>
<?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-room'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
   <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-room'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <div class="page-wrapper"  id="room-app">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <room-rate-layout :hotel="<?php echo e(json_encode($hotel)); ?>">

                </room-rate-layout>
                <!-- Page-Title -->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/roomDetails/index.blade.php ENDPATH**/ ?>