<?php $__env->startSection('title', 'Travel Package'); ?>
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

        /* Container for the toggle */
        .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
        }

        /* Hide the default checkbox */
        .switch input {
        opacity: 0;
        width: 0;
        height: 0;
        }

        /* The slider */
        .slider-round {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 34px;
        }

        /* The circle inside */
        .slider-round::before {
        content: "";
        position: absolute;
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        border-radius: 50%;
        transition: 0.4s;
        }

        /* Checked state */
        .switch input:checked + .slider-round {
        background-color: #2196F3;
        }

        .switch input:checked + .slider-round::before {
        transform: translateX(26px);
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Travel Management</a></li>
                                    <li class="breadcrumb-item active">Travel Package </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Travel Package </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <?php
                    $link = '/admin/tours' .
                        ($category ? '/' . $category : '') .
                        ($subCategory ? '/' . $subCategory : '') .
                        ($touristType ? '/' . $touristType : '');
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                               <div class="d-flex justify-content-between w-100">
                                   <div>
                                       <h5>List of <?php echo e(ucfirst($category)); ?> <?php echo e(ucfirst($subCategory)); ?> - <?php echo e(strtoupper($touristType)); ?>  Travel Packages </h5>
                                       <small>Below are the list of  <?php echo e(ucfirst($category)); ?> <?php echo e(ucfirst($subCategory)); ?> - <?php echo e(strtoupper($touristType)); ?> travel packages </small>
                                   </div>
                                   <div class="text-right">
                                       <?php if($category && $subCategory && $touristType): ?>
                                           <a href="<?php echo e($link.'/create'); ?>" class="btn btn-primary text-white">Add New</a>
                                       <?php endif; ?>

                                   </div>
                               </div>
                            </div>
                           <div class="card-body">
                               <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('tours::tour-list', ['category' => $category,'subCategory' => $subCategory,'touristType' => $touristType]);

$__html = app('livewire')->mount($__name, $__params, 'lw-2351811126-0', $__slots ?? [], get_defined_vars());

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
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/admin/index.blade.php ENDPATH**/ ?>