
<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Cancellation Policy</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                

                
                <label for="deadline" class="mt-2 mb-2 required">Number of days allowed to cancel <span class="text-danger">*</span></label>
                <input type="number" wire:model.live="daysToCancel" name="daysToCancel" class="form-control required-field" placeholder="" required value="<?php echo e(old('daysToCancel')); ?>">
               <div>
                   <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['daysToCancel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
               </div>

                
                <label for="cancellation" class="mt-2 mb-2 required">Cancellation Fee Policy <span class="text-danger">*</span></label><br>
                <input type="checkbox" wire:model.live="isWithCancellationFee" name="isWithCancellationFee" class="cancellation"  required <?php if(old('isWithCancellationFee') == 1): ?> <?php echo e("checked"); ?> <?php endif; ?>> With Cancellation Fee
                <!--[if BLOCK]><![endif]--><?php if($isWithCancellationFee): ?>
                    <input type="text" wire:model.live="cancellationFee" name="cancellationFee" id="cancellationFee" class="form-control mt-2 mb-2" placeholder="Cancellation Fee (in percentage)" max="100"  value="<?php echo e(!empty(old('cancellationFee')) ? old('cancellationFee') : '0'); ?>">
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <div>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['isWithCancellationFee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['cancellationFee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
                
                <label for="refundable" class="mt-2 mb-2 required">Refund Policy <span class="text-danger">*</span></label><br>
                <input type="checkbox" wire:model.live="isRefundable" name="isRefundable" class="refundable"   required <?php if(old('isRefundable') == 1): ?> <?php echo e("checked"); ?> <?php endif; ?>> Refundable
                <!--[if BLOCK]><![endif]--><?php if($isRefundable): ?>
                <input type="text" wire:model.live="refund" name="refund" id="refund" class="form-control mt-2 mb-2" placeholder="Refundable (in percentage)" max="100"  value="<?php echo e(!empty(old('refund')) ? old('refund') : '0'); ?>"><br>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    <div>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['isRefundable'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['refund'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
                <label for="policy">Policy</label>
                <?php echo app('laravel-trix')->make(\App\Models\CancellationPolicy::class, 'content'); ?>

                <?php if (isset($component)) { $__componentOriginale254b58613a968ebfd5265d1465226c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale254b58613a968ebfd5265d1465226c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textareainput','data' => ['name' => 'policy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textareainput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'policy']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $attributes = $__attributesOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__attributesOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $component = $__componentOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__componentOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['policy'];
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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Terms and Conditions</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <label for="termsAndCondtions" class="required">Terms and Conditions</label>
                
                <?php echo app('laravel-trix')->make(\App\Models\TermsAndConditions::class, 'content'); ?>

                <?php if (isset($component)) { $__componentOriginale254b58613a968ebfd5265d1465226c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale254b58613a968ebfd5265d1465226c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textareainput','data' => ['name' => 'termsAndConditions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textareainput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'termsAndConditions']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $attributes = $__attributesOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__attributesOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $component = $__componentOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__componentOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['termsAndConditions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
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
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/components/policies.blade.php ENDPATH**/ ?>