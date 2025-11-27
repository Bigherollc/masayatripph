<?php $__env->startSection('title', 'Banner'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    
    <link href=<?php echo e(asset('plugins/dropify/css/dropify.min.css')); ?> rel="stylesheet">
    
    <link rel="stylesheet" type="text/css" href=<?php echo e(asset('assets/css/plyr.css')); ?>>
    
    <script src=<?php echo e(asset('assets/js/plyr.js')); ?>></script>

    <style>
        .banner{
            border-color: #506ee4 !important;
            border: 1px solid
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Banners</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Set Up Banners</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                
                
                <?php if(session('response')!== NULL ): ?>
                    <?php if(session('response')['message']!="Error" && session('response')['message']!="Image Error"): ?>
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <?php echo e(session('response')['message']); ?>

                        </div>
                    <?php elseif(session('response')['message']=="Image Error"): ?>
                    <div class="alert alert-danger" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                        <ul>
                            <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li> <?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>    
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
                                <h5>Set Up Banner</h5>
                                <small>Choose the banner you want to use and display on the customer side.</small>
                            </div>
                            <div class="card-body">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-6">
                                        <form action="/banners/uploadVideo" method="POST" enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
                                            <div class="card mt-2">
                                                <div class="card-header">
                                                    <h6>Upload New Video</h6>
                                                    <small>Upload new banner video.</small>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label for="video" class="form-label">Video</label>
                                                        <input type="file" name="video" id="video" class="form-control" accept="video/*" required>
                                                        <input type="hidden" name="currentBanner" value="<?php if($isSetBannerVideo==1): ?> <?php echo e("video"); ?> <?php elseif($isSetBannerImage==1): ?> <?php echo e("image"); ?> <?php else: ?> <?php echo e("none"); ?> <?php endif; ?>">
                                                    </div>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <button class="btn btn-success w-100">Upload</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <form action="/banners/set" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <div class="card mt-2 <?php if($isSetBannerVideo==1): ?> <?php echo e("banner"); ?> <?php endif; ?>" style="height: 500px;">
                                                <div class="card-header <?php if($isSetBannerVideo==1): ?> <?php echo e("bg-primary text-white"); ?> <?php endif; ?>">
                                                    <h6 class="<?php if($isSetBannerVideo==1): ?> <?php echo e("text-white"); ?> <?php endif; ?>">Video</h6>
                                                    <small>Select this video as the platform banner.</small>
                                                </div>
                                                <div class="card-body">
                                                    <?php if(!empty($banners['banners'])): ?>
                                                        <?php $__currentLoopData = $banners['banners']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php if($banner['status'] == 1 && $banner['banner'] == 'video'): ?>      
                                                                <video autoplay muted loop id="vid" class="w-100 h-75">
                                                                    <source src="<?php echo e(Storage::url($banner['path'])); ?>" type="video/mp4">
                                                                </video>
                                                                <input type="hidden" name="id[]" value="<?php echo e($banner['id']); ?>">
                                                            <?php elseif($banner['status'] == 2 && $banner['banner'] == 'video' && $isSetBannerVideo == 0): ?>
                                                                <video autoplay muted loop id="vid" class="w-100 h-75">
                                                                    <source src="<?php echo e(Storage::url($banner['path'])); ?>" type="video/mp4">
                                                                </video>
                                                                <input type="hidden" name="id[]" value="<?php echo e($banner['id']); ?>">
                                                            <?php endif; ?>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    <?php else: ?>
                                                        <p class="text-center" style="padding-top:25%">No Video Uploaded</p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <input type="hidden" name="banner" value="image"> 
                                                        <button class="btn btn-primary w-100" <?php if($isSetBannerVideo==1): ?> <?php echo e("disabled"); ?> <?php endif; ?>>Set as Banner</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6">
                                        <form action="/banners/uploadImages" method="POST" enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
                                            <div class="card mt-2">
                                                <div class="card-header">
                                                    <h6>Upload New Photos</h6>
                                                    <small>Upload new banner images.</small>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label for="image" class="form-label">Photos (1280px by 720px)</label>
                                                        <input type="file" name="image[]" id="image" class="form-control" multiple accept="image/*" required>
                                                        <input type="hidden" name="currentBanner" value="<?php if($isSetBannerVideo==1): ?> <?php echo e("video"); ?> <?php elseif($isSetBannerImage==1): ?> <?php echo e("image"); ?> <?php else: ?> <?php echo e("none"); ?> <?php endif; ?>">
                                                    </div>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <button class="btn btn-success w-100">Upload</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <form action="/banners/set" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <div class="card mt-2 <?php if($isSetBannerImage==1): ?> <?php echo e("banner"); ?> <?php endif; ?>" style="height: 500px">
                                                <div class="card-header <?php if($isSetBannerImage==1): ?> <?php echo e("bg-primary text-white"); ?> <?php endif; ?>">
                                                    <h6 class="<?php if($isSetBannerImage==1): ?> <?php echo e("text-white"); ?> <?php endif; ?>">Photos</h6>
                                                    <small>Select these photos as the platform banner.</small>
                                                </div>
                                                <div class="card-body" style="overflow-y: scroll">
                                                    <?php $withImage = 0; ?>
                                                    <?php if(!empty($banners['banners'])): ?>
                                                        <div class="row">
                                                            <?php $__currentLoopData = $banners['banners']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <?php if($banner['status'] == 1 && $banner['banner'] == 'image'): ?>
                                                                    <div class="col-4 mt-2">
                                                                        <img src="<?php echo e(Storage::url($banner['path'])); ?>" alt="" class="w-100">
                                                                    </div>
                                                                    <input type="hidden" name="id[]" value="<?php echo e($banner['id']); ?>">
                                                                    <?php $withImage = 1; ?>
                                                                <?php elseif($banner['status'] == 2 && $banner['banner'] == 'image' && $isSetBannerImage == 0): ?>
                                                                    <div class="col-4 mt-2">
                                                                        <img src="<?php echo e(Storage::url($banner['path'])); ?>" alt="" class="w-100">
                                                                    </div>
                                                                    <input type="hidden" name="id[]" value="<?php echo e($banner['id']); ?>">
                                                                    <?php $withImage = 1; ?>
                                                                <?php endif; ?>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if($withImage==0): ?>
                                                        <p class="text-center" style="padding-top:25%">No Image Uploaded</p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <input type="hidden" name="banner" value="video"> 
                                                        <button class="btn btn-primary w-100" <?php if($isSetBannerImage==1): ?> <?php echo e("disabled"); ?> <?php endif; ?>>Set as Banner</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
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
    
    <script src=<?php echo e(asset('plugins/dropify/js/dropify.min.js')); ?>></script>
    <script>
        $(function(){
            $('ul.list_fonts li:first').clone().appendTo('#display_fonts');
            
            $('ul.list_fonts li').on('click',function(){
            $('#display_fonts').html('');
            $(this).clone().appendTo('#display_fonts');
            $('ul.list_fonts').slideUp();   
            });
            $('#display_fonts').click(function(){
            $('ul.list_fonts').slideToggle();
            });
            
        });
    </script>
    <script>
        $('.list_fonts>li').on('click', function(){
            $('#fontStyle').val($(this).text())
        })
    </script>
    <script>
        function showBackground(event){
            var image = document.getElementById("backgroundImageDiv");
            var color = document.getElementById("backgroundColorDiv");
            if(event.target.value=="Image") {
                image.style.display = "block";
                color.style.display = "none";
            } else {
                image.style.display = "none";
                color.style.display = "block";
            }
        };
        function showPreview(event, id){
            if(id == "image3"){
                var bannerError = document.getElementById("bannerError");
                bannerError.style.display = "none";

                if( event.target.files.length> 3){
                    var bannerError = document.getElementById("bannerError");
                    bannerError.style.display = "block";
                } else {
                    for(i=0; i<3 ; i++) {
                    var idCtr = i+3;
                    var preview = document.getElementById("imagePreview"+idCtr);
                    preview.style.display = "none";
                    }
                    for(i=0; i<event.target.files.length ; i++) {
                        var idCtr = i+3;
                        var src = URL.createObjectURL(event.target.files[i]);
                        var preview = document.getElementById("imagePreview"+idCtr);
                        preview.src = src;
                        preview.style.display = "block";
                    }
                }
            } else {
                var id = id.split('image')
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("imagePreview"+id[1]);
                preview.src = src;
                preview.style.display = "block";
            } 
        }
    </script>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/settings/banner/index.blade.php ENDPATH**/ ?>