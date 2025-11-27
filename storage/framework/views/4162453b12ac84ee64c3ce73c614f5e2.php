<div class="form-group tw-relative">
    <!--[if BLOCK]><![endif]--><?php if(isset($label)): ?>
        <label><?php echo e($label); ?></label>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        <input
            wire:model="code"
            type="text"
            id="displayValue"
            class="form-control tw-text-xl px-4 py-2 "
        >
    <select
        style="background-color: transparent; color: transparent"
        class="form-control tw-bg-white tw-absolute tw-top-0   px-4 py-2 <?php echo e($errors->has($name) ? 'border-danger' : ''); ?>"
        name="code"
        wire:model="code"
        onchange="updateDisplayValue(this)"
    >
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

<script>
    function updateDisplayValue(selectElement) {
        const displayValue = document.getElementById('displayValue');
        displayValue.value = selectElement.value;
    }
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/form/phonecodeinput.blade.php ENDPATH**/ ?>