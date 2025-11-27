<?php $__env->startSection('title', 'Restaurant - Create'); ?>

<?php $__env->startSection('customPageCSS'); ?>
<?php echo view('laravel-trix::trixassets')->render(); ?>
<!-- DataTables -->
<link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
<link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
<link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />


<link href=<?php echo e(asset('plugins/selectize/css/selectize.default.css')); ?> rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<style>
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
        position: absolute;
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
        height: 25px;
        width: 25px;
        background-color: #C7DCA7;
    }

    /* On mouse-over, add a grey background color */
    .container:hover input~.checkmark {
        background-color: #FEDCDC;
    }

    .container:hover input:disabled~.checkmark {
        background-color: lightgray;
    }

    .container:hover input:checked~.checkmark {
        background-color: #C7DCA7;
    }

    /* When the checkbox is checked, add a blue background */
    .container input:checked~.checkmark {
        background-color: #FEB2B4;
    }

    .container .close-out-readonly~.checkmark {
        background-color: lightgray !important;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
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

    .highlight~.checkmark {
        color: white !important;
        background-color: #4a31ee !important;
    }
</style>

<?php $__env->stopSection(); ?>

<?php
    // Define route helpers based on guard
    $isAdmin = Auth::guard('admin')->check();
    $isPartner = Auth::guard('partner')->check();
    $adminUser = Auth::guard('admin')->user();

    // Determine the back route based on user type and role
    $backRoute = '#';

    if ($isAdmin && $adminUser) {
        $backRoute = Route::has('admin.dining.restaurant.index') ? route('admin.dining.restaurant.index') : '#';
    } elseif ($isPartner) {
        $backRoute = Route::has('partner.restaurant.index') ? route('partner.restaurant.index') : '#';
    }

    // Update route for form
    $updateRoute = '#';
    try {
        if ($isAdmin && Route::has('admin.dining.restaurant.store')) {
            $updateRoute = route('admin.dining.restaurant.store', $restaurant->id);
        } elseif ($isPartner && Route::has('partner.restaurant.store')) {
            $updateRoute = route('partner.restaurant.store', $restaurant->id);
        }
    } catch (Exception $e) {
        // Fallback to # if routes fail
    }
?>

<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="page-content-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-12">
                    <div class="mb-0 float-left">
                        <a href="<?php echo e($backRoute); ?>" class="btn btn-primary m-1">
                            <i class="fa fa-arrow-left"></i>
                            <span> Back to Restaurants list</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <form id="restaurantForm" autocomplete="off" action="<?php echo e(Auth::guard('partner')->check() ? route('partner.restaurant.store') : route('admin.dining.restaurant.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php if(session('response')): ?>
                            <?php if(session('response')['message'] != "Error"): ?>
                                <div class="alert alert-success mb-5" role="alert">
                                    <i data-feather="info" class="align-self-center menu-icon"></i> <?php echo e(session('response')['message']); ?>

                                </div>
                            <?php else: ?>
                                <div class="alert alert-danger" role="alert">
                                    <i data-feather="info" class="align-self-center menu-icon"></i>
                                    <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                    <span>Please check each tab for error messages.</span>
                                    <ul>
                                        <?php
                                            $tabs = ['general' => false, 'demographic' => false,'termsAndConditions' => false, 'contacts' => false, 'contracts' => false];
                                        ?>
                                        <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if(!$tabs['general'] && (strpos($error[0], 'Member Email') !== false || strpos($error[0], 'contact') !== false)): ?>
                                                <?php $tabs['general'] = true; ?>
                                                <li>General Tab</li>
                                            <?php elseif(!$tabs['demographic'] && (strpos($error[0], 'address') !== false || strpos($error[0], 'city') !== false || strpos($error[0], 'country') !== false)): ?>
                                                <?php $tabs['demographic'] = true; ?>
                                                <li>Demographic Tab</li>
                                            
                                            <?php elseif(!$tabs['contracts'] && (strpos($error[0], 'star rating') !== false || strpos($error[0], 'contracts expiration') !== false || strpos($error[0], 'contracts') !== false)): ?>
                                                <?php $tabs['contracts'] = true; ?>
                                                <li>Contracts Tab</li>
                                            <?php elseif(!$tabs['contacts'] && (strpos($error[0], 'days to cancel') !== false || strpos($error[0], 'cancellation') !== false || strpos($error[0], 'refund') !== false || strpos($error[0], 'policy') !== false || strpos($error[0], 'terms and conditions') !== false)): ?>
                                                <?php $tabs['contacts'] = true; ?>
                                                <li>Contact Tab</li>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <li>For security reasons, we would like to ask you to re-upload hotel images and contract in general tab and affiliation tab.</li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php echo $__env->make('dining::admin.restaurant.create.general', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->make('dining::admin.restaurant.create.demographic', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->make('dining::admin.restaurant.create.terms', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        
                        
                        <?php echo $__env->make('dining::admin.restaurant.create.schedule', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <button type="submit" id="submit" class="btn btn-success m-1">
                            <span> Submit </span>
                        </button>
                    </form>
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


<script src=<?php echo e(asset('plugins/selectize/js/standalone/selectize.min.js')); ?>></script>

<script>
    const tabMapping = {
        'pills-general-tab': 'General Information',
        'pills-demographic-tab': 'Demographic Information',
        // 'pills-contact-tab': 'Restaurant Contact',
        // 'pills-contract-tab': 'Restaurants Contract',
        'pills-schedule-tab': 'Schedule Information',
    };

    // Set the first tab as active on page load
    $(document).ready(function() {
        $('#pills-general-tab').addClass('active');
        $('#pills-general').addClass('show active');
        $('.current-tab').html(tabMapping['pills-general-tab']);
    });

    // Tab click event
    $.each(tabMapping, function(tabId, tabText) {
        $('#' + tabId).on('click', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#' + tabId + ', ' + activeTab).addClass('show active');
            $.each(tabMapping, function(otherTabId) {
                if (otherTabId !== tabId) {
                    $('#' + otherTabId + ', #pills-' + otherTabId.split('-')[1]).removeClass('show active');
                }
            });
            $('.current-tab').html(tabText);
        });
    });
</script>


<script src=<?php echo e(asset('plugins/dropify/js/dropify.min.js')); ?>></script>

<script src="https://cdn.tiny.cloud/1/hvvv2mtmnqxowef9qd9wtof7y2pakpckzv6jrthi7m74t45x/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#termsAndConditions, #description',
        height: 300,
        plugins: 'link lists image code table',
        toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
        menubar: false,
        setup: function (editor) {
            // Set existing content when TinyMCE loads
            editor.on('init', function () {
                const textarea = document.querySelector('#' + editor.id);
                if (textarea) editor.setContent(textarea.value);
            });
            // Sync TinyMCE content to textarea before form submission
            editor.on('change keyup', function () {
                editor.save();
            });
        }
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/restaurant/create/index.blade.php ENDPATH**/ ?>