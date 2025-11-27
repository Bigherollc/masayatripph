<style>
    .fade:not(.show) {
        opacity: 100;
    }
</style>
<div class="row" >
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Hotel Facilities</h5>
                <small>Choose facilities availble in the hotel.</small>
            </div>
            <div class="card-body">
                <div class="mb-3 mt-3">
                    <div class="row">
                        <div class="col-6">
                            <label for="checkIn" class="form-label required">Check In Time: <span
                                    class="text-danger">*</span></label>
                            <input wire:model.live="checkIn" type="time" name="checkIn" id="checkIn"
                                   class="form-control required-field" value="<?php echo e(old('checkIn')); ?>" required>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['checkIn'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                        <div class="col-6">
                            <label for="checkOut" class="form-label required">Check Out Time: <span class="text-danger">*</span></label>
                            <input wire:model.live="checkOut" type="time" name="checkOut" id="checkOut"
                                   class="form-control required-field" value="<?php echo e(old('checkOut')); ?>" required>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['checkOut'];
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

                <div class="row" wire:key="<?php echo e(now()); ?>.container">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12 mb-3 mt-3">
                            <span><b><?php echo e($category['category']); ?></b></span>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <label class="container">
                                <input type="checkbox"
                                       wire:key="select_all_<?php echo e($category['category']); ?>"
                                       wire:click.debounce="checkAll(<?php echo e(json_encode(collect($category['facilities'])->pluck('id')->map(fn($id) => (string) $id)->toArray())); ?>, $event.target.checked)"
                                    <?php echo e(count(array_intersect(collect($category['facilities'])->pluck('id')->map(fn($id) => (string) $id)->toArray(), $hotelFacility)) == count($category['facilities']) ? 'checked' : ''); ?>>
                                <span class="checkmark font-bold"><i><strong>Select All</strong></i></span>
                            </label>
                        </div>

                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $category['facilities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-3 col-md-4">
                                <label class="container">
                                    <input type="checkbox"
                                           wire:key="facility_<?php echo e($facility['id']); ?>"
                                           wire:model.live="hotelFacility"
                                           name="hotelFacility"
                                           id="hotelFacility<?php echo e($facility['id']); ?>"
                                           value="<?php echo e($facility['id']); ?>">
                                    <span class="checkmark"
                                          id="checkmark<?php echo e($facility['id']); ?>"><?php echo e($facility['facility']); ?></span>
                                </label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                </div>
                
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i
                            class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span><?php echo e($id ? 'Submit' : 'Submit'); ?></span><i
                            class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/components/facilities.blade.php ENDPATH**/ ?>