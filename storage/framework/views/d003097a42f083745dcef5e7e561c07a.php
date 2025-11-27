<div class="form-group">
    <!--[if BLOCK]><![endif]--><?php if(isset($label)): ?>
        <label><?php echo e($label); ?> <?php echo isset($required) ? '<span class="text-danger">*</span>' : ''; ?></label>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <div class="d-flex flex-row align-items-center">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
           <div class="mx-2 d-flex flex-row">
               <input name="<?php echo e($name); ?>" wire:model="<?php echo e($name); ?>" value="<?php echo e($option['value']); ?>" type="checkbox" class="mr-1">
               <h4><?php echo e($option['title']); ?></h4>
           </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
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

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/form/multi-select.blade.php ENDPATH**/ ?>