<div class="card p-2">
    <div class="card-header">
        <h5>Inclusions</h5>
        <small>Select or create inclusions you want to highlight for this tour.</small>
    </div>
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-4">
                <div class="form-group mb-6">
                    <label for="icon" class="form-label">Icon</label>
                    <input type="text" name="icon" class="form-control icp icp-auto" id="icon">
                </div>
            </div>
            <div class="col-5">
                <label for="amenity" class="form-label">Inclusion</label>
                <input type="text" name="inclusion" class="form-control" id="inclusion">
            </div>
            <div class="col-3 mt-4">
                <a href="#inclusionDiv" class="btn btn-sm btn-success" id="saveInclusion">Save and Select</a>
            </div>
        </div>
        <div class="row" id="inclusionDiv">
            <?php for($i = 0; $i < count($voucherInclusions); $i++): ?>
            <div class="col-4 mb-2">
                <label class="container">
                    <input type="checkbox" name="inclusions[]" id="check<?php echo e($voucherInclusions[$i]['id']); ?>" value="<?php echo e($voucherInclusions[$i]['id']); ?>" class="input-sm inclusions">
                    <span class="checkmark"><i class="<?php echo e($voucherInclusions[$i]['icon']); ?>"></i> <?php echo e($voucherInclusions[$i]['inclusion']); ?></span>
                </label>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<div class="card p-2">
    <div class="card-header">
        <h5>Exclusions</h5>
        <small>Select or create exclusion you want to highlight for this tour.</small>
    </div>
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-4">
                <div class="form-group mb-6">
                    <label for="iconExclusion" class="form-label">Icon</label>
                    <input type="text" name="iconExclusion" class="form-control icp icp-auto" id="iconExclusion">
                </div>
            </div>
            <div class="col-5">
                <label for="exclusion" class="form-label">Inclusion</label>
                <input type="text" name="exclusion" class="form-control" id="exclusion">
            </div>
            <div class="col-3 mt-4">
                <a href="#exclusionDiv" class="btn btn-sm btn-success" id="saveExclusion">Save and Select</a>
            </div>
        </div>
        <div class="row" id="exclusionDiv">
            <?php for($i = 0; $i < count($voucherExclusions); $i++): ?>
            <div class="col-4 mb-2">
                <label class="container">
                    <input type="checkbox" name="exclusions[]" id="check<?php echo e($voucherExclusions[$i]['id']); ?>" value="<?php echo e($voucherExclusions[$i]['id']); ?>" class="input-sm inclusions">
                    <span class="checkmark"><i class="<?php echo e($voucherExclusions[$i]['icon']); ?>"></i> <?php echo e($voucherExclusions[$i]['exclusion']); ?></span>
                </label>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/transportation/create/inclusions.blade.php ENDPATH**/ ?>