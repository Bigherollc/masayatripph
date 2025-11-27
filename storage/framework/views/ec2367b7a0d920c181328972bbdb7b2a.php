<?php $__env->startSection('title', 'Transportations '); ?>
<?php $__env->startSection('customPageCSS'); ?>

    <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
    <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
    <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Transportation Management</a></li>
                                    <li class="breadcrumb-item active">Transportations </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Transportations </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Transportations </h5>
                                <small>Below are the list of transportations </small>
                            </div>
                            <div class="card-body">
                                <!-- Placeholder for success alert -->


                                
                                <?php if(session('response') !== null): ?>
                                    <?php if(session('response')['message'] != 'Error'): ?>
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            <?php echo e(session('response')['message']); ?>

                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li> <?php echo e($error[0]); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                

                                <?php if(Auth::user()->hasPermissionTo('transportation voucher create')): ?>
                                <div class="float-right">
                                    <a href="/transportation/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Transportation</a>
                                </div>
                                <?php endif; ?>

                                <div class="table-responsive dash-social">
                                    <table id="transportationTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Voucher</th>
                                                <th>Merchant</th>
                                                <th>Category</th>
                                                <th>Availability</th>
                                                <th>No. of Pax</th>
                                                <th>Validity Period</th>
                                                <th>Price per voucher</th>
                                                <th>Created At</th>
                                                <?php if(Auth::user()->hasPermissionTo('transportation voucher update')): ?>
                                                <th width="10%">Actions</th>
                                                <?php endif; ?>
                                            </tr>

                                        </thead>

                                        <tbody>
                                            <?php $__currentLoopData = $transportations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transportation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($transportation['id']); ?></td>
                                                    <td><?php echo e($transportation['voucher']['voucherName']); ?></td>
                                                    <td><?php echo e($transportation['merchant']['merchantName']); ?></td>
                                                    <td><?php echo e($transportation['transportation_category']['transportationCategory']); ?></td>
                                                    <td><?php echo e(number_format($transportation['voucher']['quantity'])); ?></td>
                                                    <td><?php echo e(number_format($transportation['voucher']['noOfPax'])); ?></td>
                                                    <td><?php echo e(date('M d', strtotime($transportation['voucher']['validFrom']))); ?> to <?php echo e(date('M d, Y', strtotime($transportation['voucher']['validUntil']))); ?></td>
                                                    <td>₱ <?php echo e(number_format($transportation['voucher']['price'])); ?></td>
                                                    <td><?php echo e(date('F j, Y', strtotime($transportation['created_at']))); ?></td>
                                                    
                                                    <?php if(Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transportationUpdate == 1): ?>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/transportation/edit/<?php echo e($transportation['id']); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                        </div>
                                                        <?php if($transportation['voucher']['status'] == 1): ?>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deactivateModal<?php echo e($transportation['id']); ?>" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16"
                                                                    title="Deactivate"></i></a>
                                                        </div>
                                                        <?php else: ?>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#activateModal<?php echo e($transportation['id']); ?>" type="button" class="mr-2"><i
                                                                    class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                        </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <?php endif; ?>
                                                </tr>
                                                <?php echo $__env->make('modals.activate', [
                                                    'id' => $transportation['id'],
                                                    'name' => $transportation['voucher']['voucherName'],
                                                    'type' => 'Transportation Voucher',
                                                    'action' => '/transportation/activateDeactivateVoucher/' . Crypt::encryptString($transportation['voucher']['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
                                                <?php echo $__env->make('modals.deactivate', [
                                                     'id' => $transportation['id'],
                                                    'name' => $transportation['voucher']['voucherName'],
                                                    'type' => 'Transportation Voucher',
                                                    'action' => '/transportation/activateDeactivateVoucher/' . Crypt::encryptString($transportation['voucher']['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Obsolete Transportations </h5>
                                <small>Below are the list of obsolete transportations </small>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive dash-social">
                                    <table id="transportationTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Voucher</th>
                                                <th>Merchant</th>
                                                <th>Category</th>
                                                <th>Availability</th>
                                                <th>No. of Pax</th>
                                                <th>Validity Period</th>
                                                <th>Price per voucher</th>
                                                <th>Created At</th>
                                                <?php if(Auth::user()->hasPermissionTo('transportation voucher create')): ?>
                                                <th width="10%">Actions</th>
                                                <?php endif; ?>
                                            </tr>

                                        </thead>

                                        <tbody>
                                            <?php $__currentLoopData = $obsoleteTransportations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transportation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($transportation['id']); ?></td>
                                                    <td><?php echo e($transportation['voucher']['voucherName']); ?></td>
                                                    <td><?php echo e($transportation['merchant']['merchantName']); ?></td>
                                                    <td><?php echo e($transportation['transportation_category']['transportationCategory']); ?></td>
                                                    <td><?php echo e(number_format($transportation['voucher']['quantity'])); ?></td>
                                                    <td><?php echo e(number_format($transportation['voucher']['noOfPax'])); ?></td>
                                                    <td><?php echo e(date('M d', strtotime($transportation['voucher']['validFrom']))); ?> to <?php echo e(date('M d, Y', strtotime($transportation['voucher']['validUntil']))); ?></td>
                                                    <td>₱ <?php echo e(number_format($transportation['voucher']['price'])); ?></td>
                                                    <td><?php echo e(date('F j, Y', strtotime($transportation['created_at']))); ?></td>
                                                    
                                                    <?php if(Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transportationUpdate == 1): ?>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/transportation/edit/<?php echo e($transportation['id']); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                        </div>
                                                        <?php if($transportation['voucher']['status'] == 1): ?>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deactivateModal<?php echo e($transportation['id']); ?>" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16"
                                                                    title="Deactivate"></i></a>
                                                        </div>
                                                        <?php else: ?>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#activateModal<?php echo e($transportation['id']); ?>" type="button" class="mr-2"><i
                                                                    class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                        </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <?php endif; ?>
                                                </tr>
                                                <?php echo $__env->make('modals.activate', [
                                                    'id' => $transportation['id'],
                                                    'name' => $transportation['voucher']['voucherName'],
                                                    'type' => 'Transportation Voucher',
                                                    'action' => '/transportation/activateDeactivateVoucher/' . Crypt::encryptString($transportation['voucher']['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
                                                <?php echo $__env->make('modals.deactivate', [
                                                     'id' => $transportation['id'],
                                                    'name' => $transportation['voucher']['voucherName'],
                                                    'type' => 'Transportation Voucher',
                                                    'action' => '/transportation/activateDeactivateVoucher/' . Crypt::encryptString($transportation['voucher']['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
    
    <script src=<?php echo e(asset('plugins/datatables/jquery.dataTables.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/dataTables.select.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/buttons.print.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/buttons.html5.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/dataTables.buttons.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/buttons.colVis.min.js')); ?>></script>
    <script src=<?php echo e(asset('plugins/datatables/jszip.min.js')); ?>></script>

    
    <script src=<?php echo e(asset('plugins/datatables/responsive.bootstrap4.min.js')); ?>></script>
    <script>
        $(document).ready(function() {
            var table = $('#transportationTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/transportation/index.blade.php ENDPATH**/ ?>