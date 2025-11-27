<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $__env->yieldContent('title', 'Masaya Trip'); ?></title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(URL::asset('images/masaya-favicon.png')); ?>">
    <!-- Bootstrap core CSS -->
    <link href="<?php echo e(asset('customer/css/bootstrap.min.css')); ?>" rel="stylesheet" type="text/css">
    <!--Custom CSS-->
    <link href="<?php echo e(asset('customer/css/style.css')); ?>" rel="stylesheet" type="text/css">
    <!--Plugin CSS-->
    <link href="<?php echo e(asset('customer/css/plugin.css')); ?>" rel="stylesheet" type="text/css">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('customer/fonts/line-icons.css')); ?>" type="text/css">
</head>

<body>
    <div class="container vh-100 d-flex flex-column justify-content-center align-items-center">
        <img src="<?php echo e(asset('images/masaya-logo.png')); ?>" class="img-fluid" alt="image" style="height: 3rem">
        <div class="w-100 d-flex justify-content-center align-items-center mt-5">
            <img style="max-width: 20rem;" src="<?php echo e(asset('images/landingAssets/construction.png')); ?>" alt="Construction" class="Construction">.
        </div>
        <h2 class="lh-1 mt-3 text-center">500 - Internal Server Error</h2>
        <p class="mb-4 text-center">Something went wrong on our end. Please try again later.</p>
        <a href="/" class="nir-btn-black">Go Back to Home</a>
    </div>

</body>

</html>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/errors/500.blade.php ENDPATH**/ ?>