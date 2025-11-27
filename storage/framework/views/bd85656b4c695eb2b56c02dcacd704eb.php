<?php $siteSetting = app('App\Models\GeneralSetting'); ?>
<?php
    $siteSetting = $siteSetting->where('category', 'site_settings')->first();
?>

<style>
    .custom-nav-item {
        color: black !important;
        font-size: 14px !important;

    }

    .custom-nav-item li a {
        color: black !important;
        font-size: 14px !important;

    }

    .custom-nav-item li a:hover {
        color: #F614CD !important;
    }

    .custom-nav-button {
        font-size: 14px !important;
        color: white !important;
        padding: 8px 16px !important;
    }

    .custom-nav-button:hover {
        color: white !important;
    }


    .dropdown-menu.profile {
        min-width: 450px !important;
        left: -300px !important;
        background-color: #fdf2f8 !important;
        top: 100%;
    }

    .dropdown-menu {
        position: absolute;
        z-index: 1000;
        display: none;
        float: left;
        padding: 4px 0;
        margin: 0.125rem 0 0;
        font-size: 0.845rem;
        color: #303e67;
        text-align: left;
        list-style: none;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 0.25rem;
    }

    .header_menu .navbar.navbar-default .nav.navbar-nav li.submenu .dropdown-menu li a {
        line-height: 3;
        color: #777;
        font-size: 15px;
        padding: 3px 3px;
        font-weight: 400;
        letter-spacing: 0.3px;
        -webkit-transition: all 150ms linear;
        -o-transition: all 150ms linear;
        /*text-decoration: underline !important;*/
    }

    .header_menu .navbar.navbar-default .nav.navbar-nav li.submenu .dropdown-menu li a:hover {
        background: transparent !important;
        color: #f614cd !important;
        /*text-decoration: underline !important;*/
    }
    .birthday-notification {
        background: linear-gradient(90deg, #ff8a00, #e52e71);
        color: white;
        text-align: center;
        padding: 10px;
        font-weight: bold;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }

</style>
<script>
    function dismissBirthday() {
        document.getElementById('birthdayNotification').style.display = 'none';
    }
</script>
<header class="main_header_area">
    <?php if(($showBirthdayNotification ?? false)): ?>
        <div class="alert alert-success alert-dismissible fade show birthday-notification"
            role="alert" id="birthdayNotification"><?php echo e($birthdayNotification); ?>

            <button type="button" class="btn-close" aria-label="Close" onclick="dismissBirthday()"></button>
        </div>
    <?php endif; ?>
    <div class="header_menu" id="header_menu" style="z-index: 0">
        <nav class="navbar navbar-default">
            <div class="container">
                <div class="navbar-flex d-flex align-items-center justify-content-between w-100 py-2">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header d-flex">
                        <a class="navbar-brand" href="/">
                            <?php if($siteSetting && isset($siteSetting->payload['header_light_logo'])): ?>
                                
                                <img src="<?php echo e(getImageResource($siteSetting->payload['header_light_logo'])); ?>"
                                     class="img-fluid" alt="Masaya Trip Logo" style="height: 3.7rem"
                                     loading="lazy" fetchpriority="low">
                            <?php else: ?>
                                
                                <?php if (isset($component)) { $__componentOriginal3cb029201b89ff90589b1b1bf9728b02 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3cb029201b89ff90589b1b1bf9728b02 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.webp-image','data' => ['src' => 'images/masaya-logo.png','alt' => 'Masaya Trip Logo','class' => 'img-fluid','style' => 'height: 3.7rem','loading' => 'lazy','fetchpriority' => 'low']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('webp-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => 'images/masaya-logo.png','alt' => 'Masaya Trip Logo','class' => 'img-fluid','style' => 'height: 3.7rem','loading' => 'lazy','fetchpriority' => 'low']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3cb029201b89ff90589b1b1bf9728b02)): ?>
