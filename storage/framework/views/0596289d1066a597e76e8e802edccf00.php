<?php $__env->startSection('title', 'Room Action History'); ?>
<?php $__env->startSection('customPageCSS'); ?>

        <!-- DataTables -->
        <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
        
        <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
        <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />

        
        <link href=<?php echo e(asset('plugins/selectize/css/selectize.default.css')); ?> rel="stylesheet" type="text/css" />
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

        <style>
            th{ vertical-align: middle !important;}
            .dt-button{
                color: #fff;
                background-color:#506ee4;
                border-color:#506ee4;
                font-weight:400;
                text-align:center;
                vertical-align: middle;
                display: inline-block;
                padding:0.375rem 0.75rem;
                font-size: 0.845rem;
                border-radius:0.25rem;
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Room Action History</a></li>
                </ol>
              </div>
            <h4 class="page-title">Room Action History</h4>
          </div><!--end page-title-box-->
        </div><!--end col-->
      </div>

      <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Filter Room Action History</h5>
                    <small>Please click the filter button to view the results.</small>
                </div>
                <div class="card-body">
                    <form action="/actionHistory/room" method="GET">
                        <?php echo csrf_field(); ?>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group mt-2">
                                    <label for="hotel">Hotel</label>
                                    <select name="hotel" id="hotel" class="form-control">
                                        <option value="" hidden>Select Hotel</option>
                                        <option value="all" <?php if(Request::get('hotel') == 'all'): ?> <?php echo e('selected'); ?> <?php endif; ?>>All</option>
                                        <?php $__currentLoopData = $hotels['hotels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e(Crypt::encryptString($hotel['id'])); ?>"
                                                <?php if(Request::get('hotel') && Request::get('hotel')!='all'): ?>
                                                    <?php if(Crypt::decryptString(Request::get('hotel')) == $hotel['id']): ?>
                                                        <?php echo e("selected"); ?>

                                                    <?php endif; ?>
                                                <?php endif; ?>>
                                                <?php echo e($hotel['hotelName']); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mt-2">
                                    <label for="user">User</label>
                                    <select name="user" id="user" class="form-control">
                                        <option value="" hidden>Select User</option>
                                        <option value="all" <?php if(Request::get('user') == 'all'): ?> <?php echo e('selected'); ?> <?php endif; ?>>All</option>
                                        <?php $__currentLoopData = $users['users']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e(Crypt::encryptString($user['id'])); ?>"
                                                <?php if(Request::get('user') && Request::get('user')!='all'): ?>
                                                    <?php if(Crypt::decryptString(Request::get('user')) == $user['id']): ?>
                                                        <?php echo e("selected"); ?>

                                                    <?php endif; ?>
                                                <?php endif; ?>>
                                                <?php echo e($user['firstName']); ?> <?php echo e($user['lastName']); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mt-2">
                                    <input type="checkbox" name="search" id="search">
                                    <label for="dates">Search By Creation Date</label><br>
                                    <label for="dates">Creation Date</label>
                                    <input type="text" name="dates" id="dates" class="form-control" value="<?php echo e($dateRange); ?>" disabled>
                                </div>
                            </div>
                            <div class="col-2 offset-10">
                                <button type="submit" class="btn btn-primary mt-4" style="width: 100%">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <h5>List of Room Action History</h5>
                <small>Below are the list of room action histories.</small>
            </div>
            <div class="card-body">
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                    <th>User</th>
                    <th>Hotel</th>
                    <th>Room</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    </tr>
                  </thead>

                  <tbody>

                    <?php $__currentLoopData = $actionHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($history['user']['firstName']); ?> <?php echo e($history['user']['lastName']); ?> </td>
                            <td><?php echo e($history['hotel']['hotelName']); ?></td>
                            <td>
                                <?php echo e(optional($history['room']['room_type'])->type ?? 'N/A'); ?> -
                                <?php echo e($history['room']['date'] ?? 'N/A'); ?>

                            </td>
                            <td><?php echo e($history['action']); ?></td>
                            <td><?php echo e($history['description']); ?></td>
                            <td><?php echo e(date('F j, Y g:i a ', strtotime($history['created_at']))); ?></td>
                            <td><?php echo e(date('F j, Y g:i a ', strtotime($history['updated_at']))); ?></td>
                        </tr>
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
        var table = $('#hotelTable').DataTable( {
            dom: 'Bfrtip',

            buttons: ['csv','excel', 'copy']
        } );
    } );
    $('input[name="dates"]').daterangepicker();

    $('#search').on('click', function(){
        var check = document.getElementById('search').checked
        $('#dates').attr('disabled', !check)
    })
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/actionHistory/room.blade.php ENDPATH**/ ?>