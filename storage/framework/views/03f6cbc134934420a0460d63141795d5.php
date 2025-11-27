<?php $__env->startSection('title', 'Masaya Trip - My Account'); ?>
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
                transform: translateY(-8px);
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
                transform: translateY(-8px);
            }
        }


        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }

        .headerBg {
            position: relative;
            background-image: url(<?php echo e(asset('images/header/header1.png')); ?>);
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }


        .nav-tabs > li.nav-item button {
            border-radius: 10px;
            padding: 15px;
            margin: 0;
            line-height: inherit;
            border: 0 !important;
            display: inline-block;
            width: 100%;
        }

        .nav-tabs > li.nav-item button {
            text-transform: uppercase;
            font-weight: 500;
        }

        .nav-tabs > li.nav-item button.active {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }


        .nav-tabs > li.nav-item button.active:hover {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }

        .nav-tabs > li.nav-item button:hover {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }

        .nav-tabs > li.nav-item button i {
            color: inherit !important;
        }

        .nav-tabs > li.nav-item button.active i {
            color: #f614cd;
        }


        .nav-tabs > li.nav-item button:hover i {
            color: #f614cd;
        }

    </style>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/sass/app.scss', 'build-masaya-points'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/sass/app.scss', 'build-bookings'); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="hero">
        <div class="hero-video" style="z-index: 1 !important;">
            <?php if(!empty($banners) && count($banners)): ?>
                <?php if($banners[0]['banner'] == 'video'): ?>
                    <video autoplay muted loop id="vid">
                        <source src="<?php echo e(Storage::url($banners[0]['path'])); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-item " data-bs-interval="5000">
                                    <div class="hero-carousel"
                                         style="background-image: url('https://images.squarespace-cdn.com/content/v1/569e766e69492e9dd5373ef6/1462270073092-BDJLTMJTG5ULR05OUJMI/paris-alexander--web_25.jpg?format=1500w');">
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
                        Hello, <?php echo e(auth()->user()->title); ?> <?php echo e(auth()->user()->firstName); ?>

                    </div>
                    <div class="fs-1 text-white ">
                        Welcome to <?php echo e(config('app.name')); ?>

                    </div>
                    <div class="text-white">
                        Have a wonderful day!
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container py-8 mb-11 mt-8">


        <?php

            $links = [
                ['link'=> '/membership/my-account#profile', 'label' => 'Profile', 'icon' => 'fa fa-user-circle'],
                ['link'=> '/membership/my-account#masaya-points', 'label' => 'Masaya Points', 'icon' => 'fa fa-star'],
                ['link'=> '/membership/my-account#bookings', 'label' => 'Bookings', 'icon' => 'fa fa-building'],
                ['link'=> '/membership/my-account#membership', 'label' => 'Membership', 'icon' => 'fa fa-credit-card'],
                ['link'=> '/membership/my-account#coupons', 'label' => 'Coupons', 'icon' => 'fa fa-tag'],
                ['link'=> '/membership/my-account#dining-voucher', 'label' => 'Dining Vouchers', 'icon' => 'fa fa-gift'],
                ['link'=> '/membership/my-account#transactions', 'label' => 'Transactions', 'icon' => 'fa fa-credit-card'],
            ];

            if(! count(auth()->user()->membership_plan)) {
                $links = array_filter($links, function($obj) {
                    return $obj['label'] !== 'Masaya Points';
                });
            }

        ?>
        <div class="row tw-pt-4">
            <div class="col-md-12">
                <ul class="nav nav-tabs d-flex " id="myTab" role="tablist">
                    <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item me-3" role="presentation">
                            <button class="nav-link fst-normal <?php echo e($index === 0 ? 'active' : ''); ?>" id="<?php echo e(\Illuminate\Support\Str::slug($link['label'])); ?>-tab" data-bs-toggle="tab" data-bs-target="#<?php echo e(\Illuminate\Support\Str::slug($link['label'])); ?>" type="button" role="tab" aria-controls="<?php echo e(\Illuminate\Support\Str::slug($link['label'])); ?>" aria-selected="true">
                                <i class="<?php echo e($link['icon']); ?> me-2"></i><?php echo e($link['label']); ?>

                            </button>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <div class="tab-content " id="myTabContent">
                    <div class="tab-pane show active" id="profile" role="tabpanel" aria-labelledby="profile">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('membership::form-membership-profile', []);

