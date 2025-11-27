<?php $__env->startSection('title', 'Masaya Trip - Tours'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss', 'resources/assets/js/app.js'], 'build-tours'); ?>
<style>
.headerBg {
    position: relative;
    /* background-image: url(<?php echo e(asset('images/header/header2.png')); ?>); */
    background-color: white;
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    min-height: 20rem;
}

.headerBg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /* background-color: rgba(0, 0, 0, 0.3); */
    z-index: 1;
}
</style>
<?php echo e(module_vite('build-tours', 'resources/assets/sass/app.scss')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div id="app-tours">
    <tours
        :translations="<?php echo e(json_encode([
            'where_to' => __('messages.where_to'),
            'travel_date' => __('messages.travel_date'),
            'number_of_travellers' => __('messages.number_of_travellers'),
            'search' => __('messages.search'),
            'filter_by' => __('messages.filter_by'),
            'tours_type' => __('messages.tours_type'),
            'inclusions' => __('messages.inclusions'),
            'loading' => __('messages.loading'),
            'searching_tours_please_wait' => __('messages.searching_tours_please_wait'),
            'clear_filter' => __('messages.clear_filter'),
            'no_tours_found' => __('messages.no_tours_found'),
            'valid_until' => __('messages.valid_until'),
            'per_person' => __('messages.per_person'),
            'for_person' => __('messages.for_person'),
            'previous' => __('messages.previous'),
            'next' => __('messages.next'),

            // Tour type specific translations
            'group_inclusive_tour_git' => __('messages.group_inclusive_tour_git'),
            'free_independent_tourist_fit' => __('messages.free_independent_tourist_fit'),
            'with_accommodation' => __('messages.with_accommodation'),
            'with_transportation' => __('messages.with_transportation'),

            // Country names
            'indonesia' => __('messages.indonesia'),
            'philippines' => __('messages.philippines'),
            'singapore' => __('messages.singapore'),
            'thailand' => __('messages.thailand'),
            'malaysia' => __('messages.malaysia'),
            'vietnam' => __('messages.vietnam'),
            'singapore_city' => __('messages.singapore_city'),

            // Major Southeast Asian cities
            'manila' => __('messages.manila'),
            'city_of_manila' => __('messages.city_of_manila'),
            'cebu' => __('messages.cebu'),
            'davao' => __('messages.davao'),
            'boracay' => __('messages.boracay'),
            'palawan' => __('messages.palawan'),
            'baguio' => __('messages.baguio'),
            'malay' => __('messages.malay'),
            'bangkok' => __('messages.bangkok'),
            'phuket' => __('messages.phuket'),
            'chiang_mai' => __('messages.chiang_mai'),
            'pattaya' => __('messages.pattaya'),
            'jakarta' => __('messages.jakarta'),
            'bali' => __('messages.bali'),
            'yogyakarta' => __('messages.yogyakarta'),
            'ubud' => __('messages.ubud'),
            'kuala_lumpur' => __('messages.kuala_lumpur'),
            'penang' => __('messages.penang'),
            'langkawi' => __('messages.langkawi'),
            'ho_chi_minh_city' => __('messages.ho_chi_minh_city'),
            'hanoi' => __('messages.hanoi'),
            'da_nang' => __('messages.da_nang'),
            'hoi_an' => __('messages.hoi_an'),
        ])); ?>"
    />
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('customPageJS'); ?>
<?php echo e(module_vite('build-tours', 'resources/assets/js/app.js')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('tours::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/index.blade.php ENDPATH**/ ?>