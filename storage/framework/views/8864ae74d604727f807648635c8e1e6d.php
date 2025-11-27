<?php $__env->startSection('title', 'Masaya Trip - Destinations'); ?>
<?php $__env->startSection('content'); ?>

    <body class="bg-gray-100">
        <?php echo app('Illuminate\Foundation\Vite')->reactRefresh(); ?>
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/React/Visa/index.jsx'); ?>
        <div id="app">
        </div>
   
    </body>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/visa/visaAppointment.blade.php ENDPATH**/ ?>