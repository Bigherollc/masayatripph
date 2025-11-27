<?php $__env->startSection('title', 'Transactions'); ?>

<?php $__env->startSection('customPageCSS'); ?>

    <!-- DataTables -->
    <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
    
    <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
    <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />

    
    <link href=<?php echo e(asset('plugins/selectize/css/selectize.default.css')); ?> rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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

        .short-select {
            width: 200px;
        }
    </style>

<?php $__env->stopSection(); ?>
<?php
    $status= [
     'Confirmed' => 'success',
     'Cancelled' => 'danger',
     'Added to Cart' => 'warning',
     'Paid' => 'success',
     'Forfeited' => 'danger',
     'Forfeited' => 'secondary',
     'Used' => 'dark',
     'Checkout / Unpaid' => 'warning',
     'Added to Cart / Unpaid' => 'light',
     'Masaya Point Earned' => 'light',
     'Cancelled By Masaya Team' => 'danger',
    ]
?>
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
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Transactions</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Transactions</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Filter By Month</h4>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="/transaction/travelPackage">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="filterBy">Filter By</label>
                                                <select name="filterBy" id="filterBy" class="form-control">
                                                    <option value="" hidden>Select Filter</option>
                                                    <option value="all" <?php if(Request::get('filterBy') == 'all'): ?>
                                                        <?php echo e('selected'); ?>

                                                        <?php endif; ?>>All
                                                    </option>
                                                    <option
                                                        value="bookingDate" <?php if(Request::get('filterBy') == 'bookingDate'): ?>
                                                        <?php echo e('selected'); ?>

                                                        <?php endif; ?>>Booking Date
                                                    </option>
                                                    <option
                                                        value="tour" <?php if(Request::get('filterBy') == 'tour'): ?>
                                                        <?php echo e('selected'); ?>

                                                        <?php endif; ?>>Tour Date
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="dates">Select Date</label>
                                                <input type="text" name="dates" id="dates" class="form-control" value="<?php echo e($dateRange); ?>">
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="paymentStatus">Filter By</label>
                                                <select name="paymentStatus" id="paymentStatus" class="form-control">
                                                    <option value="">All</option>
                                                    <option
                                                        <?php if(\Illuminate\Support\Facades\Request::get('paymentStatus')): ?> selected
                                                        <?php endif; ?> value="2">Unpaid
                                                    </option>
                                                    <option value="3">Paid</option>
                                                    <option value="4">Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <button type="submit" class="btn btn-primary mt-4" style="width: 100%">Filter</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                           </div>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="header-title mt-0">List of Travel Package Transactions</h4>
                            </div>
                            <div class="card-body">

                                
                                <?php if(session('response') !== null): ?>
                                    <?php if(session('response')['message'] != 'Error' && session('response')['message'] != 'DB Error'): ?>
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            <?php echo e(session('response')['message']); ?>

                                        </div>
                                    <?php elseif(session('response')['message'] == 'DB Error'): ?>
                                        <div class="alert alert-danger" role="alert"><ul>
                                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li> <?php echo e($error); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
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
                                

                                

                                <div class="d-flex justify-content-end mb-3">
                                    <!-- Export Transaction Button -->
                                    <a href="/transaction/travelPackage/transaction-export" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Transaction
                                    </a>
                                </div>
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Transaction No.</th>
                                                <th>Travel Package</th>
                                                <th>Quantity</th>
                                                <th>Merchant</th>
                                                <th>User</th>
                                                <th>Order Date</th>
                                                <th>Desired Date</th>
                                                <th>Payment Method</th>
                                                <th>Amount Paid</th>
                                                <th>Status</th>
                                                <?php if(Auth::user()->hasPermissionTo('tour transactions update')): ?>
                                                <th width="10%">Actions</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($transaction['id']); ?></td>
                                                    <td><?php echo e($transaction['transactionNumber']); ?></td>
                                                    <td><?php echo e($transaction['voucher_name']); ?></td>
                                                    <td><?php echo e($transaction['count']); ?></td>
                                                    <td><?php echo e($transaction['guest_name'] ?? '-'); ?></td>
                                                    <td><?php echo e($transaction['merchant_name']); ?></td>
                                                    <td><?php echo e($transaction['order_date'] != null ? date('M j, Y', strtotime($transaction['order_date'])) : '--'); ?></td>
                                                    <td><?php echo e($transaction['desired_date'] != null ? date('M d, Y', strtotime($transaction['desired_date'])) : '--'); ?></td>
                                                    <td><?php echo e($transaction['payment_method']); ?></td>
                                                    <td><?php echo e($transaction['currency'].' '.number_format($transaction['amount_paid'], 2)); ?></td>
                                                    <td>
                                                        <span class="badge badge-<?php echo e($status[$transaction['status']]); ?>"><?php echo e($transaction['status']); ?></span>
                                                    </td>
                                                    <?php if(Auth::user()->hasPermissionTo('tour transactions update')): ?>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/transaction/travelPackage/edit/<?php echo e(Crypt::encryptString($transaction['id'])); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                        </div>
                                                        
                                                    </td>
                                                    <?php endif; ?>
                                                </tr><!--end tr-->

                                                <?php echo $__env->make('modals.delete', [
                                                    'id' => $transaction['id'],
                                                    'name' => $transaction['transactionNumber'],
                                                    'type' => 'Transaction',
                                                    'action' => '/transaction/travelPackage/delete/' . Crypt::encryptString($transaction['id']),
                                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted">Showing <?php echo e($transactions->firstItem()); ?> to <?php echo e($transactions->lastItem()); ?> of <?php echo e($transactions->total()); ?> results</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                                                <select id="perPage" class="form-control form-control-sm" style="width: auto;" onchange="changePerPage(this.value)">
                                                    <option value="5" <?php echo e(request('perPage') == 5 ? 'selected' : ''); ?>>5</option>
                                                    <option value="10" <?php echo e(request('perPage', 10) == 10 ? 'selected' : ''); ?>>10</option>
                                                    <option value="20" <?php echo e(request('perPage') == 20 ? 'selected' : ''); ?>>20</option>
                                                    <option value="50" <?php echo e(request('perPage') == 50 ? 'selected' : ''); ?>>50</option>
                                                    <option value="100" <?php echo e(request('perPage') == 100 ? 'selected' : ''); ?>>100</option>
                                                </select>
                                            </div>
                                            <?php echo e($transactions->appends(request()->except('page'))->links("pagination::bootstrap-5")); ?>

                                        </div>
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
    
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    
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
                dom: 'Brt',
                buttons: ['csv', 'excel', 'pdf'],
                paging: false,
                searching: false,
                info: false
            });
        });
        $('input[name="dates"]').daterangepicker();

        function changePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('perPage', value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/transaction/travelPackage/index.blade.php ENDPATH**/ ?>