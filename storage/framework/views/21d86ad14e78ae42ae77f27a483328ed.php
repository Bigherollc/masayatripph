<?php $__env->startSection('title', 'Restaurant Management'); ?>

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

    #restaurantTable_paginate nav > div:nth-child(2) {
        display: none;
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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                                <li class="breadcrumb-item active">Restaurants</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Restaurant</h4>
                    </div>
                </div>
            </div>


            
            <?php if(session('response') !== null): ?>
            <?php if(session('response')['message'] != 'Error'): ?>
            <div class="alert alert-success mb-5" role="alert">
                <i data-feather="info" class="align-self-center menu-icon "></i>
                <?php echo e(session('response')['message']); ?>

            </div>
            <?php else: ?>
            <div class="alert alert-danger" role="alert">
                <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't
                    submit, please check the following error(s) first:</span><br>
                <ul>
                    <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li> <?php echo e($error[0]); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>
            <?php endif; ?>


            <div class="alert alert-success mb-5" role="alert" id="success" hidden>
                <i data-feather="info" class="align-self-center menu-icon "></i>
            </div>

            <div class="alert alert-danger" role="alert" hidden id="error">
                <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't
                    submit, please check the following error(s) first:</span><br>
                <ul id="errorMessages">
                </ul>
            </div>

            <?php
                $isPartnerUser = Auth::guard('partner')->check();
                $url = $isPartnerUser ? 'partner' : 'admin.dining';
            ?>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Restaurants</h5>
                            <small>Below are the list of restaurants.</small>
                        </div>
                        <div class="card-body">
                            <div class="float-left">
                                <form action="<?php echo e(route($url . '.restaurant.index')); ?>" method="GET" class="form-inline float-left">
                                    <div class="form-group mb-3">
                                        <input
                                            type="search"
                                            name="search"
                                            class="form-control mr-2"
                                            style="width: 300px;"
                                            placeholder="Search"
                                            value="<?php echo e(request('search')); ?>">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </form>

                            </div>
                            <?php if(
                                (Auth::guard('admin')->check() && Auth::guard('admin')->user()->hasPermissionTo('restaurant create')) || Auth::guard('partner')->check()
                            ): ?>
                                <div class="float-right">
                                    <a href="<?php echo e(route($url . '.restaurant.create')); ?>" class="btn btn-primary px-4 mt-0 mb-3"><i
                                        class="mdi mdi-plus-circle-outline mr-2"></i>Add Restaurant</a>
                                </div>
                            <?php endif; ?>

                            <div class="table-responsive dash-social">
                                <table id="restaurantTable" class="table" style="width: 100%">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Country</th>
                                            <th>Status</th>
                                            <th>Featured</th>
                                            <th width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $restaurants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($restaurant->id); ?></td>
                                            <td><?php echo e($restaurant->name); ?></td>
                                            <td><?php echo e($restaurant->street_address); ?></td>
                                            <td><?php echo e($restaurant->city); ?></td>
                                            <td><?php echo e($restaurant->country->name); ?></td>
                                            <td>
                                                <span style="color: <?php echo e($restaurant->is_active ? 'green' : 'red'); ?>">
                                                    <?php echo e($restaurant->is_active ? 'Active' : 'Inactive'); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox"
                                                        class="featured-toggle"
                                                        data-id="<?php echo e($restaurant->id); ?>"
                                                        <?php echo e($restaurant->isFeatured ? 'checked' : ''); ?>>
                                                    <span class="slider-round"></span>
                                                </label>
                                            </td>

                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo e(route($url . '.restaurant.edit', $restaurant->id)); ?>"
                                                        type="button" class="mr-2">
                                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                                    </a>
                                                    <?php if($restaurant->is_active): ?><form action="<?php echo e(route($url . '.restaurant.deactivate', $restaurant->id)); ?>" method="POST" style="display:inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <button type="submit" onclick="return confirm('Are you sure you want to deactivate this restaurant?')" style="cursor: pointer;">
                                                            <i class="fas fa-ban text-warning font-16" title="Deactivate"></i>
                                                        </button>
                                                    </form>
                                                    <?php else: ?>
                                                    <form action="<?php echo e(route($url . '.restaurant.activate', $restaurant->id)); ?>" method="POST" style="display:inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <button type="submit" onclick="return confirm('Are you sure you want to activate this restaurant?')" style="cursor: pointer;">
                                                            <i class="fas fa-check text-success font-16" title="Activate"></i>
                                                        </button>
                                                    </form>
                                                    <?php endif; ?>
                                                    <form action="<?php echo e(route($url . '.restaurant.destroy', $restaurant->id)); ?>" method="POST" style="display:inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button class="ml-2" type="submit" onclick="return confirm('Are you sure you want to delete this restaurant?')" style="cursor: pointer;">
                                                            <i class="fas fa-trash text-danger font-16" title="Delete"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td>
                                                <p>No record found.</p>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                                <div class="dataTables_info  mb-3 ml-3" id="restaurantTable_info" role="status" aria-live="polite">
                                    Showing <?php echo e($restaurants->firstItem()); ?> to <?php echo e($restaurants->lastItem()); ?> of <?php echo e($restaurants->total()); ?> entries
                                </div>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="mr-3">
                                        <form id="perPageForm" action="<?php echo e(route($url . '.restaurant.index')); ?>" method="GET">
                                            <label for="perPage" class="mr-2">Items per page:</label>
                                            <select id="perPage" name="perPage" class="form-control" style="width: auto; display: inline-block;" onchange="document.getElementById('perPageForm').submit();">
                                                <option value="10" <?php echo e($perPage == 10 ? 'selected' : ''); ?>>10</option>
                                                <option value="25" <?php echo e($perPage == 25 ? 'selected' : ''); ?>>25</option>
                                                <option value="50" <?php echo e($perPage == 50 ? 'selected' : ''); ?>>50</option>
                                                <option value="100" <?php echo e($perPage == 100 ? 'selected' : ''); ?>>100</option>
                                            </select>
                                        </form>
                                    </div>
                                    <div class="dataTables_paginate paging_simple_numbers" id="restaurantTable_paginate">
                                        <?php echo e($restaurants->links()); ?>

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
        // Featured toggle functionality
        $('.featured-toggle').on('change', function() {
            var restaurantId = $(this).data('id');
            var isFeatured = $(this).is(':checked') ? 1 : 0;
            var toggle = $(this);

            // Disable the toggle during request
            toggle.prop('disabled', true);

            $.ajax({
                url: '<?php echo e(route("admin.dining.restaurant.is_featured", ":id")); ?>'.replace(':id', restaurantId),
                type: 'PATCH',
                data: {
                    '_token': '<?php echo e(csrf_token()); ?>',
                    'is_featured': isFeatured
                },
                success: function(response) {
                    if (response.success) {
                        $('#success').html('<i data-feather="info" class="align-self-center menu-icon"></i> ' + response.message);
                        $('#success').attr('hidden', false);

                        setTimeout(function() {
                            $('#success').attr('hidden', true);
                        }, 3000);
                    } else {
                        toggle.prop('checked', !isFeatured);
                        showError('Failed to update featured status');
                    }
                },
                error: function(xhr, status, error) {
                    toggle.prop('checked', !isFeatured);
                    showError('Error updating featured status: ' + error);
                },
                complete: function() {
                    toggle.prop('disabled', false);
                }
            });
        });

        function showError(message) {
            $('#errorMessages').html('<li>' + message + '</li>');
            $('#error').attr('hidden', false);

            setTimeout(function() {
                $('#error').attr('hidden', true);
                $('#errorMessages').empty();
            }, 5000);
        }
    });
</script>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/restaurant/index.blade.php ENDPATH**/ ?>