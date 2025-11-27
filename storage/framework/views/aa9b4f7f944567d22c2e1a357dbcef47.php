<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'mytextarea',
    'value' => '',
    'label' => null,
    'required' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'id' => 'mytextarea',
    'value' => '',
    'label' => null,
    'required' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="form-group">
    <!--[if BLOCK]><![endif]--><?php if(isset($label)): ?>
        <label><?php echo e($label); ?> <?php echo isset($required) ? '<span class="text-danger">*</span>' : ''; ?></label>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <div wire:ignore <?php echo e($attributes); ?>>
        <script src="<?php echo e(asset('tinymce/tinymce.min.js')); ?>" referrerpolicy="origin"></script>

        <textarea class="form-control" id="<?php echo e($id); ?>"><?php echo e($value); ?></textarea>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (tinymce.get('<?php echo e($id); ?>')) {
                    tinymce.get('<?php echo e($id); ?>').remove();
                }

                tinymce.init({
                    selector: '#<?php echo e($id); ?>',
                    plugins: 'lists link image table code',
                    toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
                    setup: function (editor) {
                        editor.on('init change', function () {
                            editor.save();
                        });

                        editor.on('change', function () {
                            window.Livewire.find('<?php echo e($_instance->getId()); ?>').
                            set('<?php echo e($attributes->wire("model")->value()); ?>', editor.getContent());
                        });
                    }
                });
            });
        </script>
    </div>

    <!--[if BLOCK]><![endif]--><?php $__errorArgs = [$attributes->wire("model")->value()];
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


<style>
    .tox-promotion, .tox-statusbar__branding {
        display: none !important;
    }
</style>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/form/tinymce.blade.php ENDPATH**/ ?>