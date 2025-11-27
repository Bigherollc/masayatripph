<style>
    .close_button {
        font-size: 28px
    }

    .active {
        right: 0 !important;
        transition-duration: 300ms;
    }

    #responsive-menu1 li {
        list-style-type: none;
        padding: 10px;
        display: flex;
        align-items: center;
        gap: 40px;
        width: 200px;
    }

    li i {
        color: #F614CD !important;
        width: 20px;
    }

    #masaya_list.masaya_show {
        transition-duration: 600ms !important;
        max-height: 200px !important;
        padding-top: 10px
    }

    #masaya_profile_list.masaya_show {
        transition-duration: 600ms !important;
        max-height: 200px !important;
        padding-top: 10px;
    }


    .icon_rotate {
        transform: rotate(180deg);
        transition-duration: 300ms !important;
    }

    .mobile-nav-menu {
        transition-duration: 300ms;
        position: fixed;
        top: 0;
        right: -100%;
        width: 100vw;
        height: 100vh;
        background: white;
        z-index: 120;
    }

    .xmark-icon {
        padding-top: 25px;
        width: 100%;
        text-align: right;
        padding-right: 25px;
        position: absolute;
        cursor: pointer;
    }

    .navigation-list {
        flex-direction: column;
        display: flex;
        gap: 8px;
        width: 100%;
        height: 100%;
        place-items: center;
        padding-top: 70px;
    }
</style>

<div class="slicknav_menu mobile-nav-menu" id="mobile_nav">
    <div class="xmark-icon"><i class="fa-solid fa-xmark close_button" style="color: #F614CD"></i></div>

    <ul id="responsive-menu1" class="navigation-list">
        <li>
            <i class="fa-solid fa-house"></i>
            <a href="/"><?php echo e(__('messages.home')); ?></a>
        </li>
        <li>
            <i class="fa-solid fa-hotel"></i>
            <a href="<?php echo e(Module::has('Hotels') ? '/hotels' : '/listHotel'); ?>"><?php echo e(__('messages.hotel')); ?></a>
        </li>
        <li>
            <i class="fa-solid fa-location-dot"></i>
            <a href="/listDestination"><?php echo e(__('messages.destination')); ?></a>
        </li>
        <li>
            <i class="fa-solid fa-map"></i>
            <a href="<?php echo e(Module::has('Tours') ? '/tours' : '/listTour'); ?>"><?php echo e(__('messages.tours')); ?></a>
        </li>
        
        <li>
            <i class="fa-solid fa-utensils"></i>
            <a href="/dining"><?php echo e(__('messages.dining')); ?></a>
        </li>
        <li class="flex-column gap-0">
            <div class="d-flex masaya_menu" id="masaya_menu"
                style="display: flex; align-items: center; gap: 40px; width: 180px;">
                <img src="<?php echo e(asset('images/masaya-favicon.png')); ?>" class="img-fluid" alt="image"
                    style="height: 20px">
                <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center">
                    <?php echo e(__('messages.masaya_plus')); ?>

                    <i class="icon-arrow-down" aria-hidden="true" style="transition-duration: 300ms;"></i>
                </a>
            </div>
            <ul class="text-center overflow-hidden align-self-end" id="masaya_list"
                style="max-height: 0px; transition-duration: 600ms; white-space:nowrap">
                <li style="width: 110px"><a href="/eSim"><?php echo e(__('messages.esim')); ?></a></li>
                <li style="width: 110px"><a href="/insurances"><?php echo e(__('messages.insurances')); ?></a></li>
                <li style="width: 110px; padding-bottom: 0px !important"><a
                        href="/listTransportation"><?php echo e(__('messages.car_rentals')); ?></a></li>
            </ul>
        </li>
        <li>
            <i class="fa-solid fa-user-group"></i>
            <a href="/community"><?php echo e(__('messages.community')); ?></a>
        </li>
        <li>
            <i class="fa-solid fa-user"></i>
            <a href="/membership"><?php echo e(__('messages.membership')); ?></a>
        </li>
        <li>
            <i class="fa-solid fa-coins"></i>
            <div class="d-flex align-items-center gap-2" style="height: 1.5rem;">
                <a href="#" data-bs-toggle="modal" data-bs-target="#currencySelector"
                    class="d-flex align-items-center gap-1">
                    <?php if(empty(Session::get('currency'))): ?>
                        <p class="mb-0">PHP</p>
                    <?php else: ?>
                        <p class="mb-0"><?php echo e(Session::get('currency')); ?></p>
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#languageSelector"
                    class="d-flex align-items-center gap-1">
                    <?php if(empty(Session::get('language'))): ?>
                        <img src="<?php echo e(asset('assets/blade-flags/resources/svg/language-en.svg')); ?>" height="14"
                            style="object-fit: cover" alt="selected language" />
                    <?php else: ?>
                        <img src="<?php echo e(asset('assets/blade-flags/resources/svg/language-' . Session::get('language') . '.svg')); ?>"
                            height="14" style="object-fit: cover" alt="selected language" />
                    <?php endif; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
            </div>
        </li>
        <?php if(Auth::user()): ?>
            <li class="flex-column gap-0">
                <div class="d-flex " id="masaya_profile"
                    style="display: flex; align-items: center; gap: 40px; width: 180px;">
                    <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center">
                    <?php echo e(Auth::user()->firstName); ?> <?php echo e(Auth::user()->lastName); ?>

                        <i class="icon-arrow-down profile-arrow" style="transition-duration: 300ms;"></i>
                    </a>
                </div>

                <ul class="text-center overflow-hidden align-self-end" id="masaya_profile_list"
                    style="max-height: 0px; transition-duration: 600ms; white-space:nowrap;">
                    <li style="width: 110px"><a href="/profile"><?php echo e(__('messages.profile')); ?></a></li>
                    <li style="width: 110px"><a href="/masayaPoints"><?php echo e(__('messages.masaya_points')); ?></a></li>
                    <li style="width: 110px"><a href="/listBooking"><?php echo e(__('messages.my_bookings')); ?></a></li>
                    <li style="width: 110px; padding-bottom: 0px !important"><a href="/me/logout"><?php echo e(__('messages.logout')); ?></a></li>
                </ul>
            </li>

        <?php else: ?>
            <li class="submenu dropdown d-flex d-xl-none  flex-column pt-3 gap-2">
                <a class="custom-nav-item bg-transparent text-center" href="/register"><?php echo e(__('messages.sign_up')); ?></a>
                <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal"
                    data-bs-target="#loginModal"><?php echo e(__('messages.login')); ?></button>
            </li>
        <?php endif; ?>
    </ul>
</div>

<script></script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/components/mobileNavigation.blade.php ENDPATH**/ ?>