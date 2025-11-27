<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Hotel Room'); ?>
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

        .custom-font-h7 {
            font-weight: 400;
            font-size: 12px;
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

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        #divBookNow {
            background: rgba(35, 53, 95, 0.8);
            height: 49px;
            cursor: not-allowed;
        }

        .rotate-180 {
            transform: rotate(180deg);
            transition: transform 0.3s ease;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <section class="trending pt-0">
        <div class="container">
            <nav aria-label="breadcrumb" class="d-block mt-3 mb-2">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/hotelPage'); ?>/<?php echo e(Crypt::encryptString($room[0]['hotelId'])); ?>"><?php echo e($room[0]['room_type']['hotel']['hotelName']); ?></a>
                    </li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"><?php echo e($room[0]['room_type']['type']); ?></li>
                </ul>
            </nav>

            <div class="row">
                <div class="col-lg-7 col-xl-8">
                    <div class="single-content mb-5">
                        <div id="hotelroomCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php for($x = 0; $x < count($room[0]['room_type']['room_image']); $x++): ?>
                                    <div class="carousel-item <?php if($x == 0): ?> <?php echo e('active'); ?> <?php endif; ?>">
                                        <div class="cover-image-main rounded" style="background-image: url('<?php echo e(Storage::url($room[0]['room_type']['room_image'][$x]['imagePath'])); ?>');">
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>

                        <div class="mt-4 d-flex  justify-content-between ">
                            <div class="d-flex flex-column align-items-start">
                                <small><?php echo e($masaya->translate('For as low as')); ?></small>
                                <div class="fs-4 lh-1 fw-bold theme"> <?php echo e($masaya->convert($minPrice)); ?></div>
                            </div>
                            <div class="d-flex flex-column align-items-end">
                                <small><?php echo e($masaya->translate('For as low as')); ?></small>
                                <div class="d-block tooltip-main">
                                    <div class="fs-4 lh-1 fw-bold theme"> <?php echo e(number_format($minMasayaPoints)); ?>pts</div>
                                    <div class="custom-tooltip-content right">
                                        <?php if(Auth::user()): ?>
                                            <p>
                                                You can book this hotel for as low as <?php echo e(number_format($room[0]['masayaPoints'])); ?> Masaya Points! If you don't have enough points, visit the
                                                <a href="/masayaPoints" class="fw-bold theme">
                                                    Masaya store
                                                </a>
                                                or check your
                                                <a href="/profile#containerMasayaPoints" class="fw-bold theme">
                                                    profile
                                                </a>
                                                to view your current balance.
                                            </p>
                                        <?php else: ?>
                                            <p>
                                                You can book this hotel for as low as <?php echo e(number_format($room[0]['masayaPoints'])); ?> Masaya Points!
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">
                                                    Log in to purchase Masaya points!
                                                </a>
                                            </p>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="fs-4 lh-1 fw-bold mt-2 text-dark"><?php echo e($room[0]['room_type']['type']); ?></div>
                        <div class="mt-1 d-flex align-items-center gap-3">
                            <div class="custom-font-h6"><?php echo e($room[0]['room_type']['type']); ?> | <?php echo e($room[0]['room_type']['bedConfiguration']); ?></div>
                        </div>

                        <div class="d-flex align-items-center gap-2 mt-1">
                            <div class="rating" id="hotelDetails">
                                <span class="fa fa-star <?php if($reviews['average'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star <?php if($reviews['average'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star <?php if($reviews['average'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star <?php if($reviews['average'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                <span class="fa fa-star <?php if($reviews['average'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                            </div>
                            <span class="custom-font-h6">(<?php echo e($noOfReviews > 0 ? $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>)</span>
                        </div>

                        <div class="custom-font-h2 theme  pt-3"><?php echo e($masaya->translate('Description')); ?></div>
                        <div class="custom-font-h6"><?php echo e($room[0]['room_type']['description']); ?></div>
                        <div class="mt-3 d-flex gap-4 flex-wrap">
                            
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e(asset('images/hotelsvg/single bed.svg')); ?>" style="height: 2rem" alt="single bed">
                                <div class="text-dark"><?php echo e($room[0]['room_type']['bedConfiguration']); ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e(asset('images/hotelsvg/ring bell.svg')); ?>" style="height: 2rem" alt="ring bell">
                                <div class="text-dark"><?php echo e($masaya->translate('From')); ?> <b><?php echo e(date('g:i A', strtotime($room[0]['room_type']['hotel']['checkIn']))); ?></b> -
                                    <?php echo e($masaya->translate('Until')); ?>

                                    <b><?php echo e(date('g:i A', strtotime($room[0]['room_type']['hotel']['checkOut']))); ?></b>
                                </div>
                            </div>

                        </div>


                        <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Price Includes')); ?></div>
                        <div class="d-flex gap-4 flex-wrap">
                            
                            <?php $__currentLoopData = $room[0]['rate_plan']['inclusion']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex align-items-center gap-1 text-dark">
                                    <i class="hotel-icon <?php echo e($inclusion['amenity']['icon']); ?> text-dark"></i>
                                    <?php echo e($inclusion['amenity']['amenity']); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <div class=""></div>
                        </div>

                        
                        <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Policy')); ?></div>
                        <ul class="rounded">
                            <li class="list-group-item ">
                                <div class="row p-2 g-2">
                                    <div class="col-md-4 p-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                        </svg>
                                        <?php echo e($masaya->translate('Check-in')); ?>

                                    </div>
                                    <div class="col-md-8 p-0">
                                        <b><?php echo e($masaya->translate('From')); ?> <?php echo e(date('g:i A', strtotime($hotel['checkIn']))); ?></b>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item ">
                                <div class="row p-2 g-2">
                                    <div class="col-md-4 p-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                        </svg>
                                        <?php echo e($masaya->translate('Check-out')); ?>

                                    </div>
                                    <div class="col-md-8 p-0">
                                        <b><?php echo e($masaya->translate('Until')); ?> <?php echo e(date('g:i A', strtotime($hotel['checkOut']))); ?></b>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item ">
                                <div class="row p-2 g-2">
                                    <div class="col-md-4 p-0">

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                        </svg>

                                        <?php echo e($masaya->translate('Cancellation / prepayment')); ?>

                                    </div>
                                    <div class="col-md-8 p-0">
                                        <?php if(!empty($hotel['cancellation'])): ?>
                                            <p class="custom-font-h6">
                                                <?php echo e($hotel['cancellation'][0]['cancellationFee'] == 0 ? 'Free Cancellation' : $hotel['cancellation'][0]['cancellationFee'] . '% Cancellation Fee'); ?>

                                            </p>
                                            <p class="custom-font-h6">
                                                <?php echo e($hotel['cancellation'][0]['daysToCancel'] > 0 ? 'Cancellation is allowed ' . $hotel['cancellation'][0]['daysToCancel'] . ' days prior to your booked date.' : ''); ?>

                                            </p>
                                        <?php endif; ?>
                                        <div class="custom-font-h6 text-dark cancellation-policy" id="cancellation-policy">
                                            <?php echo $hotel['cancellation'][0]['policy']; ?>


                                        </div>
                                        <button id="cancellation-policy-btn" class="bg-transparent mt-2 theme custom-font-h6"> <?php echo e($masaya->translate('See More +')); ?></button>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        
                        <?php if(!empty($hotel['terms_and_conditions'])): ?>
                            <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Terms and Conditions')); ?></div>

                            <div class="border rounded p-3">
                                <div id="term-condition" class="term-condition text-dark custom-font-h6">
                                    <?php echo !empty($hotel['terms_and_conditions']) ? $hotel['terms_and_conditions'][0]['termsAndConditions'] : ''; ?>

                                </div>
                                <button id="term-condition-btn" class="bg-transparent mt-2 theme custom-font-h6">
                                    <?php echo e($masaya->translate('See More +')); ?>

                                </button>

                            </div>
                        <?php endif; ?>


                        <div class="row mt-5 pt-3 g-2">

                            <div id="single-map" class=" col-xl-6 single-map">

                                <div class="map rounded overflow-hidden">
                                    <div id="map" style="height: 350px; width: 100%">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 d-flex flex-column justify-content-center gap-5 text-dark">
                                <div class="">
                                    <div class="mb-1 fs-5 theme"><?php echo e($masaya->translate('Address')); ?></div>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <?php echo e($room[0]['room_type']['hotel']['address']); ?> <?php echo e($room[0]['room_type']['hotel']['city']); ?>,
                                        <?php echo e($room[0]['room_type']['hotel']['country']); ?></d>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="mb-1 fs-5 theme"><?php echo e($masaya->translate('Contact Information')); ?> </div>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        <?php echo e($room[0]['room_type']['hotel']['email']); ?>

                                    </div>
                                    <div class="mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                        <?php echo e($room[0]['room_type']['hotel']['contactNumber']); ?>

                                    </div>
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
                                        <div class="mb-1 white fs-2 fw-bold"><span><?php echo e(number_format($reviews['average'], 2)); ?></span>/5</div>
                                        <h4 class="white mb-1"></h4>
                                        <p class="mb-0 white font-italic"><?php echo e($noOfReviews > 0 ? 'From ' . $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>

                                        </p>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <div class="review-progress">
                                        <div class="progress-item mb-1">
                                            <p class="mb-0" id="cleanliness-label"><?php echo e($masaya->translate('Cleanliness')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-labelledby="cleanliness-label"
                                                     style="width:<?php echo e($cleanliness); ?>%">
                                                    <span class="sr-only"><?php echo e($cleanliness); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0" id="facilities-label"><?php echo e($masaya->translate('Facilities')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-labelledby="facilities-label"
                                                     style="width:<?php echo e($facilities); ?>%">
                                                    <span class="sr-only"><?php echo e($facilities); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0" id="value-money-label"><?php echo e($masaya->translate('Value for money')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-labelledby="value-money-label"
                                                     style="width:<?php echo e($valueForMoney); ?>%">
                                                    <span class="sr-only"><?php echo e($valueForMoney); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0" id="service-label"><?php echo e($masaya->translate('Service')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-labelledby="service-label"
                                                     style="width:<?php echo e($service); ?>%">
                                                    <span class="sr-only"><?php echo e($service); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item">
                                            <p class="mb-0" id="location-label"><?php echo e($masaya->translate('Location')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-labelledby="location-label"
                                                     style="width:<?php echo e($location); ?>%">
                                                    <span class="sr-only"><?php echo e($location); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- comment list -->
                        <?php if(!empty($reviews['hotelUserReviews']) && count($reviews['hotelUserReviews']) > 0): ?>
                            <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Showing ' . $noOfReviews . ' guest comments')); ?></div>
                            <div class="row g-3" id="review-container">
                                <?php $__currentLoopData = $reviews['hotelUserReviews']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelUserReviews): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-12 review-item d-none">
                                        <div class="border rounded p-3">
                                            <div class="d-flex gap-2">
                                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-theme p-1 bg-profile">

                                                </div>

                                                <div>
                                                    <div class="text-black fs-6"><?php echo e($hotelUserReviews['user']['firstName']); ?>

                                                        <?php echo e(substr($hotelUserReviews['user']['lastName'], 0, 1)); ?>.</div>
                                                    <div class="rating" id="hotelDetails">
                                                        <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="custom-font-h6 mt-2"><?php echo e($hotelUserReviews['review']); ?></p>
                                            <small class=" mt-3" style="font-size: 12px"><?php echo e(date('F j, Y g:i A', strtotime($hotelUserReviews['created_at']))); ?></small>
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

                        <!-- blog review -->
                        <?php if($isAuthor): ?>
                            <div class="single-add-review mt-5 pt-3">
                                <div class="custom-font-h2 theme mb-2">Write a Review</div>
                                <form>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <input type="text" placeholder="Name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <input type="email" placeholder="Email">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mb-2">
                                                <textarea>Comment</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-3 offset-md-9">
                                            <div class="form-btn">
                                                <a href="#" class="nir-btn">Submit Review</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4 mb-3">
                    <div class="sidebar-sticky">
                        <form action="/cart/store" method="POST" id="booking">
                            <?php echo csrf_field(); ?>
                            <div class="list-sidebar">
                                <div class="border rounded bg-title p-4 py-6">
                                    
                                    <?php if(session('response') !== null): ?>
                                        <?php if(session('response')['message'] != 'DB Error'): ?>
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
                                    
                                    <?php
                                        if (strpos(Request::get('dates'), 'to')) {
                                            $requestDate = explode('to', Request::get('dates'));
                                            $startDate = date('Y-m-d', strtotime($requestDate[0]));
                                            $endDate = date('Y-m-d', strtotime($requestDate[1]));
                                            $searchDates = $startDate . ' to ' . $endDate;
                                        } else {
                                            if ($room[0]['date'] != date('Y-m-d')) {
                                                $searchDates = $room[0]['date'];
                                            } else {
                                                $searchDates = date('Y-m-d');
                                            }
                                        }
                                    ?>
                                    <div class="text-center custom-font-h2 fw-bold text-white"><?php echo e($masaya->translate('MAKE A BOOKING')); ?></div>
                                    <small class="theme" hidden id="errorMessage"><?php echo e($masaya->translate('Please select a valid date and number of rooms.')); ?></small>
                                    <div class="my-3">
                                        <label for="" class="text-white"><?php echo e($masaya->translate('Dates')); ?></label>
                                        <input type="text" class="customInput" name="date" id="date" placeholder="<?php echo e($masaya->translate('Select date range')); ?>"
                                               value="<?php echo e($searchDates); ?>" required>
                                    </div>
                                    <?php
                                        $temp = Session::get('others') ? explode(',', Session::get('others')) : '';
                                        $explodeTemp = $temp != null ? explode(' Room', $temp[0]) : '';
                                        $noOfRooms = $explodeTemp != null ? $explodeTemp[0] : 1;

                                    ?>
                                    <div class="my-3">
                                        <label for="noOfRooms" class="text-white"><?php echo e($masaya->translate('No. Of Rooms')); ?></label>
                                        <input type="number" class="customInput" id="noOfRooms" name="noOfRooms" value="<?php echo e($noOfRooms); ?>" placeholder="" min="1"
                                               onchange="computeTotal()" required oninput="if(this.value == '0') this.value = 1; if(this.value < 0) this.value = '';">
                                        
                                        <small style="color: red" id="maxNoOfRooms" hidden><?php echo e($masaya->translate('You have reached the maximum number of rooms.')); ?></small>
                                    </div>
                                    <div class="my-3 p-2 bg-white rounded">
                                        <div class="mb-1 text-dark"><?php echo e($masaya->translate('Price Detail')); ?></div>
                                        <div class="d-flex justify-content-between px-1">
                                            <div class="custom-font-h6"><span id="noOfRoomsText"><?php echo e($noOfRooms); ?></span> <?php echo e($masaya->translate('Room')); ?> x <span
                                                    id="noOfNightsText"><?php echo e($computation['nights']); ?></span> <?php echo e($masaya->translate('Night')); ?>

                                            </div>
                                            <div class="custom-font-h6"><span id="subtotalText"></span></div>
                                        </div>
                                        <button id="toggleButton" type="button" class="bg-transparent border-none p-1">
                                            <small class="custom-font-h7"><?php echo e($masaya->translate('Breakdown')); ?></small>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="16">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>
                                        <div class="d-none" id="selectedDatesWrapper">
                                            <div class="d-flex flex-column justify-content-between p-1" id="selectedDatesContainer">

                                            </div>
                                        </div>


                                        <div class="d-flex justify-content-between p-1" style="border-top:1px dashed black;">
                                            <div class="custom-font-h6"><?php echo e($masaya->translate('Total')); ?></div>
                                            <div class="custom-font-h2 fw-bold text-dark"><span id="totalPriceText"></span></div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="subtotal" id="subtotal" value="<?php echo e($computation['converted']); ?>">
                                    <input type="hidden" name="totalPrice" id="totalPrice">
                                    <input type="hidden" name="originalSubtotal" id="originalSubtotal" value="<?php echo e($computation['originalPrice']); ?>">
                                    <input type="hidden" name="originalTotalPrice" id="originalTotalPrice">
                                    <?php if(Auth::user()): ?>
                                        <button type="button" class="nir-btn-black w-100" id="btnBookNow" style="display: none"><?php echo e($masaya->translate('Book Now')); ?></button>
                                        <a href="#" id="divBookNow" class="nir-btn justify-content-center align-items-center gap-2 custom-font-h6 rounded text-white" style="display: block">
                                            <?php echo e($masaya->translate('Book Now')); ?>

                                        </a>
                                    <?php else: ?>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="nir-btn-black w-100">
                                            <?php echo e($masaya->translate('Book Now')); ?>

                                        </a>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </form>

                        
                        <div class="d-block d-lg-none">
                            <div class="single-review mt-5 pt-3">
                                <div class="custom-font-h2 theme"><?php echo e($masaya->translate('Average Reviews')); ?></div>
                                <div class="row d-flex align-items-center">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="review-box bg-title text-center py-4 p-2 rounded">
                                            <div class="mb-1 white fs-2 fw-bold"><span><?php echo e(number_format($reviews['average'], 2)); ?></span>/5</div>
                                            <h4 class="white mb-1"></h4>
                                            <p class="mb-0 white font-italic"><?php echo e($noOfReviews > 0 ? 'From ' . $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <div class="review-progress">
                                            <div class="progress-item mb-1">
                                                <p class="mb-0" id="cleanliness-label"><?php echo e($masaya->translate('Cleanliness')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"
                                                         aria-labelledby="cleanliness-label" style="width:<?php echo e($cleanliness); ?>%">
                                                        <span class="sr-only"><?php echo e($cleanliness); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0" id="facilities-label"><?php echo e($masaya->translate('Facilities')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-labelledby="facilities-label"
                                                         style="width:<?php echo e($facilities); ?>%">
                                                        <span class="sr-only"><?php echo e($facilities); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0" id="value-money-label"><?php echo e($masaya->translate('Value for money')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"
                                                         aria-labelledby="value-money-label" style="width:<?php echo e($valueForMoney); ?>%">
                                                        <span class="sr-only"><?php echo e($valueForMoney); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item mb-1">
                                                <p class="mb-0" id="service-label"><?php echo e($masaya->translate('Service')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-labelledby="service-label"
                                                         style="width:<?php echo e($service); ?>%">
                                                        <span class="sr-only"><?php echo e($service); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="progress-item">
                                                <p class="mb-0" id="location-label"><?php echo e($masaya->translate('Location')); ?></p>
                                                <div class="progress rounded">
                                                    <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-labelledby="location-label"
                                                         style="width:<?php echo e($location); ?>%">
                                                        <span class="sr-only"><?php echo e($location); ?>% Complete</span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- comment list -->
                            <?php if(!empty($reviews['hotelUserReviews']) && count($reviews['hotelUserReviews']) > 0): ?>
                                <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Showing ' . $noOfReviews . ' guest comments')); ?></div>
                                <div class="row g-3" id="review-container">
                                    <?php $__currentLoopData = $reviews['hotelUserReviews']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelUserReviews): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-12 review-item d-none">
                                            <div class="border rounded p-3">
                                                <div class="d-flex gap-2">
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-theme p-1 bg-profile">

                                                    </div>

                                                    <div>
                                                        <div class="text-black fs-6"><?php echo e($hotelUserReviews['user']['firstName']); ?>

                                                            <?php echo e(substr($hotelUserReviews['user']['lastName'], 0, 1)); ?>.</div>
                                                        <div class="rating" id="hotelDetails">
                                                            <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                            <span class="fa fa-star <?php if($hotelUserReviews['average'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="custom-font-h6 mt-2"><?php echo e($hotelUserReviews['review']); ?></p>
                                                <small class=" mt-3" style="font-size: 12px"><?php echo e(date('F j, Y g:i A', strtotime($hotelUserReviews['created_at']))); ?></small>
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

                            <!-- blog review -->
                            <?php if($isAuthor): ?>
                                <div class="single-add-review mt-5 pt-3">
                                    <div class="custom-font-h2 theme mb-2">Write a Review</div>
                                    <form>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <input type="text" placeholder="Name">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <input type="email" placeholder="Email">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mb-2">
                                                    <textarea>Comment</textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-3 offset-md-9">
                                                <div class="form-btn">
                                                    <a href="#" class="nir-btn">Submit Review</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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

        $(document).ready(function() {
            displaySelectedDates($('#date').val());
            console.log($('#date').val())
        })
    </script>

    <?php echo $__env->make('customer.components.termsScript', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <script>
        const dateInput = document.getElementById('date');
        const noOfRoomsInput = document.getElementById('noOfRooms');

        dateInput.addEventListener('change', () => {
            noOfRoomsInput.value = 1;
        });
    </script>
    
    <script>
        const toggleButton = document.getElementById("toggleButton");
        const breackdownDateInput = document.getElementById("date");

        toggleButton.addEventListener("click", function() {
            const selectedDatesWrapper = document.getElementById("selectedDatesWrapper");
            selectedDatesWrapper.classList.toggle("d-none");
            console.log("ok")
            const arrowSvg = this.querySelector("svg");
            arrowSvg.classList.toggle("rotate-180");
        });

        // Show/hide button based on input value
        function breakDownCheckInput() {
            if (breackdownDateInput.value.trim() === "") {
                toggleButton.style.display = "none";
            } else {
                toggleButton.style.display = "inline-block";
            }
        }


        breakDownCheckInput();
        breackdownDateInput.addEventListener("input", breakDownCheckInput);
    </script>

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        var data = <?php echo json_encode($dates['data']); ?>;
        console.log(data);
        var enabledDates = data.map(item => item.date);

        flatpickr("#date", {
            mode: "range",
            minDate: "today",
            dateFormat: "Y-m-d",
            enable: enabledDates,
            onClose: function(selectedDates, dateStr, instance) {
                console.log("Selected range:", selectedDates);
                getDates();
                displaySelectedDates(dateStr);
            }
        });

        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return `${months[date.getMonth()]} ${date.getDate()} ${date.getFullYear()}`;
        }

        function displaySelectedDates(dateStr) {
            const container = document.getElementById('selectedDatesContainer');
            container.innerHTML = '';
            let filteredDates;

            if (dateStr.includes(' to ')) {
                // Handle date range
                const [startDate, endDate] = dateStr.split(' to ');
                filteredDates = data.filter(item => {
                    return item.date >= startDate && item.date < endDate;
                });
            } else {
                // Handle single date
                filteredDates = data.filter(item => {
                    return item.date === dateStr;
                });
            }


            filteredDates.forEach(matchingDate => {
                const dateElement = `
                    <div class="listMatchingDate d-flex justify-content-between">
                        <div class="custom-font-h7">
                            ${formatDate(matchingDate.date)}
                        </div>
                        <div class="custom-font-h7">
                            <span>${matchingDate.price}</span>
                        </div>
                    </div>
                `;
                container.innerHTML += dateElement;
            });
        }

        function getDates() {
            $('#btnBookNow').css('display', 'none')
            $('#divBookNow').css('display', 'block')

            var currency = "<?php echo Session::get('currency'); ?>"
            console.log(currency)
            var roomTypeId = <?php echo $room[0]['roomTypeId']; ?>;
            var ratePlanId = <?php echo $room[0]['ratePlanId']; ?>;
            var noOfRooms = parseFloat($('#noOfRooms').val())

            $.ajax({
                type: 'GET',
                url: '/room/availability',
                data: {
                    date: $('#date').val(),
                    ratePlanId: ratePlanId,
                    roomTypeId: roomTypeId,
                    currency: currency,
                    noOfRooms: noOfRooms
                },
                success: function(data) {
                    console.log(data)
                    console.log(data['minimumAvailability']);
                    $('#noOfNightsText').html(data['nights'])
                    // if (data['minimumAvailability'] < 10) {
                    $('#noOfRooms').attr('max', data['minimumAvailability'])
                    $('#maxNoOfRooms').attr('hidden', data['minimumAvailability'] > 1 || data['minimumAvailability'] == null)
                    // }
                    $('#subtotalText').html(data['currency'] + ' ' + data['converted'])
                    $('#subtotal').val(data['converted']) // determines the total price of rooms alone
                    $('#originalSubtotal').val(data['originalPrice'])
                    $('#masayaPoints').val(data['masayaPoints'])

                    $('.rooms').remove()
                    var str = ''
                    data.details.forEach(element => {
                        str += '<input type="hidden" name="rooms[]" class="rooms" value="' + element.id + '">'
                    });

                    $('#booking').append(str)

                    computeTotal();
                    $('#btnBookNow').css('display', 'block')
                    $('#divBookNow').css('display', 'none')
                }
            });
        }

        function computeTotal() {
            var currency = "<?php echo Session::get('currency'); ?>"
            var subtotal = parseFloat($('#subtotal').val())
            var noOfRooms = parseFloat($('#noOfRooms').val())
            var originalSubtotal = parseFloat($('#originalSubtotal').val())
            var totalPrice = noOfRooms * subtotal;
            var originalTotalPrice = noOfRooms * originalSubtotal;

            if (noOfRooms >= 1) {
                $('#subtotalText').html(currency + ' ' + totalPrice.toLocaleString())
                $('#noOfRoomsText').html(noOfRooms)
                $('#totalPriceText').html(currency + ' ' + totalPrice.toLocaleString())
                $('#totalPrice').val(totalPrice) // total price of room * no of rooms
                $('#originalTotalPrice').val(originalTotalPrice)
            } else {
                $('#subtotalText').html(currency + ' 0')
                $('#noOfRoomsText').html('0')
                $('#totalPriceText').html(currency + ' 0')
                $('#totalPrice').val('0') // total price of room * no of rooms
                $('#originalTotalPrice').val('0')
            }
        }

        $('#btnBookNow').on('click', function(event) {
            if ($('#noOfRooms').val() != "" && $('#date').val() != "" && $('#totalPrice').val() > 0) {
                $('#errorMessage').attr('hidden', true)
                document.getElementById('booking').submit()
            } else {
                event.preventDefault()
                $('#errorMessage').attr('hidden', false)
            }
        })

        $('#noOfRooms').on('change', function() {
            var max = noOfRoomsInput.getAttribute('max')
            $('#maxNoOfRooms').attr('hidden', true)

            if ($(this).val() == max) {
                $('#maxNoOfRooms').attr('hidden', false)
            }
        })

        $(document).ready(function() {
            $('#maxNoOfRooms').attr('hidden', true)
            getDates();
        })
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(env('GOOGLE_MAPS_API_KEY')); ?>"></script>
    <script>
        let map;
        let marker;
        let latitude = parseFloat("<?php echo $room[0]['room_type']['hotel']['latitude']; ?>")
        let longitude = parseFloat("<?php echo $room[0]['room_type']['hotel']['longitude']; ?>")

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: latitude,
                    lng: longitude
                },
                zoom: 20
            });
            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: false
            });
        }

        window.onload = initMap;
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/hotels/hotelRoomDetail.blade.php ENDPATH**/ ?>