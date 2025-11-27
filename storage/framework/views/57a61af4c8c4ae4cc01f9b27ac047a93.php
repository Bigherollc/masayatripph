<?php $__env->startSection('title', 'Action History'); ?>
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
<?php echo $__env->make('userType.create', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Action History</a></li>
                </ol>
              </div>
            <h4 class="page-title">Action History</h4>
          </div><!--end page-title-box-->
        </div><!--end col-->
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              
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
              
        
              <h4 class="header-title mt-0">List of Action Histories</h4> 
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                    <th>User Identification</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    </tr>
                  </thead>

                  <tbody>
                     
                    <?php $__currentLoopData = $actionHistories['actionHistories']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($history['users']['firstName']); ?> <?php echo e($history['users']['lastName']); ?> </td>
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
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/actionHistory/index.blade.php ENDPATH**/ ?>