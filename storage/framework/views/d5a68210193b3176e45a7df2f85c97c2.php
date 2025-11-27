<?php $__env->startSection('title', 'Edit Dining Transaction'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <link rel='stylesheet' href=<?php echo e(asset('plugins/bootstrap.min.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('plugins/bootstrap.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('iconpicker/css/bootstrap.min.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('iconpicker/css/all.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('iconpicker/css/fontawesome-iconpicker.min.css')); ?>>
    <style>
        .fade:not(.show) {
            opacity: 100;
        }

        .card-body {
            height: 500px;
            overflow-y: scroll;
        }

        /* The container */
        .container {
            display: block;
            position: relative;
            padding-left: 35px;
            margin-bottom: 12px;
            cursor: pointer;
            font-size: 22px;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Hide the browser's default checkbox */
        .container input {
            position: relative;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        /* Create a custom checkbox */
        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            height: 50px;
            width: 100%;
            background-color: #f5f6f5;
            font-size: 16px;
            padding-top: 10px;
            padding-bottom: 10px;
            padding-left: 10px;
            border: 1px solid #2ddab5;
            color: rgb(105, 105, 105)
        }

        /* On mouse-over, add a grey background color */
        .container:hover input~.checkmark {
            background-color: #2ddab5;
        }

        .container:hover input:disabled~.checkmark {
            background-color: lightgray;
        }

        .container:hover input:checked~.checkmark {
            background-color: #2ddab5;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked~.checkmark {
            background-color: #2ddab5;
            color: white;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: relative;
            display: none;
        }

        /* Show the checkmark when checked */
        .container input:checked~.checkmark:after {
            display: block;
            content: "";
            width: 0.65em;
            height: 0.65em;
            transform: scale(0);
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em var(--form-control-color);
        }

        /* Style the checkmark/indicator */
        .container .checkmark:after {
            left: 9px;
            top: 5px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 3px 3px 0;
            -webkit-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            transform: rotate(45deg);
        }

        ul {
            list-style-type: none
        }
    </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Transactions Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Dining Transactions</a></li>
                                    <li class="breadcrumb-item active">Edit </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Dining Transaction </h4>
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
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li> <?php echo e($error[0]); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>


                <form autocomplete="off" action="/diningTransactionDetail/update-transaction/<?php echo e(Crypt::encryptString($transactionDiningDetail->id)); ?>" method="POST">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Edit Dining Transaction </h5>
                                    <small>Please fill in the fields below and press submit to edit dining transaction.</small>
                                </div>
                                <div class="card-body-main">
                                    <?php echo csrf_field(); ?>
                                    <div class="row py-3">
                                        <div class="col-md-6">
                                            <label for="userId" class="form-label">User</label>
                                            <select name="userId" id="userId" class="form-control" required>
                                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($user->id); ?>" <?php if($transactionDiningDetail->transactionDeals->transaction->user->id == $user->id): ?> selected <?php endif; ?>><?php echo e($user['firstName']); ?> <?php echo e($user['lastName']); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="diningId" class="form-label">Dining</label>
                                            <select name="diningId" id="diningId" class="form-control" required>
                                                <?php $__currentLoopData = $dinings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dining): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($dining->id); ?>" <?php if($transactionDiningDetail->voucher_id == $dining->id): ?> selected <?php endif; ?>><?php echo e($dining->name); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="quantity" class="form-label">Quantity</label>
                                            <input type="number" name="quantity" class="form-control" id="quantity" value="<?php echo e($transactionDiningDetail->count); ?>" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="paymentReferenceNo" class="form-label">Payment Reference No.</label>
                                            <input type="text" name="paymentReferenceNo" class="form-control" id="paymentReferenceNo" value="<?php echo e($transactionDiningDetail->transactionDeals->transaction->paymentReferenceNo); ?>" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="consumedAt" class="form-label">Consumed At</label>
                                            <input type="date" name="consumedAt" class="form-control" id="consumedAt" value="<?php echo e($transactionDiningDetail->consumedAt); ?>" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="transactionStatusId" class="form-label">Payment Status</label>
                                            <select name="transactionStatusId" id="transactionStatusId" class="form-control">
                                                <?php $__currentLoopData = $transactionStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transactionStatus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($transactionStatus->id); ?>" <?php if($transactionDiningDetail->transactionDeals->transaction->transactionStatusId == $transactionStatus->id): ?> selected <?php endif; ?>><?php echo e($transactionStatus->transactionStatus); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/diningTransactionDetail" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/dining/transactionDetail/edit.blade.php ENDPATH**/ ?>