<?php $__env->startSection('title', 'Dining Transactions'); ?>
<?php $__env->startSection('customPageCSS'); ?>

    <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
    <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
    <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Management</a></li>

                                    <li class="breadcrumb-item active">Dining Transactions </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Dining Transactions</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="header-title mt-0">Filter Transactions</h4>
                                <small class="mt-3">Please click filter button to view results.</small>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="/diningTransactionDetail">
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
                                                        value="consumedDate" <?php if(Request::get('filterBy') == 'consumedDate'): ?>
                                                        <?php echo e('selected'); ?>

                                                        <?php endif; ?>>Consumed Date
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="dates">Select Date</label>
                                                <input type="text" name="dates" id="dates" class="form-control"
                                                       value="<?php echo e($dateRange); ?>" >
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
                                        <div class="col-3">
                                            <button type="submit" class="btn btn-primary mt-4" style="width: 100%">
                                                Filter
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Dining Transactions</h5>
                                <small>Below are the list of dining Transactions</small>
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
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                                class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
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
                                    <a href="/diningTransactionDetail/export" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Transaction
                                    </a>

                                    <!-- Add Dining Transaction Button -->
                                    <a href="/diningTransactionDetail/create" class="btn btn-primary px-4 ml-2">
                                        <i class="mdi mdi-plus-circle-outline mr-2"></i>Add Dining Transaction
                                    </a>
                                </div>


                                <div class="table-responsive dash-social">
                                    <table id="diningTransactionTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Merchant</th>
                                                <th>Amount</th>
                                                <th>Payment Method</th>
                                                <th>Guest Name</th>
                                                <th>Voucher Name</th>
                                                <th>Voucher No.</th>
                                                <th>Count</th>
                                                <th>Consumed At</th>
                                                <th>Created At</th>
                                                <th width="10%">Actions</th>
                                            </tr>

                                        </thead>

                                        <tbody>
                                            <?php $__currentLoopData = $transactionDiningDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transactionDiningDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($transactionDiningDetail['id'] ?? ''); ?></td>

                                                    <td><?php echo e($transactionDiningDetail['voucher']['restaurant']['name'] ?? ''); ?>

                                                    </td>
                                                    <td><?php echo e($transactionDiningDetail['transactionDeals']['transaction']['totalPrice'] ?? ''); ?></td>
                                                    <td><?php echo e($transactionDiningDetail['transactionDeals']['transaction']['paymentMethod'] ?? ''); ?></td>

                                                    <td>
                                                        <?php echo e(($transactionDiningDetail['transactionDeals']['transaction']['user']['firstName'] ?? '') . ' ' . ($transactionDiningDetail['transactionDeals']['transaction']['user']['lastName'] ?? '')); ?>

                                                    </td>

                                                    <td><?php echo e($transactionDiningDetail['voucher']['name'] ?? ''); ?></td>
                                                    <td><?php echo e($transactionDiningDetail['voucherNo'] ?? ''); ?></td>
                                                    <td><?php echo e($transactionDiningDetail['count'] ?? ''); ?></td>
                                                    <td><?php echo e($transactionDiningDetail['consumedAt'] ?? ''); ?></td>

                                                    <td>
                                                        <?php if(!empty($transactionDiningDetail['created_at'])): ?>
                                                             <?php echo e(date('M d, Y', strtotime($transactionDiningDetail['created_at']))); ?>

                                                        <?php endif; ?>
                                                    </td>

                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/diningTransactionDetail/edit/<?php echo e(Crypt::encryptString($transactionDiningDetail['id'])); ?>"
                                                                type="button" class="mr-2">
                                                                <i class="fas fa-edit text-primary font-16"
                                                                    title="Edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>

                                    </table>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted">Showing <?php echo e($transactionDiningDetails->firstItem()); ?> to <?php echo e($transactionDiningDetails->lastItem()); ?> of <?php echo e($transactionDiningDetails->total()); ?> results</span>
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
                                            <?php echo e($transactionDiningDetails->appends(request()->except('page'))->links("pagination::bootstrap-5")); ?>

                                        </div>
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
    <script>
        $(document).ready(function() {
            var table = $('#diningTransactionTable').DataTable({
                dom: 'Brt',
                buttons: ['csv', 'excel', 'pdf'],
                paging: false,
                searching: false,
                responsive: true,
                order: [[0, 'desc']],
                info: false
            });
        });


        $('input[name="dates"]').daterangepicker();

        // $('#filterBy').on('change', function () {
        //     if ($(this).val() == 'all') {
        //         $('#dates').attr('disabled', true)
        //     } else {
        //         $('#dates').attr('disabled', false)
        //     }
        // });

        function changePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('perPage', value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/dining/transactionDetail/index.blade.php ENDPATH**/ ?>