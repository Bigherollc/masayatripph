<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Affiliation</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="starRating" class="form-label required">Star Rating <span class="text-danger">*</span></label>
                    <select wire:model.live="starRating" name="starRating" id="starRating" class="form-control required-field" required>
                        <!--[if BLOCK]><![endif]--><?php for($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo e($i); ?>"<?php if($i == old('starRating')): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($i); ?></option>
                        <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->
                    </select>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['starRating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                <div class="mb-3">
                    <label for="contractExpiration" class="form-label required">Contract Expiration <span class="text-danger">*</span></label>
                    <input wire:model.live="contractExpiration" type="date" name="contractExpiration" class="form-control required-field" id="contractExpiration" value="<?php echo e(old('contractExpiration')); ?>" required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contractExpiration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                <div class="mb-3">
                    <label for="contract" class="form-label required">Contract <span class="text-danger">*</span></label>
                    <input wire:model="contract" type="file" name="contract" class="form-control required-field" id="contract" >
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contract'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small><br> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    <!--[if BLOCK]><![endif]--><?php if(session('response')!== NULL && session('response')['message'] == 'Error'): ?>
                        <small style="color: red">Due to the errors encountered. We cannot save your recent upload. Please re-upload hotel contract.</small>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </div>
               <!--[if BLOCK]><![endif]--><?php if($contract_url): ?>
                    <a target="_blank" style="text-decoration: underline" href=" <?php echo e(getFileResource($contract_url)); ?>">View Current Contract</a>
               <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button    wire:loading.attr="disabled" wire:click="next"  class="btn btn-success m-1"><span>Next</span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/components/affiliation.blade.php ENDPATH**/ ?>