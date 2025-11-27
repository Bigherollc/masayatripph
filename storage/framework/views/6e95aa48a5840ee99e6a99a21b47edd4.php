<?php $__env->startSection('title', 'Masaya - Add Hotel'); ?>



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
                                </ol>
                            </div>
                            <h4 class="page-title current-tab">Create Hotel</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row mb-2">
                    <div class="col-12">
                        <div class="mb-0 float-left">
                            <a href="/hotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back to Hotels</span></a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('hotel::hotel-admin-form', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-2933866831-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/hotel/create/index.blade.php ENDPATH**/ ?>