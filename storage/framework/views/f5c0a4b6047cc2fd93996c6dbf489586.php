<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-6 pb-3">
                <label for="" class="form-label required">Voucher Name</label>
                <input type="text" class="form-control required-field" id="voucherName" name="voucherName" value="<?php echo e(old('voucherName')); ?>" required>
                
            </div>
            <div class="col-md-6 pb-3">
                <label for="merchantId" class="form-label required">Merchant</label>
                <select class="form-control required-field" id="merchantId" name="merchantId" required>
                    <option hidden>Open this select menu</option>
                    <?php $__currentLoopData = $merchants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $merchant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($merchant['id']); ?>" <?php if(old('merchantId') == $merchant['id']): ?> <?php echo e('selected'); ?> <?php endif; ?>><?php echo e($merchant['merchantName']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required required">Description</label>
                <?php echo app('laravel-trix')->make(\App\Models\Voucher::class, 'description'); ?>

            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validFrom" class="form-label required">Valid From</label>
                    <input type="date" name="validFrom" id="validFrom" class="form-control required-field" value="<?php echo e(old('validFrom')); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validUntil" class="form-label required">Valid Until</label>
                    <input type="date" name="validUntil" id="validUntil" class="form-control required-field" value="<?php echo e(old('validUntil')); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="noOfPax" class="form-label required">No. of Pax / Capacity</label>
                    <input type="number" name="noOfPax" id="noOfPax" class="form-control required-field" value="<?php echo e(old('noOfPax')); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="quantity" class="form-label required">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control required-field" value="<?php echo e(old('quantity')); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price" class="form-label required">Price</label>
                    <input type="number" name="price" id="price" class="form-control required-field" value="<?php echo e(old('price')); ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price" class="form-label required">Masaya Points (Price)</label>
                    <input type="number" name="masayaPoints" id="masayaPoints" class="form-control required-field" value="<?php echo e(old('masayaPoints')); ?>" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-6">
                    <label for="image" class="form-label required">Images</label>
                    <input type="file" name="image[]" id="image" class="form-control required-field" value="<?php echo e(old('image')); ?>" required onchange="showPreview(event)" multiple accept="image/*">
                </div>
            </div>
            <div class="col-md-12 pb-3">
                <table class="table table-bordered" id="tablePreviews" width="50%">
                    <tr>
                        <th width="10%">Primary Image</th>
                        <th width="50%">Image</th>
                    </tr>
                    <tr>
                        <td colspan="2" id="note">Preview Images will load here</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required">Transportation Category</label>
                <select class="form-control required-field" id="transportationCategoryId" name="transportationCategoryId" required>
                    <option hidden>Open this select menu</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category['id']); ?>"  <?php if(old('transportationCategoryId') == $category['id']): ?> <?php echo e('selected'); ?> <?php endif; ?>><?php echo e($category['transportationCategory']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Car Model</label>
                    <input type="text" name="carModel" id="carModel" class="form-control inp-rental" value="<?php echo e(old('carModel')); ?>">
                </div>
            </div>
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Plate No.</label>
                    <input type="text" name="plateNo" id="plateNo" class="form-control inp-rental" value="<?php echo e(old('plateNo')); ?>">
                </div>
            </div>
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Car Type</label>
                    <input type="text" name="carType" id="carType" class="form-control inp-rental" value="<?php echo e(old('carType')); ?>">
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/transportation/create/general.blade.php ENDPATH**/ ?>