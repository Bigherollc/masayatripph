<div class="card">
    <div class="card-body">
        <div class="card p-2">
            <div class="card-header">
                <h5>Inclusions</h5>
                <small>Select or create inclusions you want to highlight for this tour.</small>
            </div>
            <div class="card-body-main pt-4">
                
                <div class="row">
                    <div class="col-12 mb-2">
                      <label for="custom_inclusions" class="form-label required">Additonal Inclusions<span class="text-danger"></span></label>
                        <textarea wire:model="custom_inclusions" name="custom_inclusions" id="custom_inclusions"
                            placeholder="Enter inclusions" class="form-control mb-3"
                            value=""></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['inclusions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small style="color:red"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-2">
            <div class="card-header">
                <h5>Exclusions</h5>
                <small>Select or create exclusion you want to highlight for this tour.</small>
            </div>
            <div class="card-body-main pt-4">
                
                 <div class="row">
                    <div class="col-12 mb-2">
                      <label for="custom_exclusions" class="form-label required">Additional Exclusions<span class="text-danger"></span></label>
                        <textarea wire:model="custom_exclusions" name="custom_exclusions" id="custom_exclusions"
                            placeholder="Enter exclusions" class="form-control mb-3"
                            value=""></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['exclusions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small style="color:red"><?php echo e($message); ?></small>
                        <?php unset($message);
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
            <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1 mr-2"><i
                    class="fa fa-arrow-left"></i><span> Back</span></button>
        </div>
        <div class="mb-0 float-right">
            <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span><?php echo e($id ? 'Submit' : 'Submit'); ?></span><i
                    class="fa fa-arrow-right ml-2"></i></button>
        </div>
    </div>
</div>


<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/components/inclusion_exclusion.blade.php ENDPATH**/ ?>