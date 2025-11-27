<?php $__env->startSection('title', 'Hotels'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-hotel'); ?>
<?php $__env->stopSection(); ?>

<?php
$userPermissions = [];
if(Auth::user()->hasPermissionTo('hotel management list'))
{
    $userPermissions[] = 'hotel management list';
}

if(Auth::user()->hasPermissionTo('hotel management create'))
{
    $userPermissions[] = 'hotel management create';
}

if(Auth::user()->hasPermissionTo('hotel management update'))
{
    $userPermissions[] = 'hotel management update';
}

if(Auth::user()->hasPermissionTo('hotel management update status'))
{
    $userPermissions[] = 'hotel management update status';
}

if(Auth::user()->hasPermissionTo('hotel management delete'))
{
    $userPermissions[] = 'hotel management delete';
}

?>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item active">List of Hotels</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotels</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col">
                        <div id="app-hotels">                            
                            <hotel-admin 
                                :user="<?php echo e(json_encode(Auth::user())); ?>" 
                                :columns="<?php echo e(json_encode($columns)); ?>"
                                :user-permissions="<?php echo e(json_encode($userPermissions)); ?>"
                                :property-types="<?php echo e(json_encode($propertyTypes)); ?>"
                            />
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-hotel'); ?>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/admin/hotel.blade.php ENDPATH**/ ?>