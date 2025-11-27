<?php $__env->startSection('title', 'Edit Room Type'); ?>
<?php $__env->startSection('content'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    
    <link href=<?php echo e(asset('plugins/dropify/css/dropify.min.css')); ?> rel="stylesheet">
    
    <link rel="stylesheet" type="text/css" href=<?php echo e(asset('assets/css/plyr.css')); ?>>

    
    <script src=<?php echo e(asset('assets/js/plyr.js')); ?>></script>
    <style>
          table {
            width: 60%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="number"] {
            width: 40%;
            box-sizing: border-box;
        }
        .description-box {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            padding: 10px;
            border: 1px solid #dddddd;
            border-radius: 5px;
            box-sizing: border-box;

        }
        .description-box textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
            resize: vertical;
        }
        .center {
            height:20%;
            display:flex;
            align-items:center;
            justify-content:center;

        }
        .form-input {
            width:350px;
            padding:10px;
            /* background:#fff;
            box-shadow: -3px -3px 7px rgba(94, 104, 121, 0.377),
                        3px 3px 7px rgba(94, 104, 121, 0.377); */
            }
        .form-input img {
            width:20%;
            /* height: 20%; */
            display:block;
            margin-bottom:10px;
        }

        /* #newImages
        {
            display:none;
        } */
        </style>
<?php $__env->stopSection(); ?>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('hotel.room', ['hotelId' => Crypt::encryptString($hotel['id'])])); ?>"></a><?php echo e($hotel['hotelName']); ?></li>
                                    <li class="breadcrumb-item active">Edit Room Type</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Room Type</h4>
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
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1">
                        <form autocomplete="off" action="/hotel/roomType/update/<?php echo e($roomType['id']); ?>" method="POST" enctype="multipart/form-data">
                        <div class="card">
                            <div class="card-header">
                                <h5>Edit Room Type</h5>
                                <small>Please fill in the fields below and press submit to update room type</small>
                                <small>Items with (<span style="color:red">*</span>) are required.</small>
                            </div>
                            <div class="card-body">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label for="type" class="form-label">Room Type <span style="color:red">*</span></label>
                                            <input type="text" name="type" class="form-control" id="type" value="<?php echo e($roomType['type']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-6">
                                            <label for="hotelId">Bed Type <span style="color:red">*</span></label>
                                                <input type="text" name="bedConfiguration" id="bedConfiguration" class="form-control" value="<?php echo e($roomType['bedConfiguration']); ?>" required>
                                                
                                        </div><!--end form-group-->
                                    </div>
                                    <div class="col-12">
                                        <label for="name">Occupancy</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Occupant</th>
                                                    <th class="text-center">Max <span style="color:red">*</span></th>
                                                    <th class="text-center">Min</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr >
                                                    <td>Adult</td>
                                                    <td class="text-center"><input type="number" name="adultMax" value="<?php echo e($roomType['adultMax']); ?>" style="width: 100%" class="form-control"></td>
                                                    <td class="text-center"><input type="number" name="adultMin" value="<?php echo e($roomType['adultMin']); ?>" style="width: 100%" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Child</td>
                                                    <td class="text-center"><input type="number" name="childMax" value="<?php echo e($roomType['childMax']); ?>"  style="width: 100%" class="form-control"></td>
                                                    <td class="text-center"><input type="number" name="childMin" value="<?php echo e($roomType['childMin']); ?>"  style="width: 100%" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Maximum Occupant</td>
                                                    <td class="text-center"><input type="number" name="maximumOccupants" value="<?php echo e($roomType['maximumOccupants']); ?>"  style="width: 100%" class="form-control"></td>
                                                    <td class="text-center"><input type="number" name="minimumOccupants" value="<?php echo e($roomType['minimumOccupants']); ?>"  style="width: 100%" class="form-control"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div></br>
                                    <div class="col-12">
                                        <div class="form-group mb-6">
                                            <label for="description">Description <span style="color:red">*</span></label>
                                            <textarea name="description" placeholder="Enter description here..." value="<?php echo e(old('description')); ?>" rows="7" class="form-control"><?php echo e($roomType['description']); ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <?php if (isset($component)) { $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.file-picker','data' => ['urls' => collect($roomType['room_image'])->where('isPrimary',1),'label' => 'Featured Image','required' => true,'name' => 'featured_image']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.file-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['urls' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($roomType['room_image'])->where('isPrimary',1)),'label' => 'Featured Image','required' => true,'name' => 'featured_image']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $attributes = $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $component = $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
                                    </div>
                                    <div class="col-md-12">
                                        <?php if (isset($component)) { $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.file-picker','data' => ['urls' => collect($roomType['room_image'])->where('isPrimary',0),'label' => 'Additional Images','required' => true,'name' => 'additional_images','multiple' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.file-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['urls' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($roomType['room_image'])->where('isPrimary',0)),'label' => 'Additional Images','required' => true,'name' => 'additional_images','multiple' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $attributes = $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd)): ?>
<?php $component = $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd; ?>
<?php unset($__componentOriginal5a37c4154da3233ee7c4444c1de08cbd); ?>
<?php endif; ?>
                                    </div>

                                    </div>
                                    <div class="mb-3 form-check form-switch">
                                    </br>
                                    <label for="status">Status</label>
                                    </br>
                                        <input class="form-check-input" type="checkbox" name="status" <?php if($roomType['status'] == 1): ?> checked="" <?php endif; ?>>
                                        <label class="form-check-label" for="isEnabled">Enabled?</label>
                                    </div>
                                </div>
                            </div><!--end card-body-->
                            <div class="card-footer">
                                <div class="btn-toolbar form-group mb-0 float-left">
                                    <a href="<?php echo e(route('hotel.roomType', ['hotelId' => Crypt::encryptString($hotel['id'])])); ?>" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                </div>
                                <div class="btn-toolbar form-group mb-0 float-right">
                                    <button type="submit" class="btn btn-success m-1" id="btnSubmit"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </div><!--end card-->
                        </form>
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
<script>
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    

    
    
    
    
    
    
    
    

    function deleteRow(index)
    {
        $('#row'+index).remove()
        $('#toDelete'+index).val(1)
    }

    $('#btnSubmit').on('click', function(e){

    })
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/RoomTypes/resources/views/edit.blade.php ENDPATH**/ ?>