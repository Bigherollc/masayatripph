<?php $__env->startPush('css'); ?>
<style>
    select {
        font-family: 'FontAwesome', sans-serif;
    }
</style>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<?php $__env->stopPush(); ?>

<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Footer Setting</h4>                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
                                <div class="alert alert-success">
                                    <?php echo e(session('success')); ?>

                                </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->                                
                                <form id="templateForm" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>                                                                        
                                    <div wire:ignore id="editorContainer" wire:key="<?php echo e(time()); ?>">                          
                                        <div id="footer-editor" style="height: 400px;">
                                            <?php echo $template_content; ?>

                                        </div>
                                    </div>

                                    <hr />
                                    <div class="h5 pb-2">Quick Links</div>
                                    <div id="quickLinklistWithHandle" class="list-group">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $quick_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="form-group d-flex align-items-center flex-wrap" wire:key="<?php echo e($index); ?>-<?php echo e(str_replace(' ', '', $link['name'])); ?>-<?php echo e(Str::random(6)); ?>" data-id="<?php echo e($index); ?>">
                                                <!-- Drag Handle -->
                                                <div class="col-auto d-flex align-items-center px-2">
                                                    <i class="fa-solid fa-arrows-up-down" style="cursor: grab; margin-right: 5px;"></i>
                                                </div>

                                                <!-- Platform -->
                                                <div class="col-sm-12 col-md-4">
                                                    <label for="link-platform-<?php echo e($index); ?>">Name</label>
                                                    <input type="text" id="link-platform-<?php echo e($index); ?>" wire:model.defer="quick_links.<?php echo e($index); ?>.name" placeholder="(e.g. Terms and Conditions)" class="form-control">
                                                </div>

                                                <!-- URL -->
                                                <div class="col-sm-12 col-md-4">
                                                    <label for="link-url-<?php echo e($index); ?>">URL </label>
                                                    <input type="text" id="link-url-<?php echo e($index); ?>" wire:model.defer="quick_links.<?php echo e($index); ?>.url" placeholder="(e.g. /terms-and-conditions)" class="form-control">
                                                </div>

                                                <!-- Delete Button -->
                                                <div class="col-1">
                                                    <label for="delete-button-<?php echo e($index); ?>-quick_links"> &nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm" id="delete-button-<?php echo e($index); ?>-quick_links" wire:click="removeQuickLink(<?php echo e($index); ?>)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Validation Errors -->
                                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["social_links.{$index}.name"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["social_links.{$index}.url"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["social_links.{$index}.icon"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                    <button type="button" class="btn btn-success my-4" wire:click="addQuickLink">
                                        <i class="fas fa-plus"></i> Add Quick Link
                                    </button>

                                    <hr />

                                    <div class="h5 pb-2">Social Media Links</div>
                                    <div id="socialLinklistWithHandle" class="list-group">
                                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $social_links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="form-group d-flex align-items-center flex-wrap" wire:key="<?php echo e($index); ?>-<?php echo e(str_replace(' ', '', $link['name'])); ?>-<?php echo e(Str::random(6)); ?>" data-id="<?php echo e($index); ?>">
                                                <!-- Drag Handle -->
                                                <div class="col-auto d-flex align-items-center px-2">
                                                    <i class="fa-solid fa-arrows-up-down" style="cursor: grab; margin-right: 5px;"></i>
                                                </div>

                                                <!-- Platform -->
                                                <div class="col-auto">
                                                    <label for="social-platform-<?php echo e($index); ?>">Platform</label>
                                                    <input type="text" id="social-platform-<?php echo e($index); ?>" wire:model.defer="social_links.<?php echo e($index); ?>.name" placeholder="Platform (e.g., Facebook)" class="form-control">
                                                </div>

                                                <!-- URL -->
                                                <div class="col-4">
                                                    <label for="social-url-<?php echo e($index); ?>">URL</label>
                                                    <input type="text" id="social-url-<?php echo e($index); ?>" wire:model.defer="social_links.<?php echo e($index); ?>.url" placeholder="URL (e.g., https://www.facebook.com/masayatrip.ph)" class="form-control">
                                                </div>

                                                <!-- Social Icon Select -->
                                                <div class="col-auto">
                                                    <label for="social-icon-<?php echo e($index); ?>">Icon</label>
                                                    <select id="social-icon-<?php echo e($index); ?>" wire:model.defer="social_links.<?php echo e($index); ?>.icon" class="form-control">
                                                        <option value="">None</option>
                                                        <option value="fa-facebook">&#xf39e; </option>
                                                        <option value="fa-twitter">&#xf099; </option>
                                                        <option value="fa-instagram">&#xf16d; </option>
                                                        <option value="fa-linkedin">&#xf0e1; </option>
                                                        <option value="fa-youtube">&#xf167; </option>
                                                    </select>
                                                </div>

                                                <!-- File Upload -->
                                                <!--[if BLOCK]><![endif]--><?php if(!isset($social_links[$index]['custom']) || !$social_links[$index]['custom']): ?>
                                                    <div class="col-2">
                                                        <label for="social-custom-<?php echo e($index); ?>">Custom Icon</label>
                                                        <label class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md d-flex justify-content-center align-items-center" style="margin-bottom: 0;">
                                                            <input type="file" wire:model="social_links.<?php echo e($index); ?>.custom" id="social-custom-<?php echo e($index); ?>" class="d-none" accept=".svg,.jpg,.jpeg,.png,.webp">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem; height: 2rem;">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                            </svg>
                                                        </label>
                                                    </div>
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                                <!-- Display Uploaded Images -->
                                                <!--[if BLOCK]><![endif]--><?php if(isset($social_links[$index]['custom'])): ?>
                                                    <!--[if BLOCK]><![endif]--><?php if($social_links[$index]['custom'] instanceof \Livewire\TemporaryUploadedFile): ?>
                                                        <?php
                                                            $path = $social_links[$index]['custom']->getRealPath();
                                                            $relativePath = strstr($path, "livewire-tmp");
                                                        ?>
                                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem] mt-2">
                                                            <img style="object-fit: cover" src="<?php echo e(asset('storage/'.$relativePath)); ?>"
                                                                class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                                            <button type="button" wire:key="new-<?php echo e($index); ?>-<?php echo e(now()); ?>"
                                                                    class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                                    wire:click="removeCustomIcon(<?php echo e($index); ?>)">
                                                                &times;
                                                            </button>
                                                        </div>
                                                    <?php elseif(is_string($social_links[$index]['custom'])): ?>
                                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem] mt-2">
                                                            <img style="object-fit: cover" src="<?php echo e(asset('storage/'.$social_links[$index]['custom'])); ?>"
                                                                class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                                            <button type="button" wire:key="new-<?php echo e($index); ?>-<?php echo e(now()); ?>"
                                                                    class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                                    wire:click="removeCustomIcon(<?php echo e($index); ?>)">
                                                                &times;
                                                            </button>
                                                        </div>
                                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                                <!-- Delete Button -->
                                                <div class="col-1">
                                                    <label for="delete-button-<?php echo e($index); ?>"> &nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm" id="delete-button-<?php echo e($index); ?>" wire:click="removeSocialLink(<?php echo e($index); ?>)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Validation Errors -->
                                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["social_links.{$index}.name"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["social_links.{$index}.url"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["social_links.{$index}.icon"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                    <button type="button" class="btn btn-success my-4" wire:click="addSocialLink">
                                        <i class="fas fa-plus"></i> Add Social Link
                                    </button>

                                    <hr />

                                    <div class="h5 pb-2">Credits</div>
                                    <div class="form-group">
                                        <label for="credits_webpage">Webpage Credits</label>
                                        <input type="text" wire:model.defer="credits_webpage" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['credits_webpage'];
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

                                    <hr/>

                                    <div class="h5 pb-2">Footer Custom Code</div>
                                    <!-- Footer Custom CSS -->
                                    <div class="form-group">
                                        <label for="footer_custom_css">Footer Custom CSS</label>
                                        <textarea id="footer_custom_css" wire:model.defer="footer_custom_css" class="form-control" rows="5" placeholder="Enter custom CSS for the footer"></textarea>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['footer_custom_css'];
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

                                    <!-- Footer Custom Javascript -->
                                    <div class="form-group">
                                        <label for="footer_custom_js">Footer Custom Javascript</label>
                                        <textarea id="footer_custom_js" wire:model.defer="footer_custom_js" class="form-control" rows="5" placeholder="Enter custom Javascript for the footer"></textarea>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['footer_custom_js'];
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

                                    <!-- Footer Custom HTML -->
                                    <div class="form-group">
                                        <label for="footer_custom_html">Footer Custom HTML</label>
                                        <textarea id="footer_custom_html" wire:model.defer="footer_custom_html" class="form-control" rows="5" placeholder="Enter custom HTML for the footer"></textarea>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['footer_custom_html'];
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
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->startPush('js'); ?>
<script src="https://raw.githack.com/SortableJS/Sortable/master/Sortable.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet" />
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://unpkg.com/quill-html-edit-button@2.2.6/dist/quill.htmlEditButton.min.js"></script>

<script>        

    document.addEventListener('DOMContentLoaded', () => {        
        const quill = new Quill('#footer-editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    ['link', 'image'],
                    [{ 'header': 1 }, { 'header': 2 }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    [{ 'indent': '-1' }, { 'indent': '+1' }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    ['clean']
                ]
            }
        }); 
        
        // On form submit
        document.getElementById('templateForm').addEventListener('submit', function (e) {
            e.preventDefault();
            window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('store', quill.root.innerHTML);
        });

        
        const socialLinklistWithHandle = document.getElementById('socialLinklistWithHandle');
        let isUpdatingSocial = false;

        const quickLinklistWithHandle = document.getElementById('quickLinklistWithHandle');
        let isUpdatingQuick = false;

        const sortable = Sortable.create(socialLinklistWithHandle, {
            handle: '.fa-arrows-up-down', // Drag handle
            animation: 150,
            onStart: () => {
                if (isUpdatingSocial) {
                    sortable.option('disabled', true); // Disable dragging
                }
            },
            onEnd: (event) => {
                if (!isUpdatingSocial) {
                    // Get the new order of the items
                    const newOrder = Array.from(listWithHandle.children).map((child) => child.getAttribute('data-id'));

                    // Set the flag to true to indicate the update is in progress
                    isUpdatingSocial = true;

                    // Emit the new order to Livewire
                    window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('updateOrder', newOrder).then(() => {
                        // Re-enable dragging after the update is complete
                        isUpdating = false;
                        sortable.option('disabled', false); // Enable dragging
                    }).catch(() => {
                        // Handle errors and re-enable dragging
                        isUpdating = false;
                        sortable.option('disabled', false);
                    });
                }
            },
        });

        const sortableQuick = Sortable.create(quickLinklistWithHandle, {
            handle: '.fa-arrows-up-down', // Assuming the same handle class
            animation: 150,
            onStart: () => {
                if (isUpdatingQuick) {
                    sortableQuick.option('disabled', true);
                }
            },
            onEnd: (event) => {
                if (!isUpdatingQuick) {
                    // Get the order of the items
                    const newOrder = Array.from(quickLinklistWithHandle.children).map((child) => child.getAttribute('data-id'));

                    // Set the flag to true to indicate update is in progress
                    isUpdatingQuick = true;

                    window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('updateQuickLinksOrder', newOrder).then(() => {
                        isUpdatingQuick = false;
                        sortableQuick.option('disabled', false);
                    }).catch(() => {
                        isUpdatingQuick = false;
                        sortableQuick.option('disabled', false);
                    });
                }
            },
        });

    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/GeneralSetting/resources/views/livewire/footer_setting.blade.php ENDPATH**/ ?>