<?php $attributes = $__attributesOriginal3cb029201b89ff90589b1b1bf9728b02; ?>
<?php unset($__attributesOriginal3cb029201b89ff90589b1b1bf9728b02); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3cb029201b89ff90589b1b1bf9728b02)): ?>
<?php $component = $__componentOriginal3cb029201b89ff90589b1b1bf9728b02; ?>
<?php unset($__componentOriginal3cb029201b89ff90589b1b1bf9728b02); ?>
<?php endif; ?>
                            <?php endif; ?>
                        </a>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav custom-nav-item" id="responsive-menu">
                            <li><a href="/"><?php echo e(__('messages.home')); ?></a></li>
                            <li>
                                <a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/listHotel'); ?>"><?php echo e(__('messages.hotel')); ?></a>
                            </li>
                            <li>
                                <a href="/listDestination"><?php echo e(__('messages.destination')); ?></a>
                            </li>
                            <li>
                                <a href="<?php echo e(Module::has('Tours') ? '/tours' : '/listTour'); ?>"><?php echo e(__('messages.tour')); ?></a>
                            </li>
                            
                            <li><a href="/dining"><?php echo e(__('messages.dining')); ?></a></li>
                            <li class="submenu dropdown">
                                <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center"
                                   data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <?php echo e(__('messages.masaya_plus')); ?>

                                    <i class="icon-arrow-down" aria-hidden="true"></i>
                                </a>
                                <ul class="dropdown-menu text-center p-3">
                                    <li>
                                        <a href="/eSim"><?php echo e(__('messages.esim')); ?></a>
                                    </li>
                                    <li>
                                        <a href="/insurances"><?php echo e(__('messages.insurances')); ?></a>
                                    </li>
                                    <li>
                                        <a href="/listTransportation"><?php echo e(__('messages.car_rentals')); ?></a>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="/coupons-and-deals"><?php echo e(__('messages.coupons')); ?></a></li>
                            <li><a href="/community"><?php echo e(__('messages.community')); ?></a></li>
                            <li><a href="/membership"><?php echo e(__('messages.membership')); ?></a></li>
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            

                            
                            
                            
                            <li class="submenu dropdown ">
                                <a href="#" class="dropdown-toggle d-flex align-items-center block "
                                   data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <div class="d-flex rounded tw-bg-pink-100  px-2 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                             stroke-width="1.5" stroke="currentColor" width="20" height="20"
                                             class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/>
                                        </svg>

                                        <span class="mx-1">|</span>
                                        <?php echo e(session()->get('currency') ?? 'PHP'); ?>

                                    </div>
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                </a>
                                <ul style="width: 600px !important; left: -500px !important;"
                                    class="dropdown-menu tw-w-[200px] text-center p-3">
                                    <li>
                                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('preference::preference', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-1870369994-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
                                    </li>
                                </ul>
                            </li>

                            <?php if(Auth::user()): ?>
                                <li class="submenu dropdown d-block d-xl-none">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                       aria-haspopup="true" aria-expanded="false">
                                        <?php echo e(Auth::user()->firstName); ?> <?php echo e(Auth::user()->lastName); ?>

                                        <i class="icon-arrow-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu  text-center">
                                        <li class="submenu dropdown">
                                            <a href="/profile"><?php echo e(__('messages.profile')); ?></a>
                                        </li>
                                        <li class="submenu dropdown">
                                            <a href="/masayaPoints"><?php echo e(__('messages.masaya_points')); ?></a>
                                        </li>

                                        <li class="submenu dropdown">
                                            <a href="/listBooking"><?php echo e(__('messages.my_bookings')); ?></a>
                                        </li>

                                        <li class="submenu dropdown">
                                            <a href="/me/logout"><?php echo e(__('messages.logout')); ?></a>
                                        </li>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li class="submenu dropdown d-block d-xl-none">
                                    
                                    
                                    
                                    <a class="custom-nav-item bg-transparent" href="/register">
                                        <?php echo e(__('messages.sign_up')); ?>

                                    </a>

                                </li>
                                <li class="submenu dropdown d-block d-xl-none">
                                    <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal"
                                            data-bs-target="#loginModal">
                                        <?php echo e(__('messages.login')); ?>

                                    </button>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <!-- /.navbar-collapse -->
                    
                    <div class="register-login d-flex align-items-center">
                        <?php if(Auth::user()): ?>
                            <?php if(Auth::user()->isSuperAdmin() || Auth::user()->isDiningAdmin() || Auth::user()->isHotelAdmin()): ?>
                                <ul class="nav navbar-nav" id="responsive-menu">
                                    <li class="submenu dropdown">
                                        <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center"
                                           data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                            <div class="d-flex flex-column">
                                                <div>
                                                    <?php echo e(Auth::user()->firstName); ?>,
                                                    <?php echo e(Auth::user()->lastName); ?>

                                                </div>
                                            </div>
                                            
                                            <ul class="dropdown-menu text-center p-3">
                                                <li>
                                                <?php if(Auth::user()->isDiningAdmin()): ?>
                                                    <a href="/dining/partner"><?php echo e(__('messages.partner_dashboard')); ?></a>
                                                <?php else: ?>
                                                    <a href="/dashboard"><?php echo e(__('messages.admin_dashboard')); ?></a>
                                                <?php endif; ?>
                                                    <a href="/me/logout"><?php echo e(__('messages.sign_out')); ?></a>
                                                </li>
                                            </ul>
                                        </a>
                                    </li>
                                </ul>
                            <?php else: ?>
                                <ul class="nav navbar-nav" id="responsive-menu">
                                <li class="submenu dropdown">
                                    <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center"
                                       data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <div class="d-flex flex-column">
                                            <div>
                                                <?php echo e(Auth::user()->firstName); ?>,
                                                <?php echo e(Auth::user()->lastName); ?>

                                            </div>
                                            <?php if(count(auth()->user()->membership_plan)): ?>
                                                <div class="d-flex">
                                                    <div
                                                        style="display: flex; border: 1px solid #f614cd; border-radius: 4px"
                                                        class="tw-flex tw-gap-x-1 tw-items-center tw-border   tw-rounded  tw-border-[#f614cd]">
                                                        <?php
                                                            $fileLocation = asset('/assets/images/plans/'.trim(strtolower(auth()->user()->membership_plan[0]->name)).'.png');
                                                            $headers = @get_headers($fileLocation);
                                                        ?>
                                                        <?php if($headers && strpos($headers[0], '200')): ?>
                                                        <div style="padding-left: 5px; padding-right: 5px" class="tw-px-1">
                                                            <img style="height: 15px;"
                                                                 src="<?php echo e(asset('/assets/images/plans/'.strtolower(trim(ucfirst(strtolower(auth()->user()->membership_plan[0]->name)))).'.png')); ?>">
                                                        </div>
                                                        <div
                                                            style="clip-path: polygon(10% 0%, 100% 0%, 100% 100%, 0% 100%); background-color: #f614cd; color: white; padding-left: 15px; padding-right: 10px"
                                                            class="tw-bg-[] tw-text-white tw-pl-4 tw-px-2">
                                                            <small><?php echo e(ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display))); ?></small>
                                                        </div>
                                                        <?php else: ?>
                                                        <div
                                                            style="background-color: #f614cd; color: white; padding-left: 15px; padding-right: 10px"
                                                            class="tw-bg-[] tw-text-white tw-pl-4 tw-px-2">
                                                            <small><?php echo e(ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display))); ?></small>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <ul style="margin-top: 10px" class="dropdown-menu profile text-center">
                                            <li>
                                                <div style="width: 450px;"
                                                     class="tw-bg-[#F8F9FA] p-4 d-flex flex-column">
                                                    <div>
                                                        <p class="tw-text-2xl fs-4 tw-text-slate-900">
                                                            <?php echo e(auth()->user()->lastName); ?>

                                                            , <?php echo e(auth()->user()->firstName); ?></p>
                                                        <div class="d-flex align-items-center fs-6 gx-2">
                                                            <?php if(isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan)): ?>
                                                                
                                                                <span class="me-1"><?php echo e(ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display))); ?></span>
                                                                |
                                                            <?php endif; ?>
                                                            <span class="ms-1"><?php echo e(auth()->user()->membership_number); ?></span>
                                                        </div>

                                                    </div>

                                                    <div class="row">
                                                        <?php if(isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan)): ?>
                                                        <div class="col">
                                                            <div class="row mt-3">
                                                                <div class="col-6">
                                                                    <p class="tw-text-slate-900 fs-5  tw-text-xl">Masaya
                                                                        Points</p>
                                                                    <p style="color: black"
                                                                       class="tw-text-2xl bold fs-4 tw-font-semibold tw-text-slate-900">
                                                                        <?php echo e(number_format(auth()->user()->available_masaya_points ?? 0)); ?>

                                                                    </p>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        <div class="col">
                                                            <a style="text-decoration: underline !important;"
                                                               href="/membership/my-account"
                                                               class="tw-text-pink-400 tw-underline">Account
                                                                overview </a>
                                                        </div>
                                                    </div>
                                                    <hr class="my-2">
                                                    <div>
                                                        <p class="tw-text-2xl fs-5 tw-text-slate-900">My account</p>
                                                    </div>
                                                    <div class="my-2 row p-0">
                                                        <?php if(isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan)): ?>
                                                        <div class="col-6">

                                                            <a style="text-decoration: underline !important;"
                                                               href="/membership/my-account#masaya-points"
                                                               class="tw-text-pink-400">Masaya Points</a>

                                                        </div>
                                                        <div class="col-6">

                                                            

                                                        </div>
                                                        <?php endif; ?>
                                                        <div class="col-12">

                                                            <a style="text-decoration: underline !important;"
                                                               href="/membership/my-account#bookings"
                                                               class="tw-text-pink-400 tw-underline">Latest
                                                                transactions</a>

                                                        </div>
                                                        <div class="col-12 mt-3">

                                                            <a style="text-decoration: underline !important;"
                                                               href="/me/logout" class="tw-text-pink-400 tw-underline">Sign
                                                                out</a>

                                                        </div>

                                                    </div>

                                                </div>
                                            </li>
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                            
                                        </ul>
                                    </a>
                                </li>
                            </ul>
                            <?php endif; ?>
                        <?php else: ?>
                            
                            <div class="d-flex align-items-center gap-3">

                                
                                
                                
                                <a class="custom-nav-item bg-transparent" href="/register">
                                    <?php echo e(__('messages.sign_up')); ?>

                                </a>
                                <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">
                                    <?php echo e(__('messages.login')); ?>

                                </button>
                            </div>
                        <?php endif; ?>
                        
                    </div>


                    <div id="slicknav-mobile-new">
                        <button id="toggle_nav" class="slicknav_menu"><i class="fa-solid fa-bars"
                                                                         style="font-size: 24px; color:#F614CD; padding-right: 10px"></i>
                        </button>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </nav>
    </div>
    <?php echo $__env->make('customer.components.mobileNavigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- Navigation Bar Ends -->
</header>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/components/navigation.blade.php ENDPATH**/ ?>