<?php $__env->startPush('css'); ?>
<style>
    select {
        font-family: 'FontAwesome', sans-serif;
    }
</style>
<?php $__env->stopPush(); ?>

<div class="card-body">
    <div class="container">
        <!-- Error Message -->
        <!--[if BLOCK]><![endif]--><?php if(session()->has('error')): ?>
            <div class="alert alert-danger">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Success Message -->
        <?php if(session()->has('message')): ?>
            <div class="alert alert-success">
                <?php echo e(session('message')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

        <!-- Add Field Button -->
        <button 
            wire:click="addField" 
            class="btn btn-success my-4"
        >
            <i class="fas fa-plus"></i> Add New Field
        </button>

        <!-- Fields Repeater -->
        <form wire:submit.prevent="save">
            <div id="fieldsList" class="list-group">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-group d-flex align-items-center flex-wrap border-bottom pb-3 mb-3" wire:key="field-<?php echo e($index); ?>">
                        <!-- Field Name -->
                        <div class="col-sm-12 col-md-4">
                            <label for="field-name-<?php echo e($index); ?>">Field Name*</label>
                            <input
                                type="text"
                                id="field-name-<?php echo e($index); ?>"
                                wire:model.defer="fields.<?php echo e($index); ?>.field_name"
                                placeholder="e.g. Customer Name"
                                class="form-control"
                                required
                            >
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['fields.'.$index.'.field_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                                <span class="text-danger"><?php echo e($message); ?></span> 
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <!-- Default Value -->
                        <div class="col-sm-12 col-md-4">
                            <label for="field-default-<?php echo e($index); ?>">Default Value</label>
                            <input
                                type="text"
                                id="field-default-<?php echo e($index); ?>"
                                wire:model.defer="fields.<?php echo e($index); ?>.default_value"
                                placeholder="Optional default value"
                                class="form-control"
                            >
                        </div>

                        <!-- Shortcode Preview -->
                        <div class="col-sm-12 col-md-3">
                            <label>Shortcode</label>
                            <div class="p-2 bg-gray-100 rounded-md text-sm font-mono">
                                [<?php echo e(strtoupper(str_replace(' ', '_', $field['field_name'] ?? 'FIELD'))); ?>]
                            </div>
                        </div>

                        <!-- Delete Button -->
                        <div class="col-auto">
                            <label>&nbsp;</label>
                            <button
                                type="button"
                                wire:click="removeField(<?php echo e($index); ?>)"
                                class="btn btn-danger btn-sm"
                                title="Remove field"
                            >
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>

            <!-- Save Button -->
            <div class="mt-4">
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Save All Fields
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('js'); ?>
<?php $__env->stopPush(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/MasayaPoints/resources/views/livewire/email-template-fields.blade.php ENDPATH**/ ?>