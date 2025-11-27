<?php $__env->startSection('title', 'Facilities'); ?>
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Facilities</a></li>
                </ol>
              </div>
            <h4 class="page-title">Facilities</h4>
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
        

        
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                  <h5>Facility Categories</h5>
                  <small>Below are the list of facility categories.</small>
              </div>
              <div class="card-body">
                <div class="float-right">
                    <a href="/facilityCategories/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Category</a>
                </div>
                <div class="table-responsive dash-social">
                  <table id="categoryTable" class="table">
                    <thead class="thead-light">
                      <tr>
                          <th>ID</th>
                          <th>Category</th>
                          <th>Actions</th>
                      </tr>
                    </thead>
  
                    <tbody>
                     <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                         <tr>
                            <td><?php echo e($category['id']); ?></td>
                            <td><i class="<?php echo e($category['icon']); ?>"></i>  <?php echo e($category['category']); ?></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="/facilityCategories/view/<?php echo e(Crypt::encryptString($category['id'])); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                                </div>
                            </td>
                         </tr>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
                    </tbody>
                  </table>                    
                </div>                                         
              </div><!--end card-body--> 
            </div><!--end card--> 
          </div> <!--end col-->                               
        </div><!--end row--> 

        

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <h5>Facilities</h5>
                <small>Below are the list of facilities.</small>
            </div>
            <div class="card-body">
              <div class="float-right">
                  <a href="/facilities/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Facility</a>
              </div>
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Facility</th>
                        <th>Actions</th>
                    </tr>
                  </thead>

                  <tbody>
                   <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                       <tr>
                          <td><?php echo e($facility['id']); ?></td>
                          <td><?php echo e($facility['category']['category']); ?></td>
                          <td><?php echo e($facility['facility']); ?></td>
                          <td>
                              <div class="btn-group" role="group">
                                  <a href="/facilities/view/<?php echo e(Crypt::encryptString($facility['id'])); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                              </div>
                              <div class="btn-group" role="group">
                                <a href="#" data-toggle="modal" data-target="#deleteModal<?php echo e($facility['id']); ?>" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                            </div>
                          </td>
                       </tr>

                       <?php echo $__env->make('modals.delete', [
                            'id' => $facility['id'],
                            'name' => $facility['facility'],
                            'type' => 'Facility',
                            'action' => '/facilities/delete/' . Crypt::encryptString($facility['id']),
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
        var table = $('#hotelTable, #categoryTable').DataTable( {
            dom: 'Bfrtip',
            buttons: ['csv','excel', 'copy']
        } );

        // $('.icp-auto').iconpicker()
    } );
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/settings/facility/index.blade.php ENDPATH**/ ?>