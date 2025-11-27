<div class="page-wrapper">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box d-flex align-items-center">
                        <span class="mr-3">
                            <a href="/email-templates">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6" width="20"
                                    height="20">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </a>
                        </span>
                        <h4 class="page-title">
                            <!--[if BLOCK]><![endif]--><?php if($template): ?>
                                Edit Template
                            <?php else: ?>
                                Create Template
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="container">
                    <!--[if BLOCK]><![endif]--><?php if($template): ?>
                        <!--[if BLOCK]><![endif]--><?php if(session('email-send')): ?>
                            <div class="alert alert-success">
                                <?php echo e(session('email-send')); ?>

                            </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <!--[if BLOCK]><![endif]--><?php if(session('error')): ?>
                            <div class="alert alert-danger">
                                <?php echo e(session('error')); ?>

                            </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                        <form wire:submit.prevent="sendTestEmail">
                            <?php echo csrf_field(); ?>
                            <div class="form-group">
                                <label>Test Email</label>
                                <input placeholder="Enter your email to test this template..." type="email"
                                    wire:model.defer="test_email" class="form-control" />
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['test_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                <button type="submit" class="btn btn-primary mt-3" wire:loading.attr="disabled" wire:target="sendTestEmail">
                                    <span wire:loading.remove wire:target="sendTestEmail">Send a test email</span>
                                    <span wire:loading wire:target="sendTestEmail">Sending...</span>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    <form wire:submit.prevent="store">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="template_key">Email Template Key</label>
                            <input type="text" wire:model.defer="template_key"class="form-control">
                            
                            
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['template_key'];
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

                        <div class="form-group">
                            <label for="template_status">Status</label>
                            <select wire:model.defer="template_status" name="template_status" id="template_status"
                                class="form-control">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['template_status'];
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

                        <div class="form-group">
                            <label for="template_name">Name</label>
                            <input type="text" wire:model.defer="template_name" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['template_name'];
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

                        <div class="form-group">
                            <label for="template_subject">Subject</label>
                            <input type="text" wire:model.defer="template_subject" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['template_subject'];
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

                        <div class="form-group">
                            <label for="template_tags">Email Variables/Tags</label>
                            <div class="border border-info rounded p-2">
                                <?php echo e(implode(', ', $template_tags)); ?>

                            </div>
                            
                        </div>


                        

                        <div wire:ignore id="editorContainer" wire:key="<?php echo e(time()); ?>">
                            
                            <div id="editor" style="height: 400px;">
                                <?php echo $template_content; ?>

                            </div>
                        </div>

                        <input type="text" id="template_content" wire:model.defer="template_content" hidden>
                        <div wire:loading.remove wire:target="store">
                            <button onclick="saveContent()" type="submit" class="btn btn-primary mt-3" wire:ignore>
                                Save
                            </button>
                        </div>
                        <div wire:loading wire:target="store">
                            <div class="btn btn-primary mt-3">
                                Saving ...
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'], // toggled buttons
        ['blockquote', 'code-block'],
        ['link', 'image', 'video', 'formula'],

        [{
            'header': 1
        }, {
            'header': 2
        }], // custom button values
        [{
            'list': 'ordered'
        }, {
            'list': 'bullet'
        }, {
            'list': 'check'
        }],
        [{
            'script': 'sub'
        }, {
            'script': 'super'
        }], // superscript/subscript
        [{
            'indent': '-1'
        }, {
            'indent': '+1'
        }], // outdent/indent
        [{
            'direction': 'rtl'
        }], // text direction

        [{
            'size': ['small', false, 'large', 'huge']
        }], // custom dropdown
        [{
            'header': [1, 2, 3, 4, 5, 6, false]
        }],

        [{
            'color': []
        }, {
            'background': []
        }], // dropdown with defaults from theme
        [{
            'font': []
        }],
        [{
            'align': []
        }],

        ['clean'] // remove formatting button
    ];

    const quill = new Quill('#editor', {
        modules: {
            toolbar: toolbarOptions
        },
        theme: 'snow'
    });

    function toggleEditor() {
        let content = document.getElementById("template_content").value;
        quill.clipboard.dangerouslyPasteHTML(content);

        document.getElementById('emailPreview').style.display = 'none';
        document.getElementById('editorContainer').style.display = 'block';
        console.log(content);
    }

    function saveContent() {
        // let content = document.getElementsByClassName('ql-editor')[0].innerHTML;
        let content = quill.root.innerHTML;
        document.getElementById("template_content").value = content;
        let event = new Event("input", {
            bubbles: true
        });
        document.getElementById("template_content").dispatchEvent(event);

        // document.getElementById('emailPreview').style.display = 'block';
        // document.getElementById('editorContainer').style.display = 'none';
        console.log(content);
    }
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/EmailTemplates/resources/views/livewire/email_template_show.blade.php ENDPATH**/ ?>