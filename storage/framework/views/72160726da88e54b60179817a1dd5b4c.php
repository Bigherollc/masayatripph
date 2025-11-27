<?php $__env->startSection('title', 'Hotel - Room Type'); ?>

<?php $__env->startSection('customPageCSS'); ?>

    <!-- DataTables -->
    <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
    
    <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
    <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />

    
    <link href=<?php echo e(asset('plugins/selectize/css/selectize.default.css')); ?> rel="stylesheet" type="text/css" />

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a><?php echo e($hotel['hotelName']); ?></li>
                                    <li class="breadcrumb-item active">Room Details</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Room Details</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of <?php echo e($hotel['hotelName']); ?> Room Types</h5>
                                <small>Below are the list of rooms in  <?php echo e($hotel['hotelName']); ?>.</small>
                            </div>
                            <div class="card-body">
                
                                
                                <?php if(session('response') !== null): ?>
                                    <?php if(session('response')['message'] != 'Error'): ?>
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            <?php echo e(session('response')['message']); ?>

                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                            <ul>
                                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li> <?php echo e($error[0]); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if($can_create): ?>
                                <div class="float-right">
                                    <a href="<?php echo e(route('roomType.create', ['hotelId' => Crypt::encryptString($hotel['id'])])); ?>" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Room Type</a>
                                </div>
                                <?php endif; ?>
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table table-bordered" style="width: 100%; white-space: nowrap">
                                        <thead class="thead-light">
                                            <tr>
                                                <th rowspan="2">ID</th>
                                                <th rowspan="2">Room Type</th>
                                                <th rowspan="2">Bed Type</th>
                                                
                                                <th colspan="2" class="text-center">Child</th>
                                                <th colspan="2" class="text-center">Adult</th>
                                                <th colspan="2" class="text-center">Total</th>
                                                
                                                <th rowspan="2" class="text-center">Status</th>
                                                <th rowspan="2">Created At</th> 
                                                <?php if($can_update_delete): ?>
                                                    <th width="10%" rowspan="2">Actions</th>
                                                <?php endif; ?>
                                            </tr>
                                            <tr>
                                                <th class="text-center">Min</th>
                                                <th class="text-center">Max</th>
                                                <th class="text-center">Min</th>
                                                <th class="text-center">Max</th>
                                                <th class="text-center">Min</th>
                                                <th class="text-center">Max</th>
                                            </tr>
                                        </thead>
                
                                        <tbody>
                                            <?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($roomType['id']); ?></td>
                                                    <td><?php echo e($roomType['type']); ?></td>
                                                    <td><?php echo e($roomType['bedConfiguration']); ?></td>
                                                    
                                                    <td><?php echo e($roomType['childMin']); ?></td>
                                                    <td><?php echo e($roomType['childMax']); ?></td>
                                                    <td><?php echo e($roomType['adultMin']); ?></td>
                                                    <td><?php echo e($roomType['adultMax']); ?></td>
                                                    <td><?php echo e($roomType['minimumOccupants']); ?></td>
                                                    <td><?php echo e($roomType['maximumOccupants']); ?></td>
                                                    
                
                                                    <td>
                                                        <?php if($roomType['status'] == 1): ?>
                                                            <span style="color: green">Active</span>
                                                        <?php else: ?>
                                                            <span style="color: red">Deactivated</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo e(date('F j, Y g:i a ', strtotime($roomType['created_at']))); ?></td>
                                                        <?php if($can_update_delete): ?>
                                                        <td>
                                                            <?php if($can_update): ?>
                                                                <div class="btn-group" role="group">
                                                                    <a href="/hotel/roomType/<?php echo e(request()->route('hotelId')); ?>/view/<?php echo e(Crypt::encryptString($roomType['id'])); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                                </div>
                                                                <?php if($roomType['status'] == '1'): ?>
                                                                    <div class="btn-group" role="group">
                                                                        <a href="#" data-toggle="modal" data-target="#deactivateModal<?php echo e($roomType['id']); ?>" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate"></i></a>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="btn-group" role="group">
                                                                        <a href="#" data-toggle="modal" data-target="#activateModal<?php echo e($roomType['id']); ?>" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                            <?php if(empty($roomType['room']) && $can_delete): ?>
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#deleteModal<?php echo e($roomType['id']); ?>" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
                                                        <?php endif; ?>
                                                </tr><!--end tr-->
                                                <?php echo $__env->make('modals.activate', [
                                                    'id' => $roomType['id'],
                                                    'name' => $roomType['type'],
                                                    'type' => 'Room Type',
                                                    'action' => '/hotel/roomType/activate/' . Crypt::encryptString($roomType['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                
                                                <?php echo $__env->make('modals.deactivate', [
                                                    'id' => $roomType['id'],
                                                    'name' => $roomType['type'],
                                                    'type' => 'Room Type',
                                                    'action' => '/hotel/roomType/deactivate/' . Crypt::encryptString($roomType['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                
                                                <?php echo $__env->make('modals.deactivateMany', [
                                                    'type' => 'Room Type',
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                
                                                <?php echo $__env->make('modals.delete', [
                                                    'id' => $roomType['id'],
                                                    'name' => $roomType['type'],
                                                    'type' => 'Room Type',
                                                    'action' => '/hotel/roomType/delete/' . Crypt::encryptString($roomType['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->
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

    
    <script src=<?php echo e(asset('plugins/selectize/js/standalone/selectize.min.js')); ?>></script>

    
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>"
                }
            });

            var table = $('#hotelTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/RoomTypes/resources/views/index.blade.php ENDPATH**/ ?>