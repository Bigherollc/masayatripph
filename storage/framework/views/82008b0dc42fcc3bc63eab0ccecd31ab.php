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
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <section>
        <div class="container w-100 ">
            <div class="search-container bg-white p-4 shadow rounded">
                <form action="<?php echo e(Module::has('Hotels') ? '/hotels' : '/listHotel'); ?>" method="GET" id="searchForm">
                    <div class="row g-3 g-md-5 customSearch">
                        
                        <div class="col-md-6 col-lg-3">
                            <div class="position-relative">
                                <label for="destination" class=""><?php echo e($masaya->translate('Destination')); ?></label>
                                <input type="text" list="hotels" name="destination" id="destination" autocomplete="off" value="<?php echo e(Session::get('destination')); ?>"
                                    placeholder="<?php echo e($masaya->translate('Where are you going?')); ?>">

                                <div id="hotel-list" class="position-absolute w-100 rounded bg-white shadow border d-none animate__animated">
                                    <?php $__currentLoopData = $masaya->hotels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $masayaHotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="border-bottom py-1 list-item"
                                            data-search="<?php echo e(strtolower($masayaHotel['hotelName'])); ?> <?php echo e(strtolower($masayaHotel['address'])); ?> <?php echo e(strtolower($masayaHotel['city'])); ?> <?php echo e(strtolower($masayaHotel['country'])); ?>"
                                            data-hotel="<?php echo e($masayaHotel['hotelName']); ?>">
                                            <div class="text-dark one-truncated px-3"><?php echo e($masayaHotel['hotelName']); ?></div>
                                            <p class="custom-font-h7 one-truncated px-3"><?php echo e($masayaHotel['address']); ?> <?php echo e($masayaHotel['city']); ?>,
                                                <?php echo e($masayaHotel['country']); ?></p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6 col-lg-6">
                            <label for="date"><?php echo e($masaya->translate('Check In - Out')); ?></label>
                            <input type="text" class="customInput" name="dates" required id="date" placeholder="<?php echo e($masaya->translate('Select date range')); ?>"
                                value="<?php echo e(Request::get('dates')); ?>">
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-end h-100">
                                <button type="button" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center" style="height: 48.1px; margin-bottom: 1px;"
                                    onclick="search()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>

                                    <div><?php echo e($masaya->translate('Search')); ?></div>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <section style="margin-top: -60px;">
        <div class="container">
            <nav aria-label="breadcrumb mb-2" class="d-block">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/"><?php echo e($masaya->translate('Home')); ?></a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/listHotel'); ?>"><?php echo e($masaya->translate('Hotels')); ?></a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"> <?php echo e($hotel['hotelName']); ?></li>
                </ul>
            </nav>


            
            <div class="position-relative ">
                <div class="row">
                    <div class="col-lg-6 p-2">
                        <div class="cover-image-main" style="background-image: url(<?php echo e(Storage::url($hotel['hotel_image'][0]['imagePath'])); ?>);"></div>
                    </div>
                    <div class="col-lg-6 p-2 d-none d-lg-block">
                        <div class="row h-100">
                            <?php
                                $count = count($hotel['hotel_image']);
                                $maxImages = min(5, $count); // Limit the maximum number of images to 4
                            ?>

                            <?php if($count > 1): ?>
                                <?php for($x = 1; $x < $maxImages; $x++): ?>
                                    <div class="col-md-6 px-1 <?php echo e($x == 1 || $x == 2 ? 'pb-1' : ''); ?>">
                                        <div class="cover-image" style="background-image: url(<?php echo e(Storage::url($hotel['hotel_image'][$x]['imagePath'])); ?>);"></div>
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
                            
                            <?php $__currentLoopData = $hotel['hotel_facility']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                
                <div class="col-lg-4">
                    <div class="d-flex flex-column justify-content-center gap-1 text-dark">
                        <div class="custom-font-h2 theme mb-2"><?php echo e($masaya->translate('Explore the area ')); ?></div>
                        <div class="custom-font-h6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <?php echo e($hotel['address']); ?> <?php echo e($hotel['city']); ?>, <?php echo e($hotel['country']); ?>

                        </div>
                        <div class="custom-font-h6 my-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <?php echo e($hotel['email']); ?>


                        </div>
                        <div class="mb-2 custom-font-h6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            <?php echo e($hotel['contactNumber']); ?>


                        </div>

                    </div>
                    <div class="single-map mb-4">

                        <div class="map rounded overflow-hidden">
                            <div id="map" style="height: 400px; width: 100%;"></div>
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
                        <?php $__currentLoopData = $hotel['hotel_image']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelImage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 col-lg-4 px-1">
                                <div class="cover-modal-image " style="background-image: url('<?php echo e(Storage::url($hotelImage['imagePath'])); ?>');"></div>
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
                                <?php $__currentLoopData = $hotel['hotel_facility']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                                <?php $__currentLoopData = $hotel['hotel_facility']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
        <div class="trending container" style="margin-top: -60px;">
            <div class="custom-font-h2 theme1 text-center"><?php echo e($masaya->translate('What we offer')); ?></div>
            <div class="border-b custom-font-h1 text-center"><?php echo e($hotel['hotelName']); ?> <?php echo e($masaya->translate('Rooms')); ?></div>
            <form action="<?php echo e(Module::has('Hotels') ? '/hotels' : '/hotelPage'); ?>/<?php echo e(Crypt::encryptString($hotel['id'])); ?>" id="sortRoom">
                <div class="row mt-4">
                    <div class="col-md-8 col-lg-9 mb-md-0 p-3">
                        <div class="list-results-sort">
                            <p class="m-0"><?php echo e($masaya->translate('Showing')); ?> <?php echo e(count($rooms)); ?> <?php echo e($masaya->translate('results')); ?></p>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3 p-3">
                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                            <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">
                                <select class="niceSelect " name="sortBy" id="sortBy">
                                    <option value="" hidden disabled><?php echo e($masaya->translate('Sort By')); ?></option>
                                    
                                    <option value="price|asc" <?php if(Request::get('sortBy') == 'price|asc'): ?> <?php echo e('selected'); ?> <?php endif; ?>><?php echo e($masaya->translate('Price: low to high')); ?></option>
                                    <option value="price|desc" <?php if(Request::get('sortBy') == 'price|desc'): ?> <?php echo e('selected'); ?> <?php endif; ?>><?php echo e($masaya->translate('Price: high to low')); ?></option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="dates" value="<?php echo e(Request::get('dates')); ?>">
                    </div>
                </div>
            </form>
            <div class="row px-2">
                <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 col-lg-4 p-1">
                        <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                            <a href="/hotelRoomDetail/<?php echo e(Crypt::encryptString($room['id'])); ?>" aria-label="<?php echo e($hotel['hotelName']); ?> Room image">
                                <div class="trend-image position-relative">
                                    <div class="card-bg-img" style="background-image: url('<?php echo e(Storage::url($room['room_type']['room_image'][0]['imagePath'])); ?>')">
                                    </div>

                                    <div class="color-overlay"></div>
                                </div>
                            </a>
                            <div class="trend-content p-3 position-relative mb-6 pb-4">
                                

                                <div class=" d-flex flex-column">
                                    <small class="theme text-truncate"> <?php echo e($hotel['city']); ?>, <?php echo e($hotel['country']); ?> </small>
                                    <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="/hotelRoomDetail/<?php echo e(Crypt::encryptString($room['id'])); ?>?&dates=<?php echo e(Request::get('dates')); ?>">
                                        <?php echo e($hotel['hotelName']); ?>

                                    </a>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class=""><?php echo e($room['room_type']['type']); ?></div>
                                    <div class="">|</div>
                                    <div class="tooltip-main d-flex align-items-center">
                                        <div class="rating">
                                            <span class="fa fa-star <?php if($room['userRating'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                            <span class="fa fa-star <?php if($room['userRating'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                            <span class="fa fa-star <?php if($room['userRating'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                            <span class="fa fa-star <?php if($room['userRating'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                            <span class="fa fa-star <?php if($room['userRating'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        </div>
                                        <div class="tooltip-content-auto border">

                                            <?php echo e($room['userRating'] > 0 ? 'Received ' . $room['userRating'] . ' ratings from guests.' : 'No reviews yet.'); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?php echo e(asset('images/hotelsvg/human.svg')); ?>" style="height: 1.2rem" alt="human">
                                        <small class="me-2"><?php echo e($room['room_type']['adultMax']); ?> adults, <?php echo e($room['room_type']['childMax']); ?>

                                            child/children</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?php echo e(asset('images/hotelsvg/single bed.svg')); ?>" style="height: 1.2rem" alt="single bed">
                                        <small><?php echo e($room['room_type']['bedConfiguration']); ?></small>
                                    </div>

                                    <?php for($i = 0; $i < count($room['rate_plan']['inclusion']); $i++): ?>
                                        <?php if($i < 3): ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="<?php echo e($room['rate_plan']['inclusion'][$i]['amenity']['icon']); ?> text-dark" style="height: 1.2rem"></i>
                                                <small><?php echo e($room['rate_plan']['inclusion'][$i]['amenity']['amenity']); ?></small>
                                            </div>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    

                                </div>
                            </div>

                            <div class="position-absolute bottom-0 start-0 p-3 d-flex flex-column gap-1">
                                <small class="mt-3" style="font-size:12px">From</small>
                                <div class="tooltip-main">
                                    <div class="fs-6 lh-1 fw-bold theme"> <?php echo e($masaya->convert($room['price'])); ?> /
                                        <?php echo e(number_format($room['masayaPoints'])); ?>pts</div>
                                    <div class="tooltip-content border">
                                        Use <b> <?php echo e(number_format($room['masayaPoints'])); ?></b> Masaya points to book this hotel!
                                        <?php if(Auth::user()): ?>
                                            <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                        <?php else: ?>
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                        <?php endif; ?>

                                    </div>
                                </div>
                                <small class="" style="font-size:12px">Per Night</small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>


    
    <section>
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
                            <button id="cancellation-policy-btn" class="bg-transparent mt-2 theme custom-font-h6"> <?php echo e($masaya->translate('See More +')); ?></button>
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
    

    
    <?php echo $__env->make('customer.components.searchScript', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('customer.components.termsScript', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function getDefaultDateRange() {
            const today = new Date();
            const tomorrow = new Date();
            tomorrow.setDate(today.getDate() + 1); // Set tomorrow's date

            return [today, tomorrow]; // Return an array with today and tomorrow
        }
        const existingDateRange = document.getElementById('date').value;

        flatpickr("#date", {
            mode: "range",
            minDate: "today",
            dateFormat: "D M d, Y",
            showMonths: window.innerWidth < 768 ? 1 : 2,
            defaultDate: existingDateRange ? existingDateRange.split(' to ') : getDefaultDateRange(),
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });
    </script>

    
    


    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(config('app.google_maps_api_key')); ?>"></script>
    <script>
        let map;
        let marker;
        let latitude = parseFloat("<?php echo $hotel['latitude']; ?>")
        let longitude = parseFloat("<?php echo $hotel['longitude']; ?>")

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

    <script>
        function search() {
            document.getElementById('searchForm').submit()
        }
        $('#sortBy').on('change', function() {
            document.getElementById('sortRoom').submit()
        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/hotels/hotelPage.blade.php ENDPATH**/ ?>