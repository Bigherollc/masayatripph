<?php $__env->startSection('title', 'General Setting'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <h4 class="page-title">General Setting</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="container">
                                    <?php if(session('success')): ?>
                                        <div class="alert alert-success">
                                            <?php echo e(session('success')); ?>

                                        </div>
                                    <?php endif; ?>

                                    <form action="<?php echo e(route('general-setting.store')); ?>" method="POST"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="form-group">
                                            <label for="site_name">Site Name</label>
                                            <input type="text" name="site_name" class="form-control"
                                                value="<?php echo e($generalSetting->payload['site_name'] ?? ''); ?>">
                                            <?php $__errorArgs = ['site_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="tagline">Tagline</label>
                                            <input type="text" name="tagline" class="form-control"
                                                value="<?php echo e($generalSetting->payload['tagline'] ?? ''); ?>">
                                            <?php $__errorArgs = ['tagline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_tags">Meta Tags</label>
                                            <input type="text" name="meta_tags" class="form-control"
                                                value="<?php echo e($generalSetting->payload['meta_tags'] ?? ''); ?>">
                                            <?php $__errorArgs = ['meta_tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <textarea name="meta_description" class="form-control"><?php echo e($generalSetting->payload['meta_description'] ?? ''); ?></textarea>
                                            <?php $__errorArgs = ['meta_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="favicon">Favicon</label>
                                            <input type="file" name="favicon" class="form-control">
                                            <?php if($generalSetting->payload['favicon'] ?? ''): ?>
                                                <img src="<?php echo e(getImageResource($generalSetting->payload['favicon'])); ?>"
                                                    width="50">
                                            <?php endif; ?>
                                            <?php $__errorArgs = ['favicon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="header_dark_logo">Header Dark Logo</label>
                                            <input type="file" name="header_dark_logo" class="form-control">
                                            <?php if($generalSetting->payload['header_dark_logo'] ?? ''): ?>
                                                <img src="<?php echo e(getImageResource($generalSetting->payload['header_dark_logo'])); ?>"
                                                    width="50">
                                            <?php endif; ?>
                                            <?php $__errorArgs = ['header_dark_logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="header_light_logo">Header Light Logo</label>
                                            <input type="file" name="header_light_logo" class="form-control">
                                            <?php if($generalSetting->payload['header_light_logo'] ?? ''): ?>
                                                <img src="<?php echo e(getImageResource($generalSetting->payload['header_light_logo'])); ?>"
                                                    width="50">
                                            <?php endif; ?>
                                            <?php $__errorArgs = ['header_light_logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="footer_dark_logo">Footer Dark Logo</label>
                                            <input type="file" name="footer_dark_logo" class="form-control">
                                            <?php if($generalSetting->payload['footer_dark_logo'] ?? ''): ?>
                                                <img src="<?php echo e(getImageResource($generalSetting->payload['footer_dark_logo'])); ?>"
                                                    width="50">
                                            <?php endif; ?>
                                            <?php $__errorArgs = ['footer_dark_logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="footer_light_logo">Footer Light Logo</label>
                                            <input type="file" name="footer_light_logo" class="form-control">
                                            <?php if($generalSetting->payload['footer_light_logo'] ?? ''): ?>
                                                <img src="<?php echo e(getImageResource($generalSetting->payload['footer_light_logo'])); ?>"
                                                    width="50">
                                            <?php endif; ?>
                                            <?php $__errorArgs = ['footer_light_logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                        
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <div class="custom-control custom-switch switch-primary">
                                                    <input 
                                                        type="checkbox" 
                                                        class="custom-control-input" 
                                                        id="customSwitchSuccess" 
                                                        name="otp" 
                                                        <?php echo e(isset($generalSetting->payload['otp']) && $generalSetting->payload['otp'] == 1 ? 'checked' : ''); ?>

                                                    >
                                                    <label class="custom-control-label text-muted" for="customSwitchSuccess">OTP Auth</label>
                                                    <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="text-danger"><?php echo e($message); ?></span>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="default_plan">Default Plan</label>
                                            <select name="plan_id" class="form-control">
                                                <?php $__currentLoopData = $membershipPlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($plan->id); ?>" <?php echo e(old('plan_id', $generalSetting->payload['default_plan'] ?? '') == $plan->id ? 'selected' : ''); ?>>
                                                        <?php echo e($plan->name); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <?php $__errorArgs = ['default_plan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="text-danger"><?php echo e($message); ?></span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/GeneralSetting/resources/views/index.blade.php ENDPATH**/ ?>