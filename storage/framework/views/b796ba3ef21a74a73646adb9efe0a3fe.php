<?php $__env->startSection('title', 'Create Room Type'); ?>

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
            width:60%;
            /* height: 20%; */
            display:none;
            margin-bottom:10px;
        }
        </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a><?php echo e($hotel['hotelName']); ?></li>
                                    <li class="breadcrumb-item active">Room Type Details</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Room Type</h4>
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
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1 ">
                        <form autocomplete="off" action="/hotel/roomType/store/<?php echo e($id); ?>" method="POST" enctype="multipart/form-data">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Create Room Type</h5>
                                    <small>Please fill in the fields below and press submit to create room type</small>
                                    <small>Items with (<span style="color:red">*</span>) are required.</small>
                                </div>
                                <div class="card-body">
                                <?php echo csrf_field(); ?>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                            <input type="hidden" name="hotelId" value="<?php echo e($id); ?>">
                                                <label for="name">Room Type <span style="color:red">*</span></label>
                                                <input type="text" name="type" id="type" class="form-control" size="50" value="<?php echo e(old('type')); ?>">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="hotelId">Bed Type <span style="color:red">*</span></label>
                                                <input type="text" name="bedConfiguration" id="bedConfiguration" class="form-control" value="<?php echo e(old('bedConfiguration')); ?>" required>
                                                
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
                                                        <td class="text-center"><input type="number" name="adultMax" value="<?php echo e(old('adultMax')); ?>" style="width: 100%" class="form-control"></td>
                                                        <td class="text-center"><input type="number" name="adultMin" value="<?php echo e(old('adultMin')); ?>" style="width: 100%" class="form-control"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Child</td>
                                                        <td class="text-center"><input type="number" name="childMax" value="<?php echo e(old('childMax')); ?>"  style="width: 100%" class="form-control"></td>
                                                        <td class="text-center"><input type="number" name="childMin" value="<?php echo e(old('childMin')); ?>"  style="width: 100%" class="form-control"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Maximum Occupant</td>
                                                        <td class="text-center"><input type="number" name="maximumOccupants" value="<?php echo e(old('maximumOccupants')); ?>"  style="width: 100%" class="form-control"></td>
                                                        <td class="text-center"><input type="number" name="minimumOccupants" value="<?php echo e(old('minimumOccupants')); ?>"  style="width: 100%" class="form-control"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div></br>
                                        <div class="col-12">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="description">Description <span style="color:red">*</span></label>
                                                <textarea name="description" placeholder="Enter description here..." cols="30" rows="7" value="<?php echo e(old('description')); ?>" class="form-control"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <?php if (isset($component)) { $__componentOriginal5a37c4154da3233ee7c4444c1de08cbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a37c4154da3233ee7c4444c1de08cbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.file-picker','data' => ['label' => 'Featured Image','required' => true,'name' => 'featured_image']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.file-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Featured Image','required' => true,'name' => 'featured_image']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.file-picker','data' => ['label' => 'Additional Images','required' => true,'name' => 'additional_images','multiple' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.file-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Additional Images','required' => true,'name' => 'additional_images','multiple' => true]); ?>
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
                                        </br>
                                    </div><!--end form row-->
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="<?php echo e(route('hotel.roomType', ['hotelId' => Crypt::encryptString($id)])); ?>" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1" id="btnSubmit"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div><!--end card-->
                        </form><!--end form-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
    
    <script src=<?php echo e(asset('plugins/dropify/js/dropify.min.js')); ?>></script>
            <script>
            function showPreview(event){
                // var error = document.getElementById("imageError");
                // error.style.display = "none";
                var noOfImages = event.target.files.length;

                // if( event.target.files.length> 3){
                //     var error = document.getElementById("imageError");
                //     error.style.display = "block";
                // } else {
                    for(i=0; i<noOfImages ; i++) {
                    // var idCtr = i+3;
                    // $('#divPreviews').append(
                    //     `<div class="form-input col-md-4">
                    //             <div class="preview">
                    //                 <img id="imagePreview`+i+`">
                    //             </div>
                    //         </div> `
                    // );
                    $('#tablePreviews').append(`
                    <tr>
                        <td class="text-center">
                            <input type="radio" value="`+i+`" name="primaryImage" class="primary-image">
                        </td>
                        <td>
                            <div class="form-input col-md-4">
                                <div class="preview">
                                    <img id="imagePreview`+i+`">
                                </div>
                            </div>
                        </td>
                    </tr>
                    `)
                    $('#note').html("Tick radio button if you want to set an image as primary image.")
                    var preview = document.getElementById("imagePreview"+i);
                    preview.style.display = "none";
                    }
                    for(i=0; i<event.target.files.length ; i++) {
                        var idCtr = i;
                        var src = URL.createObjectURL(event.target.files[i]);
                        var preview = document.getElementById("imagePreview"+idCtr);
                        preview.src = src;
                        preview.style.display = "block";
                    }
                // }
            }

            $('#btnSubmit').on('click', function(e){
                var primary = document.getElementById('featured_image')
                var additional = document.getElementById('additional_images')


                if(!primary.value){
                    e.preventDefault()
                    alert('Please upload featured image')
                }
                if(!additional.value){
                    e.preventDefault()
                    alert('Please upload additional image')
                }
            })
        </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/RoomTypes/resources/views/create.blade.php ENDPATH**/ ?>