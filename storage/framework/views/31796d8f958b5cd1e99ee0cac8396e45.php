<div class="row align-items-center mb-2">
    <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="form-group mb-2" style="flex:1; min-width:220px; max-width:350px;">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.datatable','data' => ['edit' => '/admin/membership/users/','delete' => true,'columns' => $columns,'data' => $data]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table.datatable'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['edit' => '/admin/membership/users/','delete' => true,'columns' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($columns),'data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($data)]); ?>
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
    <div class="col-12 d-flex justify-content-between align-items-center mt-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">Showing <?php echo e($data->firstItem()); ?> to <?php echo e($data->lastItem()); ?> of <?php echo e($data->total()); ?> results</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                <select id="perPage" class="form-control form-control-sm" wire:model.live="perPage" style="width: auto;">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            <?php echo e($data->links('livewire::bootstrap')); ?>

        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/livewire/membership-user/list-membership-user.blade.php ENDPATH**/ ?>