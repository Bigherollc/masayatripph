<div class="form-group">
    <!--[if BLOCK]><![endif]--><?php if(isset($label)): ?>
        <label><?php echo e($label); ?> <?php echo isset($required) ? '<span class="text-danger">*</span>' : ''; ?></label>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <input
        wire:key="<?php echo e($name); ?>-<?php echo e(now()->timestamp); ?>"
        class="form-control px-3 py-2  <?php echo e($name); ?> <?php echo e($errors->has($name) ? 'border-danger' : ''); ?>"
        placeholder="<?php echo e($placeholder ?? ''); ?>"
        name="<?php echo e($name); ?>"
        type="number"
        id="<?php echo e($name); ?>"
        <?php if(isset($readonly)): ?> readonly <?php endif; ?>
        <?php if(isset($disabled) && (! $disabled)): ?> disabled <?php endif; ?>
        value="<?php echo e(isset($value) ? $value : ''); ?>"
        wire:model="<?php echo e($name); ?>">
        <!--[if BLOCK]><![endif]--><?php if(isset($link)): ?>
          <div class="mt-1">
              <a href="<?php echo e($link); ?>" target="_" class="underline mt-1 tw-text-blue-500">Click here to view all free icon here</a>
          </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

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
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/form/numberinput.blade.php ENDPATH**/ ?>