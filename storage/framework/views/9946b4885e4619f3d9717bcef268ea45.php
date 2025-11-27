<?php $__env->startSection('title', __('messages.masaya_trip_membership')); ?>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .hero {
            position: relative;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 60px;

        }

        .hero-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-video {
            position: relative;
            height: 70vh;
            /* Full viewport height */
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-video video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .hero-carousel {
            height: 70vh;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }


        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 5;
            max-width: 720px;
        }


        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }


        @media (min-width: 992px) {

            .hero {
                position: relative;
                height: 70vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                margin-bottom: 120px;

            }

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


        .destination-card-content h1 {
            font-size: 42px;
        }


        @media (max-width: 768px) {
            .destination-card {
                height: 20rem;
            }

            .destination-description {
                bottom: 5%;
            }


        }

        @media (max-width: 425px) {

            .destination-card-content h1 {
                font-size: 32px;
            }

        }


        .destination-card:hover .destination-description {
            bottom: 5%;
        }

        .destination-card:hover .destination-backdrop {
            backdrop-filter: blur(5px);
        }


        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00;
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


        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    

    <?php if(\Illuminate\Support\Facades\Auth::check()): ?>
        <div class="hero">
            <div class="hero-video">
                <?php if(!empty($banners) && count($banners)): ?>
                    <?php if($banners[0]['banner'] == 'video'): ?>
                        <video autoplay muted loop id="vid" poster="<?php echo e(asset('images/template/sample-banner.webp')); ?>">
                            <source src="<?php echo e(getImageResource($banners[0]['path'])); ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="5000">
                                        <div class="hero-carousel lazy-bg" data-bg="<?php echo e(getImageResource($banner['path'])); ?>"
                                            style="<?php echo e($index === 0 ? 'background-image: url(\''. getImageResource($banner['path']) .'\');' : ''); ?>"
                                            loading="lazy">
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <video autoplay muted loop id="vid">
                        <source src="<?php echo e(asset('customer/images/tour.mp4')); ?>" type="video/mp4">
                    </video>

                <?php endif; ?>

                <div class="hero-gradient"></div>
                <div style="width: 100%; height: 100%; max-width: unset;align-items: start"
                    class=" hero-content tw-flex  tw-py-10">
                    <div class="container">
                        <div class="fs-1 text-white ">
                            <?php echo e(__('messages.hello', ['title' => auth()->user()->title, 'firstName' => auth()->user()->firstName])); ?>

                        </div>
                        <div class="fs-1 text-white ">
                            <?php echo e(__('messages.welcome_to', ['app' => config('app.name')])); ?>

                        </div>
                        <div class="text-white">
                            <?php echo e(__('messages.membership_welcome_description')); ?>

                        </div>
                        <div class="text-white">
                            <?php echo e(__('messages.lets_get_going')); ?>

                        </div>
                    </div>
                </div>
            </div>
            <?php if(count(auth()->user()->membership_plan)): ?>
                <div class="md:tw-relative container tw-shadow">
                    <div
                        class="tw-bg-[#F8F9FA] md:tw-absolute tw-flex tw-py-10 tw-pl-4 md:tw-pl-20 md:tw-pr-12 -tw-top-20 -tw-left-20">

                        <img src="<?php echo e(asset('assets/images/plans/' . strtolower(trim(auth()->user()->membership_plan[0]->name)) . '.png')); ?>"
                            style="height: 60px">


                        <div class="tw-ml-4">

                            <p class="tw-text-2xl"><?php echo e(ucfirst(strtolower(auth()->user()->membership_plan[0]->name))); ?>

                                <?php echo e(__('messages.member')); ?></p>

                            <p class=""><?php echo e(__('messages.your_membership_number')); ?>:
                                <?php echo e(auth()->user()->membership_number); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="hero">
            <div class="hero-video">
                <?php if(!empty($banners) && count($banners)): ?>
                    <?php if($banners[0]['banner'] == 'video'): ?>
                        <video autoplay muted loop id="vid" poster="<?php echo e(asset('images/template/sample-banner.webp')); ?>">
                            <source src="<?php echo e(getImageResource($banners[0]['path'])); ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="5000">
                                        <div class="hero-carousel lazy-bg" data-bg="<?php echo e(getImageResource($banner['path'])); ?>"
                                            style="<?php echo e($index === 0 ? 'background-image: url(\''. getImageResource($banner['path']) .'\');' : ''); ?>"
                                            loading="lazy">
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <video autoplay muted loop id="vid">
                        <source src="<?php echo e(asset('customer/images/tour.mp4')); ?>" type="video/mp4">
                    </video>

                <?php endif; ?>

                <div class="hero-gradient"></div>
                <div style="width: 100%; height: 100%; max-width: unset;align-items: start; justify-content: end"
                    class=" hero-content tw-flex tw-items-end tw-py-10">
                    <div class="container">
                        <div class="fs-1 text-white ">
                            <?php echo e(__('messages.membership')); ?>

                        </div>
                        <div class="text-white">
                            <?php echo e(__('messages.membership_page_description')); ?>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>

    <div
        class="container <?php echo e(\Illuminate\Support\Facades\Auth::check() ? 'tw-pt-32' : 'tw-pt-12'); ?> tw-flex tw-flex-col tw-space-y-4">
        <div class="fs-2 ">
            <?php echo e(__('messages.experience_exceptional_travel')); ?>

        </div>
        <div class="tw-max-6xl">
            <?php echo e(__('messages.masaya_trip_description')); ?>

        </div>


        <div>
            <span class="tw-text-cyan-400 tw-from-cyan-400 tw-to-cyan-600"></span>
            <span class="tw-text-gray-300 tw-from-gray-300 tw-to-gray-500"></span>
            <span class="tw-text-yellow-500 tw-from-yellow-500 tw-to-yellow-700"></span>
            <span class="tw-text-gray-600 tw-from-gray-600 tw-to-gray-900"></span>
            <span class="tw-text-teal-300 tw-from-teal-300 tw-to-teal-500"></span>
        </div>

    </div>
    <?php if(\Illuminate\Support\Facades\Auth::check()): ?>
        <div class="container tw-mt-36">
            <div class="row">
                <div class="col-md-6 tw-py-4 mt-2">
                    <p class="tw-text-2xl"><?php echo e(__('messages.update_your_details')); ?></p>
                    <p><?php echo e(__('messages.verify_contact_info')); ?></p>
                    <div class="tw-pt-16 tw-flex">
                        <a href="/membership/my-account"
                            class="hover:tw-underline tw-bg-pink-500 tw-text-white hover:tw-text-white tw-py-5 tw-px-8 tw-block">
                            <?php echo e(__('messages.profile_overview')); ?>

                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                        alt="epic rewards banner" class="reward-banner">
                </div>
            </div>
        </div>
        <div class="container tw-mt-36">
            <div class="row">
                <div class="col-md-6">
                    <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                        alt="epic rewards banner" class="reward-banner">
                </div>
                <div class="col-md-6 tw-py-4 mt-2">
                    <p class="tw-text-2xl"><?php echo e(__('messages.manage_your_bookings')); ?></p>
                    <p><?php echo e(__('messages.manage_bookings_description')); ?></p>
                    <p><?php echo e(__('messages.link_booking_description')); ?></p>
                    <div class="tw-pt-16 tw-flex">
                        <a href="/membership/my-account"
                            class="tw-bg-pink-500 hover:tw-underline tw-text-white hover:tw-text-white tw-py-5 tw-px-8 tw-block">
                            <?php echo e(__('messages.manage_bookings')); ?>

                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36">
            <div class="col-md-12 tw-p-12 tw-bg-pink-50">
                <div>
                    <p class="tw-text-2xl mb-2"><?php echo e(__('messages.experience_exceptional_travel')); ?></p>
                    <p><?php echo e(__('messages.masaya_trip_description')); ?>

                    </p>
                </div>
                <div class="tw-mt-8">
                    <p class="tw-text-2xl mb-2"><?php echo e(__('messages.membership_benefits')); ?></p>
                    <p><?php echo e(__('messages.membership_benefits_intro')); ?></p>
                    <ol>
                        <li>1. <?php echo e(__('messages.tailored_itineraries_title')); ?>

                            <?php echo e(__('messages.tailored_itineraries_description')); ?>

                        </li>
                        <li>2. <?php echo e(__('messages.exclusive_discounts_title')); ?>

                            <?php echo e(__('messages.exclusive_discounts_description')); ?>


                        </li>
                        <li>3. <?php echo e(__('messages.members_only_earning_title')); ?>

                            <ul>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.buy_in_for_points_title')); ?>:
                                    <?php echo e(__('messages.buy_in_for_points_description')); ?>

                                </li>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.redeem_exclusive_deals_title')); ?>:
                                    <?php echo e(__('messages.redeem_exclusive_deals_description')); ?>

                                </li>
                            </ul>
                        </li>
                        <li>4. <?php echo e(__('messages.level_up_membership_title')); ?>

                            <ul>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.level_up_description')); ?>

                                </li>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.tier_rewards_description')); ?>

                                </li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <div>
                    <p><?php echo e(__('messages.future_consideration_note')); ?>

                    </p>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36 tw-mb-96">
            <div class="row">
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                        alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2"><?php echo e(__('messages.how_it_works')); ?></p>
                        <ol class="list-disc">
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.sign_up_step')); ?>:
                                <?php echo e(__('messages.sign_up_description')); ?>

                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.personalize_step')); ?>:
                                <?php echo e(__('messages.personalize_description')); ?>

                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.earn_points_step')); ?>:
                                <?php echo e(__('messages.earn_points_description')); ?>

                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.level_up_step')); ?>:
                                <?php echo e(__('messages.level_up_step_description')); ?>

                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i><?php echo e(__('messages.explore_step')); ?>:
                                <?php echo e(__('messages.explore_description')); ?>

                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                        alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2"><?php echo e(__('messages.join_us_today')); ?></p>
                        <p>
                            <?php echo e(__('messages.join_us_description')); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="container">
            <div class="row tw-pt-19">
                <div class="col-md-6 mx-auto">
                    <!-- <a href="/membership/sign-up?plan=bronze"> -->
                    <a href="/register">
                        <div class="card ">
                            <div class="card-body">
                                <div class="tw-flex tw-justify-center tw-rounded tw-overflow-hidden tw-p-6"
                                    style="height: 595 px;">
                                    <img src="<?php echo e(asset('/assets/images/cards/join.jpeg')); ?>"
                                        class="tw-w-full tw-h-full tw-object-cover" alt="Join us">
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-6">
                            <button type="button"
                                class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                                <?php echo e(__('messages.click_to_become_member')); ?>

                            </button>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    <div class="container tw-pt-36">
        <div class="col-md-12 tw-p-12 tw-bg-pink-50">
           <div>
               <p class="tw-text-2xl mb-2">Experience Exceptional Travel with Masaya Trip</p>
               <p>Join today to unlock a world of travel benefits, personalized itineraries, and unforgettable experiences. Whether you're a frequent traveler or planning your dream getaway, our membership offers exclusive discounts, priority access, and special perks tailored to your travel preferences. Join Masaya Trip today and start creating lifelong memories
               </p>
           </div>
            <div class="tw-mt-8">
                <p class="tw-text-2xl mb-2">Membership Benefits</p>
                <p>Joining the Masaya Membership Program unlocks a world of exclusive benefits designed to enhance your travel experience:</p>
                <ol>
                    <li>1. Tailored Itineraries Just for You
                        Enjoy access to customized itineraries that reflect your personal travel style. Whether you seek cultural immersion, adventure, or relaxation, our expert team will craft a journey that resonates with your desires.
                    </li>
                    <li>2. Exclusive Discounts and Offers
                        As a member, you will receive special discounts on tours, accommodations, and activities, allowing you to explore at a more affordable price.

                    </li>
                     <li>3. Members-Only Earning Program
                        <ul>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Buy-In for Points: Earn points with every booking you make through Masaya Trip. The more you travel, the more points you accumulate!
                            </li>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Redeem Exclusive Deals: Use your points to unlock special deals and discounts available only to members. Enjoy unique experiences at no extra cost!
                            </li>
                        </ul>
                    </li>
                    <li>4. Level Up Your Membership Tier
                        <ul>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>As you earn points, you can level up to higher membership tiers that offer even more benefits and privileges.
                            </li>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Each tier comes with its own set of exclusive rewards, including additional discounts, priority access to new tours, and personalized concierge services.
                            </li>
                        </ul>
                    </li>
                </ol>
            </div>
            <div>
                <p>SOMETHING WE CAN CONSIDER ON THE LATER PART
                </p>
            </div>
        </div>
    </div>
    <div class="container tw-mt-36 tw-mb-96">
        <div class="row">
            <div class="col-md-6 w-relative">
                <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                     alt="epic rewards banner" class="reward-banner">
                <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                    <p class="tw-text-xl tw-text-black mb-2">How It Work</p>
                    <ol class="list-disc">
                        <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Sign Up: Join the Masaya Membership Program by filling out a simple registration form.</li>
                        <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Personalize Your Experience: Share your travel preferences and interests with our team.
                        </li>
                        <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Earn Points: Start earning points with every booking and enjoy exclusive deals as you accumulate rewards.
                        </li>
                        <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Level Up: Reach new membership tiers for enhanced benefits as you earn more points.
                        </li>
                        <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Explore: Embark on your unique adventure with confidence, knowing you have support every step of the way.
                        </li>
                    </ol>
                </div>
            </div>
            <div class="col-md-6 w-relative">
                <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                     alt="epic rewards banner" class="reward-banner">
                <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                    <p class="tw-text-xl tw-text-black mb-2">Join Us Today!</p>
                    <p>
                        Embark on an unforgettable journey with Masaya Trip. Join our membership program today and unlock exclusive benefits that will transform your travel experience. Discover the beauty of incredible destinations through personalized adventures that create lasting memories!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>
    


<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/frontend/index.blade.php ENDPATH**/ ?>