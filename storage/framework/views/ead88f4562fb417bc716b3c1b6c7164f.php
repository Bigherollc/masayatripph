<div class="row">
    <div class="col-12">
        <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
    <div class="col-md-12">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'name','label' => 'Name','placeholder' => 'Enter name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'name','label' => 'Name','placeholder' => 'Enter name']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92388a0526f2eef15ddedcd046b79994)): ?>
<?php $attributes = $__attributesOriginal92388a0526f2eef15ddedcd046b79994; ?>
<?php unset($__attributesOriginal92388a0526f2eef15ddedcd046b79994); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92388a0526f2eef15ddedcd046b79994)): ?>
<?php $component = $__componentOriginal92388a0526f2eef15ddedcd046b79994; ?>
<?php unset($__componentOriginal92388a0526f2eef15ddedcd046b79994); ?>
<?php endif; ?>
    </div>
    
    
    <div class="col-md-12 mt-2">
        <hr>
        <div class="mb-2">
            <div class="row">
                <div class="col-4">
                    <h4>Permissions</h4>
                </div>
                <div class="col-4">
                    <div class="custom-control custom-switch" style="margin: 10px 0">
                        <input 
                            wire:click="toggle"
                            class="custom-control-input sr-only peer" 
                            type="checkbox" 
                            id="select-all-permissions"
                            <?php if($hasAllPermission): echo 'checked'; endif; ?>
                        >
                        <label class="custom-control-label" for="select-all-permissions">
                            Select All
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $permission_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 mb-2">
                    <h4 class="text-capitalize"><?php echo e($module['module']); ?></h4>
                </div>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $module['permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-4 mb-2">
                        <div class="custom-control custom-switch">
                            <input 
                                wire:model="selectedPermissions" 
                                class="custom-control-input permissions_checkbox sr-only peer" 
                                type="checkbox" 
                                value="<?php echo e($permission); ?>" 
                                id="<?php echo e('permission-'.$permission); ?>"
                                <?php if(in_array($permission, $selectedPermissions)): echo 'checked'; endif; ?>
                            >
                            <label class="custom-control-label item" for="<?php echo e('permission-'.$permission); ?>">
                                <?php echo e($permission); ?>

                            </label>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </div>
    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create"><?php echo e($id ? 'Update' : 'Create'); ?></button>
        
        <a href="<?php echo e(route('admin.role-permissions.roles.index')); ?>" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // When "Select All" checkbox is clicked
        $('#select-all-permissions').click(function() {
            // Get all checkboxes except "Select All"
            var checkboxes = $('.permissions_checkbox');
            
            // Set all checkboxes to match "Select All" state
            checkboxes.prop('checked', $(this).prop('checked'));
        });
        
        // Optional: Uncheck "Select All" if any item checkbox is unchecked
        $('.permissions_checkbox').click(function() {
            if (!$(this).prop('checked')) {
                $('#select-all-permissions').prop('checked', false);
            }
        });
        
        // Optional: Check "Select All" if all checkboxes are checked
        $('.permissions_checkbox').click(function() {
            var allChecked = $('.permissions_checkbox').length === $('.permissions_checkbox:checked').length;
            $('#select-all-permissions').prop('checked', allChecked);
        });
    });
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/RolePermissions/resources/views/livewire/role/form-role.blade.php ENDPATH**/ ?>