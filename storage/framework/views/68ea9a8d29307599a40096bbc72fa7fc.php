<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Destinations'); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .headerBg {
            position: relative;
            background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;

        }


        .header-content {
            max-width: 600px;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .cover-image-main {
            height: 20rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .carousel-caption {
            z-index: 1 !important;
        }


        .custom-truncated {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .tour-icon {
            width: 3rem;
        }

        .custom-offcanvas {
            width: 100%;
            max-width: 720px;
        }

        .tour-btn {
            transition: all 300ms ease-in-out;
            border: 1px solid rgb(229, 229, 229);
        }

        .tour-btn:hover {
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
            border: 1px solid rgb(255, 255, 255);
        }

        .tour-icon {
            pointer-events: none;
            /* Prevent dragging */
        }

        .tour-title {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            /* Prevent text selection */
        }

        .accordion-button:not(.collapsed) {
            background-color: transparent;
        }

        .accordion-button:hover,
        .accordion-button:focus {
            background-color: transparent;
            box-shadow: none;
        }

        .accordion-button {
            border: none;
        }

        .custom-sm-card {
            font-size: 14px;
            background: #d7ffe2;
            color: #169100;
            padding: 1px 6px;
            border-radius: 6px;
        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .scroll-container {
            position: relative;
            width: 100%;
            overflow: hidden;

        }

        .scroll-row {
            overflow-x: auto;
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
            scroll-behavior: smooth;
        }

        .scroll-row::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }

        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            background-color: rgba(255, 255, 255, 0.9);
            border: 1px solid #dee2e6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .prev-btn {
            top: 11.5rem;
            right: 5rem;
        }

        .next-btn {
            top: 11.5rem;
            right: 2rem;
        }

        .scroll-btn:hover {
            background-color: rgba(255, 255, 255, 1);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        }


        /* Hide buttons when no scroll is needed */
        @media (min-width: 992px) {
            .scroll-container:not(.has-scroll) .scroll-btn {
                display: none;
            }
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="position-relative d-flex justify-content-center">
        <div id="list-visa-header" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php $__currentLoopData = $destination['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="5000">
                        <div class="cover-image-main" style="background-image: url('<?php echo e(asset($image)); ?>');">
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="position-absolute bottom-0 container text-white mb-3">
            <div class="header-content">
                
                <a href="/listDestination" class="text-white pb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                    </svg>

                    <?php echo e($masaya->translate('Back')); ?></a>
                <div class="fs-1 fw-bold "><?php echo e($destination['country']); ?></div>
            </div>
        </div>

    </div>

    <div class="container my-3">
        
        <div class="scroll-container position-relative">

            <div class="row g-3 py-3 flex-nowrap scroll-row">
                <div class="col-12 col-lg-4 px-2">
                    <button type="button" data-bs-toggle="offcanvas" data-bs-target="#aboutManilaOffCanvas" aria-controls="aboutManilaOffCanvas"
                        class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                        <img src="<?php echo e(asset('images/tour/location.svg')); ?>" class="tour-icon" alt="location">
                        <div class="one-truncated"> <?php echo e($masaya->translate('About')); ?> <?php echo e(Request::get('destination')); ?></div>
                    </button>
                </div>
                <div class="col-12 col-lg-4 px-2">
                    <a href="#tours" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                        <img src="<?php echo e(asset('images/tour/travel.svg')); ?>" class="tour-icon" alt="Travel">
                        <div class="text-dark one-truncated"><?php echo e($masaya->translate('Tours')); ?></div>
                    </a>
                </div>
                <div class="col-12 col-lg-4 px-2">
                    <a href="#hotels" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                        <img src="<?php echo e(asset('images/tour/hotel.svg')); ?>" class="tour-icon" alt="Hotel">
                        <div class="text-dark one-truncated"><?php echo e($masaya->translate('Hotels')); ?></div>
                    </a>
                </div>

            </div>
        </div>
        <button class="btn scroll-btn prev-btn" onclick="scrollContent('left')" aria-label="Previous">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="btn scroll-btn next-btn" onclick="scrollContent('right')" aria-label="Next">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
    
    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="aboutManilaOffCanvas" aria-labelledby="aboutManilaOffCanvasLabel">
        <div class="offcanvas-header d-flex align-items-center">
            <div class="fs-5 custom-font-h5 text-dark" class="offcanvas-title" id="aboutManilaOffCanvasLabel">
                <?php echo e($masaya->translate('What to know before visiting')); ?> <?php echo e($destination['country']); ?>

            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="text-dark custom-font-h5 mb-2">General
                <?php echo e($masaya->translate('Info')); ?></div>
            <p class="custom-font-h6"><?php echo e($destination['description']); ?></p>
            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        <?php echo e($masaya->translate('Time Zone')); ?>

                    </div>
                    <div class="fs-5 custom-font-h5 text-dark">
                        <?php echo e($destination['timezone']); ?>

                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        <?php echo e($masaya->translate('Currency')); ?></div>
                    <div class="fs-5 custom-font-h5 text-dark">
                        <?php echo e($destination['currency']); ?>

                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        <?php echo e($masaya->translate('Languages')); ?>

                    </div>
                    <?php $__currentLoopData = $destination['languages']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="fs-5 custom-font-h5 text-dark">
                            <?php echo e($language); ?>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">Best
                        <?php echo e($masaya->translate('Time To Visit')); ?>

                    </div>
                    <?php $__currentLoopData = $destination['bestTimeVisit']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-1">
                            <div class="fs-5 custom-font-h5 text-dark lh-1">
                                <?php echo e($visit['date']); ?>

                            </div>
                            <div class="custom-font-h6">
                                <?php echo e($visit['title']); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        <?php echo e($masaya->translate('Recommended Trip Duration')); ?></div>
                    <div class="fs-5 custom-font-h5 text-dark">
                        <?php echo e($destination['tripDuration']); ?>

                    </div>
                </div>
            </div>
        </div>

    </div>

    
    <?php if(count($hotels) > 0): ?>
        <section class="trending">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                <?php echo e($masaya->translate('Best Places to Stay in')); ?>

                                <b class="theme"> <?php echo e(Request::get('destination')); ?></b>
                            </div>
                            <p>
                               <?php echo e($masaya->translate('Book the best hotel rooms for
                                unparalleled comfort and luxury.
                                Your perfect stay awaits!')); ?>

                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider" id="hotels">
                    <?php $__currentLoopData = $hotels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($hotel->country == Request::get('destination') || $hotel->city == Request::get('destination')): ?>
                            <div class="px-2">
                                <div class="trend-item rounded border box-shadow">
                                    <a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/hotelPage'); ?>/<?php echo e(Crypt::encryptString($hotel->id)); ?>">
                                        <div class="trend-image position-relative">
                                            <div class="card-bg-img" style="background-image: url('<?php echo e(getImageResource($hotel->hotelImage[0]->imagePath)); ?>')">
                                            </div>
                                            <div class="color-overlay">
                                            </div>
                                        </div>
                                    </a>
                                    <div class="trend-content p-3 position-relative">


                                        <div class="d-flex flex-column">
                                            <small class="theme text-truncate"> <?php echo e($hotel->city); ?>,
                                                <?php echo e($hotel->country); ?></small>
                                            <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/hotelPage'); ?>/<?php echo e(Crypt::encryptString($hotel->id)); ?>">
                                                <?php echo e($hotel->hotelName); ?> </a>
                                        </div>

                                        <div class="tooltip-main d-flex align-items-center mb-1">
                                            <div class="rating">
                                                <span class="fa fa-star <?php echo e($hotel->starRating >= 1 ? 'checked' : ''); ?>"></span>
                                                <span class="fa fa-star <?php echo e($hotel->starRating >= 2 ? 'checked' : ''); ?>"></span>
                                                <span class="fa fa-star <?php echo e($hotel->starRating >= 3 ? 'checked' : ''); ?>"></span>
                                                <span class="fa fa-star <?php echo e($hotel->starRating >= 4 ? 'checked' : ''); ?>"></span>
                                                <span class="fa fa-star <?php echo e($hotel->starRating >= 5 ? 'checked' : ''); ?>"></span>
                                            </div>
                                            <div class="tooltip-content border">
                                                <?php echo e($hotel->starRating); ?>-star property.
                                            </div>
                                        </div>

                                        <?php if(count($hotel->room) > 0): ?>
                                            <div class="d-flex flex-column gap-1">
                                                <small class="mt-3" style="font-size:12px">From</small>
                                                <div class="tooltip-main">
                                                    <div class="fs-6 lh-1 fw-bold theme">
                                                        <?php echo e($masaya->convert($hotel->room[0]['price'])); ?> / <?php echo e(number_format($hotel->room[0]['masayaPoints'])); ?> pts</div>
                                                    <div class="tooltip-content border">
                                                        Use <b><?php echo e(number_format($hotel->room[0]['masayaPoints'])); ?></b> Masaya points to book this hotel!
                                                        <?php if(Auth::user()): ?>
                                                            <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                                        <?php else: ?>
                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <small class="" style="font-size:12px">Per
                                                    Night</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
                <?php if(count($hotels) >= 6): ?>
                    <div class="float-end p-3">

                        <a href="/hotels?destination=<?php echo e(Request::get('destination')); ?>&startDate=<?php echo e(date('Y-m-d')); ?>">
                            See More
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                <?php endif; ?>


            </div>
        </section>
    <?php endif; ?>

    
    <section class="trending">
        <?php if(count($tours) > 0): ?>
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                Best
                                <b class="theme"><?php echo e($masaya->translate('Tours')); ?></b>
                                in <?php echo e(Request::get('destination')); ?>

                            </div>
                            <p>
                                <?php echo e($masaya->translate('Book the best hotel rooms for
                                unparalleled comfort and luxury.
                                Your perfect stay awaits!')); ?>

                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider" id="tours">

                    <?php $__currentLoopData = $tours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="px-2">
                            <div class="trend-item rounded border box-shadow">
                                <a href="<?php echo e(Module::has('Tours') ? '/tours' : '/tourDetail'); ?>/<?php echo e(Crypt::encryptString($voucher->travelPackage->id)); ?>">
                                    <div class="trend-image position-relative">
                                        <?php if(count($voucher->voucherImage) > 0): ?>
                                            <div class="card-bg-img" style="background-image: url('<?php echo e(getImageResource($voucher->voucherImage[0]->imagePath)); ?>')"></div>
                                        <?php else: ?>
                                            <div class="card-bg-img" style="background-image: url('/images/masaya-favicon.png')"></div>
                                        <?php endif; ?>
                                        <div class="color-overlay">
                                        </div>
                                    </div>
                                </a>
                                <div class="trend-content p-3 position-relative">

                                    <div class="d-flex flex-column mb-1">
                                        <small class="theme text-truncate"> <?php echo e($voucher->city); ?>,
                                            <?php echo e($voucher->country); ?></small>
                                        <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="<?php echo e(Module::has('Tours') ? '/tours' : '/tourDetail'); ?>/<?php echo e(Crypt::encryptString($voucher->travelPackage->id)); ?>">
                                            <?php echo e($voucher->voucherName); ?></a>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <div class="custom-sm-card">
                                            Valid until <?php echo e(date('F j, Y', strtotime($voucher->validUntil))); ?>

                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-1">
                                        <small style="font-size:12px">From</small>
                                        <div class="tooltip-main">
                                            <div class="fs-6 lh-1 fw-bold theme">
                                                <?php echo e($masaya->convert($voucher->price)); ?> / <?php echo e(number_format($voucher->masayaPoints)); ?></div>
                                            <div class="tooltip-content border">
                                                Use <b><?php echo e(number_format($voucher->masayaPoints)); ?></b> Masaya points to book this tour!
                                                <?php if(Auth::user()): ?>
                                                    <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                                <?php else: ?>
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
                <?php if(count($tours) >= 6): ?>
                    <div class="float-end p-3">
                        <a href="<?php echo e(Module::has('Tours') ? '/tours' : '/listTour'); ?>?location=<?php echo e(Request::get('destination')); ?>">
                            See More
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>


    
    <section class="trending">
        <?php if(count($dinings) > 0): ?>
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                Best
                                <b class="theme"><?php echo e($masaya->translate('Dinings')); ?></b>
                                in <?php echo e(Request::get('destination')); ?>

                            </div>
                            <p>
                               Book the best restaurants in <?php echo e($masaya->translate('Dinings')); ?>

                                for every taste. Great food is
                                waiting for you!
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider" id="dinings">

                    <?php $__currentLoopData = $dinings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dining): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($dining->vouchers->count() > 0): ?>
                            <div class="px-2">
                                <div class="trend-item rounded border box-shadow">
                                    <a href="/dining/restaurant/<?php echo e($dining->id); ?>">
                                        <div class="trend-image position-relative">
                                            <?php if(count($dining->featuredImage) > 0): ?>
                                                <div class="card-bg-img" style="background-image: url('<?php echo e(getImageResource($dining->featuredImage->first()->path)); ?>')"></div>
                                            <?php else: ?>
                                                <div class="card-bg-img" style="background-image: url('/images/masaya-favicon.png')"></div>
                                            <?php endif; ?>
                                            <div class="color-overlay">
                                            </div>
                                        </div>
                                    </a>
                                    <div class="trend-content p-3 position-relative">

                                        <div class="d-flex flex-column mb-1">
                                            <small class="theme text-truncate"> <?php echo e($dining->city); ?>,
                                                <?php echo e($dining->country->name); ?></small>
                                            <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="/dining/restaurant/<?php echo e($dining->id); ?>">
                                                <?php echo e($dining->name); ?></a>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <div class="custom-sm-card">
                                                Valid until <?php echo e(date('F j, Y', strtotime($dining->vouchers->first()->validity_to))); ?>

                                            </div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <small style="font-size:12px">From</small>
                                            <div class="tooltip-main">
                                                <div class="fs-6 lh-1 fw-bold theme">
                                                    <?php echo e($masaya->convert($dining->vouchers->first()->selling_price)); ?> / <?php echo e(number_format($dining->vouchers->first()->masaya_points)); ?></div>
                                                <div class="tooltip-content border">
                                                    Use <b><?php echo e(number_format($dining->vouchers->first()->masaya_points)); ?></b> Masaya points to book this tour!
                                                    <?php if(Auth::user()): ?>
                                                        <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                                    <?php else: ?>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
                <?php if(count($dinings) >= 6): ?>
                    <div class="float-end p-3">
                        <a href="/dining?location=<?php echo e(Request::get('destination')); ?>">
                            See More
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

    

<?php $__env->stopSection(); ?>

<?php $__env->startSection('jsPlugin'); ?>
    <script src="<?php echo e(asset('customer/js/plugin.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
    <script>
        function scrollContent(direction) {
            const container = document.querySelector('.scroll-row');
            const scrollAmount = container.offsetWidth / 2;

            if (direction === 'left') {
                container.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            } else {
                container.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }

            // Update button visibility
            updateScrollButtons();
        }

        function updateScrollButtons() {
            const container = document.querySelector('.scroll-row');
            const scrollContainer = document.querySelector('.scroll-container');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');

            // Check if scrolling is possible
            const canScrollLeft = container.scrollLeft > 0;
            const canScrollRight = container.scrollLeft < (container.scrollWidth - container.clientWidth);

            // Add/remove has-scroll class
            if (container.scrollWidth > container.clientWidth) {
                scrollContainer.classList.add('has-scroll');
            } else {
                scrollContainer.classList.remove('has-scroll');
            }

            // Update button visibility
            prevBtn.style.display = canScrollLeft ? 'flex' : 'none';
            nextBtn.style.display = canScrollRight ? 'flex' : 'none';



        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            updateScrollButtons();

            // Update on resize
            window.addEventListener('resize', updateScrollButtons);

            // Update on scroll
            document.querySelector('.scroll-row').addEventListener('scroll', updateScrollButtons);
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/destinations/destinationDetail.blade.php ENDPATH**/ ?>