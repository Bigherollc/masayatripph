<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Hotel Booking Details'); ?>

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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <section class="trending pt-0">
        <div class="container">
            <nav aria-label="breadcrumb" class="d-block mt-5 mb-2">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/listBooking">My Bookings</a></li>
                    <li class="breadcrumb-item"><a href="/listBooking#containerHotel">Hotel Bookings</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">
                        <?php echo e($masaya->translate('Booking Details')); ?>

                    </li>
                </ul>
            </nav>
            <div class="row">
                <div class="col-lg-7 col-xl-8 order-2 order-lg-1">
                    <div class="single-content">

                        <div class="row gy-2 h-100 align-items-center">
                            <div class="col-md-4 h-100">
                                <div id="hotelroomCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php for($x = 0; $x < count($room['room_type']['room_image']); $x++): ?>
                                            <div class="carousel-item <?php if($x == 0): ?> <?php echo e('active'); ?> <?php endif; ?>">
                                                <div class="cover-image-main" style="background-image: url('<?php echo e(Storage::url($room['room_type']['room_image'][$x]['imagePath'])); ?>');"></div>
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
                            </div>
                            <div class="col-md-8 h-100">
                                <div class="fs-5 fw-bold text-dark"><?php echo e($hotel['hotelName']); ?></div>

                                <div class="d-flex gap-2 align-items-center mb-2">
                                    <div class=" d-flex align-items-center">
                                        <div class=""><?php echo e($room['room_type']['type']); ?> </div>
                                    </div>
                                    |
                                    <div class="rating" id="hotelDetails">
                                        <span class="fa fa-star <?php if($reviews['average'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                    </div>
                                    <span class="custom-font-h6">(<?php echo e($noOfReviews > 0 ? $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>)</span>
                                </div>
                                <div class="d-flex gap-1 text-dark">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <p class="custom-font-h6"><?php echo e($hotel['address']); ?> <?php echo e($hotel['city']); ?>, <?php echo e($hotel['country']); ?></p>
                                </div>
                                <div class="d-flex gap-1 text-dark">
                                    <div class="flex " style="padding-top: 5px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <p class="custom-font-h6 text-break pt-1" id="contact-number"><?php echo e($hotel['contactNumber']); ?></p>
                                        <button class="bg-theme rounded px-2 py-1 text-white bg- border-0 custom-font-h7" id="contact-button" onClick="toggleContactNumbers()">See more +</button>
                                    </div>



                                </div>
                                
                                

                            </div>
                        </div>

                        <div class="my-4 d-flex flex-column gap-2">
                            
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e(asset('images/hotelsvg/human.svg')); ?>" style="height: 2rem" alt="human">
                                <div class="text-dark"><b><?php echo e($room['room_type']['adultMax']); ?></b> adults, <b><?php echo e($room['room_type']['childMax']); ?></b>
                                    child/children</div>
                            </div>

                            <div class="d-flex align-items-center gap-2 text-dark">
                                <img src="<?php echo e(asset('images/hotelsvg/single bed.svg')); ?>" style="height: 2rem" alt="single bed">
                                <div><?php echo e($room['room_type']['bedConfiguration']); ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e(asset('images/hotelsvg/ring bell.svg')); ?>" class="hotel-icon" alt="ring bell">
                                <div class="text-dark">From <b> <?php echo e(date('D M d', strtotime($room['date']))); ?>, <?php echo e(date('g:i A', strtotime($hotel['checkIn']))); ?></b> - Until <b>
                                        <?php echo e(date('D M d', strtotime('+' . $nights . ' day' . $room['date']))); ?>, <?php echo e(date('g:i A', strtotime($hotel['checkOut']))); ?>

                                    </b></div>
                            </div>

                            
                            
                        </div>

                        <div class="custom-font-h2 theme mt-5 mb-2"><?php echo e($masaya->translate('Facilities & Amenities')); ?></div>
                        <div class="d-flex gap-4 flex-wrap">
                            
                            <?php $__currentLoopData = $room['rate_plan']['inclusion']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex align-items-center gap-2 text-dark">
                                    <i class="hotel-icon <?php echo e($inclusion['amenity']['icon']); ?> text-dark"></i>
                                    <?php echo e($inclusion['amenity']['amenity']); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = $hotel['hotel_facility']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelFacility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($hotelFacility['isHighlight'] == 1): ?>
                                    <div class="d-flex align-items-center gap-2 text-dark">
                                        <i class="hotel-icon <?php echo e($hotelFacility['facility']['category']['icon'] ? $hotelFacility['facility']['category']['icon'] : 'fa fa-check'); ?> text-dark"></i>
                                        <?php echo e($hotelFacility['facility']['facility']); ?>

                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="row mt-3 ">

                            <div id="single-map" class=" col-12 single-map">
                                <div class="map rounded overflow-hidden bg-danger">
                                    <div id="map" style="height: 350px; width: 100%">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border p-3 rounded mt-3">
                            <div class="custom-font-h2 mb-2 theme"><?php echo e($masaya->translate('Guests Info')); ?></div>
                            <div class="row text-dark g-3">
                                <div class="col-12 border-bottom ">
                                    <td style="border: none;">
                                        <div class="d-flex">
                                            <?php if($transaction['paymentMethod'] == 'Masaya Points'): ?>
                                                <div class="bg-dark custom-font-h7 text-white p-1">MT Masaya Points</div>
                                            <?php elseif($transaction['paymentMethod'] == 'Epic Points'): ?>
                                                <div class="bg-dark custom-font-h7 text-white p-1">EP Epic Points</div>
                                            <?php elseif($transaction['paymentMethod'] == 'Stripe'): ?>
                                                <div class="bg-dark custom-font-h7 text-white p-1">Stripe</div>
                                            <?php else: ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 0 148 43" fill="none">
                                                    <g clip-path="url(#clip0_471_16720)">
                                                        <path
                                                            d="M33.225 0.246094C29.8429 0.245183 26.5947 1.56799 24.1754 3.93151L25.4869 6.42342L24.9492 6.85623C23.8127 4.88731 22.184 3.24764 20.2227 2.09801C18.2614 0.948375 16.035 0.328271 13.7618 0.298547C6.62705 0.298547 0.8563 6.54147 0.8563 13.8598V29.5983C0.850744 29.7324 0.873076 29.8662 0.921861 29.9912C0.970646 30.1162 1.04485 30.2298 1.13976 30.3247C1.23466 30.4196 1.3482 30.4938 1.47324 30.5426C1.59828 30.5914 1.7321 30.6137 1.86621 30.6081H7.03366C7.15988 30.6099 7.28517 30.5863 7.40213 30.5389C7.51909 30.4914 7.62531 30.4209 7.71457 30.3316C7.80382 30.2424 7.87428 30.1361 7.92177 30.0192C7.96926 29.9022 7.99282 29.7769 7.99106 29.6507V13.6893C7.99106 10.0564 10.1944 7.13166 13.9454 7.13166C17.4472 7.13166 19.9523 9.75472 19.9523 13.6238V26.7391C19.9433 26.8691 19.9611 26.9996 20.0043 27.1226C20.0476 27.2455 20.1155 27.3584 20.2039 27.4542C20.2923 27.5499 20.3994 27.6266 20.5185 27.6796C20.6376 27.7325 20.7662 27.7606 20.8966 27.7621H25.7886C25.9189 27.7606 26.0476 27.7325 26.1667 27.6796C26.2858 27.6266 26.3929 27.5499 26.4813 27.4542C26.5697 27.3584 26.6376 27.2455 26.6809 27.1226C26.7242 26.9996 26.7418 26.8691 26.7329 26.7391V13.6238C26.6748 12.7862 26.791 11.9456 27.0742 11.1553C27.3574 10.3649 27.8014 9.6418 28.3783 9.03172C28.9551 8.42163 29.6521 7.9378 30.4254 7.61075C31.1987 7.28371 32.0314 7.12058 32.8709 7.13166C36.6088 7.13166 38.6941 10.1088 38.6941 13.6893V29.6245C38.7043 29.8842 38.8157 30.1297 39.0043 30.3086C39.193 30.4874 39.444 30.5855 39.704 30.5819H44.819C44.9536 30.5895 45.0883 30.5686 45.2143 30.5205C45.3403 30.4725 45.4546 30.3983 45.55 30.303C45.6453 30.2077 45.7194 30.0933 45.7675 29.9673C45.8156 29.8413 45.8365 29.7066 45.8289 29.572V13.8336C45.8289 6.489 40.3073 0.246094 33.225 0.246094Z"
                                                            fill="#75EEA5" />
                                                        <path
                                                            d="M79.5607 0.83599H74.8654C74.7349 0.826886 74.6039 0.845008 74.4808 0.889203C74.3576 0.933398 74.245 1.00271 74.15 1.09273C74.0551 1.18275 73.9799 1.29151 73.9292 1.41213C73.8785 1.53275 73.8534 1.66258 73.8555 1.79341V2.43606L75.5212 5.05914L75.0622 5.50505C73.6872 3.8842 71.9806 2.57716 70.0574 1.67215C68.1343 0.767138 66.0394 0.285208 63.9141 0.258911C59.9523 0.446798 56.2141 2.14989 53.4725 5.01607C50.7309 7.88225 49.1955 11.6923 49.1837 15.6586C49.1719 19.6249 50.6846 23.444 53.4091 26.3264C56.1337 29.2089 59.8616 30.9341 63.8223 31.1456C65.9576 31.1227 68.0633 30.6426 69.9976 29.7377C71.9319 28.8327 73.6498 27.524 75.0359 25.8994L75.4294 26.2142L73.7637 28.9422V29.5455C73.7619 29.6786 73.7869 29.8107 73.837 29.934C73.8871 30.0574 73.9614 30.1694 74.0556 30.2635C74.1497 30.3577 74.2617 30.432 74.3851 30.4821C74.5084 30.5322 74.6405 30.5572 74.7736 30.5554H79.5607C79.6953 30.563 79.83 30.5421 79.956 30.494C80.082 30.446 80.1964 30.3718 80.2917 30.2765C80.387 30.1812 80.4612 30.0668 80.5092 29.9408C80.5573 29.8148 80.5782 29.6801 80.5706 29.5455V1.79341C80.5769 1.66145 80.5547 1.52969 80.5055 1.40711C80.4562 1.28452 80.3811 1.174 80.2852 1.0831C80.1893 0.992211 80.075 0.923085 79.95 0.880438C79.8249 0.83779 79.6921 0.822627 79.5607 0.83599ZM63.8223 24.5092C61.4883 24.5092 59.2499 23.582 57.5995 21.9316C55.9491 20.2812 55.0219 18.0428 55.0219 15.7088C55.0219 13.3748 55.9491 11.1364 57.5995 9.48599C59.2499 7.83559 61.4883 6.90841 63.8223 6.90841C66.1563 6.90841 68.3947 7.83559 70.0451 9.48599C71.6955 11.1364 72.6227 13.3748 72.6227 15.7088C72.6227 18.0428 71.6955 20.2812 70.0451 21.9316C68.3947 23.582 66.1563 24.5092 63.8223 24.5092Z"
                                                            fill="#75EEA5" />
                                                        <path
                                                            d="M146.66 0.83599H141.965C141.835 0.826886 141.704 0.845008 141.58 0.889203C141.457 0.933398 141.345 1.00271 141.25 1.09273C141.155 1.18275 141.08 1.29151 141.029 1.41213C140.978 1.53275 140.953 1.66258 140.955 1.79341V2.43606L142.621 5.05914L142.162 5.50505C140.787 3.8842 139.08 2.57716 137.157 1.67215C135.234 0.767138 133.139 0.285208 131.014 0.258911C126.913 0.258911 122.98 1.88805 120.08 4.78793C117.18 7.6878 115.551 11.6209 115.551 15.7219C115.551 19.823 117.18 23.756 120.08 26.6559C122.98 29.5558 126.913 31.1849 131.014 31.1849C133.149 31.162 135.255 30.6819 137.189 29.777C139.123 28.8721 140.841 27.5633 142.227 25.9388L142.621 26.2536L140.955 28.9816V29.5848C140.953 29.718 140.978 29.8501 141.028 29.9734C141.079 30.0967 141.153 30.2087 141.247 30.3029C141.341 30.397 141.453 30.4713 141.577 30.5215C141.7 30.5716 141.832 30.5965 141.965 30.5947H146.66C146.795 30.6023 146.93 30.5814 147.056 30.5334C147.182 30.4853 147.296 30.4112 147.391 30.3158C147.487 30.2205 147.561 30.1061 147.609 29.9801C147.657 29.8542 147.678 29.7195 147.67 29.5848V1.79341C147.677 1.66145 147.654 1.52969 147.605 1.40711C147.556 1.28452 147.481 1.174 147.385 1.0831C147.289 0.992211 147.175 0.923085 147.05 0.880438C146.925 0.83779 146.792 0.822627 146.66 0.83599ZM131.014 24.5092C128.68 24.5092 126.441 23.582 124.791 21.9316C123.141 20.2812 122.213 18.0428 122.213 15.7088C122.213 13.3748 123.141 11.1364 124.791 9.48599C126.441 7.83559 128.68 6.90841 131.014 6.90841C133.348 6.90841 135.586 7.83559 137.237 9.48599C138.887 11.1364 139.814 13.3748 139.814 15.7088C139.814 18.0428 138.887 20.2812 137.237 21.9316C135.586 23.582 133.348 24.5092 131.014 24.5092Z"
                                                            fill="#75EEA5" />
                                                        <path
                                                            d="M111.692 0.836614H106.879C106.105 0.836614 105.686 1.25631 105.686 1.66289V16.1816C105.754 17.1966 105.606 18.2146 105.252 19.1684C104.898 20.1222 104.346 20.9901 103.632 21.715C102.918 22.44 102.059 23.0054 101.111 23.3741C100.163 23.7428 99.1471 23.9064 98.1311 23.8541C93.908 23.8541 91.18 20.7064 91.18 16.1816V1.66289C91.18 1.25631 90.5242 0.836614 90.1046 0.836614H84.8584C84.6453 0.854468 84.4453 0.947259 84.294 1.09852C84.1428 1.24977 84.05 1.44972 84.0321 1.66289V16.0898C83.99 19.8609 85.4425 23.4954 88.0722 26.1987C90.7018 28.9021 94.2947 30.4545 98.0655 30.5167C101.669 30.52 105.149 29.2044 107.85 26.8181L108.125 27.0673L105.987 29.9789V31.1462C105.987 34.1234 101.515 35.789 98.9049 35.789H97.2393C97.1056 35.7802 96.9714 35.798 96.8447 35.8415C96.7179 35.885 96.6011 35.9533 96.501 36.0424C96.4009 36.1315 96.3195 36.2397 96.2616 36.3605C96.2037 36.4814 96.1705 36.6126 96.1638 36.7465V41.4942C96.1872 41.7609 96.3115 42.0085 96.5114 42.1865C96.7113 42.3645 96.9718 42.4593 97.2393 42.4516H98.9049C106.879 42.4516 112.702 37.8088 112.702 29.0609V1.66289C112.667 1.42429 112.544 1.20747 112.357 1.05471C112.17 0.901952 111.933 0.824202 111.692 0.836614Z"
                                                            fill="#75EEA5" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_471_16720">
                                                            <rect width="146.879" height="42.2314" fill="white" transform="translate(0.804688 0.246094)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            <?php endif; ?>
                                        </div>
                                        <p><?php echo e(substr($transaction['paymentReferenceNo'], 0, 2)); ?>****************<?php echo e(substr($transaction['paymentReferenceNo'], 18)); ?></p>
                                    </td>
                                </div>

                                <div class="col-12">



                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th>
                                                <?php echo e($masaya->translate('Guest Name')); ?>

                                            </th>
                                            <th>
                                                <?php echo e($masaya->translate('Email')); ?>

                                            </th>
                                            <th><?php echo e($masaya->translate('Type')); ?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $transaction['guest_information']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr >
                                                <td><?php echo e($guest['fullName']); ?></td>
                                                <td><?php echo e($guest['email']); ?></td>
                                                <td class="text-capitalize"><?php echo e($guest['type']); ?></td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>



                                </div>

                            </div>

                        </div>

                        
                        


                        <?php if(
                            ($transaction['transactionStatusId'] == $used || $transaction['transactionStatusId'] == $earn) &&
                                date('Y-m-d') >= date('Y-m-d', strtotime('+' . $nights . ' day' . $room['date'])) &&
                                $transaction['hasReview'] == 0): ?>
                            <div class="d-flex flex-column border mt-5 p-3 rounded">
                                <div class="custom-font-h2 mb-1 theme"><?php echo e($masaya->translate('Rate Your Experience')); ?> </div>
                                
                                <?php if(session('response') !== null): ?>
                                    <?php if(session('response')['message'] != 'Validation Error'): ?>
                                        <div class="alert alert-success mb-5 pt-2 pb-2 bg-theme px-5 py-2 text-white rounded" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            <?php echo e(session('response')['message']); ?>

                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-5 py-2 rounded" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon"></i> <span
                                                class="font-weight-bold"><?php echo e($masaya->translate("Can't submit, please check the following error(s) first:")); ?></span><br>
                                            <ul>
                                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li> <?php echo e($error[0]); ?></li><br>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <p class="custom-font-h6"><?php echo e($masaya->translate("We'd love to hear your feedback. Please rate your experience with us!")); ?></p>

                                <form action="/submitReview/<?php echo e(Crypt::encryptString($hotel['id'])); ?>" method="POST" id="userReview">
                                    <?php echo csrf_field(); ?>
                                    <div class="row mt-2">
                                        
                                        <div class="col-12">
                                            <div class=""><?php echo e($masaya->translate('Cleanliness')); ?> <span style="color: red">*</span></div>
                                            <div id="cleanlinessError" style="color: red; display: none;"><small>Please select a cleanliness rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="cleanlinessRating" id="cleanlinessRatingStar5" type="radio">
                                                <label for="cleanlinessRatingStar5"></label>

                                                <input value="4" name="cleanlinessRating" id="cleanlinessRatingStar4" type="radio">
                                                <label for="cleanlinessRatingStar4"></label>

                                                <input value="3" name="cleanlinessRating" id="cleanlinessRatingStar3" type="radio">
                                                <label for="cleanlinessRatingStar3"></label>

                                                <input value="2" name="cleanlinessRating" id="cleanlinessRatingStar2" type="radio">
                                                <label for="cleanlinessRatingStar2"></label>

                                                <input value="1" name="cleanlinessRating" id="cleanlinessRatingStar1" type="radio">
                                                <label for="cleanlinessRatingStar1"></label>
                                            </div>

                                        </div>
                                        
                                        <div class="col-12">
                                            <div class=""><?php echo e($masaya->translate('Facilities')); ?> <span style="color: red">*</span></div>
                                            <div id="facilitiesError" style="color: red; display: none;"><small>Please select a facilities rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="facilitiesRating" id="facilitiesRatingStar5" type="radio">
                                                <label for="facilitiesRatingStar5"></label>

                                                <input value="4" name="facilitiesRating" id="facilitiesRatingStar4" type="radio">
                                                <label for="facilitiesRatingStar4"></label>

                                                <input value="3" name="facilitiesRating" id="facilitiesRatingStar3" type="radio">
                                                <label for="facilitiesRatingStar3"></label>

                                                <input value="2" name="facilitiesRating" id="facilitiesRatingStar2" type="radio">
                                                <label for="facilitiesRatingStar2"></label>

                                                <input value="1" name="facilitiesRating" id="facilitiesRatingStar1" type="radio">
                                                <label for="facilitiesRatingStar1"></label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class=""><?php echo e($masaya->translate('Value for money')); ?> <span style="color: red">*</span></div>
                                            <div id="valueOfMoneyError" style="color: red; display: none;"><small>Please select a value of money rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="valueMoneyRating" id="valueMoneyRatingStar5" type="radio">
                                                <label for="valueMoneyRatingStar5"></label>

                                                <input value="4" name="valueMoneyRating" id="valueMoneyRatingStar4" type="radio">
                                                <label for="valueMoneyRatingStar4"></label>

                                                <input value="3" name="valueMoneyRating" id="valueMoneyRatingStar3" type="radio">
                                                <label for="valueMoneyRatingStar3"></label>

                                                <input value="2" name="valueMoneyRating" id="valueMoneyRatingStar2" type="radio">
                                                <label for="valueMoneyRatingStar2"></label>

                                                <input value="1" name="valueMoneyRating" id="valueMoneyRatingStar1" type="radio">
                                                <label for="valueMoneyRatingStar1"></label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class=""><?php echo e($masaya->translate('Service')); ?> <span style="color: red">*</span></div>
                                            <div id="serviceError" style="color: red; display: none;"><small>Please select a service rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="serviceRating" id="serviceRatingStar5" type="radio">
                                                <label for="serviceRatingStar5"></label>

                                                <input value="4" name="serviceRating" id="serviceRatingStar4" type="radio">
                                                <label for="serviceRatingStar4"></label>

                                                <input value="3" name="serviceRating" id="serviceRatingStar3" type="radio">
                                                <label for="serviceRatingStar3"></label>

                                                <input value="2" name="serviceRating" id="serviceRatingStar2" type="radio">
                                                <label for="serviceRatingStar2"></label>

                                                <input value="1" name="serviceRating" id="serviceRatingStar1" type="radio">
                                                <label for="serviceRatingStar1"></label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class=""><?php echo e($masaya->translate('Location')); ?> <span style="color: red">*</span></div>
                                            <div id="locationError" style="color: red; display: none;"><small>Please select a location rate.</small></div>
                                            <div class="post-rating">
                                                <input value="5" name="locationRating" id="locationRatingStar5" type="radio">
                                                <label for="locationRatingStar5"></label>

                                                <input value="4" name="locationRating" id="locationRatingStar4" type="radio">
                                                <label for="locationRatingStar4"></label>

                                                <input value="3" name="locationRating" id="locationRatingStar3" type="radio">
                                                <label for="locationRatingStar3"></label>

                                                <input value="2" name="locationRating" id="locationRatingStar2" type="radio">
                                                <label for="locationRatingStar2"></label>

                                                <input value="1" name="locationRating" id="locationRatingStar1" type="radio">
                                                <label for="locationRatingStar1"></label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="form-group mb-2">
                                                <label class="custom-font-h6 m-0" for="comment"><?php echo e($masaya->translate('Comment')); ?> <span style="color: red">*</span></label>
                                                <textarea class="form-control" id="comment" rows="3" name="review"></textarea>
                                                <div id="commentError" style="color: red; display: none;"><small>Comment is required.</small></div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="hidden" name="transactionId" value="<?php echo e(Crypt::encryptString($transaction['id'])); ?>">
                                            <input type="hidden" name="roomTypeId" value="<?php echo e(Crypt::encryptString($room['roomTypeId'])); ?>">
                                            <button type="submit" class="btn bg-theme text-white mt-1 custom-font-h6" id="btnSubmitReview"><?php echo e($masaya->translate('Submit')); ?></button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        <?php endif; ?>

                        <?php if($transaction['hasReview'] == 1): ?>
                            <div class="d-flex flex-column border mt-5 p-3 rounded">
                                <div class="custom-font-h2 theme mb-3"><?php echo e($masaya->translate('Thank you for your feedback! ')); ?></div>
                                
                                <div class="col-md-4">
                                    <a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/hotelPage'); ?>/<?php echo e(Crypt::encryptString($hotel['id'])); ?>" class="bg-theme px-5 py-2 text-white rounded"><?php echo e($masaya->translate('Book Again')); ?></a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="single-review mt-5 pt-3">
                            <div class="custom-font-h2 theme"><?php echo e($masaya->translate('Average Reviews')); ?></div>
                            <div class="row d-flex align-items-center">
                                <div class="col-lg-4 col-md-4">
                                    <div class="review-box bg-title text-center py-4 p-2 rounded">
                                        <div class="mb-1 white fs-2 fw-bold"><span><?php echo e(number_format($reviews['average'], 1)); ?></span>/5</div>
                                        <h4 class="white mb-1"></h4>
                                        <p class="mb-0 white font-italic"><?php echo e($masaya->translate('From ' . $noOfReviews . '  Reviews')); ?></p>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <div class="review-progress">
                                        <div class="progress-item mb-1">
                                            <p class="mb-0"><?php echo e($masaya->translate('Cleanliness')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="cleanliness"
                                                    style="width:<?php echo e($cleanliness); ?>%">
                                                    <span class="sr-only"><?php echo e($cleanliness); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0"><?php echo e($masaya->translate('Facilities')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="facilities"
                                                    style="width:<?php echo e($facilities); ?>%">
                                                    <span class="sr-only"><?php echo e($facilities); ?>% Complete</span>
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
                                            <p class="mb-0"><?php echo e($masaya->translate('Service')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="service"
                                                    style="width:<?php echo e($service); ?>%">
                                                    <span class="sr-only"><?php echo e($service); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item">
                                            <p class="mb-0"><?php echo e($masaya->translate('Location')); ?></p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="location"
                                                    style="width:<?php echo e($location); ?>%">
                                                    <span class="sr-only"><?php echo e($location); ?>% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="custom-font-h2 theme mt-5 pt-3 mb-2"><?php echo e($masaya->translate('Showing ' . $noOfReviews . ' guest comments')); ?></div>
                        <div class="row g-3" id="review-container">
                            <?php $__currentLoopData = $reviews['hotelUserReviews']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotelUserReviews): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $userRating = $hotelUserReviews['userRating'] / 5;
                                ?>
                                <div class="col-12 review-item d-none">
                                    <div class="border rounded p-3">
                                        <div class="d-flex gap-2">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-theme p-1 bg-profile">

                                            </div>
                                            <div>
                                                <div class="text-black fs-6"><?php echo e($hotelUserReviews['user']['firstName']); ?> <?php echo e(substr($hotelUserReviews['user']['lastName'], 0, 1)); ?>.</div>
                                                <div class="rating" id="hotelDetails">
                                                    <span class="fa fa-star <?php if($userRating >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                    <span class="fa fa-star <?php if($userRating >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                    <span class="fa fa-star <?php if($userRating >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                    <span class="fa fa-star <?php if($userRating >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                                    <span class="fa fa-star <?php if($userRating >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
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
                    </div>


                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4 order-1 order-lg-2 mb-3">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            
                            <div class="border rounded p-4 text-dark">
                                <div class="custom-font-h2 mb-1"><?php echo e($masaya->translate('Booking No')); ?>. <b class="theme"><?php echo e($transaction['transactionNumber']); ?></b></div>
                                <div class="d-flex gap-2">
                                    <?php if($transaction['transactionStatusId'] == $paid): ?>
                                        <div class="custom-font-h2 bg-primary text-white custom-font-h6 px-3 py-1 rounded"><?php echo e($masaya->translate('Upcoming')); ?></div>
                                    <?php elseif($transaction['transactionStatusId'] == $used || $transaction['transactionStatusId'] == $earn): ?>
                                        <div class="custom-font-h2 bg-success text-white custom-font-h6 px-3 py-1 rounded"><?php echo e($masaya->translate('Completed')); ?></div>
                                    <?php else: ?>
                                        <div class="custom-font-h2 bg-danger text-white custom-font-h6 px-3 py-1 rounded"><?php echo e($masaya->translate('Cancelled')); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if($transaction['transactionStatusId'] == $cancelled || $transaction['transactionStatusId'] == $cancelledByMasaya): ?>
                                <div class="border rounded mt-5 p-4 text-dark">
                                    <div class="custom-font-h2 mb-1"><?php echo e($masaya->translate('Reason for Cancellation')); ?></div>
                                    <div class="d-flex gap-2">
                                        <small><?php echo e($transaction['reasonForCancellation']); ?></small>
                                    </div>
                                </div>
                            <?php endif; ?>


                            <div class="border rounded mt-3 p-4 py-6">
                                <div class="mb-1 text-dark custom-font-h2"><?php echo e($masaya->translate('Price Details')); ?></div>
                                <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                    <div class="custom-font-h6"><?php echo e($noOfRooms); ?> <?php echo e($masaya->translate('Room')); ?> x <?php echo e($nights); ?> <?php echo e($masaya->translate('Night')); ?></div>
                                    <div class="custom-font-h6"> <span class="text-uppercase"><?php echo e($transaction['currency']); ?></span> <?php echo e(number_format($transaction['amountPaid'])); ?></div>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <div class="custom-font-h6"><?php echo e($masaya->translate('Total')); ?></div>
                                    <div class="custom-font-h2 fw-bold text-dark"><span class="text-uppercase"><?php echo e($transaction['currency']); ?></span> <?php echo e(number_format($transaction['amountPaid'])); ?></div>
                                </div>

                            </div>
                            
                            <div class="d-none d-lg-block">
                                <?php $daysLeft = (strtotime($room['date']) - strtotime(date('Y-m-d'))) / (60*60*24) + 1; ?>
                                <?php if($transaction['transactionStatusId'] == $paid && $transaction['paymentMethod'] == 'Masaya Points'): ?>
                                    <div class="border rounded mt-3 p-4 py-6">
                                        <div class="mb-1 text-dark custom-font-h2 lh-1">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                style="margin-bottom: 6px;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>

                                            <b><?php echo e($masaya->translate('Cancel')); ?></b> <?php echo e($masaya->translate('Your Booking')); ?>. <br>
                                            <small
                                                class="custom-font-h6"><?php echo e($masaya->translate('This is purchased with Masaya Points hence this booking is non-cancellable and non-refundable.')); ?></small>
                                        </div>
                                    </div>
                                <?php elseif($transaction['transactionStatusId'] == $paid && (!empty($hotel['cancellation']) && $daysLeft >= $hotel['cancellation'][0]['daysToCancel'])): ?>
                                    <form action="/cancelBooking/<?php echo e(Crypt::encryptString($transaction['id'])); ?>" method="POST" id="cancelBooking">
                                        <?php echo csrf_field(); ?>
                                        <div class="border rounded mt-3 p-4 py-6">
                                            <div class="mb-1 text-dark custom-font-h2 lh-1">

                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                    style="margin-bottom: 6px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                                </svg>

                                                <b><?php echo e($masaya->translate('Cancel')); ?></b> <?php echo e($masaya->translate('Your Booking')); ?>. <br>
                                            </div>

                                            <p class="custom-font-h6">
                                                <?php echo e($masaya->translate('Are you sure you want to cancel your book order?')); ?>

                                            </p>
                                            <div class="mb-3">
                                                <textarea class="form-control" id="reason" rows="3" name="reasonForCancellation" required></textarea>
                                                <small id="requiredReason" hidden style="color:red"><?php echo e($masaya->translate('Please fill reason for cancellation')); ?></small>
                                            </div>
                                            <button type="submit" class="btn btn-danger text-white mt-1 custom-font-h6" id="btnCancelBooking"><?php echo e($masaya->translate('Cancel My Booking')); ?></button>
                                        </div>
                                    </form>
                                <?php endif; ?>

                                <?php if(!empty($hotel['cancellation']) && $daysLeft < $hotel['cancellation'][0]['daysToCancel'] && $transaction['transactionStatusId'] == $paid): ?>
                                    <div class="border rounded mt-3 p-4 py-6">
                                        <div class="mb-1 text-dark custom-font-h2 lh-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                style="margin-bottom: 6px;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>

                                            <b><?php echo e($masaya->translate('Cancellation')); ?></b> <?php echo e($masaya->translate('Expired')); ?>. <br>
                                        </div>
                                        <small><?php echo e($masaya->translate('For more details, review cancellation policy')); ?> <a
                                                href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/hotelPage'); ?>/<?php echo e(Crypt::encryptString($hotel['id'])); ?>"><?php echo e($masaya->translate('here')); ?>.</a></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>


    <!--Rate Modal -->
    

<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
    <script>
        $('#btnCancelBooking').on('click', function(event) {
            if ($('#reason').val() != "") {
                $('#requiredReason').attr('hidden', true)
                document.getElementById('cancelBooking').submit()
            } else {
                event.preventDefault()
                $('#requiredReason').attr('hidden', false)
            }
            console.log("Cancel Booking BTN was clicked");
        })
        $('#btnSubmitReview').on('click', function(event) {
            // Prevent form submission initially
            event.preventDefault();

            var comment = document.getElementById('comment').value.trim();
            let isValid = true;

            // Validate cleanliness rate
            if (!$('input[name="cleanlinessRating"]:checked').val()) {
                $('#cleanlinessError').show();
                isValid = false;
            } else {
                $('#cleanlinessError').hide();
            }

            // Validate facilities rate
            if (!$('input[name="facilitiesRating"]:checked').val()) {
                $('#facilitiesError').show();
                isValid = false;
            } else {
                $('#facilitiesError').hide();
            }

            // Validate Value of money rate
            if (!$('input[name="valueMoneyRating"]:checked').val()) {
                $('#valueOfMoneyError').show();
                isValid = false;
            } else {
                $('#valueOfMoneyError').hide();
            }

            // Validate Service rate
            if (!$('input[name="serviceRating"]:checked').val()) {
                $('#serviceError').show();
                isValid = false;
            } else {
                $('#serviceError').hide();
            }

            // Validate Location rate
            if (!$('input[name="locationRating"]:checked').val()) {
                $('#locationError').show();
                isValid = false;
            } else {
                $('#locationError').hide();
            }

            // Validate Comment rate
            if (!comment) {
                $('#commentError').show();;
                isValid = false;
            } else {
                $('#commentError').hide();
            }

            // If all validations pass, submit the form
            if (isValid) {
                document.getElementById('userReview').submit();
            }
        });
    </script>
    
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
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const contactElement = document.getElementById('contact-number');
            const button = document.getElementById('contact-button');
            let fullContactNumbers = "<?php echo e($hotel['contactNumber']); ?>";

            fullContactNumbers = fullContactNumbers.replace(/[^0-9+()\-\s/]+/g, '/');

            const numbers = fullContactNumbers.split('/').filter(Boolean);

            contactElement.textContent = numbers[0];
            contactElement.dataset.fullNumbers = fullContactNumbers;
            if (numbers.length <= 1) {

                button.style.display = 'none';
            } else {

                contactElement.dataset.expanded = "false";
            }
        });

        function toggleContactNumbers() {
            const contactElement = document.getElementById('contact-number');
            const button = document.getElementById('contact-button');
            const fullContactNumbers = contactElement.dataset.fullNumbers;

            if (contactElement.dataset.expanded === "true") {

                const firstNumber = fullContactNumbers.split('/').filter(Boolean)[0];
                contactElement.textContent = firstNumber;
                contactElement.dataset.expanded = "false";
                button.textContent = "See more +";
            } else {

                contactElement.textContent = fullContactNumbers;
                contactElement.dataset.expanded = "true";
                button.textContent = "See less -";
            }
        }
    </script>


    
    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(env('GOOGLE_MAPS_API_KEY')); ?>"></script>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('hotels::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/booking.blade.php ENDPATH**/ ?>