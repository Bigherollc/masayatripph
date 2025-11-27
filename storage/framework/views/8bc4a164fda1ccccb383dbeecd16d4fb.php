<form action="/profile/update/<?php echo e(Crypt::encryptString($profile['id'])); ?>" method="POST" id="formProfile">
    <?php echo csrf_field(); ?>
    <div class="row ">
        <div class="col-12">
            <div class="px-5 rounded">
                <div class="fs-3  text-dark">
                    Personal and account information
                </div>
                <p style="max-width: 40rem">Keep us posted by managing your profile here.</p>

                <div class="card-body">
                    <div class="row ">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="firstName"><?php echo e($masaya->translate('First Name')); ?></label>
                                <input type="text" name="firstName" class="form-control" id="firstName" placeholder="First Name" value="<?php echo e($profile['firstName']); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="lastName"><?php echo e($masaya->translate('Last Name')); ?></label>
                                <input type="text" name="lastName" class="form-control" id="lastName" placeholder="Last Name" value="<?php echo e($profile['lastName']); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="city"><?php echo e($masaya->translate('City')); ?></label>
                                <input type="text" name="city" class="form-control" id="city" placeholder="City" value="<?php echo e(count($profile['customer']) ?$profile['customer'][0]['city'] : ''); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="country"><?php echo e($masaya->translate('Country')); ?></label>
                                <input type="text" name="country" class="form-control" id="country" placeholder="Country" value="<?php echo e(count($profile['customer']) ? $profile['customer'][0]['country'] : ''); ?>" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="birthday"><?php echo e($masaya->translate('Birthday')); ?></label>
                                <input type="date" name="birthday" class="form-control" id="birthday" placeholder="Birthday" value="<?php echo e(count($profile['customer']) ? $profile['customer'][0]['birthday'] : ''); ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="passport"><?php echo e($masaya->translate('Passport')); ?></label>
                                <input type="text" name="passport" class="form-control" id="passport" placeholder="Passport Number" value="<?php echo e(count($profile['customer']) ? $profile['customer'][0]['passport'] : ''); ?>">
                            </div>
                            <div class="form-group mb-3">
                                <label for="mobileNumber"><?php echo e($masaya->translate('Mobile Number')); ?></label>
                                <input type="text" name="mobileNumber" class="form-control" id="mobileNumber" placeholder="Mobile No. (11 Digit Number)" value="<?php echo e($profile['mobileNumber']); ?>"
                                    required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email"><?php echo e($masaya->translate('Email Address')); ?></label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Email Address" value="<?php echo e($profile['email']); ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 float-end">
                        <button type="submit" class="nir-btn w-100" id="btnUpdateProfile"><?php echo e($masaya->translate('Update Profile')); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/profile/profile.blade.php ENDPATH**/ ?>