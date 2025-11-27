<?php $__env->startSection('title', config('app.name').' - Community'); ?>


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
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('community.index')); ?>">Community</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Post List</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Community Post List</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="<?php echo e(route('community.create')); ?>" class="btn btn-primary">Add New Post</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small>Below are the details of Posts.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('community::post-manager', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-3949037909-0', $__slots ?? [], get_defined_vars());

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


<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Community/resources/views/admin/index.blade.php ENDPATH**/ ?>