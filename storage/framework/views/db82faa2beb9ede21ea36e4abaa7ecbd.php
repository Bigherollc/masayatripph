<div class="row">

    <div class="col-md-12">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['required' => true,'name' => 'name','label' => 'Name','placeholder' => 'Enter name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'name','label' => 'Name','placeholder' => 'Enter name']); ?>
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

    <div class="col-md-12">
        <?php if (isset($component)) { $__componentOriginale254b58613a968ebfd5265d1465226c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale254b58613a968ebfd5265d1465226c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textareainput','data' => ['name' => 'description','label' => 'Description','placeholder' => 'Enter description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textareainput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'description','label' => 'Description','placeholder' => 'Enter description']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $attributes = $__attributesOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__attributesOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $component = $__componentOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__componentOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
    </div>


    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create"><?php echo e($id ? 'Update' : 'Create'); ?></button>
        <a href="<?php echo e(route('coupons.index')); ?>" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Coupon/resources/views/livewire/admin/category/coupon-category-form.blade.php ENDPATH**/ ?>