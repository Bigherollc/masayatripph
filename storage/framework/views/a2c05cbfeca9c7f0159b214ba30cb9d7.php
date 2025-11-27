<?php $__env->startSection('title', config('app.name').' - Membership Users'); ?>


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Membership</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Membership Users</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Membership Users</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="<?php echo e(route('admin.membership.users.create')); ?>" class="btn btn-primary">Add New</a>
                    </div>
                </div>
                <div class="row">

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the list of membership users.</small>
                                  </div>
                              </div>
                            </div>

                            <div class="card-body">
                                <div class="d-flex justify-content-end mb-3">
                                <!-- Export Transaction Button -->
                                <a href="/admin/membership/user/export" class="btn btn-secondary px-4">
                                    <i class="mdi mdi-export mr-2"></i>Export Membership Users
                                </a>
                            </div>
                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('membership::list-membership-user', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-2727485999-0', $__slots ?? [], get_defined_vars());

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

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/membership-user/index.blade.php ENDPATH**/ ?>