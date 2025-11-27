<?php $__env->startSection('title', 'Voucher User Reviews'); ?>
<?php $__env->startSection('customPageCSS'); ?>

        <!-- DataTables -->
        <link href=<?php echo e(asset('plugins/datatables/select.dataTables.min.css')); ?> rel="stylesheet" type="text/css" />
        
        <link href=<?php echo e(asset('plugins/datatables/buttons.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />
        <link href=<?php echo e(asset('plugins/datatables/dataTables.bootstrap4.min.css')); ?> rel="stylesheet" type="text/css" />

        
        <link href=<?php echo e(asset('plugins/selectize/css/selectize.default.css')); ?> rel="stylesheet" type="text/css" />

        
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);"><?php echo e($parentRoute); ?> Management</a></li>
                  <li class="breadcrumb-item active">Voucher User Reviews</li>
                </ol>
              </div>
            <h4 class="page-title">Voucher User Reviews</h4>
          </div><!--end page-title-box-->
        </div><!--end col-->
      </div>
        
        <?php if(session('response')!== NULL ): ?>
            <?php if(session('response')['message']!="Error"): ?>
                <div class="alert alert-success mb-5" role="alert">
                    <i data-feather="info" class="align-self-center menu-icon "></i> <?php echo e(session('response')['message']); ?>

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
        

      <?php if(Auth::user()->hasRole(['Super Admin', 'Admin'])): ?>
        <div class="row">
          <div class="col-12">
              <div class="card">
                  <div class="card-header">
                      <h5>Filter by Voucher</h5>
                      <small>Select a voucher to filter users.</small>
                  </div>
                  <div class="card-body">
                      <form action="/voucherUserReview/<?php echo e($type); ?>" method="get">
                      <?php echo csrf_field(); ?>
                      <div class="row mb-3">
                          <div class="col-9">
                              <select name="voucherId" id="voucherId" class="form-control">
                                  <option value="All">All</option>
                                  <?php $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                      <option value="<?php echo e($voucher['id']); ?>" <?php if(Request::get('voucherId') == $voucher['id']): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($voucher['voucherName']); ?></option>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                              </select>
                          </div>
                          <div class="col-3">
                              <button type="submit" class="btn btn-primary">Filter</button>
                          </div>
                      </div>
                  </form>
                  </div>
              </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <h5>Voucher User Reviews</h5>
                <small>Below are the list of Voucher User Reviews.</small>
            </div>
            <div class="card-body">
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Voucher</th>
                        <th>User</th>
                        <th>Service</th>
                        <th>Facility</th>
                        <th>Value For Money</th>
                        <th>Safety Measures</th>
                        <th>Review</th>
                        <th>Status</th>
                        <?php if(Auth::user()->hasPermissionTo('hotel transactions update')): ?>
                        <th>Action</th>
                        <?php endif; ?>
                    </tr>
                  </thead>

                  <tbody>
                  <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($review['id']); ?></td>
                      <td><?php echo e($review['voucher']['voucherName']); ?></td>
                      <td><?php echo e($review['user']['firstName'] . ' ' . $review['user']['lastName']); ?></td>
                      <td><?php echo e($review['service']); ?></td>
                      <td><?php echo e($review['facility']); ?></td>
                      <td><?php echo e($review['valueForMoney']); ?></td>
                      <td><?php echo e($review['safetyMeasures']); ?></td>
                      <td><?php echo e($review['review']); ?></td>
                      <?php if($review['status'] == 0): ?>
                        <td>Pending</td>
                      <?php else: ?>
                        <td>Approved</td>
                      <?php endif; ?>
                      
                      <?php if(auth()->user()->hasPermissionTo('tour voucher user reviews create')): ?>
                        <td>
                          <?php if($review['status'] == 0): ?>
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#approveModal<?php echo e($review['id']); ?>" ype="button" class="mr-2"><i class="fas fa-check-square text-success font-16"></i></a>
                            </div>
                          <?php else: ?>
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#unapproveModal<?php echo e($review['id']); ?>" ype="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16"></i></a>
                            </div>
                          <?php endif; ?>
                        </td>
                      <?php endif; ?>
                      
                    </tr>
                    <?php echo $__env->make('modals.approve', [
                        'id' => $review['id'],
                        'name' => $review['user']['firstName'] . ' ' . $review['user']['lastName'],
                        'type' => 'Voucher User Review',
                        'action' => '/voucherUserReview/approve/' . Crypt::encryptString($review['id']),
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('modals.unapprove', [
                      'id' => $review['id'],
                      'name' => $review['user']['firstName'] . ' ' . $review['user']['lastName'],
                      'type' => 'Voucher User Review',
                      'action' => '/voucherUserReview/unapprove/' . Crypt::encryptString($review['id']),
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
            <?php if(!Auth::user()->hasRole(['Super Admin', 'Admin'])): ?>
              searching: false,
            <?php endif; ?>
            buttons: ['csv','excel', 'copy']
        } );

        // $('.icp-auto').iconpicker()
    } );
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/voucherUserReviews/index.blade.php ENDPATH**/ ?>