$__html = app('livewire')->mount($__name, $__params, 'profile-'.e(\Illuminate\Support\Str::uuid()).'', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                            <hr class="mt-8 mb-8">
                            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('membership::form-membership-password', []);

$__html = app('livewire')->mount($__name, $__params, 'profile-'.e(\Illuminate\Support\Str::uuid()).'', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                        </div>
                    </div>
                    <div class="tab-pane" id="masaya-points" role="tabpanel" aria-labelledby="masaya-points">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded" id="app-masaya-points">
                            <purchase :user="<?php echo e(json_encode(auth()->user())); ?>" :currency="<?php echo e(session('currency') ?? 'PHP'); ?>"/>
                        </div>
                    </div>

                    <div class="tab-pane" id="bookings" role="tabpanel" aria-labelledby="bookings">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-bookings">
                                <bookings />
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="membership" role="tabpanel" aria-labelledby="bookings">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-membership">
                                <?php if (isset($component)) { $__componentOriginalb1da2d9bf41557b42f4d43ed550fb5f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb1da2d9bf41557b42f4d43ed550fb5f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.membership-details','data' => ['plans' => $plans,'bgColor' => $bg_color]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::membership-details'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['plans' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($plans),'bg_color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bg_color)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb1da2d9bf41557b42f4d43ed550fb5f7)): ?>
<?php $attributes = $__attributesOriginalb1da2d9bf41557b42f4d43ed550fb5f7; ?>
<?php unset($__attributesOriginalb1da2d9bf41557b42f4d43ed550fb5f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb1da2d9bf41557b42f4d43ed550fb5f7)): ?>
<?php $component = $__componentOriginalb1da2d9bf41557b42f4d43ed550fb5f7; ?>
<?php unset($__componentOriginalb1da2d9bf41557b42f4d43ed550fb5f7); ?>
<?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="coupons" role="tabpanel" aria-labelledby="coupons">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">

                            <?php if (isset($component)) { $__componentOriginalc3fd865b9bba40080da38a1b110e0c2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc3fd865b9bba40080da38a1b110e0c2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.user-coupons','data' => ['data' => auth()->user()->coupons]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::user-coupons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()->coupons)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc3fd865b9bba40080da38a1b110e0c2c)): ?>
<?php $attributes = $__attributesOriginalc3fd865b9bba40080da38a1b110e0c2c; ?>
<?php unset($__attributesOriginalc3fd865b9bba40080da38a1b110e0c2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc3fd865b9bba40080da38a1b110e0c2c)): ?>
<?php $component = $__componentOriginalc3fd865b9bba40080da38a1b110e0c2c; ?>
<?php unset($__componentOriginalc3fd865b9bba40080da38a1b110e0c2c); ?>
<?php endif; ?>
                        </div>
                    </div>
                    <div class="tab-pane" id="dining-vouchers" role="tabpanel" aria-labelledby="dining-vouchers">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <?php if (isset($component)) { $__componentOriginalb6896eb07d3cd27a60e231cb6cf32673 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb6896eb07d3cd27a60e231cb6cf32673 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.user-dining-vouchers','data' => ['data' => auth()->user()->diningVouchers]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::user-dining-vouchers'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()->diningVouchers)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb6896eb07d3cd27a60e231cb6cf32673)): ?>
<?php $attributes = $__attributesOriginalb6896eb07d3cd27a60e231cb6cf32673; ?>
<?php unset($__attributesOriginalb6896eb07d3cd27a60e231cb6cf32673); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb6896eb07d3cd27a60e231cb6cf32673)): ?>
<?php $component = $__componentOriginalb6896eb07d3cd27a60e231cb6cf32673; ?>
<?php unset($__componentOriginalb6896eb07d3cd27a60e231cb6cf32673); ?>
<?php endif; ?>
                        </div>
                    </div>
                    <div class="tab-pane" id="transactions" role="tabpanel" aria-labelledby="transactions">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-transactions">
                                <transactions />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('customPageJS'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/js/app.js', 'build-masaya-points'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/assets/js/app.js', 'build-bookings'); ?>
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            // Check if there is a hash in the URL
            const hash = window.location.hash;
            if (hash) {
                const triggerEl = document.querySelector(`#myTab button[data-bs-target="${hash}"]`);
                if (triggerEl) {
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        });

        $(document).ready(function() {
            // Bind to the hashchange event
            $(window).on('hashchange', function() {
                // Get the current hash
                var hash = window.location.hash;
                if (hash) {
                    const triggerEl = document.querySelector(`#myTab button[data-bs-target="${hash}"]`);
                    if (triggerEl) {
                        const tab = new bootstrap.Tab(triggerEl);
                        tab.show();
                    }
                }
            });
        });

    </script>
    <script>
        function confirmChangePlan(event, action) {
            event.preventDefault();

            let confirmAction = confirm("<?php echo e(__('messages.confirm_change_plan')); ?>".replace(':action', action));
            if (confirmAction) {
                window.location.href = event.currentTarget.href; // Proceed if confirmed
            }
        }
        function confirmBuyPlan(event, action) {
            event.preventDefault();

            let confirmAction = confirm("<?php echo e(__('messages.confirm_buy_plan')); ?>".replace(':action', action));
            if (confirmAction) {
                window.location.href = event.currentTarget.href; // Proceed if confirmed
            }
        }
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('membership::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/frontend/my-account.blade.php ENDPATH**/ ?>