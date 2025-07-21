<style>
    .close_button {
        font-size: 28px;
        cursor: pointer;
    }

    .active {
        right: 0 !important;
        transition-duration: 300ms;
    }

    .mobile-nav-menu:not(.active) {
        right: -100% !important;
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

    #user_list.user_show {
        transition-duration: 600ms !important;
        max-height: 200px !important;
        padding-top: 10px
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
        @if (!Auth::guard('partner')->user())
        <li>
            <i class="fa-solid fa-house"></i>
            <a href="/">{{ __('messages.home') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-hotel"></i>
            <a href="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}">{{ __('messages.hotel') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-location-dot"></i>
            <a href="/listDestination">{{ __('messages.destination') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-map"></i>
            <a href="{{ Module::has('Tours') ? '/tours' : '/listTour' }}">{{ __('messages.tours') }}</a>
        </li>
        <li>
            <i class="fa-brands fa-cc-visa"></i>
            <a href="/listVisa">{{ __('messages.visa') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-utensils"></i>
            <a href="/dining">{{ __('messages.dining') }}</a>
        </li>
        <li class="flex-column gap-0">
            <div class="d-flex masaya_menu" id="masaya_menu"
                style="display: flex; align-items: center; gap: 40px; width: 180px; cursor: pointer;">
                <img src="{{ asset('images/masaya-favicon.png') }}" class="img-fluid" alt="image"
                    style="height: 20px">
                <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center">
                    {{ __('messages.masaya_plus') }}
                    <i class="icon-arrow-down" aria-hidden="true" style="transition-duration: 300ms;"></i>
                </a>
            </div>
            <ul class="text-center overflow-hidden align-self-end" id="masaya_list"
                style="max-height: 0px; transition-duration: 600ms; white-space:nowrap">
                <li style="width: 110px"><a href="/eSim">{{ __('messages.esim') }}</a></li>
                <li style="width: 110px"><a href="/insurances">{{ __('messages.insurances') }}</a></li>
                <li style="width: 110px; padding-bottom: 0px !important"><a
                        href="/listTransportation">{{ __('messages.car_rentals') }}</a></li>
            </ul>
        </li>
        <li>
            <i class="fa-solid fa-user-group"></i>
            <a href="/community">{{ __('messages.community') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-user"></i>
            <a href="/membership">{{ __('messages.membership') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-coins"></i>
            <div class="d-flex align-items-center gap-2" style="height: 1.5rem;">
                <a href="#" data-bs-toggle="modal" data-bs-target="#currencySelector"
                    class="d-flex align-items-center gap-1">
                    @if (empty(Session::get('currency')))
                        <p class="mb-0">PHP</p>
                    @else
                        <p class="mb-0">{{ Session::get('currency') }}</p>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
                <a href="#" data-bs-toggle="modal" data-bs-target="#languageSelector"
                    class="d-flex align-items-center gap-1">
                    @if (empty(Session::get('language')))
                        <img src="{{ asset('assets/blade-flags/resources/svg/language-en.svg') }}" height="14"
                            style="object-fit: cover" alt="selected language" />
                    @else
                        <img src="{{ asset('assets/blade-flags/resources/svg/language-' . Session::get('language') . '.svg') }}"
                            height="14" style="object-fit: cover" alt="selected language" />
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="14">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
            </div>
        </li>
        @endif
        
        @if (Auth::user())
            <li class="submenu dropdown d-block d-xl-none flex-column gap-0">
                <div class="d-flex user_menu" id="user_menu"
                    style="display: flex; align-items: center; gap: 40px; cursor: pointer;">
                    <i class="fa-solid fa-user"></i>
                    <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center">
                        {{ Auth::user()->firstName }} {{ Auth::user()->lastName }}
                        <i class="icon-arrow-down" aria-hidden="true" style="transition-duration: 300ms;"></i>
                    </a>
                </div>
                <ul class="text-center overflow-hidden align-self-end" id="user_list"
                    style="max-height: 0px; transition-duration: 600ms; white-space:nowrap; ">
                    @if (Auth::guard('partner')->user())
                    <li style=" padding: 5px !important;"><a href="/partner/restaurant">Restaurant</a></li>
                    <li style=" padding: 5px !important;"><a href="/partner/vouchers">Vouchers</a></li>
                    <li style=" padding: 5px !important;"><a href="/partner/restaurant/personnel">Personnel</a></li>
                    <li style=" padding: 5px !important;"><a href="/partner/restaurant/qr">QR Code</a></li>
                    @else
                    <li style=" padding: 5px !important;"><a href="/profile">{{ __('messages.profile') }}</a></li>
                    <li style=" padding: 5px !important;"><a href="/masayaPoints">{{ __('messages.masaya_points') }}</a></li>
                    <li style=" padding: 5px !important;"><a href="/listBooking">{{ __('messages.my_bookings') }}</a></li>
                    @endif
                    <li style=" padding: 5px !important; padding-bottom: 0px !important;"><a href="/me/logout">{{ __('messages.logout') }}</a></li>
                </ul>
            </li>
        @else
            <li class="submenu dropdown d-flex d-xl-none  flex-column pt-3 gap-2">
                <a class="custom-nav-item bg-transparent text-center" href="/register">{{ __('messages.sign_up') }}</a>
                <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal"
                    data-bs-target="#loginModal">{{ __('messages.login') }}</button>
            </li>
        @endif
    </ul>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle masaya dropdown
    const masayaMenu = document.getElementById('masaya_menu');
    const masayaList = document.getElementById('masaya_list');

    const openButton = document.querySelector('.slicknav_menu');
    const closeButton = document.querySelector('.close_button');
    const mobileNav = document.getElementById('#mobile_nav');
    const dropdownMenu = document.querySelector('#user_menu .dropdown-toggle');

    if (dropdownMenu) {
        dropdownMenu.addEventListener('click', function(e) {
            e.preventDefault();
            const userList = document.getElementById('user_list');
            userList.classList.toggle('user_show');
            const arrow = dropdownMenu.querySelector('.icon-arrow-down');
            if (arrow) {
                arrow.classList.toggle('icon_rotate');
            }
        });
        return;        
    }

    if (openButton) {
        openButton.addEventListener('click', function(e) {
            e.preventDefault();
            mobileNav.classList.add('active');
            console.log('Open button clicked'); // Debug log
        });
        return;
    }

    if (closeButton) {
        closeButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Close button clicked'); // Debug log
            mobileNav.classList.remove('active');
            console.log('Active class removed, classes:', mobileNav.className); // Debug log
        });
        return;
    }

    
    if (masayaMenu && masayaList) {
        masayaMenu.addEventListener('click', function(e) {
            e.preventDefault();
            masayaList.classList.toggle('masaya_show');
            const arrow = masayaMenu.querySelector('.icon-arrow-down');
            if (arrow) {
                arrow.classList.toggle('icon_rotate');
            }
        });
    }

    // Handle user dropdown - Fixed: uncommented and cleaned up
    const userMenu = document.getElementById('user_menu');
    const userList = document.getElementById('user_list');
    
    if (userMenu && userList) {
        userMenu.addEventListener('click', function(e) {
            e.preventDefault();
            userList.classList.toggle('user_show');
            const arrow = userMenu.querySelector('.icon-arrow-down');
            if (arrow) {
                arrow.classList.toggle('icon_rotate');
            }
        });
    }

    // Handle clicking outside to close menu
    if (mobileNav) {
        mobileNav.addEventListener('click', function(e) {
            if (e.target === mobileNav) {
                console.log('Background clicked'); // Debug log
                mobileNav.classList.remove('active');
            }
        });
    }

    // Also try alternative selectors for close button
    const xmarkIcon = document.querySelector('.xmark-icon');
    if (xmarkIcon && mobileNav) {
        xmarkIcon.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('X mark icon clicked'); // Debug log
            mobileNav.classList.remove('active');
        });
    }
});
</script>
