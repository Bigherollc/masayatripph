<?php $__env->startSection('title', 'Dashboard - Hotel'); ?>

<?php $__env->startSection('customPageCSS'); ?>
     <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-dashboards'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Dashboard</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotel Dashboard</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                <!-- end page title end breadcrumb -->
                <div id="app-dashboard">
                    <hotel-dashboard/>
                </div>
            </div><!-- container -->


        </div>
        <!-- end page content -->
    </div>


<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/js/app.js', 'build-dashboards'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dashboard/resources/views/hotel.blade.php ENDPATH**/ ?>