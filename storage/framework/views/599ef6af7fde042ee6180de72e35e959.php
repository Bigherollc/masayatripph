<?php $__env->startSection('title', 'Edit Facility'); ?>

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
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Edit</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Facility</h4>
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
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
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
                        <form autocomplete="off" method="POST" action="/facilities/update/<?php echo e(Crypt::encryptString($facility['id'])); ?>">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Edit Facility</h5>
                                    <small>Fill out all fields to update a facility.</small>
                                </div>
                                <div class="card-body">
                                    <?php echo csrf_field(); ?>
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label for="categoryId" class="form-label">Category</label>
                                            <select name="categoryId" id="categoryId" class="form-control" required>
                                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($category['id']); ?>" <?php if($facility['categoryId'] == $category['id']): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($category['category']); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="facility" class="form-label">Facility</label>
                                            <input type="text" name="facility" class="form-control" id="facility" value="<?php echo e($facility['facility']); ?>" required>
                                        </div>
                                    </div>
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class=" mb-0 float-left">
                                        <a href="/facilities" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div><!--end card-->
                        </form>
                    </div>
                </div> <!--end col-->
            </div><!--end row-->
        </div>
    </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/settings/facility/edit.blade.php ENDPATH**/ ?>