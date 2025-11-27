<?php $__env->startSection('title', 'Dashboard - Hotel'); ?>

<?php $__env->startSection('customPageCSS'); ?>
     <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-dashboards'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <div id="app-dashboard">
                    <!-- Page-Title -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box flex justify-content-between align-content-center">
                                <h4 class="page-title">Dashboard</h4>
                                <filters />
                            </div><!--end page-title-box-->
                        </div><!--end col-->
                    </div>
                    <!-- end page title end breadcrumb -->
                    
                    <dashboard />
                </div>
            </div><!-- container -->


        </div>
        <!-- end page content -->
    </div>


<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/js/app.js', 'build-dashboards'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dashboard/resources/views/index.blade.php ENDPATH**/ ?>