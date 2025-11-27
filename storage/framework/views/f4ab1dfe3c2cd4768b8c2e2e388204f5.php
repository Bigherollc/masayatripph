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
                <h5>Property Contact</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">




                <div class="" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="userType0" class="form-label required">User Type <span class="text-danger">*</span></label>
                                <select wire:model.live="contactPeople_userType" name="userType" id="userType0" class="form-control required-field">
                                    <option value="">No user account needed</option>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $userTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($userType['id']); ?>" <?php if($userType['id'] == old('userType0')): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($userType['type']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactPeople_userType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div class="col-6">
                                <label for="designation0" class="form-label required">Designation / Position <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_designation" type="text" name="designation0" class="form-control required-field" id="designation0" value="<?php echo e(old('designation0')); ?>" required>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactPeople_designation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="firstName0" class="form-label required">First Name <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_firstName" type="text" name="firstName0" class="form-control required-field" id="firstName0" value="<?php echo e(old('firstName0')); ?>" required>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactPeople_firstName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-6">
                                <label for="lastName0" class="form-label required">Last Name <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_lastName" type="text" name="lastName0" class="form-control required-field" id="lastName0" value="<?php echo e(old('lastName0')); ?>" required>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactPeople_lastName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="contactNumber0" class="form-label required">Contact No. <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_contactNumber" type="text" name="contactNumber0" class="form-control required-field" id="contactNumber0" value="<?php echo e(old('contactNumber0')); ?>" required>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactPeople_contactNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-6">
                                <label for="email0" class="form-label required">Email <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_email" type="email" name="email0" class="form-control required-field" id="email0" value="<?php echo e(old('email0')); ?>" required>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactPeople_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button    wire:loading.attr="disabled"  wire:click="back" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button    wire:loading.attr="disabled" wire:click="next"  class="btn btn-success m-1"><span>Next</span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/components/contact.blade.php ENDPATH**/ ?>