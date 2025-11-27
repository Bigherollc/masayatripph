<?php $__env->startSection('title', 'Merchant Type'); ?>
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

        input[type="checkbox"] {
          pointer-events:none;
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Merchant Management</a></li>

                                    <li class="breadcrumb-item active">Merchant Type</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Merchant Type</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Merchant Types</h5>
                                <small>Below are the list of Merchant Types</small>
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
                                


                                <div class="float-right">
                                    <a href="/merchantType/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Merchant Type</a>
                                </div>


                                <div class="table-responsive dash-social">
                                    <table id="merchantTypeTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Merchant Type</th>
                                                <th>Tours</th>
                                                <th>Dining</th>
                                                <th>Transportation</th>
                                                <th>VIsa</th>
                                                <th>Created At</th>

                                                <th width="10%">Actions</th>

                                            </tr>

                                        </thead>

                                        <tbody>
                                            <?php $__currentLoopData = $merchantTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $merchantType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($merchantType['id']); ?></td>
                                                <td><?php echo e($merchantType['merchantType']); ?></td>
                                                <td>
                                                    <input type="checkbox" <?php if($merchantType['isForTours'] == 1): ?>
                                                        checked
                                                    <?php endif; ?>>
                                                </td>
                                                <td>
                                                    <input type="checkbox" <?php if($merchantType['isForDining'] == 1): ?>
                                                        checked
                                                    <?php endif; ?>>
                                                </td>
                                                <td>
                                                    <input type="checkbox" <?php if($merchantType['isForTransportation'] == 1): ?>
                                                        checked
                                                    <?php endif; ?>>
                                                </td>
                                                <td>
                                                    <input type="checkbox" <?php if($merchantType['isForVisa'] == 1): ?>
                                                        checked
                                                    <?php endif; ?>>
                                                </td>
                                                <td><?php echo e(date('F j, Y g:i a ', strtotime($merchantType['created_at']))); ?></td>

                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="/merchantType/edit/<?php echo e(Crypt::encryptString($merchantType['id'])); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                    <div class="btn-group" role="group">
                                                        <a href="/merchantType/delete/<?php echo e(Crypt::encryptString($merchantType['id'])); ?>" type="button" class="mr-2"><i class="fas fa-trash text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                </td>

                                            </tr>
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
            var table = $('#merchantTypeTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/merchantType/index.blade.php ENDPATH**/ ?>