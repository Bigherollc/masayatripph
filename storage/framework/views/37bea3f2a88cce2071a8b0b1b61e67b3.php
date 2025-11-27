<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Tours'); ?>
<?php $__env->startSection('customPageCSS'); ?>
<?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss', 'resources/assets/js/app.js'], 'build-tours'); ?>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="trending pt-0">
    <div class="container" id="app-tours">
        <?php
            $translations = [
                'tours' => $masaya->translateVue('Tours'),
                'description' => $masaya->translateVue('Description'),
                'itinerary' => $masaya->translateVue('Itinerary'),
                'inclusion' => $masaya->translateVue('Inclusion'),
                'exclusion' => $masaya->translateVue('Exclusion'),
                'accommodation' => $masaya->translateVue('Accommodation'),
                'transportation' => $masaya->translateVue('Transportation'),
                'buy_voucher' => $masaya->translateVue('Buy Voucher'),
                'dates' => $masaya->translateVue('Desired Date'),
                'select_date' => $masaya->translateVue('Select Desired Date'),
                'pax' => $masaya->translateVue('How Many Pax?'),
                'maximum_pax' => $masaya->translateVue('You have reached the maximum pax, please add more voucher.'),
                'no_voucher' => $masaya->translateVue('No. Of Vouchers'),
                'maximum_voucher' => $masaya->translateVue('You have reached the maximum number of voucher.'),
                'price_details' => $masaya->translateVue('Price Detail'),
                'unit_price' => $masaya->translateVue('Unit Price'),
                'total' => $masaya->translateVue('Total'),
                'next' => $masaya->translateVue('Next')
            ];
        ?>
        <tour-details :id="'<?php echo e($id); ?>'" :authenticated="<?php echo e(auth()->check() ? 1 : 0); ?>" :translations="<?php echo e(json_encode($translations)); ?>" :currency="'<?php echo e(session('currency') ?? 'PHP'); ?>'" />
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('customPageJS'); ?>
<?php echo e(module_vite('build-tours', 'resources/assets/js/app.js')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('tours::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/details.blade.php ENDPATH**/ ?>