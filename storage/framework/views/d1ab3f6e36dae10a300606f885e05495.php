<?php $__env->startSection('title', 'Create Travel Package'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <?php echo view('laravel-trix::trixassets')->render(); ?>
    <link rel='stylesheet' href=<?php echo e(asset('plugins/bootstrap.min.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('plugins/bootstrap.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('iconpicker/css/bootstrap.min.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('iconpicker/css/all.css')); ?>>
    <link rel='stylesheet' href=<?php echo e(asset('iconpicker/css/fontawesome-iconpicker.min.css')); ?>>

    <style>
        .fade:not(.show) {
            opacity: 100;
        }

        th {
            vertical-align: middle !important;
            white-space: nowrap !important;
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

        .square {
            height: 20px;
            width: 20px;
            background-color: lightgray;
            text-indent: 20px;
        }

        .square2 {
            height: 20px;
            width: 20px;
            background-color: #C7DCA7;
            text-indent: 20px;
        }

        .square3 {
            height: 20px;
            width: 20px;
            background-color: #FEB2B4;
            text-indent: 20px;
        }

        div>.required::after {
            content: '*';
            color: red
        }

        .form-input {
            width: 350px;
            padding: 10px;
            /* background:#fff;
                            box-shadow: -3px -3px 7px rgba(94, 104, 121, 0.377),
                                        3px 3px 7px rgba(94, 104, 121, 0.377); */
        }

        .form-input img {
            width: 60%;
            /* height: 20%; */
            display: none;
            margin-bottom: 10px;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@1.2.3/dist/trix.css">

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Travel Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Travel Package </a></li>
                                    <li class="breadcrumb-item active">Create </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create <?php echo e(ucfirst($category)); ?> <?php echo e(ucfirst($subCategory)); ?> - <?php echo e(strtoupper($touristType)); ?> Travel Package </h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('tours::tour-form', ['category' => $category,'subCategory' => $subCategory,'touristType' => $touristType]);

$__html = app('livewire')->mount($__name, $__params, 'lw-3476708504-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
    
    

    <script src="https://unpkg.com/trix@1.2.3/dist/trix.js"></script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/admin/create.blade.php ENDPATH**/ ?>