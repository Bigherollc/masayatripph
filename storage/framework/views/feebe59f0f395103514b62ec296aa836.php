<div class="form-group">
    <!--[if BLOCK]><![endif]--><?php if(isset($label)): ?>
        <label><?php echo e($label); ?> <?php echo isset($required) ? '<span class="text-danger">*</span>' : ''; ?></label>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <select
        wire:key="<?php echo e($name); ?>-<?php echo e(now()->timestamp); ?>"
        class="form-control px-2 pe-4 py-2 <?php echo e($errors->has($name) ? 'border-danger' : ''); ?>"
        name="<?php echo e($name); ?>"
        wire:model.live.debounce.300ms="<?php echo e($name); ?>">
        <option value="" style="display: none"><?php echo e($placeholder ?? 'Select an option'); ?></option>
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($option['value']); ?>"><?php echo e($option['title']); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </select>
    <!--[if BLOCK]><![endif]--><?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <small class="text-danger"><?php echo e($message); ?></small>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
</div>



<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/form/selectinput.blade.php ENDPATH**/ ?>