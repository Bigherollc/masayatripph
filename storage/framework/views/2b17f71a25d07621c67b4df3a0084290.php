<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Email Setting</h4>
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
                                <form wire:submit.prevent="store">
                                    <?php echo csrf_field(); ?>
                                    <div class="form-group">
                                        <label for="mail_host">Mail Host</label>
                                        <input type="text" wire:model.defer="mail_host" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_host'];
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
                                        <label for="mail_port">Mail Port</label>
                                        <input type="text" wire:model.defer="mail_port" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_port'];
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
                                        <label for="mail_username">Mail Username</label>
                                        <input type="text" wire:model.defer="mail_username" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_username'];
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
                                        <label for="mail_password">Mail Password</label>
                                        <input type="text" wire:model.defer="mail_password" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_password'];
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
                                        <label for="mail_encryption">Mail Encryption</label>
                                        <select wire:model.defer="mail_encryption" name="mail_encryption" id="mail_encryption" class="form-control">
                                            <option value="" selected>None</option>
                                            <option value="tls">TLS</option>
                                            <option value="ssl">SSL</option>
                                        </select>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_encryption'];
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
                                        <label for="mail_from_address">Mail From Address</label>
                                        <input type="email" wire:model.defer="mail_from_address" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_from_address'];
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
                                        <label for="mail_from_name">Mail From Name</label>
                                        <input type="text" wire:model.defer="mail_from_name" class="form-control">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['mail_from_name'];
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
                                    <div wire:loading.class="opacity-50 pointer-events-none">
                                        <button type="submit" class="btn btn-primary" x-data
                                        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })">
                                            <span wire:loading.remove wire:target="store">
                                                Save
                                            </span>
                                            <span wire:loading wire:target="store">
                                                Saving...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Send a Test Email</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                <!--[if BLOCK]><![endif]--><?php if(session('success-email')): ?>
                                    <div class="alert alert-success">
                                        <?php echo e(session('success-email')); ?>

                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <!--[if BLOCK]><![endif]--><?php if(session('error-email')): ?>
                                    <div class="alert alert-danger">
                                        <?php echo e(session('error-email')); ?>

                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <form wire:submit.prevent="sendTestEmail">
                                    <?php echo csrf_field(); ?>

                                    <div class="form-group">
                                        <label for="email_to">Email To</label>
                                        <input type="email" wire:model.defer="email_to" class="form-control" placeholder="Type your test email">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email_to'];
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
                                        <label for="email_subject">Email Subject</label>
                                        <input type="text" wire:model.defer="email_subject" class="form-control" placeholder="Type email subject">
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email_subject'];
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
                                        <label for="email_content">Email Content</label>
                                        <textarea type="text" wire:model.defer="email_content" class="form-control" placeholder="Type email content">
                                        </textarea>
                                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email_content'];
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
                                    <div wire:loading.class="opacity-50 pointer-events-none">
                                        <button type="submit" class="btn btn-primary">
                                            <span wire:loading.remove wire:target="sendTestEmail">
                                                Send Test Email
                                            </span>
                                            <span wire:loading wire:target="sendTestEmail">
                                                Sending...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/GeneralSetting/resources/views/livewire/email_setting.blade.php ENDPATH**/ ?>