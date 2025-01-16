@inject('masaya', 'App\Services\MasayaServices')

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
</style>
<header class="main_header_area">

    <div class="header_menu" id="header_menu" style="z-index: 0">
        <nav class="navbar navbar-default">
            <div class="container">
                <div class="navbar-flex d-flex align-items-center justify-content-between w-100 py-2">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header d-flex">
                        <a class="navbar-brand" href="/">
                            <img src="{{ asset('images/masaya-logo.png') }}" class="img-fluid" alt="image" style="height: 3.7rem">
                        </a>
                    </div>                  
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav custom-nav-item" id="responsive-menu">
                            <li><a href="/">{{ $masaya->translate('Home') }}</a></li>
                            <li><a href="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}">{{ $masaya->translate('Hotel') }}</a></li>
                            <li>
                                <a href="/listDestination">{{ $masaya->translate('Destination') }}</a>
                            </li>
                            <li>
                                <a href="/listTour">{{ $masaya->translate('Tours') }}</a>
                            </li>
                            <li><a href="/listVisa">{{ $masaya->translate('Visa') }}</a></li>
                            <li><a href="/listDining">{{ $masaya->translate('Dining') }}</a></li>
                            <li class="submenu dropdown">
                                <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    Masaya Plus
                                    <i class="icon-arrow-down" aria-hidden="true"></i>
                                </a>
                                <ul class="dropdown-menu text-center">
                                    <li>
                                        <a href="/eSim">{{ $masaya->translate('eSim') }}</a>
                                    </li>
                                    <li>
                                        <a href="/insurances">{{ $masaya->translate('Insurances') }}</a>
                                    </li>
                                    <li>
                                        <a href="/listTransportation">{{ $masaya->translate('Car Rentals') }}</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="/community">{{ $masaya->translate('Community') }}</a></li>
                            <li><a href="/membership">{{ $masaya->translate('Membership') }}</a></li>
                            <li>
                                <div class="d-flex align-items-center gap-2" style="height: 1.5rem;">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#currencySelector" class="d-flex align-items-center gap-1">
                                        @if (empty(Session::get('currency')))
                                            <p class="mb-0">PHP</p>
                                        @else
                                            <p class="mb-0">{{ Session::get('currency') }}</p>
                                        @endif
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="14">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>

                                    </a>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#languageSelector" class="d-flex align-items-center gap-1">
                                        @if (empty(Session::get('language')))
                                            <img src="{{ asset('assets/blade-flags/resources/svg/language-en.svg') }}" height="14" style="object-fit: cover" alt="selected language" />
                                        @else
                                            <img src="{{ asset('assets/blade-flags/resources/svg/language-' . Session::get('language') . '.svg') }}" height="14" style="object-fit: cover"
                                                alt="selected language" />
                                        @endif
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="14">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </a>
                                </div>
                            </li>

                            @if (Auth::user())
                                <li class="submenu dropdown d-block d-xl-none">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        {{ Auth::user()->firstName }} {{ Auth::user()->lastName }}
                                        <i class="icon-arrow-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu text-center">
                                        <li class="submenu dropdown">
                                            <a href="/profile">{{ $masaya->translate('Profile') }}</a>
                                        </li>
                                        <li class="submenu dropdown">
                                            <a href="/masayaPoints">{{ $masaya->translate('Masaya Points') }}</a>
                                        </li>

                                        <li class="submenu dropdown">
                                            <a href="/listBooking">{{ $masaya->translate('My Bookings') }}</a>
                                        </li>

                                        <li class="submenu dropdown">
                                            <a href="/me/logout">{{ $masaya->translate('Logout') }}</a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li class="submenu dropdown d-block d-xl-none">
{{--                                    <button class="custom-nav-item bg-transparent" data-bs-toggle="modal" data-bs-target="#registerModal">--}}
{{--                                        Sign up--}}
{{--                                    </button>--}}
                                    <a class="custom-nav-item bg-transparent" href="/register">
                                        Sign up
                                    </a>

                                </li>
                                <li class="submenu dropdown d-block d-xl-none">
                                    <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal" data-bs-target="#loginModal">
                                        Login
                                    </button>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <!-- /.navbar-collapse -->
                    {{-- <div class="float-right d-flex">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#languageSelector"
                            class="px-3">
                            @if (empty(Session::get('language')))
                                <img src="{{ asset('assets/blade-flags/resources/svg/language-en.svg') }}"
                                    width="20" height="20" style="object-fit: cover" />
                            @else
                                <img src="{{ asset('assets/blade-flags/resources/svg/language-' . Session::get('language') . '.svg') }}"
                                    width="20" height="20" style="object-fit: cover" />
                            @endif
                        </a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#currencySelector"
                            class="px-3">
                            @if (empty(Session::get('currency')))
                                <p>PHP</p>
                            @else
                                <p>{{ Session::get('currency') }}</p>
                            @endif
                        </a>

                    </div> --}}
                    <div class="register-login d-flex align-items-center">
                        @if (Auth::user())
                            <ul class="nav navbar-nav" id="responsive-menu">
                                <li class="submenu dropdown">
                                    <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        {{ Auth::user()->firstName }}
                                        {{ Auth::user()->lastName }}
                                        <i class="icon-arrow-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu text-center">
                                        <li>
                                            <a href="/profile">{{ $masaya->translate('Profile') }}</a>
                                        </li>
                                        <li>
                                            <a href="/masayaPoints">{{ $masaya->translate('Masaya Points') }}</a>
                                        </li>
                                        <li>
                                            <a href="/listBooking">{{ $masaya->translate('My Bookings') }}</a>
                                        </li>
                                        <li>
                                            <a href="/me/logout">{{ $masaya->translate('Logout') }}</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        @else
                            {{-- <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                class="nir-btn white me-3">
                                <i class="icon-user"></i>
                                {{ $masaya->translate('Login/Register') }}
                            </a> --}}
                            <div class="d-flex align-items-center gap-3">

{{--                                <button class="custom-nav-item bg-transparent" data-bs-toggle="modal" data-bs-target="#registerModal">--}}
{{--                                    Sign up--}}
{{--                                </button>--}}
                                <a class="custom-nav-item bg-transparent" href="/register">
                                    Sign up
                                </a>
                                <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal" data-bs-target="#loginModal">
                                    Login
                                </button>
                            </div>
                        @endif
                        {{-- <a href="#" class="nir-btn white">Book Now</a> --}}
                    </div>


                    <div id="slicknav-mobile">
                        <button id="toggle_nav" class="slicknav_menu"><i class="fa-solid fa-bars" style="font-size: 24px; color:#F614CD; padding-right: 10px" ></i></button>
               </div>
                </div>
            </div><!-- /.container-fluid -->
        </nav>
    </div>
    @include('customer.components.mobileNavigation')
    <!-- Navigation Bar Ends -->
</header>
