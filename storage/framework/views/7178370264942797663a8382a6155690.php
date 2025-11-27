
<!-- Include Bootstrap Fileinput CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.0.8/css/fileinput.min.css" rel="stylesheet">

<style>
    .label.bg-blue {
        background-color: #007bff;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-green {
        background-color: #28a745;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-yellow {
        background-color: #ffc107;
        color: black;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-red {
        background-color: #dc3545;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>General Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="" id="contacts">
                    <div class="">
                        
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="name" class="form-label required">Restaurant Name</label>
                                <input type="text" name="name" class="form-control required-field" id="name"
                                    value="<?php echo e(old('name', $restaurant->name)); ?>" required>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color:red"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="description" class="form-label required">About</label>
                                <textarea name="description" class="form-control required-field" id="description"
                                    rows="3" required><?php echo e(old('description', $restaurant->description)); ?></textarea>
                                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color:red"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="mb-3 col-12">
                                <?php if (isset($component)) { $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.file-picker','data' => ['label' => 'Featured Image','required' => true,'name' => 'featured_image','urls' => $restaurant_image]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.file-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Featured Image','required' => true,'name' => 'featured_image','urls' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($restaurant_image)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $attributes = $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $component = $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
                            </div>
                            <div class="mb-3 col-12">
                                <?php if (isset($component)) { $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.file-picker','data' => ['label' => 'Additional Images','required' => true,'name' => 'additional_images','multiple' => true,'urls' => $restaurant_images]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.file-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Additional Images','required' => true,'name' => 'additional_images','multiple' => true,'urls' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($restaurant_images)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $attributes = $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $component = $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>


<!-- Include jQuery -->
<script src="<?php echo e(URL::asset('assets/js/jquery.min.js')); ?>"></script>
<!-- Include Bootstrap Fileinput JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.0.8/js/fileinput.min.js"></script>
<!-- Include Bootstrap Fileinput Theme JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.0.8/themes/fas/theme.min.js"></script>

<!-- Add this CSS for the green overlay effect -->
<style>
    #preview-images .green-overlay {
        position: relative;
    }

    #preview-images .green-overlay::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 128, 0, 0.5); /* Green with transparency */
        opacity: 0;
        transition: opacity 0.3s;
    }

    #preview-images .green-overlay.active::after {
        opacity: 1;
    }
</style>

<script>
$(document).ready(function() {
    $("#kv-explorer").fileinput({
        theme: 'fas',
        allowedFileExtensions: ['jpg', 'jpeg', 'png', 'gif'],
        overwriteInitial: false,
        maxFileSize: 2000,
        maxFilesNum: 10,
        browseClass: "btn btn-primary",
        browseLabel: "Browse Images",
        browseIcon: "<i class='fa fa-folder-open'></i> ",
        removeClass: "btn btn-danger",
        removeLabel: "Remove",
        previewFileType: 'image',
        initialPreviewAsData: true,
        fileActionSettings: {
            showRemove: false,
            showUpload: false,
            showZoom: false,
        },
        layoutTemplates: {
            main2: '{preview} {browse}',
            preview: '<div class="file-preview {class}">\n' +
                '    <div class="{dropClass}">\n' +
                '    <div class="file-preview-thumbnails">\n' +
                '    </div>\n' +
                '    <div class="clearfix"></div>' +
                '    <div class="file-preview-status text-center text-success"></div>\n' +
                '    <div class="kv-fileinput-error"></div>\n' +
                '    </div>\n' +
                '</div>',
        },
        previewSettings: {
            image: { width: "auto", height: "160px" },
        },
    });

    // Add click event to toggle green overlay
    $(document).on('click', '#preview-images .file-preview-image', function() {
        $(this).toggleClass('green-overlay active');
    });
});
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/restaurant/edit/general.blade.php ENDPATH**/ ?>