<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>

<div class="card">
    <div class="card-body">
        <div class="row py-3">
            <!-- Accommodation -->
            <div class="col-md-12 pb-3">
                <div class="col-md-12 pb-3">
                    <?php if (isset($component)) { $__componentOriginal1b776ad14c191b4564d070552894406f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b776ad14c191b4564d070552894406f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.tinymce','data' => ['wire:model.lazy' => 'accommodation','id' => 'accommodation','value' => $accommodation,'label' => 'Accommodation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.tinymce'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.lazy' => 'accommodation','id' => 'accommodation','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($accommodation),'label' => 'Accommodation']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $attributes = $__attributesOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__attributesOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $component = $__componentOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__componentOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
                </div>
            </div>

            <!-- Transportation -->
            <div class="col-md-12 pb-3">
                <div class="col-md-12 pb-3">
                    <?php if (isset($component)) { $__componentOriginal1b776ad14c191b4564d070552894406f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b776ad14c191b4564d070552894406f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.tinymce','data' => ['wire:model.lazy' => 'transportation','id' => 'transportation','value' => $transportation,'label' => 'Transportation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.tinymce'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.lazy' => 'transportation','id' => 'transportation','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($transportation),'label' => 'Transportation']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $attributes = $__attributesOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__attributesOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $component = $__componentOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__componentOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
                </div>
            </div>

        </div>
    </div>
    <div class="card-footer">
        <div class="mb-0 float-left">
            <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i class="fa fa-arrow-left mr-2"></i><span>
                            Back</span></button>
        </div>
        <div class="mb-0 float-right">
            <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                    class="fa fa-arrow-right ml-2"></i></button>
        </div>
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/components/accommodation_transportation.blade.php ENDPATH**/ ?>