<div>
    <!-- Flash Messages -->
    <!--[if BLOCK]><![endif]--><?php if(session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <?php if(session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- Header with Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1>Restaurant Personnel Management</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- View Mode Tabs -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <!-- Filters -->
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input wire:model.live="search" type="text" class="form-control" id="search" 
                           placeholder="Search users or restaurants...">
                </div>
                
                <div class="col-md-2">
                    <label for="filterRole" class="form-label">Role</label>
                    <select wire:model.live="filterRole" class="form-control" id="filterRole">
                        <option value="">All Roles</option>
                        <option value="manager">Manager</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="filterStatus" class="form-label">Status</label>
                    <select wire:model.live="filterStatus" class="form-control" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="filterRestaurant" class="form-label">Restaurant</label>
                    <select wire:model.live="filterRestaurant" class="form-control" id="filterRestaurant">
                        <option value="">All Restaurants</option>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($restaurant->id); ?>"><?php echo e($restaurant->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Personnel Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Personnel List</h5>
            <button wire:click="openCreateModal" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Create New Staff
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">User</th>
                            <th class="border-0">Restaurant</th>
                            <th class="border-0">Role</th>
                            <th class="border-0">Joined Date</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Primary</th>
                            <th class="border-0">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $personnel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr style="border-bottom: 1px solid #dee2e6;">
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-bold"><?php echo e($person->firstName); ?> <?php echo e($person->lastName); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="text-dark"><?php echo e($person->restaurants->first()->name ?? 'N/A'); ?></span>
                                </td>
                                <td class="py-3">
                                    <!--[if BLOCK]><![endif]--><?php if($person->role === 'manager'): ?>
                                        <span class="badge bg-primary text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Manager</span>
                                    <?php elseif($person->role === 'staff'): ?>
                                        <span class="badge bg-info text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Staff</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;"><?php echo e(ucfirst($person->role)); ?></span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </td>
                                <td class="py-3">
                                    <span class="text-muted"><?php echo e($person->joined_date->format('M j, Y')); ?></span>
                                </td>
                                <td class="py-3">
                                    <!--[if BLOCK]><![endif]--><?php if($person->is_active): ?>
                                        <span class="badge bg-success text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Inactive</span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </td>
                                <td class="py-3">
                                    <!--[if BLOCK]><![endif]--><?php if($person->is_primary): ?>
                                        <span class="badge bg-warning text-dark fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; background-color: #ffc107 !important;">Primary</span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </td>
                                <td class="py-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <button wire:click="openEditModal(<?php echo e($person->id); ?>)" 
                                                class="btn btn-sm text-primary border-0 p-2" title="Edit">
                                            <i class="fas fa-edit" style="font-size: 1.1rem;"></i>
                                        </button>
                                        
                                        <button wire:click="toggleStatus(<?php echo e($person->id); ?>)" 
                                                class="btn btn-sm text-<?php echo e($person->is_active ? 'warning' : 'success'); ?> border-0 p-2" 
                                                title="<?php echo e($person->is_active ? 'Deactivate' : 'Activate'); ?>">
                                            <i class="fas fa-<?php echo e($person->is_active ? 'ban' : 'check'); ?>" style="font-size: 1.1rem;"></i>
                                        </button>
                                        
                                        <button wire:click="openDeleteModal(<?php echo e($person->id); ?>)" 
                                                class="btn btn-sm text-danger border-0 p-2" title="Remove">
                                            <i class="fas fa-trash" style="font-size: 1.1rem;"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e($isAdmin ? '8' : '6'); ?>" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3 text-light"></i>
                                        <p class="mb-0">No personnel found for the selected criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                <?php echo e($personnel->links()); ?>

            </div>
        </div>
    </div>

    <!-- Create New Staff Modal -->
    <div class="modal fade <?php if($showCreateModal): ?> show <?php endif; ?>" tabindex="-1" style="display: <?php if($showCreateModal): ?> block <?php else: ?> none <?php endif; ?>;" wire:click.self="closeCreateModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Staff</h5>
                    <button type="button" class="btn-close" wire:click="closeCreateModal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form wire:submit.prevent="store">
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- New Staff Creation Fields -->
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input wire:model="firstName" type="text" class="form-control <?php $__errorArgs = ['firstName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="firstName" placeholder="Enter first name">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['firstName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input wire:model="lastName" type="text" class="form-control <?php $__errorArgs = ['lastName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="lastName" placeholder="Enter last name">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['lastName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-12">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input wire:model="email" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" placeholder="Enter email address">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input wire:model="password" type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" placeholder="Enter password">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input wire:model="password_confirmation" type="password" class="form-control" id="password_confirmation" placeholder="Confirm password">
                            </div>

                            <!-- Assignment Fields -->
                            <!--[if BLOCK]><![endif]--><?php if($isAdmin): ?>
                            <div class="col-md-6 mb-3">
                                <label for="restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control <?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="restaurant_id">
                                    <option value="">Select Restaurant</option>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($restaurant->id); ?>"><?php echo e($restaurant->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                                    <div class="invalid-feedback"><?php echo e($message); ?></div> 
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6 mb-3">
                            <?php else: ?>
                            <!-- For partner users, show select with only their assigned restaurants -->
                            <div class="col-md-6 mb-3">
                                <label for="restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control <?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="restaurant_id">
                                    <!--[if BLOCK]><![endif]--><?php if($restaurants->count() > 0): ?>
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($restaurant->id); ?>"><?php echo e($restaurant->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    <?php else: ?>
                                        <option value="">No Restaurant Assigned</option>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php if($restaurants->count() > 0): ?>
                                    <small class="text-muted">You can only assign staff to restaurants you manage.</small>
                                <?php else: ?>
                                    <small class="text-danger">You are not assigned to any restaurant.</small>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                                    <div class="invalid-feedback"><?php echo e($message); ?></div> 
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6 mb-3">
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select wire:model="role" class="form-control <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="role">
                                    <option value="staff">Staff</option>
                                    <!--[if BLOCK]><![endif]--><?php if($isAdmin): ?>
                                    <option value="manager">Manager</option>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-3">Additional Settings</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_active" class="form-check-input" type="checkbox" id="is_active">
                                                    <label class="form-check-label" for="is_active">Active Status</label>
                                                </div>
                                            </div>
                                            <!--[if BLOCK]><![endif]--><?php if($role === 'manager'): ?>
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_primary" class="form-check-input" type="checkbox" id="is_primary">
                                                    <label class="form-check-label" for="is_primary">Primary Manager</label>
                                                </div>
                                            </div>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeCreateModal">Cancel</button>
                        <button type="submit" class="btn btn-success">Create Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade <?php if($showEditModal): ?> show <?php endif; ?>" tabindex="-1" style="display: <?php if($showEditModal): ?> block <?php else: ?> none <?php endif; ?>;" wire:click.self="closeEditModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Personnel Assignment</h5>
                    <button type="button" class="btn-close" wire:click="closeEditModal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form wire:submit.prevent="update">
                    <div class="modal-body">
                        <div class="row g-3">
                            <!--[if BLOCK]><![endif]--><?php if($isAdmin): ?>
                            <div class="col-md-6 mb-3">
                                <label for="edit_restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control <?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="edit_restaurant_id">
                                    <option value="">Select Restaurant</option>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($restaurant->id); ?>"><?php echo e($restaurant->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6 mb-3">
                            <?php else: ?>
                            <!-- For partner users, show select with only their assigned restaurants -->
                            <div class="col-md-6 mb-3">
                                <label for="edit_restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control <?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="edit_restaurant_id">
                                    <!--[if BLOCK]><![endif]--><?php if($restaurants->count() > 0): ?>
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($restaurant->id); ?>"><?php echo e($restaurant->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    <?php else: ?>
                                        <option value="">No Restaurant Assigned</option>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php if($restaurants->count() > 0): ?>
                                    <small class="text-muted">You can only assign staff to restaurants you manage.</small>
                                <?php else: ?>
                                    <small class="text-danger">You are not assigned to any restaurant.</small>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['restaurant_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-6 mb-3">
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <label for="edit_role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select wire:model="role" class="form-control <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="edit_role">
                                    <option value="staff">Staff</option>
                                    <!--[if BLOCK]><![endif]--><?php if($isAdmin): ?>
                                    <option value="manager">Manager</option>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-3">Additional Settings</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_active" class="form-check-input" type="checkbox" id="edit_is_active">
                                                    <label class="form-check-label" for="edit_is_active">Active Status</label>
                                                </div>
                                            </div>
                                            <!--[if BLOCK]><![endif]--><?php if($role === 'manager'): ?>
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_primary" class="form-check-input" type="checkbox" id="edit_is_primary">
                                                    <label class="form-check-label" for="edit_is_primary">Primary Manager</label>
                                                </div>
                                            </div>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeEditModal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade <?php if($showDeleteModal): ?> show <?php endif; ?>" tabindex="-1" style="display: <?php if($showDeleteModal): ?> block <?php else: ?> none <?php endif; ?>;" wire:click.self="closeDeleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Removal</h5>
                    <button type="button" class="btn-close" wire:click="closeDeleteModal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove this personnel assignment? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeDeleteModal">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="delete">Remove Assignment</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Backdrop -->
    <!--[if BLOCK]><![endif]--><?php if($showCreateModal || $showEditModal || $showDeleteModal): ?>
        <div class="modal-backdrop fade show"></div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- JavaScript for form reset -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('form-reset', () => {
                // Force clear all form inputs
                document.querySelectorAll('#firstName, #lastName, #email, #password, #password_confirmation').forEach(input => {
                    input.value = '';
                });
            });
            
            Livewire.on('refresh-page', () => {
                // Refresh the page to update navigation counts
                setTimeout(() => {
                    window.location.reload();
                }, 1000); // Small delay to show success message first
            });
        });
    </script>
</div>


<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/RestaurantManagers/resources/views/livewire/admin/restaurant-personnel-manager.blade.php ENDPATH**/ ?>