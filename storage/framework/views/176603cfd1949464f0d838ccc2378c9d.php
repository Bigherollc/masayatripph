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
        <?php if (isset($component)) { $__componentOriginalcf2e8f207d46bec6e6fe92aadd3bfa93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcf2e8f207d46bec6e6fe92aadd3bfa93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.datatable','data' => ['edit' => '/admin/role-permissions/roles/','idKey' => 'role.id','delete' => true,'columns' => $columns,'data' => $data]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table.datatable'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['edit' => '/admin/role-permissions/roles/','id_key' => 'role.id','delete' => true,'columns' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($columns),'data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($data)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcf2e8f207d46bec6e6fe92aadd3bfa93)): ?>
<?php $attributes = $__attributesOriginalcf2e8f207d46bec6e6fe92aadd3bfa93; ?>
<?php unset($__attributesOriginalcf2e8f207d46bec6e6fe92aadd3bfa93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcf2e8f207d46bec6e6fe92aadd3bfa93)): ?>
<?php $component = $__componentOriginalcf2e8f207d46bec6e6fe92aadd3bfa93; ?>
<?php unset($__componentOriginalcf2e8f207d46bec6e6fe92aadd3bfa93); ?>
<?php endif; ?>
    </div>
    <div class="col-12 d-flex justify-content-start mt-3">
        <?php echo e($data->links('livewire::bootstrap')); ?>

    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/RolePermissions/resources/views/livewire/role/list-role.blade.php ENDPATH**/ ?>