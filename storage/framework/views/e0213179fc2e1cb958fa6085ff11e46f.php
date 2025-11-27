<?php $__env->startSection('title', config('app.name').' - Admin'); ?>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Employees</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Employees</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="<?php echo e(route('admin.employees.create')); ?>" class="btn btn-primary">Add New</a>
                    </div>
                </div>
                <div class="row">

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the list of employees.</small>
                                  </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('admin::list-employee', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-1367367128-0', $__slots ?? [], get_defined_vars());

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

<?php $__env->startSection('customPageJS'); ?>
<script>
    function deactivateEmployee(id){
        const name = $('#employee_' + id + '_name').val();
        const action = $('#employee_' + id + '_deactivate_action').val();
        const type = $('#employee_' + id + '_type').val();

        // Set the form action
        $('#deactivateForm').attr('action', action);

        // Set modal title and heading
        $('#deactivateModal .modal-title').text('Deactivate ' + type);
        $('#deactivateModal .heading').text('Are you sure you want to deactivate ' + name + '?');
    }

    function activateEmployee(id){
        const name = $('#employee_' + id + '_name').val();
        const action = $('#employee_' + id + '_activate_action').val();
        const type = $('#employee_' + id + '_type').val();

        // Set the form action
        $('#activateForm').attr('action', action);

        // Set modal title and heading
        $('#activateModal .modal-title').text('Activate ' + type);
        $('#activateModal .heading').text('Are you sure you want to activate ' + name + '?');
    }

    function deleteEmployee(id){
        const name = $('#employee_' + id + '_name').val();
        const action = $('#employee_' + id + '_delete_action').val();
        const type = $('#employee_' + id + '_type').val();

        // Set the form action
        $('#deleteForm').attr('action', action);

        // Set modal title and heading
        $('#deleteModal .modal-title').text('Delete ' + type);
        $('#deleteModal .heading').text('Are you sure you want to delete ' + name + '?');
    }

    function resetEmployee(id){
        const name = $('#employee_' + id + '_name').val();
        const action = $('#employee_' + id + '_reset_action').val();

        // Set the form action
        $('#resetForm').attr('action', action);

        // Set modal title and heading
        $('#resetModal .modal-title').text('Reset password for ' + type);
        $('#resetModal .heading').text('Are you sure you want to reset password for' + name + '?');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Admin/resources/views/employees/index.blade.php ENDPATH**/ ?>