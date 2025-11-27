<?php $__env->startSection('title', config('app.name').' - Edit Coupon Category'); ?>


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
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('coupon.category.index')); ?>">Coupon Category</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);"><?php echo e($category['name']); ?></a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Coupon Category - <?php echo e($category['name']); ?></h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="<?php echo e(route('coupon.category.index')); ?>" class="btn btn-primary">Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small>Below are the details of coupon.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('coupon::coupon-category-form', ['category' => $category]);

$__html = app('livewire')->mount($__name, $__params, 'lw-1373345687-0', $__slots ?? [], get_defined_vars());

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
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Coupon/resources/views/admin/category/edit.blade.php ENDPATH**/ ?>