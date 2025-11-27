

<div class="row">
    <div class="col-md-4 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-12">
        <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
    <div class="col-12">
        

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive dash-social">
                            <table id="usersTable" class="table">
                                <thead class="thead-light">
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile No</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr><!--end tr-->
                                </thead>
                                <tbody>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($employee->employee_id); ?></td>
                                            <td><?php echo e($employee->name); ?></td>
                                            <td><?php echo e($employee->email); ?></td>
                                            <td><?php echo e($employee->mobile_number); ?></td>
                                            <td><?php echo e($employee->role_name); ?></td>
                                            <td>
                                                <!--[if BLOCK]><![endif]--><?php if($employee->status == 1): ?>
                                                  <span style="color: green">Activated</span>
                                                <?php else: ?>
                                                  <span style="color: red">Deactivated</span>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                            </td>
                                            <td><?php echo e(date('F j, Y g:i a ', strtotime($employee->created_at))); ?></td>
                                            <!--[if BLOCK]><![endif]--><?php if(auth()->guard('admin')->user()->hasRole('Super Admin')
                                                || auth()->guard('admin')->user()->hasRole('Admin')
                                                || auth()->guard('admin')->user()->hasRole('Super-admin')
                                                ): ?>
                                            <td>
                                                <input type="hidden" id="employee_<?php echo e($employee->id); ?>_name" value="<?php echo e($employee->name); ?>">
                                                <input type="hidden" id="employee_<?php echo e($employee->id); ?>_deactivate_action" value="<?php echo e(route('admin.employees.deactivate', ['id' => $employee->id])); ?>">
                                                <input type="hidden" id="employee_<?php echo e($employee->id); ?>_activate_action" value="<?php echo e(route('admin.employees.activate', ['id' => $employee->id])); ?>">
                                                <input type="hidden" id="employee_<?php echo e($employee->id); ?>_reset_action" value=<?php echo e("/user/reset/".$employee->id); ?>>
                                                <input type="hidden" id="employee_<?php echo e($employee->id); ?>_delete_action" value="<?php echo e(route('admin.employees.destroy', ['id' => $employee->id])); ?>">
                                                <input type="hidden" id="employee_<?php echo e($employee->id); ?>_type" value="User">
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo e(route('admin.employees.edit', $employee->id)); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit Employee"></i></a>
                                                </div>
                                                <!--[if BLOCK]><![endif]--><?php if($employee->status): ?>
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" onclick="deactivateEmployee(<?php echo e($employee->id); ?>)" data-target="#deactivateModal" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate Employee"></i></a>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" onclick="activateEmployee(<?php echo e($employee->id); ?>)" data-target="#activateModal<?php echo e($employee->id); ?>" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate Employee"></i></a>
                                                    </div>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" onclick="resetEmployee(<?php echo e($employee->id); ?>)" data-target="#resetModal" type="button" class="mr-2"><i class="fas fa-key text-info font-16" title="Reset Employee"></i></a>
                                                </div>
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" onclick="deleteEmployee(<?php echo e($employee->id); ?>)" data-target="#deleteModal" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete Employee"></i></a>
                                                </div>
                                            </td>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </tr><!--end tr-->

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <!-- Showing Results Info -->
                                <div>
                                    <span class="text-muted">Showing <?php echo e($data->firstItem()); ?> to <?php echo e($data->lastItem()); ?> of <?php echo e($data->total()); ?> results</span>
                                </div>
                                <!-- Pagination and Per Page Controls -->
                                <div class="d-flex align-items-center gap-3">
                                    <!-- Per Page Dropdown -->
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                                        <select wire:model.live="perPage" id="perPage"
                                            class="form-control form-control-sm"
                                            style="width: auto;">
                                            <option value="5">5</option>
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                    <!-- Pagination Arrows -->
                                    <nav>
                                        <ul class="pagination mb-0" style="gap: 10px;">
                                            <li>
                                                <a href="#"
                                                    wire:click.prevent="setPage(1)"
                                                    class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &laquo;
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#"
                                                    wire:click.prevent="previousPage"
                                                    class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &lsaquo;
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#"
                                                    wire:click.prevent="nextPage"
                                                    class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &rsaquo;
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#"
                                                    wire:click.prevent="setPage(<?php echo e($data->lastPage()); ?>)"
                                                    class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &raquo;
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            
                            <?php echo $__env->make('modals.deactivateCustom', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php echo $__env->make('modals.activateCustom', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php echo $__env->make('modals.deleteCustom', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php echo $__env->make('modals.resetPasswordCustom', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            
                        </div>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->
        </div><!--end row-->
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Admin/resources/views/livewire/employee/list-employee.blade.php ENDPATH**/ ?>