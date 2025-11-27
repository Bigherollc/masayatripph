<?php $__env->startSection('title', 'Dining'); ?>
<?php $__env->startSection('customPageCSS'); ?>

<link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
<link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
<link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<style>
    th {
        vertical-align: middle !important;
    }

    .dt-button {
        color: #fff;
        background-color: #506ee4;
        border-color: #506ee4;
        font-weight: 400;
        text-align: center;
        vertical-align: middle;
        display: inline-block;
        padding: 0.375rem 0.75rem;
        font-size: 0.845rem;
        border-radius: 0.25rem;
        border: 1px solid transparent;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }

    button {
        border: none;
        background-color: transparent;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    // Define route helpers based on guard
    $isAdmin = Auth::guard('admin')->check();
    $isPartner = Auth::guard('partner')->check();
    $adminUser = Auth::guard('admin')->user();
    
    // Determine the back route based on user type and role
    $backRoute = '#';
    if ($isAdmin && $adminUser) {
        if ($adminUser->hasRole('Super Admin')) {
            $backRoute = route('admin.dining.vouchers.index');
        } elseif ($adminUser->hasRole('Admin')) {
            $backRoute = route('restaurant.management.vouchers');
        }
    } elseif ($isPartner) {
        $backRoute = route('partner.vouchers.index');
    }
    
    // Update route for form
    $updateRoute = $isAdmin ? route('admin.dining.vouchers.update', $voucher->id) : 
                   ($isPartner ? route('partner.vouchers.update', $voucher->id) : '#');
?>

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
                                <li class="breadcrumb-item">
                                    <a href="<?php echo e($backRoute); ?>">
                                        Voucher Management
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">Voucher</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Edit Voucher </h4>
                    </div>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-12">
                    <div class="mb-0 float-left">
                        <a href="<?php echo e($backRoute); ?>" class="btn btn-primary m-1">
                            <i class="fa fa-arrow-left"></i>
                            <span>Back to Vouchers list</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Page Content -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>General Information</h5>
                            <small>Items with (<span style="color:red">*</span>) are required.</small>
                        </div>

                        
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <form action="<?php echo e($updateRoute); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="restaurant_id">Restaurant</label>
                                                    <select class="form-control" id="restaurant_id" name="restaurant_id">
                                                        <?php $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($restaurant->id); ?>" <?php echo e($voucher->restaurant_id == $restaurant->id ? 'selected' : ''); ?>>
                                                                <?php echo e($restaurant->name); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Voucher Name</label>
                                                    <input type="text" class="form-control" id="name" name="name"
                                                        value="<?php echo e($voucher->name); ?>" required>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unique">Voucher Code</label>
                                                    <input type="text" class="form-control" id="unique" name="unique"
                                                        value="<?php echo e($voucher->unique); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="validity_from">Validity From</label>
                                                    <input type="date" class="form-control" id="validity_from"
                                                        name="validity_from"
                                                        value="<?php echo e(date('Y-m-d', strtotime($voucher->validity_from))); ?>"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="validity_to">Validity To</label>
                                                    <input type="date" class="form-control" id="validity_to"
                                                        name="validity_to"
                                                        value="<?php echo e(date('Y-m-d', strtotime($voucher->validity_to))); ?>"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                      
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <select class="form-control" id="status" name="status">
                                                        <option value="1" <?php echo e($voucher->status == 1 ? 'selected' : ''); ?>>Active</option>
                                                        <option value="0" <?php echo e($voucher->status == 0 ? 'selected' : ''); ?>>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="discount_type">Discount Type</label>
                                                    <select class="form-control" id="discount_type" name="discount_type">
                                                        <option value="percentage" <?php echo e($voucher->discount_type == 'percentage' ? 'selected' : ''); ?>>Percentage</option>
                                                        <option value="fixed" <?php echo e($voucher->discount_type == 'fixed' ? 'selected' : ''); ?>>Fixed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="discount_value">Discount Value</label>
                                                    <input type="number" class="form-control" id="discount_value" name="discount_value" value="<?php echo e($voucher->discount_value); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="selling_price">Selling Price</label>
                                                    <input type="number" class="form-control" id="selling_price" name="selling_price" value="<?php echo e($voucher->selling_price); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="masaya_points">Masaya Points</label>
                                                    <input type="number" class="form-control" id="masaya_points" name="masaya_points" value="<?php echo e($voucher->masaya_points); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="usage_limit_coupon">Usage Limit per Coupon</label>
                                                    <input type="number" class="form-control" id="usage_limit_coupon" name="usage_limit_coupon" value="<?php echo e($voucher->usage_limit_coupon); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="usage_limit_person">Usage Limit per Person</label>
                                                    <input type="number" class="form-control" id="usage_limit_person" name="usage_limit_person" value="<?php echo e($voucher->usage_limit_person); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Update Voucher</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('js'); ?>
<script type="text/javascript">
    let masayaPointsValue = JSON.parse('<?php echo json_encode($masaya_points); ?>');


    $('#restaurant_id').select2({
        placeholder: "Select a Restaurant",
        allowClear: false
    });

    document.getElementById('selling_price').addEventListener('input', function() {
        sellingPrice = this.value;
        let masayaPoints = Math.round(sellingPrice / masayaPointsValue);
        document.getElementById('masaya_points').value = masayaPoints;
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/vouchers/edit.blade.php ENDPATH**/ ?>