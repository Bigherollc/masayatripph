<?php $__env->startSection('title', config('app.name').' - Edit Post'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="page-content-tab">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(route('community.category.index')); ?>">Posts</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Edit Post</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">Edit Post</h4>
                    </div>
                </div>
            </div>

            <div class="row pb-4">
                <div class="col d-flex justify-content-end">
                    <a href="<?php echo e(route('community.category.index')); ?>" class="btn btn-primary">Back</a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <small>Edit the details of the Category below.</small>
                        </div>
                        <div class="card-body">
                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('community::category-form', ['category' => $category]);

$__html = app('livewire')->mount($__name, $__params, 'lw-2996874461-0', $__slots ?? [], get_defined_vars());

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

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Community/resources/views/category/edit.blade.php ENDPATH**/ ?>