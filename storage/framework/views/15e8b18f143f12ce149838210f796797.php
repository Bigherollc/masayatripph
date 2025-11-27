<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Tour'); ?>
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
            font-size: 14px !important;
        }

        .search-container {

            z-index: 10 !important;

        }

        .custom-zIndex-11 {
            z-index: 11 !important;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSearch label {
            font-size: 15px;
        }

        .customSearch span {
            font-size: 15px;
        }

        .hotel-custom-dropdown {
            position: relative;
            top: 0;
        }

        .hotel-custom-select {
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            cursor: pointer;
            transition: 0.3s;
        }


        .hotel-custom-caret {
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid black;
            transition: 0.3s;
        }

        .hotel-custom-caret-rotate {
            transform: rotate(180deg);
        }

        .hotel-custom-menu {
            background: white;
            position: absolute;
            top: 4em;
            left: 50%;
            width: 100%;
            transform: translateX(-50%);
            opacity: 0;
            display: none;
            transition: 0.2s;
            z-index: 1;
        }

        .hotel-custom-menu-open {
            display: block;
            opacity: 1;

        }

        .hotel-custom-dropdown input {
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .hotel-custom-dropdown input:focus {
            border: 0px solid;
            outline: none;

        }

        .cover-image-main {
            height: 25rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        @media (max-width: 768px) {
            .cover-image-main {
                height: 18rem;
            }

        }

        @media (max-width: 425) {
            .cover-image-main {
                height: 10rem;
            }

        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }

        .modal-dialog {
            width: 100% !important;
            max-width: 576px !important;
        }

        .check-list {
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin: 0;
            padding-left: 0.8rem;
        }

        .check-list li {
            position: relative;
            list-style-type: none;
            padding-left: 1rem;
            font-size: 14px;
        }

        .check-list li:before {
            content: '';
            display: block;
            position: absolute;
            left: 0;

            width: 5px;
            height: 11px;
            border-width: 0 2px 2px 0;
            border-style: solid;
            border-color: #F614CD;
            transform-origin: bottom left;
            transform: rotate(45deg);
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


        /* Terms and Condition */
        .term-condition,
        .cancellation-policy {
            height: 7rem;
            overflow: hidden;
            position: relative;
            transition: height 0.3s ease;
        }

        .term-condition::after,
        .cancellation-policy::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2rem;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, white 100%);
        }

        .term-condition.expanded::after,
        .cancellation-policy.expanded::after {
            opacity: 0;
            visibility: hidden;
        }

        button.theme {
            background-color: transparent;
            margin-top: 0.5rem;
            cursor: pointer;
        }

        button.theme:focus {
            outline: none;
        }

        .policy-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .policy-item::before {
            content: "-";
            padding-right: 10px;
            color: #F614CD;
        }

        #additionalInformation li {
            display: none;
            /* Hide all list items by default */
        }

        #additionalInformation li:nth-child(-n+3) {
            display: block;
            /* Show the first 3 list items */
        }

        #additionalInformationBtn {
            cursor: pointer;
            margin-top: 10px;
            border: none;
            background: none;
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .symbol {
            margin-left: 5px;
            font-weight: bold;
        }



        .accordion-button {
            outline: none;
            box-shadow: none;
        }

        .accordion-button:not(.collapsed) {
            background-color: transparent;
            color: black !important;
        }

        .accordion-button:not(.collapsed)::after {
            color: black !important;
        }

        .accordion-button::after {
            ccolor: black !important;
        }

        .accordion-button:focus {
            outline: none;
            box-shadow: none;
        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .text-container {
            max-height: 4.8em;
            /* Approx height for 4 lines */
            overflow: hidden;
            transition: max-height 0.3s ease;
            position: relative;
        }

        .text-container.expanded {
            max-height: none;
            /* Allow full height when expanded */
        }

        .see-more-btn {
            display: none;
            color: #F614CD;
            cursor: pointer;
            margin-top: 5px;
            font-size: 14px;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <section class="trending pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-xl-8">
                    <div class="single-content">
                        <nav aria-label="breadcrumb" class="mt-1">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/listTour"><?php echo e($masaya->translate('Tours')); ?></a></li>
                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    <?php echo e($travelPackage['voucher']['voucherName']); ?></li>
                            </ul>
                        </nav>

                        <div id="carouselExampleAutoplaying" class="carousel slide w-100 carousel-fade mt-1" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php for($x = 0; $x < count($travelPackage['voucher']['voucher_image']); $x++): ?>
                                    <div class="carousel-item <?php echo e($x == 0 ? 'active' : ''); ?>">
                                        <div class="cover-image-main rounded" style="background-image: url(<?php echo e(Storage::url($travelPackage['voucher']['voucher_image'][$x]['imagePath'])); ?>);">
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>

                        <div class="fs-4 lh-1 fw-bold mt-2 text-dark"><?php echo e($travelPackage['voucher']['voucherName']); ?></div>


                        <div class="d-flex gap-2 mt-1">
                            <div class="rating" id="hotelDetails">
                                <span class="fa fa-star  <?php if($average >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star  <?php if($average >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star  <?php if($average >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star  <?php if($average >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star  <?php if($average >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                            </div>
                            <span>(<?php echo e($noOfReviews > 0 ? number_format($noOfReviews) . ' Reviews' : 'No Reviews Yet'); ?>)</span>
                        </div>

                        
                        <div class="custom-font-h2 theme mt-6"><?php echo e($masaya->translate('Description')); ?></div>
                        <div class="custom-font-h6"><?php echo $travelPackage['voucher']['description']; ?></div>

                        
                        <div class="position-relative border rounded p-4 mt-3">
                            <div class="custom-font-h2 theme mb-1"><?php echo e($masaya->translate('Itinerary')); ?> </div>
                            <div class="text-dark itinerary">
                                <?php echo $travelPackage['itinerary']; ?>

                            </div>
                        </div>

                        <div class="row gy-4 mt-1">
                            
                            <?php if(count($travelPackage['voucher']['package_inclusion']) > 0): ?>
                                <div class="<?php echo e(count($travelPackage['voucher']['package_inclusion']) > 0 && count($travelPackage['voucher']['package_exclusion']) > 0 ? 'col-md-6' : 'col-md-12'); ?>">
                                    <div class="h-100 border rounded p-4 w-full">
                                        <div class="custom-font-h2 theme mb-1"><?php echo e($masaya->translate('Inclusion')); ?> </div>
                                        <div class="d-flex flex-wrap gap-3 align-items-center">
                                            <?php $__currentLoopData = $travelPackage['voucher']['package_inclusion']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="d-flex gap-2 align-items-center text-dark custom-font-h6">
                                                    <i class="<?php echo e($inclusion['voucher_inclusion']['icon'] != null ? $inclusion['voucher_inclusion']['icon'] : 'fa fa-check'); ?> fs-5"></i>
                                                    <div><?php echo e($inclusion['voucher_inclusion']['inclusion']); ?></div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if(count($travelPackage['voucher']['package_exclusion']) > 0): ?>
                                <div class="<?php echo e(count($travelPackage['voucher']['package_inclusion']) > 0 && count($travelPackage['voucher']['package_exclusion']) > 0 ? 'col-md-6' : 'col-md-12'); ?>">
                                    <div class="h-100 border rounded p-4">
                                        <div class="custom-font-h2 theme mb-1"><?php echo e($masaya->translate('Exclusion')); ?> </div>
                                        <div class="d-flex flex-wrap gap-3 align-items-center">
                                            <?php $__currentLoopData = $travelPackage['voucher']['package_exclusion']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="d-flex gap-2 align-items-center text-dark custom-font-h6">
                                                    <i class="<?php echo e($exclusion['voucher_exclusion']['icon'] != null ? $exclusion['voucher_exclusion']['icon'] : 'fa fa-check'); ?> fs-5"></i>
                                                    <div><?php echo e($exclusion['voucher_exclusion']['exclusion']); ?></div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if($travelPackage['accommodation'] != null): ?>
                            <div class="position-relative border rounded p-4 mt-3">
                                <div class="custom-font-h2 theme mb-1"><?php echo e($masaya->translate('Accommodation')); ?> </div>
                                <div class="accommodation text-dark "><?php echo $travelPackage['accommodation']; ?></div>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($travelPackage['transportation'] != null): ?>
                            <div class="position-relative border rounded p-4 mt-3">
                                <div class="custom-font-h2 theme mb-1 "><?php echo e($masaya->translate('Transportation')); ?> </div>
                                <div class="text-dark transportation"><?php echo $travelPackage['transportation']; ?></div>
                            </div>
                        <?php endif; ?>

                        
                        <div class=" border rounded p-4 mt-3">
                            <div class="custom-font-h2 theme mb-1"><?php echo e($masaya->translate('Booking Condition')); ?> </div>
                            <div class="custom-font-h6 text-dark"><?php echo !empty($travelPackage['merchant']['merchant_terms_and_conditions']) ? $travelPackage['merchant']['merchant_terms_and_conditions']['termsAndConditions'] : ''; ?></div>
                        </div>

                        
                        <div class="row mt-5 pt-3">
                            <div id="single-map" class=" col-xl-6 single-map">
                                <div class="map rounded overflow-hidden">
                                    <div id="map" style="height: 300px; width: 100%">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 d-flex flex-column justify-content-center gap-5 text-dark">
                                <div class="mt-2 mt-lg-0 ">
                                    <div class="mb-1 fs-5 theme"><?php echo e($masaya->translate('Address')); ?></div>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <?php echo e($travelPackage['voucher']['city']); ?>, <?php echo e($travelPackage['voucher']['country']); ?>

                                    </div>
                                </div>
                                <div class="">
                                    <div class="mb-1 fs-5 theme"><?php echo e($masaya->translate('Contact Information')); ?> </div>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        <?php echo e($travelPackage['merchant']['email']); ?>

                                    </div>
                                    <div class="mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                        <?php echo e($travelPackage['merchant']['contactNo']); ?>

                                    </div>
                                </div>

                            </div>
                        </div>
                        
                        <div class="d-none d-lg-block">
                            <div class="single-review mt-5 pt-3">
                                <div class="custom-font-h2 theme"><?php echo e($masaya->translate('Average Reviews')); ?></div>
                                <div class="row d-flex align-items-center">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="review-box bg-title text-center py-4 p-2 rounded">
                                            <div class="mb-1 white fs-2 fw-bold"><span><?php echo e($average); ?></span>/5</div>
                                            <h4 class="white mb-1"></h4>
                                            <p class="mb-0 white font-italic"><?php echo e($noOfReviews > 0 ? 'From ' . $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="review-progress">
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Service')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="service"
                                                        style="width:<?php echo e($service); ?>%">
                                                        <span class="sr-only"><?php echo e($service); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Facilities')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="facility"
                                                        style="width:<?php echo e($facility); ?>%">
                                                        <span class="sr-only"><?php echo e($facility); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Value for money')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="valueForMoney"
                                                        style="width:<?php echo e($valueForMoney); ?>%">
                                                        <span class="sr-only"><?php echo e($valueForMoney); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Safety Measures')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="safetyMeasures"
                                                        style="width:<?php echo e($safetyMeasures); ?>%">
                                                        <span class="sr-only"><?php echo e($safetyMeasures); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            

                            <?php if(count($voucherReviews) > 0 && !empty($voucherReviews)): ?>
                                <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Showing ' . $noOfReviews . ' guest comments')); ?>

                                </div>
                                <div class="row g-3" id="review-container">
                                    <?php $__currentLoopData = $voucherReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucherReview): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $userRating = $voucherReview['userRating'] / 4;
                                        ?>
                                        <div class="col-12 review-item d-none">
                                            <div class="border rounded p-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-theme bg-profile p-1">

                                                    </div>


                                                    <div class="">
                                                        <div class="text-black fs-6"> <?php echo e($voucherReview['user']['firstName']); ?> <?php echo e($voucherReview['user']['lastName']); ?></div>
                                                        <div class="rating" id="hotelDetails">
                                                            <span class="fa fa-star <?php if($userRating >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="custom-font-h6 mt-2"><?php echo e($voucherReview['review']); ?></p>
                                                <small class=" mt-3" style="font-size: 12px"><?php echo e(date('F j, Y', strtotime($voucherReview['created_at']))); ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <div class="float-end p-3">
                                    <a href="javascript:void(0)" id="see-more-btn">
                                        <?php echo e($masaya->translate('See More')); ?>

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>



                        
                        

                    </div>


                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4">

                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <form action="/tourCheckout/<?php echo e(Crypt::encryptString($travelPackage['id'])); ?>" method="POST" id="tourCheckoutForm">
                                <?php echo csrf_field(); ?>
                                <div class="border rounded bg-title mt-5 p-4 py-6">
                                    
                                    <?php if(session('response') !== null): ?>
                                        <?php if(session('response')['message'] != 'Validation Error'): ?>
                                            <div class="alert alert-success mb-5 pt-2 pb-2 theme" role="alert">
                                                <i data-feather="info" class="align-self-center menu-icon "></i>
                                                <?php echo e(session('response')['message']); ?>

                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-danger mb-5 pb-2 pt-2 px-2" role="alert">
                                                <i data-feather="info" class="align-self-center menu-icon"></i> <small class="font-weight-bold"><?php echo e($masaya->translate('Booking Failed')); ?>:</small><br>
                                                <ul>
                                                    <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li> <small><?php echo e($masaya->translate($error[0])); ?></small></li><br>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <div class="text-center custom-font-h2 fw-bold text-white"><?php echo e($masaya->translate('Buy Voucher')); ?>

                                    </div>
                                    <div class="my-3">
                                        <label for="count" class="text-white"><?php echo e($masaya->translate('No. Of Vouchers')); ?></label>
                                        
                                        <div class="d-flex gap-2">

                                            <input type="number" class="customInput" id="count" name="count" value="1" min="1" max="<?php echo e($travelPackage['voucher']['quantity']); ?>"
                                                readonly>
                                            <button type="button" id="decrement" class="bg-white btn btn-decrement">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                                </svg>

                                            </button>
                                            <button type="button" id="increment" class="bg-white btn btn-increment">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>

                                            </button>
                                        </div>

                                        <small style="color: red" id="maxNoOfVouchers"
                                            <?php echo e($travelPackage['voucher']['quantity'] > 1 ? 'hidden' : ''); ?>><?php echo e($masaya->translate('You have reached the maximum number of available vouchers.')); ?></small>

                                    </div>
                                    <div class="my-3 p-2 bg-white rounded">
                                        <div class="mb-1 text-dark"><?php echo e($masaya->translate('Price Detail')); ?></div>
                                        <div class="d-flex justify-content-between p-1">
                                            <div class="custom-font-h6"><?php echo e($masaya->translate('No. of Vouchers')); ?></div>
                                            <div class="custom-font-h6" id="noOfVouchers">1 Voucher</div>
                                        </div>
                                        <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                            <div class="custom-font-h6"><?php echo e($masaya->translate('Unit Price')); ?></div>
                                            <div class="custom-font-h6" id="unitPrice"><?php echo e($masaya->convert($travelPackage['voucher']['price'])); ?></div>
                                        </div>
                                        <div class="d-flex justify-content-between p-1">
                                            <div class="custom-font-h6"><?php echo e($masaya->translate('Total')); ?></div>
                                            <div class="custom-font-h2 fw-bold text-dark" id="totalPrice"><?php echo e($masaya->convert($travelPackage['voucher']['price'])); ?></div>
                                        </div>
                                    </div>
                                    <?php if(Auth::user()): ?>
                                        <button type="button" class="nir-btn-black w-100" id="tourCheckout"><?php echo e($masaya->translate('Next')); ?></button>
                                    <?php else: ?>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="nir-btn-black w-100">
                                            <?php echo e($masaya->translate('Next')); ?>

                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                            <div class="border rounded mt-3 p-4 py-3">

                                <div class="mb-1 text-dark custom-font-h2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                    </svg>
                                    <?php echo e($masaya->translate('Period of Availability')); ?>

                                </div>
                                <p class="custom-font-h3  text-dark">
                                    <b class="theme"><?php echo e(date('F j, Y', strtotime($travelPackage['voucher']['validFrom']))); ?></b> - <b
                                        class="theme"><?php echo e(date('F j, Y', strtotime($travelPackage['voucher']['validUntil']))); ?></b>
                                </p>
                            </div>
                        </div>

                        
                        <div class="d-block d-lg-none">
                            <div class="single-review mt-5 pt-3">
                                <div class="custom-font-h2 theme"><?php echo e($masaya->translate('Average Reviews')); ?></div>
                                <div class="row d-flex align-items-center">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="review-box bg-title text-center py-4 p-2 rounded">
                                            <div class="mb-1 white fs-2 fw-bold"><span><?php echo e($average); ?></span>/5</div>
                                            <h4 class="white mb-1"></h4>
                                            <p class="mb-0 white font-italic"><?php echo e($noOfReviews > 0 ? 'From ' . $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="review-progress">
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Service')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="service"
                                                        style="width:<?php echo e($service); ?>%">
                                                        <span class="sr-only"><?php echo e($service); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Facilities')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="facility"
                                                        style="width:<?php echo e($facility); ?>%">
                                                        <span class="sr-only"><?php echo e($facility); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Value for money')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="valueForMoney"
                                                        style="width:<?php echo e($valueForMoney); ?>%">
                                                        <span class="sr-only"><?php echo e($valueForMoney); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0"><?php echo e($masaya->translate('Safety Measures')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="safetyMeasures"
                                                        style="width:<?php echo e($safetyMeasures); ?>%">
                                                        <span class="sr-only"><?php echo e($safetyMeasures); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            

                            <?php if(count($voucherReviews) > 0 && !empty($voucherReviews)): ?>
                                <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Showing ' . $noOfReviews . ' guest comments')); ?>

                                </div>
                                <div class="row g-3" id="review-container">
                                    <?php $__currentLoopData = $voucherReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucherReview): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $userRating = $voucherReview['userRating'] / 4;
                                        ?>
                                        <div class="col-12 review-item d-none">
                                            <div class="border rounded p-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-theme bg-profile p-1">

                                                    </div>


                                                    <div class="">
                                                        <div class="text-black fs-6"> <?php echo e($voucherReview['user']['firstName']); ?> <?php echo e($voucherReview['user']['lastName']); ?></div>
                                                        <div class="rating" id="hotelDetails">
                                                            <span class="fa fa-star <?php if($userRating >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($userRating >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="custom-font-h6 mt-2"><?php echo e($voucherReview['review']); ?></p>
                                                <small class=" mt-3" style="font-size: 12px"><?php echo e(date('F j, Y', strtotime($voucherReview['created_at']))); ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <div class="float-end p-3">
                                    <a href="javascript:void(0)" id="see-more-btn">
                                        <?php echo e($masaya->translate('See More')); ?>

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentCount = 5;
            const incrementCount = 5;
            const reviews = document.querySelectorAll('.review-item');
            const seeMoreBtn = document.getElementById('see-more-btn');

            for (let i = 0; i < currentCount && i < reviews.length; i++) {
                reviews[i].classList.remove('d-none');
            }

            if (reviews.length <= currentCount) {
                seeMoreBtn.style.display = 'none';
            }
            document.getElementById('see-more-btn').addEventListener('click', function() {

                for (let i = currentCount; i < currentCount + incrementCount && i < reviews.length; i++) {
                    reviews[i].classList.remove('d-none');
                }
                currentCount += incrementCount;

                if (currentCount >= reviews.length) {
                    this.style.display = 'none';
                }
            });
        });
    </script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {
            minDate: "today",
            dateFormat: "D M d",
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(env('GOOGLE_MAPS_API_KEY')); ?>"></script>
    <script>
        let map;
        let marker;
        let latitude = parseFloat("<?php echo $travelPackage['latitude']; ?>")
        let longitude = parseFloat("<?php echo $travelPackage['longitude']; ?>")

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: latitude,
                    lng: longitude
                },
                zoom: 10
            });
            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: false
            });
        }

        window.onload = initMap;
    </script>

    <script>
        $(document).ready(function() {
            const maxQuantity = parseInt($('#count').attr('max'), 10); // Fetch max from input attribute

            $('#increment').on('click', function() {
                let currentValue = parseInt($('#count').val(), 10);
                if (currentValue < maxQuantity) {
                    $('#count').val(currentValue + 1).trigger('change'); // Use trigger to update price
                }
            });

            $('#decrement').on('click', function() {
                let currentValue = parseInt($('#count').val(), 10);
                if (currentValue > 1) {
                    $('#count').val(currentValue - 1).trigger('change'); // Use trigger to update price
                }
            });
        });


        $('#count').on('keydown', function() {
            return false;
        })

        $('#count').on('change', function() {
            var max = document.getElementById('count').getAttribute('max')
            $('#maxNoOfVouchers').attr('hidden', true)

            if ($(this).val() == max) {
                $('#maxNoOfVouchers').attr('hidden', false)
            }
            computePrice()
        })

        $('#tourCheckout').on('click', function() {
            document.getElementById('tourCheckoutForm').submit();
        })

        function computePrice() {
            var count = $('#count').val();
            var price = "<?php echo $masaya->convert($travelPackage['voucher']['price']); ?>"
            var tempPrice = price.split(price.charAt(0))
            var total = count * parseFloat(tempPrice[1].replace(',', ''))
            $('#noOfVouchers').html(count + ' Vouchers')
            $('#totalPrice').html(price.charAt(0) + total)
        }
    </script>

    
    

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/tours/tourDetail.blade.php ENDPATH**/ ?>