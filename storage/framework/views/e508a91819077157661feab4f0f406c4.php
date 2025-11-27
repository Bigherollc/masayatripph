<?php $__env->startSection('title', 'Hotel - Bookings'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <!-- DataTables -->
    <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css"/>
    <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css"/>
    <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css"/>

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
                                    <li class="breadcrumb-item">
                                        <?php if($hotel): ?> 
                                            <a href="/hotel"><?php echo e($hotel['hotelName']); ?></a>
                                        <?php else: ?>
                                            <a href="javascript:void(0);">All Hotels</a>
                                        <?php endif; ?>
                                    </li>
                                    <li class="breadcrumb-item active">Bookings</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Bookings</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                
                <?php if(session('response') !== null): ?>
                    <?php if(session('response')['message'] != 'Error'): ?>
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            <?php echo e(session('response')['message']); ?>

                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li> <?php echo e($error[0]); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <?php if(request('status') == 'today' || request('status') == null): ?>
                                <div class="card-header">
                                    <h5>Arriving Today</h5>
                                    <small>Below are the list of bookings expected today for <?php echo e($hotel ? $hotel['hotelName'] : 'all hotels'); ?>.</small>
                                </div>
                            <?php elseif(request('status') == 'future'): ?>
                                <div class="card-header">
                                    <h5>Future Bookings</h5>
                                    <small>Below are the list of future bookings for <?php echo e($hotel ? $hotel['hotelName'] : 'all hotels'); ?>.</small>
                                </div>
                            <?php elseif(request('status') == 'past'): ?>
                                <div class="card-header">
                                    <h5>Past Bookings</h5>
                                    <small>Below are the list of pst bookings for <?php echo e($hotel ? $hotel['hotelName'] : 'all hotels'); ?>.</small>
                                </div>
                            <?php endif; ?>

                            <?php
                                $action = $hotel ? \Illuminate\Support\Facades\Crypt::encryptString($hotel['id']) : '';
                            ?>

                            <div class="card-body">
                                <div class=" d-flex">
                                    <form method="get" action="/hotel/bookings/<?php echo e($action); ?>" class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="all">
                                        <button type="submit" class="btn  <?php echo e(request('status') == 'all' || request('status') == null ? 'btn-primary' : 'btn-outline-primary'); ?> ml-2">All</button>
                                    </form>
                                    <form method="get" action="/hotel/bookings/<?php echo e($action); ?>" class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="today">
                                        <button type="submit" class="btn  <?php echo e(request('status') == 'today' ? 'btn-primary' : 'btn-outline-primary'); ?> ml-2">Arriving Today</button>
                                    </form>
                                    <form method="get"
                                          action="/hotel/bookings/<?php echo e($action); ?>"
                                          class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="future">
                                        <button type="submit" class="btn  <?php echo e(request('status') == 'future' ? 'btn-primary' : 'btn-outline-primary'); ?>  ml-2">Future Booking</button>
                                    </form>
                                    <form method="get"
                                          action="/hotel/bookings/<?php echo e($action); ?>"
                                          class="form-group d-flex mr-2">
                                        <input type="hidden" name="status" value="past">
                                        <button type="submit" class="btn <?php echo e(request('status') == 'past' ? 'btn-primary' : 'btn-outline-primary'); ?> ml-2">Past Booking</button>
                                    </form>
                                </div>
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                        <tr>
                                            <th>Transaction No.</th>
                                            <?php if(!$hotel): ?> <th>Hotel</th> <?php endif; ?>
                                            <th>Guest Name</th>
                                            <th>Room</th>
                                            <th>Booked For</th>
                                            <th>Rate Plan</th>
                                            <?php if(request('status') == 'today'): ?>
                                                <th width="10%">Actions</th>
                                            <?php endif; ?>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php if(count($bookings)): ?>
                                            <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($booking->transactionNumber); ?></td>
                                                    <?php if(!$hotel): ?> <td><?php echo e($booking->hotelName); ?></td> <?php endif; ?>
                                                    <td><?php echo e($booking->guestName); ?></td>
                                                    <td><?php echo e($booking->roomType); ?>, <?php echo e($booking->bedConfiguration); ?></td>
                                                    <td><?php echo e(\Carbon\Carbon::parse($booking->checkIn)->format('M d, Y')); ?>

                                                        to <?php echo e(\Carbon\Carbon::parse($booking->checkOut)->format('M d, Y')); ?></td>
                                                    <td><?php echo e($booking->roomPlanName); ?></td>
                                                    <?php if(request('status') == 'today'): ?>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="#" data-toggle="modal" data-target="#updateBooking<?php echo e($booking->id); ?>" type="button" class="mr-2"><i class="fas fa-check text-primary font-16" title="Edit"></i></a>
                                                            </div>
                                                            <div class="btn-group" role="group">
                                                                <a href="#" data-toggle="modal" data-target="#cancelModal<?php echo e($booking->id); ?>" type="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16" title="Cancel"></i></a>
                                                            </div>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                                <?php echo $__env->make('modals.updateBooking', [
                                                    'id' => $booking->id,
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                <?php echo $__env->make('modals.cancel', [
                                                    'id' => $booking->id,
                                                    'name' => $booking->transactionNumber,
                                                    'type' => 'Transaction',
                                                    'action' => '/transaction/room/cancel/' . Crypt::encryptString( $booking->id),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <tr><td colspan="99" class="pt-2 pb-2 text-center">No data</td></tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                    <div>
                                        <?php echo e($bookings->links()); ?>

                                    </div>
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
    <script>
        $(document).ready(function () {
            var table = $('#hotelTable, #futureTable, #pastTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/bookings/index.blade.php ENDPATH**/ ?>