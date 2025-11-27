<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Article'); ?>



<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .subtext {
            color: #f614cd;
            font-weight: 500;
            font-size: 0.875rem;
        }


        button:active {
            transform: scale(0.95);
        }

        /* Grid for shuffling images */
        .grid-container {
            position: relative;
            width: 500px;
            height: 500px;
            display: flex;
            flex-wrap: wrap;

        }

        .grid-item {
            position: absolute;
            /* Each image takes one-third of the grid */
            width: 147px;
            height: 147px;
            background-size: cover;
            background-position: center;
            transition: transform 1s ease;
            border-radius: 10px;
        }

        @media (max-width: 425px) {
            .grid-container {

                width: 300px;
                height: 300px;
            }

            .grid-item {
                width: 85px;
                height: 85px;
            }
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        ol.custom-bullets {
            list-style-type: disc;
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
    </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
    <div class="position-relative d-flex justify-content-center">
        <?php
            $images = [
                'Anilao 1.jpg',
                'Apo Island 1.jpg',
                'Balicasag Island.jpg',
                'Coron 1.jpg',
                'Malapascua 1.jpg',
                'Pescador Island.jpg',
                'Puerto Galera.jpg',
                'Siargao.jpg',
                'Sumilon Island.jpg',
                'Tubbataha.jpg',
            ];
        ?>
        <div class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="3000">
                        <div class="cover-image-main" style="background-image: url('<?php echo e(asset('images/community/ph/PH Article 3/' . $image)); ?>');">
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="position-absolute bottom-0 container text-white mb-3">
            <div class="header-content">
                
                <a href="/community#articles" class="text-white pb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                    </svg>

                    Back</a>
                <div class="fs-1 fw-bold ">Top 10 Most Beautiful Beach Resorts in the Philippines</div>
            </div>
        </div>
    </div>

    <section>
        <div class="container">
            <p class="text-dark custom-font-h6">
                The Philippines is a tropical paradise known for its stunning beaches and luxurious resorts. Here’s a guide to the 10 Most Beautiful Beach Resorts in the Philippines, featuring top
                destinations like Bohol, Boracay, Siargao, and Nay Palad Hideaway.
            </p>
            <ol>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark"> Amanpulo Resort, <span class="theme">Palawan</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Amanpulo is a private island resort that epitomizes luxury and seclusion. With its pristine beaches and exclusive villas, it offers an unparalleled experience for those seeking
                        tranquility. Guests can enjoy water activities like snorkeling and diving in crystal-clear waters while being pampered by top-notch service.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Shangri-La's <span class="theme">Boracay</span> Resort and Spa</b>
                    </div>
                    <p class="custom-font-h6">
                        Located on the famous White Beach, Shangri-La's Boracay combines luxury with natural beauty. The resort features stunning cliff-top views and direct beach access. Guests can
                        indulge in
                        water sports, relax at the full-service spa, or savor gourmet dining options while enjoying breathtaking sunsets.
                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Eskaya Beach Resort and Spa, <span class="theme">Bohol</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Set on Panglao Island, Eskaya Beach Resort offers luxurious accommodations with traditional Filipino architecture. The infinity pool overlooking the ocean and the award-winning spa
                        provide a perfect blend of relaxation and adventure. Explore nearby attractions like the Chocolate Hills or enjoy diving at Balicasag Island.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark"> Nay Palad Hideaway, <span class="theme">Siargao</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Nay Palad Hideaway is a hidden gem located on Siargao Island, famous for its surfing spots. This eco-friendly resort combines luxury with nature, offering beachfront villas
                        surrounded
                        by lush greenery. Guests can enjoy personalized service, gourmet meals, and activities like surfing, island hopping, and yoga sessions.
                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Bohol Beach Club, <span class="theme">Bohol</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Bohol Beach Club is renowned for its powdery white sand beaches and well-manicured grounds. Located on Panglao Island, this resort offers comfortable accommodations with ocean
                        views.
                        Guests can partake in various activities such as windsurfing, kayaking, or simply relaxing by the beach or pool.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Two Seasons <span class="theme">Coron</span> Island Resort & Spa</b>
                    </div>
                    <p class="custom-font-h6">
                        This eco-friendly resort in Coron features over-water bungalows surrounded by stunning lagoons and limestone cliffs. Known for its diving spots, Two Seasons offers an array of
                        water
                        activities along with luxurious amenities such as a spa and infinity pool.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Plantation Bay Resort & Spa, <span class="theme">Cebu</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Plantation Bay is famous for its extensive lagoon system and colonial-style accommodations. This family-friendly resort offers various water sports activities, a spa, and multiple
                        dining options. It’s an ideal base for exploring Cebu’s attractions while enjoying luxurious amenities.
                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Miniloc Island Resort, <span class="theme">El Nido</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Miniloc Island Resort is known for its rustic charm and breathtaking natural beauty. Located in El Nido’s Bacuit Bay, it features over-water cottages that provide direct access to
                        stunning lagoons and coral reefs—perfect for snorkeling and diving enthusiasts.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">Crimson Resort and Spa, <span class="theme">Mactan</span></b>
                    </div>
                    <p class="custom-font-h6">
                        Crimson Resort offers luxury accommodations with direct beach access on Mactan Island. Known for its beautiful beachfront and lush gardens, guests can enjoy various water
                        activities
                        alongside exquisite dining options featuring local flavors.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark"><span class="theme">Maribago</span> Bluewater Beach Resort</b>
                    </div>
                    <p class="custom-font-h6">
                        Located on Mactan Island, Maribago Bluewater Beach Resort is perfect for families looking for fun in the sun. The resort offers various water sports activities alongside
                        comfortable
                        accommodations that reflect Filipino culture.

                    </p>
                </li>
            </ol>
            <p class="custom-font-h6 text-dark py-3">
                The Philippines boasts some of the most beautiful beach resorts in the world, each offering unique experiences that cater to different tastes—from luxury escapes to family-friendly
                adventures.
                Whether you’re looking to unwind on pristine beaches or indulge in thrilling water sports, these top resorts promise unforgettable memories in one of nature's most beautiful settings. Plan
                your dream vacation today with us, check out our deals today!

            </p>

        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/community/articles/philippines/article3.blade.php ENDPATH**/ ?>