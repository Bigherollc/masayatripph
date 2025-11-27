<!-- Include Bootstrap Fileinput CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.0.8/css/fileinput.min.css" rel="stylesheet">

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
                <h5>Terms and Conditions</h5>
                
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="card" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="termsAndConditions" class="form-label">Terms and Conditions</label>
                                <textarea name="termsAndConditions" class="form-control required-field" id="termsAndConditions" rows="6"><?php echo e(old('termsAndConditions', $restaurant->termsAndConditions)); ?></textarea>
                                <?php $__errorArgs = ['termsAndConditions'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small style="color:red"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/restaurant/edit/terms.blade.php ENDPATH**/ ?>