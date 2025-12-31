@inject('siteSetting', 'App\Models\GeneralSetting')
@php
    $siteSetting = $siteSetting->where('category', 'site_settings')->first();
@endphp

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
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.02);
        }

        100% {
            transform: scale(1);
        }
    }
</style>
<script>
    function dismissBirthday() {
        document.getElementById('birthdayNotification').style.display = 'none';
    }
</script>
<header class="main_header_area">
    @if ($showBirthdayNotification ?? false)
        <div class="alert alert-success alert-dismissible fade show birthday-notification" role="alert"
            id="birthdayNotification">{{ $birthdayNotification }}
            <button type="button" class="btn-close" aria-label="Close" onclick="dismissBirthday()"></button>
        </div>
    @endif
    <div class="header_menu" id="header_menu" style="z-index: 0">
        <nav class="navbar navbar-default">
            <div class="container">
                <div class="navbar-flex d-flex align-items-center justify-content-between w-100 py-2">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header d-flex">
                        <a class="navbar-brand" href="/">
                            @if ($siteSetting && isset($siteSetting->payload['header_light_logo']))
                                {{-- Dynamic logo from Wasabi storage - no WebP conversion needed --}}
                                <img src="{{ getImageResource($siteSetting->payload['header_light_logo']) }}"
                                    class="img-fluid" alt="Masaya Trip Logo" style="height: 3.7rem" loading="lazy"
                                    fetchpriority="low">
                            @else
                                {{-- Static logo - use WebP with fallback --}}
                                <x-webp-image src="images/masaya-logo.png" alt="Masaya Trip Logo" class="img-fluid"
                                    style="height: 3.7rem" loading="lazy" fetchpriority="low" />
                            @endif
                        </a>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav custom-nav-item" id="responsive-menu">
                            <li><a href="/">{{ __('messages.home') }}</a></li>
                            <li>
                                <a
                                    href="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}">{{ __('messages.hotel') }}</a>
                            </li>
                            <li>
                                <a href="/listDestination">{{ __('messages.destination') }}</a>
                            </li>
                            <li>
                                <a
                                    href="{{ Module::has('Tours') ? '/tours' : '/listTour' }}">{{ __('messages.tour') }}</a>
                            </li>
                            {{--                            <li><a href="/listVisa">{{ __('messages.visa') }}</a></li> --}}
                            <li><a href="/dining">{{ __('messages.dining') }}</a></li>
                            <li>
                                <a
                                    href="{{ route('customer.transportation.wizard') }}">{{ __('messages.transportation') }}</a>
                            </li>
                            <!-- <li class="submenu dropdown">
                                <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center"
                                   data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    {{ __('messages.masaya_plus') }}
                                    <i class="icon-arrow-down" aria-hidden="true"></i>
                                </a>
                                <ul class="dropdown-menu text-center p-3">
                                    <li>
                                        <a href="/eSim">{{ __('messages.esim') }}</a>
                                    </li>
                                    <li>
                                        <a href="/insurances">{{ __('messages.insurances') }}</a>
                                    </li>
                                    
                                </ul>
                            </li> -->
                            <li><a href="/coupons-and-deals">{{ __('messages.coupons') }}</a></li>
                            <li><a href="/community">{{ __('messages.community') }}</a></li>
                            <li><a href="/membership">{{ __('messages.membership') }}</a></li>
                            {{--                            <li> --}}
                            {{--                                <div class="d-flex align-items-center gap-2" style="height: 1.5rem;"> --}}
                            {{--                                    <a href="#" data-bs-toggle="modal" data-bs-target="#currencySelector" --}}
                            {{--                                       class="d-flex align-items-center gap-1"> --}}
                            {{--                                        @if (empty(Session::get('currency'))) --}}
                            {{--                                            <p class="mb-0">PHP</p> --}}
                            {{--                                        @else --}}
                            {{--                                            <p class="mb-0">{{ Session::get('currency') }}</p> --}}
                            {{--                                        @endif --}}
                            {{--                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" --}}
                            {{--                                             stroke-width="1.5" stroke="currentColor" width="14"> --}}
                            {{--                                            <path stroke-linecap="round" stroke-linejoin="round" --}}
                            {{--                                                  d="m19.5 8.25-7.5 7.5-7.5-7.5"/> --}}
                            {{--                                        </svg> --}}

                            {{--                                    </a> --}}
                            {{--                                </div> --}}
                            {{--                            </li> --}}
                            <li class="submenu dropdown ">
                                <a href="#" class="dropdown-toggle d-flex align-items-center block "
                                    data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                    <div class="d-flex rounded tw-bg-pink-100  px-2 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" width="20" height="20"
                                            class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                                        </svg>

                                        <span class="mx-1">|</span>
                                        {{ session()->get('currency') ?? 'PHP' }}
                                    </div>
                                    {{--                                    @if (empty(Session::get('locale'))) --}}
                                    {{--                                        <img src="{{ asset('assets/blade-flags/resources/svg/language-en.svg') }}" --}}
                                    {{--                                             height="14" width="19" style="object-fit: cover" alt="selected language"/> --}}
                                    {{--                                    @else --}}
                                    {{--                                        <img --}}
                                    {{--                                            src="{{ asset('assets/blade-flags/resources/svg/language-' . Session::get('locale') . '.svg') }}" --}}
                                    {{--                                            height="14"  width="19" style="object-fit: cover" --}}
                                    {{--                                            alt="selected language"/> --}}
                                    {{--                                    @endif --}}
                                    {{--                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" --}}
                                    {{--                                         stroke-width="1.5" stroke="currentColor" width="14"> --}}
                                    {{--                                        <path stroke-linecap="round" stroke-linejoin="round" --}}
                                    {{--                                              d="m19.5 8.25-7.5 7.5-7.5-7.5"/> --}}
                                    {{--                                    </svg> --}}
                                </a>
                                <ul style="width: 600px !important; left: -500px !important;"
                                    class="dropdown-menu tw-w-[200px] text-center p-3">
                                    <li>
                                        <livewire:preference::preference />
                                    </li>
                                </ul>
                            </li>

                            @if (Auth::user())
                                <li class="submenu dropdown d-block d-xl-none">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                        aria-haspopup="true" aria-expanded="false">
                                        {{ Auth::user()->firstName }} {{ Auth::user()->lastName }}
                                        <i class="icon-arrow-down" aria-hidden="true"></i></a>
                                    <ul class="dropdown-menu  text-center">
                                        <li class="submenu dropdown">
                                            <a href="/profile">{{ __('messages.profile') }}</a>
                                        </li>
                                        <li class="submenu dropdown">
                                            <a href="/masayaPoints">{{ __('messages.masaya_points') }}</a>
                                        </li>

                                        <li class="submenu dropdown">
                                            <a href="/listBooking">{{ __('messages.my_bookings') }}</a>
                                        </li>

                                        <li class="submenu dropdown">
                                            <a href="/me/logout">{{ __('messages.logout') }}</a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li class="submenu dropdown d-block d-xl-none">
                                    {{--                                    <button class="custom-nav-item bg-transparent" data-bs-toggle="modal" data-bs-target="#registerModal"> --}}
                                    {{--                                        Sign up --}}
                                    {{--                                    </button> --}}
                                    <a class="custom-nav-item bg-transparent" href="/register">
                                        {{ __('messages.sign_up') }}
                                    </a>

                                </li>
                                <li class="submenu dropdown d-block d-xl-none">
                                    <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">
                                        {{ __('messages.login') }}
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
                            @if (Auth::user()->isSuperAdmin() || Auth::user()->isDiningAdmin() || Auth::user()->isHotelAdmin())
                                <ul class="nav navbar-nav" id="responsive-menu">
                                    <li class="submenu dropdown">
                                        <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center"
                                            data-toggle="dropdown" role="button" aria-haspopup="true"
                                            aria-expanded="false">
                                            <div class="d-flex flex-column">
                                                <div>
                                                    {{ Auth::user()->firstName }},
                                                    {{ Auth::user()->lastName }}
                                                </div>
                                            </div>
                                            {{--                                        <i class="icon-arrow-down" aria-hidden="true"></i></a> --}}
                                            <ul class="dropdown-menu text-center p-3">
                                                <li>
                                                    @if (Auth::user()->isDiningAdmin())
                                                        <a
                                                            href="/dining/partner">{{ __('messages.partner_dashboard') }}</a>
                                                    @else
                                                        <a href="/dashboard">{{ __('messages.admin_dashboard') }}</a>
                                                    @endif
                                                    <a href="/me/logout">{{ __('messages.sign_out') }}</a>
                                                </li>
                                            </ul>
                                        </a>
                                    </li>
                                </ul>
                            @else
                                <ul class="nav navbar-nav" id="responsive-menu">
                                    <li class="submenu dropdown">
                                        <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center"
                                            data-toggle="dropdown" role="button" aria-haspopup="true"
                                            aria-expanded="false">
                                            <div class="d-flex flex-column">
                                                <div>
                                                    {{ Auth::user()->firstName }},
                                                    {{ Auth::user()->lastName }}
                                                </div>
                                                @if (count(auth()->user()->membership_plan))
                                                    <div class="d-flex">
                                                        <div style="display: flex; border: 1px solid #f614cd; border-radius: 4px"
                                                            class="tw-flex tw-gap-x-1 tw-items-center tw-border   tw-rounded  tw-border-[#f614cd]">
                                                            @php
                                                                $fileLocation = asset(
                                                                    '/assets/images/plans/' .
                                                                        trim(
                                                                            strtolower(
                                                                                auth()->user()->membership_plan[0]
                                                                                    ->name,
                                                                            ),
                                                                        ) .
                                                                        '.png',
                                                                );
                                                                $headers = @get_headers($fileLocation);
                                                            @endphp
                                                            @if ($headers && strpos($headers[0], '200'))
                                                                <div style="padding-left: 5px; padding-right: 5px"
                                                                    class="tw-px-1">
                                                                    <img style="height: 15px;"
                                                                        src="{{ asset('/assets/images/plans/' . strtolower(trim(ucfirst(strtolower(auth()->user()->membership_plan[0]->name)))) . '.png') }}">
                                                                </div>
                                                                <div style="clip-path: polygon(10% 0%, 100% 0%, 100% 100%, 0% 100%); background-color: #f614cd; color: white; padding-left: 15px; padding-right: 10px"
                                                                    class="tw-bg-[] tw-text-white tw-pl-4 tw-px-2">
                                                                    <small>{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display)) }}</small>
                                                                </div>
                                                            @else
                                                                <div style="background-color: #f614cd; color: white; padding-left: 15px; padding-right: 10px"
                                                                    class="tw-bg-[] tw-text-white tw-pl-4 tw-px-2">
                                                                    <small>{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display)) }}</small>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            {{--                                        <i class="icon-arrow-down" aria-hidden="true"></i></a> --}}
                                            <ul style="margin-top: 10px" class="dropdown-menu profile text-center">
                                                <li>
                                                    <div style="width: 450px;"
                                                        class="tw-bg-[#F8F9FA] p-4 d-flex flex-column">
                                                        <div>
                                                            <p class="tw-text-2xl fs-4 tw-text-slate-900">
                                                                {{ auth()->user()->lastName }}
                                                                , {{ auth()->user()->firstName }}</p>
                                                            <div class="d-flex align-items-center fs-6 gx-2">
                                                                @if (isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan))
                                                                    {{--                            <img style="height: 20px" src="{{asset('assets/images/plans/'.strtolower(auth()->user()->membership_plan[0]->name).'.png')}}" class="tw-mr-2"> --}}
                                                                    <span
                                                                        class="me-1">{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display)) }}</span>
                                                                    |
                                                                @endif
                                                                <span
                                                                    class="ms-1">{{ auth()->user()->membership_number }}</span>
                                                            </div>

                                                        </div>

                                                        <div class="row">
                                                            @if (isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan))
                                                                <div class="col">
                                                                    <div class="row mt-3">
                                                                        <div class="col-6">
                                                                            <p
                                                                                class="tw-text-slate-900 fs-5  tw-text-xl">
                                                                                Masaya
                                                                                Points</p>
                                                                            <p style="color: black"
                                                                                class="tw-text-2xl bold fs-4 tw-font-semibold tw-text-slate-900">
                                                                                {{ number_format(auth()->user()->available_masaya_points ?? 0) }}
                                                                            </p>
                                                                        </div>
                                                                        {{-- <div class="col-6">
                                                                    <p class="tw-text-slate-900 fs-5  t tw-text-xl">Epic
                                                                        Points</p>
                                                                    <p style="color: black"
                                                                       class="tw-text-2xl bold tw-font-semibold fs-4 tw-text-slate-900">
                                                                        0</p>
                                                                </div> --}}
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            <div class="col">
                                                                <a style="text-decoration: underline !important;"
                                                                    href="/membership/my-account"
                                                                    class="tw-text-pink-400 tw-underline">Account
                                                                    overview </a>
                                                            </div>
                                                        </div>
                                                        <hr class="my-2">
                                                        <div>
                                                            <p class="tw-text-2xl fs-5 tw-text-slate-900">My account
                                                            </p>
                                                        </div>
                                                        <div class="my-2 row p-0">
                                                            @if (isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan))
                                                                <div class="col-6">

                                                                    <a style="text-decoration: underline !important;"
                                                                        href="/membership/my-account#masaya-points"
                                                                        class="tw-text-pink-400">Masaya Points</a>

                                                                </div>
                                                                <div class="col-6">

                                                                    {{-- <a style="text-decoration: underline !important;" href="#"
                                                               class="tw-text-pink-400 ">Epic
                                                                Points</a> --}}

                                                                </div>
                                                            @endif
                                                            <div class="col-12">

                                                                <a style="text-decoration: underline !important;"
                                                                    href="/membership/my-account#bookings"
                                                                    class="tw-text-pink-400 tw-underline">Latest
                                                                    transactions</a>

                                                            </div>
                                                            <div class="col-12 mt-3">

                                                                <a style="text-decoration: underline !important;"
                                                                    href="/me/logout"
                                                                    class="tw-text-pink-400 tw-underline">Sign
                                                                    out</a>

                                                            </div>

                                                        </div>

                                                    </div>
                                                </li>
                                                {{--                                        <li> --}}
                                                {{--                                            <a href="/profile">{{ $masaya->translate('Profile') }}</a> --}}
                                                {{--                                        </li> --}}
                                                {{--                                        <li> --}}
                                                {{--                                            <a href="/masayaPoints">{{ $masaya->translate('Masaya Points') }}</a> --}}
                                                {{--                                        </li> --}}
                                                {{--                                        <li> --}}
                                                {{--                                            <a href="/listBooking">{{ $masaya->translate('My Bookings') }}</a> --}}
                                                {{--                                        </li> --}}
                                                {{--                                        <li> --}}
                                                {{--                                            <a href="/me/logout">{{ $masaya->translate('Logout') }}</a> --}}
                                                {{--                                        </li> --}}
                                            </ul>
                                        </a>
                                    </li>
                                </ul>
                            @endif
                        @else
                            {{-- <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                class="nir-btn white me-3">
                                <i class="icon-user"></i>
                                {{ $masaya->translate('Login/Register') }}
                            </a> --}}
                            <div class="d-flex align-items-center gap-3">

                                {{--                                <button class="custom-nav-item bg-transparent" data-bs-toggle="modal" data-bs-target="#registerModal"> --}}
                                {{--                                    Sign up --}}
                                {{--                                </button> --}}
                                <a class="custom-nav-item bg-transparent" href="/register">
                                    {{ __('messages.sign_up') }}
                                </a>
                                <button class="custom-nav-button bg-theme px-2 rounded" data-bs-toggle="modal"
                                    data-bs-target="#loginModal">
                                    {{ __('messages.login') }}
                                </button>
                            </div>
                        @endif
                        {{-- <a href="#" class="nir-btn white">Book Now</a> --}}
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
    @include('customer.components.mobileNavigation')
    <!-- Navigation Bar Ends -->
</header>
