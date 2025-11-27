<?php $__env->startSection('title', 'Hotel User Reviews'); ?>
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
                    <li class="breadcrumb-item"><a href="/hotel"></a><?php echo e($hotel['hotelName']); ?></li>
                    <li class="breadcrumb-item"><a href="javascript:void(0);"> User Reviews</a></li>
                </ol>
              </div>
            <h4 class="page-title"><?php echo e($hotel['hotelName']); ?> User Reviews</h4>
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
                <h5><?php echo e($hotel['hotelName']); ?> User Reviews</h5>
                <small>Below are the list of <?php echo e($hotel['hotelName']); ?> User Reviews.</small>
            </div>
            <div class="card-body">
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Hotel</th>
                        <th>User</th>
                        <th>Review</th>
                        <th>Cleanliness</th>
                        <th>Facilities</th>
                        <th>Value For Money</th>
                        <th>Service</th>
                        <th>Location</th>
                        <th>Status</th>
                        <?php if($can_update): ?>
                        <th>Action</th>
                        <?php endif; ?>
                    </tr>
                  </thead>

                  <tbody>
                  <?php $__currentLoopData = $hotelUserReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelUserReview): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($hotelUserReview['id']); ?></td>
                      <td><?php echo e($hotelUserReview['hotel']['hotelName']); ?></td>
                      <td><?php echo e($hotelUserReview['user']['firstName'] . ' ' . $hotelUserReview['user']['lastName']); ?></td>
                      <td><?php echo e($hotelUserReview['review']); ?></td>
                      <td><?php echo e($hotelUserReview['cleanliness']); ?></td>
                      <td><?php echo e($hotelUserReview['facilities']); ?></td>
                      <td><?php echo e($hotelUserReview['valueForMoney']); ?></td>
                      <td><?php echo e($hotelUserReview['service']); ?></td>
                      <td><?php echo e($hotelUserReview['location']); ?></td>
                      <?php if($hotelUserReview['status'] == 0): ?>
                          <td>Pending</td>
                      <?php else: ?>
                          <td>Approved</td>
                      <?php endif; ?>
                      <?php if($can_update): ?>
                      <td>
                          <div class="btn-group" role="group">
                              <a href="/hotelUserReview/view/<?php echo e(Crypt::encryptString($hotelUserReview['id'])); ?>" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                          </div>
                          <?php if($hotelUserReview['status'] == 0): ?>
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#approveModal<?php echo e($hotelUserReview['id']); ?>" ype="button" class="mr-2"><i class="fas fa-check-square text-success font-16"></i></a>
                            </div>
                          <?php else: ?>
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#unapproveModal<?php echo e($hotelUserReview['id']); ?>" ype="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16"></i></a>
                            </div>
                          <?php endif; ?>
                      </td>
                      <?php endif; ?>
                    </tr>
                    
                    <?php echo $__env->make('modals.approve', [
                      'id' => $hotelUserReview['id'],
                      'name' => $hotelUserReview['user']['firstName'] . ' ' . $hotelUserReview['user']['lastName'],
                      'type' => 'Hotel User Review',
                      'action' => '/hotelUserReview/approve/' . Crypt::encryptString($hotelUserReview['id']),
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('modals.unapprove', [
                      'id' => $hotelUserReview['id'],
                      'name' => $hotelUserReview['user']['firstName'] . ' ' . $hotelUserReview['user']['lastName'],
                      'type' => 'Hotel User Review',
                      'action' => '/hotelUserReview/unapprove/' . Crypt::encryptString($hotelUserReview['id']),
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('modals.approveMany', [
                      'type' => 'Hotel User Reviews',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('modals.unapproveMany', [
                      'type' => 'Hotel User Reviews',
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
            buttons: ['csv','excel', 'copy', {
                // Select All button
                text: '<i class="far fa-check-square"></i>&nbsp;&nbsp; Select All',
                action: function() {
                  table.rows({
                    search: 'applied'
                  }).select();
                }
              },
              {
                // Deselect All button
                text: '<i class="far fa-minus-square"></i>&nbsp;&nbsp; Deselect All',
                action: function() {
                    table.rows().deselect();
                }
              },
              {
                // Approve Multiple
                text: '<i class="fas fa-check-circle"></i>&nbsp;&nbsp; Approve',
                action: function() {
                  $('#dataListApprove').empty();
                  var data = table.rows({
                      selected: true
                  }).data();
                  var newarray = [];

                  for (var i = 0; i < data.length; i++) {
                      newarray.push(data[i][0]);
                      $('#dataListApprove').append(`<li class="hotelClass">` + data[i][2] +
                          `</li>`)
                  }

                  var sData = newarray.join();
                  $('#data').val(sData)
                  $('#approveModal').modal('show')
                }
              },
              {
                // Unapprove Multiple
                text: '<i class="fas fa-times-circle"></i>&nbsp;&nbsp; Unapprove  ',
                action: function() {
                  $('#dataListUnapprove').empty();
                  var data = table.rows({
                      selected: true
                  }).data();
                  var newarray = [];

                  for (var i = 0; i < data.length; i++) {
                      newarray.push(data[i][0]);
                      $('#dataListUnapprove').append(`<li class="hotelClass">` + data[i][2] +
                          `</li>`)
                  }

                  var sData = newarray.join();
                  $('#data').val(sData)
                  $('#unapproveModal').modal('show')
                }
              },
            ],
            select: {
              style: 'multi'
            },
        });

        // $('.icp-auto').iconpicker()
    } );
</script>
<script>
  $('#btnApproveMany').on('click', function() {
    $('#approveModal').modal('hide')
    var sData = $('#data').val()

    $.ajax({
      type: 'GET',
      url: 'http://localhost:8000/hotelUserReview/approveMany', // change to deactivate hotels url
      data: {
          id: sData
      },
      success: function(data) {
          alert("Hotel User Reviews Approved");
          location.reload()
          console.log(data);
      }
    });
  })
  $('#btnUnapproveMany').on('click', function() {
    $('#unapproveModal').modal('hide')
    var sData = $('#data').val()

    $.ajax({
      type: 'GET',
      url: 'http://localhost:8000/hotelUserReview/unapproveMany', // change to deactivate hotels url
      data: {
          id: sData
      },
      success: function(data) {
          alert("Hotel User Reviews Unapproved");
          location.reload()
          console.log(data);
      }
    });
  })
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/hotelUserReviews/reviews.blade.php ENDPATH**/ ?>