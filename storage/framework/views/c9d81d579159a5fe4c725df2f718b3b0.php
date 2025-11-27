<?php $__env->startSection('title', config('app.name').' - Membership Settings'); ?>


<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Membership</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Membership Settings</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Membership Settings</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the list of membership settings.</small>
                                  </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo e(route('admin.membership.settings.store')); ?>" method="POST"
                                        enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <?php $__currentLoopData = $membershipPlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                        <?php
                                            $discountName = $plan['slug'] . '_discount';
                                            $multiplierName = $plan['slug'] . '_multiplier';

                                        ?>
                                        <div class="form-group">
                                            <label for="<?php echo e($discountName); ?>"><?php echo e($plan['label_display']); ?></label>
                                            <div class="row">
                                                <div class="form-group col-6">
                                                    <label for="<?php echo e($discountName); ?>">Discount</label>
                                                    <input type="number" name="<?php echo e($discountName); ?>" class="form-control"
                                                        value="<?php echo e($generalSetting->payload[$discountName] ?? 0); ?>">
                                                    <?php $__errorArgs = [$discountName];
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
                                                <div class="form-group col-6">
                                                    <label for="<?php echo e($multiplierName); ?>">Multiplier</label>
                                                    <input type="number" name="<?php echo e($multiplierName); ?>" class="form-control"
                                                        value="<?php echo e($generalSetting->payload[$multiplierName] ?? 0); ?>">
                                                    <?php $__errorArgs = [$multiplierName];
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
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/membership-setting/index.blade.php ENDPATH**/ ?>