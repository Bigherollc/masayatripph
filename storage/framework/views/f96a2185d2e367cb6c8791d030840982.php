<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Booking Details'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .bg-profile {
            position: relative;
            background-image: url(<?php echo e(asset('images/header/profile.jpeg')); ?>);
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            height: 3rem;
            width: 3rem;
        }

        b input::placeholder {
            opacity: 0.5;
        }

        input::-ms-input-placeholder {
            opacity: 0.5;
        }

        .custom-font-h1 {
            font-weight: 600 !important;
            font-size: 32px;
            color: black !important;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 20px;
        }

        .custom-font-h3 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }



        .cover-image-main {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .rating-main {
            position: relative;
            cursor: pointer;
            display: inline-block;
        }

        .tooltip-content {
            visibility: hidden;
            width: 200px;
            background-color: white;
            color: black;
            text-align: center;
            border-radius: 5px;
            font-size: 12px;
            padding: 16px;
            position: absolute;
            z-index: 1;
            text-align: start;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;

        }

        .rating-main:hover .tooltip-content {
            visibility: visible;
            opacity: 1;
        }

        .hotel-icon {
            width: 2rem
        }


        button.theme {
            background-color: transparent;
            margin-top: 0.5rem;
            cursor: pointer;
        }

        button.theme:focus {
            outline: none;
        }

        .post-rating {
            display: inline-block;
        }

        .post-rating input {
            display: none;
        }

        .custom-font-h7 {
            font-size: 12px;
        }

        .post-rating label {
            float: right;
            cursor: pointer;
            color: #ccc;
            transition: color 0.3s;
        }

        .post-rating label:before {
            content: '\2605';
            font-size: 30px;
        }

        .post-rating input:checked~label,
        .post-rating label:hover,
        .post-rating label:hover~label {
            color: #F614CD;
            transition: color 0.3s;
        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
    </style>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/sass/app.scss', 'build-bookings'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="trending pt-0">
    <div class="container pt-8">








        <?php
            $translations = [
                'booking_no' => $masaya->translateVue('Booking No'),
                'room_information' => $masaya->translateVue('Room Information'),
                'booking_information' => $masaya->translateVue('Booking Information'),
                'facilities_and_amenities' => $masaya->translateVue('Facilities & Amenities'),
                'guest_informations' => $masaya->translateVue('Guest Informations'),
                'payment_information' => $masaya->translateVue('Payment Information'),
                'reason_for_cancellation' => $masaya->translateVue('Reason for Cancellation'),
                'cancel_your_booking' => $masaya->translateVue('Cancel Your Booking'),
                'cancellation_confirmation' => $masaya->translateVue('Are you sure you want to cancel this booking?'),
                'mp_cancellation' => $masaya->translateVue('This is purchased with Masaya Points hence this booking is non-cancellable and non-refundable.'),
                'itinerary' => $masaya->translateVue('Itinerary'),
                'inclusion' => $masaya->translateVue('Inclusion'),
                'exclusion' => $masaya->translateVue('Exclusion'),
                'accommodation' => $masaya->translateVue('Accommodation'),
                'transportation' => $masaya->translateVue('Transportation'),
                'booking_condition' => $masaya->translateVue('Booking Condition'),
                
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
            ]
        ?>
        <div id="app-bookings">
            <booking-details id="<?php echo e($id); ?>" :translations="<?php echo e(json_encode($translations)); ?>"></booking-details>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/js/app.js', 'build-bookings'); ?>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(config('app.google_maps_api_key')); ?>&loading=async"
        async
        defer
    ></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('masayapoints::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Bookings/resources/views/details.blade.php ENDPATH**/ ?>