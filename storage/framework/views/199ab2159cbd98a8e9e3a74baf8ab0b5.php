<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Hotel'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <style>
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

        .cover-modal-image {
            height: 10rem;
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

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        #hotel-list {
            max-height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 999;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: #ccc transparent;
        }


        #hotel-list::-webkit-scrollbar {
            width: 8px;
        }

        #hotel-list::-webkit-scrollbar-track {
            background: transparent;
        }

        #hotel-list::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
            border: 2px solid transparent;
        }


        #hotel-list::-webkit-scrollbar-thumb:hover {
            background-color: #aaa;
        }

        .list-item {
            display: block;
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .animate__fadeIn {
            animation: fadeIn 0.3s;
        }

        .animate__fadeOut {
            animation: fadeOut 0.3s forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .btn-circular {
            width: auto;
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        button.btn-cicular:hover {
            color: #fff;
            background: rgba(246, 20, 205, 0.5);
        }

        .btn-circular .fa-share-nodes {
            font-size: 20px;
        }

    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    
    <section style="margin-top: -60px;">
        <div class="container">
            <nav aria-label="breadcrumb mb-2" class="d-block">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/"><?php echo e($masaya->translate('Home')); ?></a></li>
                    <li class="breadcrumb-item"><a href="/hotels"><?php echo e($masaya->translate('Hotels')); ?></a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"> <?php echo e($hotel['hotelName']); ?></li>
                </ul>
            </nav>

            
            <div class="position-relative ">
                <div class="row">
                    <div class="col-lg-6 p-2">
                        <div class="cover-image-main" style="background-image: url('<?php echo e(str_replace(' ', '%20', getImageResource($hotel->hotelImage[0]->imagePath))); ?>');"></div>
                    </div>
                    <div class="col-lg-6 p-2 d-none d-lg-block">
                        <div class="row h-100">
                            <?php
                                $count = count($hotel->hotelImage);
                                $maxImages = min(5, $count); // Limit the maximum number of images to 4
                            ?>

                            <?php if($count > 1): ?>
                                <?php for($x = 1; $x < $maxImages; $x++): ?>
                                    <div class="col-md-6 px-1 <?php echo e($x == 1 || $x == 2 ? 'pb-1' : ''); ?>">
                                        <div class="cover-image" style="background-image: url('<?php echo e(str_replace(' ', '%20', getImageResource($hotel->hotelImage[$x]->imagePath))); ?>');"></div>
                                    </div>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if($count > 4): ?>
                    <?php
                        $noOfImagesWeb = $count - 5;
                        $noOfImagesPhone = $count - 1;
                    ?>
                    <div class="position-absolute  bottom-0 end-0 mb-3 me-2">
                        <button type="button" class="btn text-white " data-bs-toggle="modal" style="background-color: rgba(0, 0, 0, 0.5)" data-bs-target="#galleryModal">
                            <div class="d-none d-lg-block">+<?php echo e($noOfImagesWeb); ?> Images</div>
                            <div class="d-block d-lg-none">+<?php echo e($noOfImagesPhone); ?> Images</div>
                        </button>
                    </div>
                <?php endif; ?>

            </div>
            
            <div class="row">
                <div class="col"></div>
                <div class="col"></div>
                <div class="col col-lg-2 d-flex justify-content-end">
                    <div class="share-content">
                        <button class="btn example-popover theme d-inline-flex align-items-center" data-bs-placement="bottom" aria-expanded="false" type="button" role="button" aria-label="Share this link" tabindex="0">
                            <i class="fa-solid fa-share me-2"></i>
                            <div>Share</div>
                        </button>

                        <div hidden>
                            <div id="mypopover-content" class="container">
                                <div class="row">
                                    <div class="col-sm text-center">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(Request::fullUrl())); ?>" target="_blank" aria-label="facebook" class="theme">
                                            <i class="fab fa-facebook" aria-hidden="true" style="font-size: 1rem;"></i>
                                            <p class="link-opacity-100-hover">Facebook</p>
                                        </a>
                                    </div>
                                    <div class="col-sm text-center">
                                        <a href="https://wa.me/?text=Check%20this%20hotel%20at%20Masayatrip%20Philippines%20!%20<?php echo e(urlencode(Request::fullUrl())); ?>" target="_blank" rel="noopener noreferrer" aria-label="whatsapp" class="theme">
                                            <i class="fab fa-whatsapp" aria-hidden="true" class="my-1" style="font-size: 1rem;"></i>
                                            <p class="link-opacity-100-hover">WhatsApp</p>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm text-center">
                                        <a href="https://x.com/intent/tweet?text=Check%20this%20hotel%20at%20Masayatrip%20Philippines%20!&url=<?php echo e(urlencode(Request::fullUrl())); ?>" target="_blank" aria-label="twitter" class="theme">
                                            <i class="fab fa-twitter" aria-hidden="true" style="font-size: 1rem;" class="my-1"></i>
                                            <p class="link-opacity-100-hover">Twitter</p>
                                        </a>
                                    </div>
                                    <div class="col-sm text-center">
                                        <a type="button" onclick="copyLink()" id="copyLink" aria-label="copy link" class="theme">
                                            <i class="fas fa-link" aria-hidden="true" style="font-size: 1rem;" class="my-1"></i>
                                            <p class="link-opacity-100-hover">Copy link</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-6">
                <div class="col-lg-8">
                    <div class="about-content">
                        <div class="custom-font-h2 theme"><?php echo e($masaya->translate('Get To Know Us')); ?></div>
                        <div class="border-b custom-font-h1"><?php echo e($hotel['hotelName']); ?></div>
                        <div class="rating" id="hotelDetails">
                            <span class="fa fa-star  <?php if($hotel['starRating'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                            <span class="fa fa-star  <?php if($hotel['starRating'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                            <span class="fa fa-star  <?php if($hotel['starRating'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                            <span class="fa fa-star  <?php if($hotel['starRating'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                            <span class="fa fa-star  <?php if($hotel['starRating'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                        </div>
                        <p class="border-b my-2 pb-2 custom-font-h6">
                            <?php echo e($hotel['description']); ?>

                        </p>
                        <div class="custom-font-h2 theme mt-4 mb-2"><?php echo e($masaya->translate('Popular Amenities')); ?></div>
                        <div class="d-flex gap-4 flex-wrap">
                            
                            <?php $__currentLoopData = $hotel->hotelFacility; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($hotelFacility['isHighlight'] == 1): ?>
                                    <div class="d-flex align-items-center text-dark">
                                        <i class="hotel-icon <?php echo e($hotelFacility['facility']['category']['icon'] ? $hotelFacility['facility']['category']['icon'] : 'fa fa-check'); ?> text-dark"></i>
                                        <p class="custom-font-h6 mb-0"><?php echo e($hotelFacility['facility']['facility']); ?></p>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <div class=""></div>
                        </div>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#amenetiesModal" class=" bg-transparent mt-2 theme d-flex align-items-center mb-5 mb-lg-0">
                            <div class=" custom-font-h6"><?php echo e($masaya->translate('See all property amenities')); ?></div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height=16>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="single-map mb-4">
                    <div class="border border-dark map rounded overflow-hidden">
                        <div id="map" style="height: 200px; width: 100%;"></div>
                        <div class="custom-font-h3 text-dark p-3">
                            
                            <?php echo e($hotel['address']); ?>

                            <div>
                                <a id="map-link" href="https://www.google.com/maps?q=<?php echo e($hotel['latitude']); ?>,<?php echo e($hotel['longitude']); ?>" target="_blank" class="text-primary">
                                    View in Maps
                                </a>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title fs-5" id="galleryModalLabel"><?php echo e($masaya->translate('Masaya Hotel Gallery')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <?php $__currentLoopData = $hotel->hotelImage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelImage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 col-lg-4 px-1">
                                <div class="cover-modal-image " style="background-image: url('<?php echo e(str_replace(' ', '%20', getImageResource($hotelImage['imagePath']))); ?>');"></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-theme text-white" data-bs-dismiss="modal"><?php echo e($masaya->translate('Close')); ?></button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="amenetiesModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="amenetiesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title custom-font-h2" style="color: black" id="amenetiesModalLabel"><?php echo e($masaya->translate('Service & Amenities')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">
                    <?php
                        $categoryCount = count($categories);
                        $col1 = round($categoryCount / 2);
                    ?>
                    <div class="col-md-6 d-flex flex-column gap-4 text-dark">
                        <?php for($i = 0; $i < $col1; $i++): ?>
                            <div class="">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <?php if(!empty($categories)): ?>
                                        <i class="hotel-icon <?php echo e($categories[$i]['icon'] ? $categories[$i]['icon'] : 'fa fa-check'); ?>"></i>
                                        <?php echo e($categories[$i]['category'] ? $categories[$i]['category'] : ''); ?>

                                    <?php else: ?>
                                        <i class="hotel-icon 'fa fa-check'"></i>
                                    <?php endif; ?>
                                </div>
                                <?php $__currentLoopData = $hotel->hotelFacility; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($hotelFacility['facility']['categoryId'] == $categories[$i]['id']): ?>
                                        <ul class="check-list">
                                            <li class="text-dark"><?php echo e($hotelFacility['facility']['facility']); ?></li>
                                        </ul>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <div class="col-md-6 d-flex flex-column gap-4 text-dark">
                        <?php for($i = $col1 + 1; $i < $categoryCount; $i++): ?>
                            <div class="">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <?php if(!empty($categories)): ?>
                                        <i class="hotel-icon <?php echo e($categories[$i]['icon'] ? $categories[$i]['icon'] : 'fa fa-check'); ?>"></i>
                                        <?php echo e($categories[$i]['category'] ? $categories[$i]['category'] : ''); ?>

                                    <?php else: ?>
                                        <i class="hotel-icon 'fa fa-check'"></i>
                                    <?php endif; ?>
                                </div>
                                <?php $__currentLoopData = $hotel->hotelFacility; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($hotelFacility['facility']['categoryId'] == $categories[$i]['id']): ?>
                                        <ul class="check-list">
                                            <li class="text-dark"><?php echo e($hotelFacility['facility']['facility']); ?></li>
                                        </ul>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endfor; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>


    
    <?php if(!empty($rooms)): ?>
        <div id="app-hotels" class="trending container" style="margin-top: -60px; z-index: 2;">
            <?php
                $translations = [
                    'makeabooking' => $masaya->translateVue('MAKE A BOOKING'),
                    'booking_failed' => $masaya->translateVue('Booking Failed'),
                    'valid_date_and_rooms' => $masaya->translateVue('Please select a valid date and number of rooms.'),
                    'dates' => $masaya->translateVue('Dates'),
                    'select_date' => $masaya->translateVue('Select date range'),
                    'adults' => $masaya->translateVue('Adults 12 + Yrs'),
                    'children' => $masaya->translateVue('Children 2 - 12 Yrs'),
                    'no_of_rooms' => $masaya->translateVue('No. Of Rooms'),
                    'maximum_rooms' => $masaya->translateVue('You have reached the maximum number of rooms.'),
                    'maximum_adults' => $masaya->translateVue('You have reached the maximum number of adults, please add more rooms.'),
                    'maximum_children' => $masaya->translateVue('You have reached the maximum number of children, please add more rooms.'),
                    'price_details' => $masaya->translateVue('Price Detail'),
                    'room' => $masaya->translateVue('Room'),
                    'night' => $masaya->translateVue('Night'),
                    'breakdown' => $masaya->translateVue('Breakdown'),
                    'total' => $masaya->translateVue('Total'),
                    'booknow' => $masaya->translateVue('Book Now')
                ];
            ?>

            <rooms
                :hotel-id="<?php echo e($hotel['id']); ?>"
                :hotel="<?php echo e(json_encode($hotel)); ?>"
                :rooms="<?php echo e(json_encode($rooms)); ?>"
                :authenticated="<?php echo e(auth()->check() ? 1 : 0); ?>"
                :start_date="'<?php echo e(session('startDate')); ?>'"
                :end_date="'<?php echo e(session('endDate')); ?>'"
                :total_adults="'<?php echo e(request()->adults); ?>'"
                :total_children="'<?php echo e(request()->children); ?>'"
                :total_rooms="'<?php echo e(request()->rooms); ?>'"
                :translations="<?php echo e(json_encode($translations)); ?>"
                :currency="'<?php echo e(session('currency')); ?>'"
            />
        </div>
    <?php endif; ?>



    
    <section style="z-index: 1;">
        <div class="container">
            <div class="custom-font-h1 text-center mb-2"><?php echo e($masaya->translate('Policy')); ?></div>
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

                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    
    <?php if(!empty($hotel['terms_and_conditions']) && $hotel['terms_and_conditions'][0]['termsAndConditions'] != ' '): ?>
        <section>
            <div class="container">
                <div class="custom-font-h1 text-center mb-2"><?php echo e($masaya->translate('Terms and Conditions')); ?></div>

                <div class="border rounded p-3">
                    <div id="term-condition" class="term-condition text-dark custom-font-h6">
                        <?php echo !empty($hotel['terms_and_conditions']) ? $hotel['terms_and_conditions'][0]['termsAndConditions'] : ''; ?>

                    </div>
                    <button id="term-condition-btn" class="bg-transparent mt-2 theme custom-font-h6">
                        <?php echo e($masaya->translate('See More +')); ?>

                    </button>

                </div>
            </div>
        </section>
    <?php endif; ?>


    <div id="back-to-top" style="display: block;">
        <a href="#" aria-label="Back to top"></a>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-hotel'); ?>

    

    
    



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>

    <script>
        let popover = new bootstrap.Popover(document.querySelector('.example-popover'), {
            container: 'body',
            html: true,
            content: document.getElementById('mypopover-content'),
        });
    </script>
    
















































    <script>
        (g => {
            var h, a, k, p = "The Google Maps JavaScript API",
                c = "google",
                l = "importLibrary",
                q = "__ib__",
                m = document,
                b = window;
            b = b[c] || (b[c] = {});
            var d = b.maps || (b.maps = {}),
                r = new Set,
                e = new URLSearchParams,
                u = () => h || (h = new Promise(async (f, n) => {
                    await (a = m.createElement("script"));
                    e.set("libraries", "places"); // Add "places" library for autocomplete
                    for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                    e.set("callback", "initMap");
                    a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                    d[q] = f;
                    a.onerror = () => h = n(Error(p + " could not load."));
                    a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                    m.head.append(a);
                }));
            d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
                d[l](f, ...n))
        })({
            key: "AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI",
            v: "weekly",
        });
    </script>
    <script>


        let map;
        let marker;

        document.addEventListener("DOMContentLoaded", function() {
            initMap();

            Livewire.hook('message.processed', (message, component) => {
                initMap();
            });
        });

        async function initMap() {

            const {Map} = await google.maps.importLibrary("maps");

            let lat = parseFloat("<?php echo $hotel['latitude']; ?>")
            let lng =  parseFloat("<?php echo $hotel['longitude']; ?>")


            map = new Map(document.getElementById("map"), {
                center: {
                    lat: lat,
                    lng: lng
                },
                zoom: 12,
            });

            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: true
            });

            google.maps.event.addListener(marker, 'dragend', function(event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
            initAutocomplete();
        }

        function initAutocomplete() {
            let inputAddress = document.getElementById('address');
            let autocomplete = new google.maps.places.Autocomplete(inputAddress);

            autocomplete.addListener('place_changed', function() {
                let place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                let lat = place.geometry.location.lat();
                let lng = place.geometry.location.lng();

                inputAddress.value = place.name;
                inputAddress.dispatchEvent(new Event('input', { bubbles: true }));
                // window.Livewire.dispatch('test',  place.formatted_address );

                let latInput = document.getElementById("latitude");
                let lngInput = document.getElementById("longitude");

                latInput.value = lat;
                lngInput.value = lng;

                latInput.dispatchEvent(new Event('input', { bubbles: true }));
                lngInput.dispatchEvent(new Event('input', { bubbles: true }));

                place.address_components.forEach((component) => {
                    if (component.types.includes("locality")) {
                        document.getElementById("city").value = component.long_name; // City
                        document.getElementById("city").dispatchEvent(new Event('input', { bubbles: true }));
                    }
                    if (component.types.includes("country")) {
                        document.getElementById("country").value = component.long_name; // Country
                        document.getElementById("country").dispatchEvent(new Event('input', { bubbles: true }));
                    }
                })
                google.maps.event.trigger(inputAddress, 'blur');
                setTimeout(() => autocomplete.close(), 100);
                // Update map with new location
                updateMap(lat, lng);

            });
        }

        function updateMap(lat, lng) {
            let location = new google.maps.LatLng(lat, lng);
            map.setCenter(location);
            marker.setPosition(location);
        }

    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('masayapoints::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/hotel.blade.php ENDPATH**/ ?>