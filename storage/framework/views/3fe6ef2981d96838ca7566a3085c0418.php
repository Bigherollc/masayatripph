<?php $__env->startSection('title', 'Edit Merchant Type'); ?>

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Merchant Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Merchant Type</a></li>
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Merchant Type</h4>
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


                <form autocomplete="off" method="POST" action="/merchantType/update/<?php echo e(Crypt::encryptString($merchantType['id'])); ?>">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Edit Merchant Type</h5>
                                    <small>Please fill in the fields below and press submit to edit merchant type.</small>
                                </div>
                                <div class="card-body-main">
                                    <?php echo csrf_field(); ?>
                                    <div class="row py-3">

                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="merchantType">Merchant Type Name</label>
                                                <input type="text" name="merchantType" id="merchantType" class="form-control" value="<?php echo e($merchantType['merchantType']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label>Type</label>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-check mb-6">
                                                <input class="form-check-input" type="checkbox" name="isForTours" id="isForTours" <?php if($merchantType['isForTours'] == 1): ?>
                                                    checked
                                                <?php endif; ?>>
                                                <label class="form-check-label" for="isForTours">
                                                    Tour
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-check mb-6">
                                                <input class="form-check-input" type="checkbox" name="isForDining" id="isForDining" <?php if($merchantType['isForDining'] == 1): ?>
                                                    checked
                                                <?php endif; ?>>
                                                <label class="form-check-label" for="isForDining">
                                                    Dining
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-check mb-6">
                                                <input class="form-check-input" type="checkbox" name="isForTransportation" id="isForTransportation" <?php if($merchantType['isForTransportation'] == 1): ?>
                                                    checked
                                                <?php endif; ?>>
                                                <label class="form-check-label" for="isForTransportation">
                                                    Transportation
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-check mb-6">
                                                <input class="form-check-input" type="checkbox" name="isForVisa" id="isForVisa" <?php if($merchantType['isForVisa'] == 1): ?>
                                                    checked
                                                <?php endif; ?>>
                                                <label class="form-check-label" for="isForVisa">
                                                    Visa
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/merchantType" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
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

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/merchantType/edit.blade.php ENDPATH**/ ?>