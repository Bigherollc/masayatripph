@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Destinations')
@section('customPageCSS')
    <style>
        .headerBg {
            position: relative;
            background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;

        }


        .header-content {
            max-width: 600px;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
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

        .carousel-caption {
            z-index: 1 !important;
        }


        .custom-truncated {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            text-overflow: ellipsis;
            white-space: normal;
        }

        .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .tour-icon {
            width: 3rem;
        }

        .custom-offcanvas {
            width: 100%;
            max-width: 720px;
        }

        .tour-btn {
            transition: all 300ms ease-in-out;
            border: 1px solid rgb(229, 229, 229);
        }

        .tour-btn:hover {
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
            border: 1px solid rgb(255, 255, 255);
        }

        .tour-icon {
            pointer-events: none;
            /* Prevent dragging */
        }

        .tour-title {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            /* Prevent text selection */
        }

        .accordion-button:not(.collapsed) {
            background-color: transparent;
        }

        .accordion-button:hover,
        .accordion-button:focus {
            background-color: transparent;
            box-shadow: none;
        }

        .accordion-button {
            border: none;
        }

        .custom-sm-card {
            font-size: 14px;
            background: #d7ffe2;
            color: #169100;
            padding: 1px 6px;
            border-radius: 6px;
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

        .scroll-container {
            position: relative;
            width: 100%;
            overflow: hidden;

        }

        .scroll-row {
            overflow-x: auto;
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
            scroll-behavior: smooth;
        }

        .scroll-row::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }

        .scroll-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            background-color: rgba(255, 255, 255, 0.9);
            border: 1px solid #dee2e6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .prev-btn {
            top: 11.5rem;
            right: 5rem;
        }

        .next-btn {
            top: 11.5rem;
            right: 2rem;
        }

        .scroll-btn:hover {
            background-color: rgba(255, 255, 255, 1);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        }


        /* Hide buttons when no scroll is needed */
        @media (min-width: 992px) {
            .scroll-container:not(.has-scroll) .scroll-btn {
                display: none;
            }
        }
    </style>
@endsection
@section('content')
    <div class="position-relative d-flex justify-content-center">
        <div id="list-visa-header" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($destination['images'] as $index => $image)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="5000">
                        <div class="cover-image-main" style="background-image: url('{{ asset($image) }}');">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="position-absolute bottom-0 container text-white mb-3">
            <div class="header-content">
                {{-- <p class="mb-0">{{ Request::get('destination') }}</p> --}}
                <a href="/listDestination" class="text-white pb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" width="20">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                    </svg>

                    {{ $masaya->translate('Back') }}</a>
                <div class="fs-1 fw-bold ">{{ $destination['country'] }}</div>
            </div>
        </div>

    </div>

    <div class="container my-3">
        {{-- <div class="row g-3">
            <div class="col-6 col-md-3 col-lg-2 px-2">
                <button type="button" data-bs-toggle="offcanvas" data-bs-target="#aboutManilaOffCanvas" aria-controls="aboutManilaOffCanvas"
                    class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                    <img src="{{ asset('images/tour/location.svg') }}" class="tour-icon" alt="location">
                    <div class="one-truncated"> About {{ Request::get('destination') }}</div>
                </button>
            </div>
            <div class="col-6 col-md-3 col-lg-2 px-2">
                <a href="#tours" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                    <img src="{{ asset('images/tour/travel.svg') }}" class="tour-icon" alt="Travel">

                    <div class="text-dark one-truncated">
                        Tours
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3 col-lg-2 px-2">
                <a href="#hotels" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                    <img src="{{ asset('images/tour/hotel.svg') }}" class="tour-icon" alt="Hotel">
                    <div class="text-dark one-truncated">
                        Hotels
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3 col-lg-2 px-2">
                <a href="/listTransportation" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                    <img src="{{ asset('images/tour/transportation.svg') }}" class="tour-icon" alt="transportation">
                    <div class="text-dark one-truncated">
                        Transportations
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3 col-lg-2 px-2">
                <a href="/dining" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                    <img src="{{ asset('images/tour/food.svg') }}" class="tour-icon" alt="Dining">
                    <div class="text-dark one-truncated">
                        Dining
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3 col-lg-2 px-2">
                <a href="/listVisa" class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                    <img src="{{ asset('images/tour/visa.svg') }}" class="tour-icon" alt="visa">
                    <div class="text-dark one-truncated">
                        Visa
                    </div>
                </a>
            </div>
        </div> --}}
        <div class="scroll-container position-relative">

            <div class="row g-3 py-3 flex-nowrap scroll-row">
                <div class="col-12 col-lg-4 px-2">
                    <button type="button" data-bs-toggle="offcanvas" data-bs-target="#aboutManilaOffCanvas"
                        aria-controls="aboutManilaOffCanvas"
                        class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                        <img src="{{ asset('images/tour/location.svg') }}" class="tour-icon" alt="location">
                        <div class="one-truncated"> {{ $masaya->translate('About') }}
                            {{ $masaya->translate(Request::get('destination')) }}
                        </div>
                    </button>
                </div>
                <div class="col-12 col-lg-4 px-2">
                    <a href="#tours"
                        class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                        <img src="{{ asset('images/tour/travel.svg') }}" class="tour-icon" alt="Travel">
                        <div class="text-dark one-truncated">{{ $masaya->translate('Tours') }}</div>
                    </a>
                </div>
                <div class="col-12 col-lg-4 px-2">
                    <a href="#hotels"
                        class="tour-btn custom-font-h5 d-flex flex-column align-items-center justify-content-center gap-2 bg-white rounded w-100 py-3 ">
                        <img src="{{ asset('images/tour/hotel.svg') }}" class="tour-icon" alt="Hotel">
                        <div class="text-dark one-truncated">{{ $masaya->translate('Hotels') }}</div>
                    </a>
                </div>

            </div>
        </div>
        <button class="btn scroll-btn prev-btn" onclick="scrollContent('left')" aria-label="Previous">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="btn scroll-btn next-btn" onclick="scrollContent('right')" aria-label="Next">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
    {{-- About Offcanvas get nalang ung id ng destination then lagay nalang dito sa id ng offcanvas eg:about{{destination->id}}OffCanvas same sa about button sa taas --}}
    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="aboutManilaOffCanvas"
        aria-labelledby="aboutManilaOffCanvasLabel">
        <div class="offcanvas-header d-flex align-items-center">
            <div class="fs-5 custom-font-h5 text-dark" class="offcanvas-title" id="aboutManilaOffCanvasLabel">
                {{ $masaya->translate('What to know before visiting') }} {{ $destination['country'] }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="text-dark custom-font-h5 mb-2">General
                {{ $masaya->translate('Info') }}</div>
            <p class="custom-font-h6">{{ $masaya->translate($destination['description']) }}</p>
            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        {{ $masaya->translate('Time Zone') }}
                    </div>
                    <div class="fs-5 custom-font-h5 text-dark">
                        {{ $destination['timezone'] }}
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        {{ $masaya->translate('Currency') }}</div>
                    <div class="fs-5 custom-font-h5 text-dark">
                        {{ $destination['currency'] }}
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        {{ $masaya->translate('Languages') }}
                    </div>
                    @foreach ($destination['languages'] as $language)
                        <div class="fs-5 custom-font-h5 text-dark">
                            {{ $language }}
                        </div>
                    @endforeach


                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">{{ $masaya->translate('Best Time To Visit') }}
                    </div>
                    @foreach ($destination['bestTimeVisit'] as $visit)
                        <div class="mb-1">
                            <div class="fs-5 custom-font-h5 text-dark lh-1">
                                {{ $visit['date'] }}
                            </div>
                            <div class="custom-font-h6">
                                {{ $masaya->translate($visit['title']) }}
                            </div>
                        </div>
                    @endforeach

                    {{-- <div class="mb-1">
                        <div class="fs-5 custom-font-h5 text-dark lh-1">
                            Jun</div>
                        <div class="custom-font-h6">Bailes de
                            los Arcos</div>
                    </div> --}}
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="custom-font-h6 theme mb-1">
                        {{ $masaya->translate('Recommended Trip Duration') }}</div>
                    <div class="fs-5 custom-font-h5 text-dark">
                        {{ $destination['tripDuration'] }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Hotels --}}
    @if (count($hotels) > 0)
        <section class="trending">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ $masaya->translate('Best Places to Stay in') }}
                                <b class="theme"> {{ $masaya->translate(Request::get('destination')) }}</b>
                            </div>
                            <p>
                                {{ $masaya->translate('Book the best hotel rooms for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                unparalleled comfort and luxury.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                Your perfect stay awaits!') }}
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider" id="hotels">
                    @foreach ($hotels as $hotel)
                        @if ($hotel->country == Request::get('destination') || $hotel->city == Request::get('destination'))
                            <div class="px-2">
                                <div class="trend-item rounded border box-shadow">
                                    <a href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ $hotel->slug }}">
                                        <div class="trend-image position-relative">
                                            <div class="card-bg-img"
                                                style="background-image: url('{{ getImageResource($hotel->hotelImage[0]->imagePath) }}')">
                                            </div>
                                            <div class="color-overlay">
                                            </div>
                                        </div>
                                    </a>
                                    <div class="trend-content p-3 position-relative">


                                        <div class="d-flex flex-column">
                                            <small class="theme text-truncate"> @autotransCity($hotel->city),
                                                @autotransCountry($hotel->country)</small>
                                            <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                                href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ $hotel->slug }}">
                                                {{ $masaya->translate($hotel->hotelName) }} </a>
                                        </div>

                                        <div class="tooltip-main d-flex align-items-center mb-1">
                                            <div class="rating">
                                                <span
                                                    class="fa fa-star {{ $hotel->starRating >= 1 ? 'checked' : '' }}"></span>
                                                <span
                                                    class="fa fa-star {{ $hotel->starRating >= 2 ? 'checked' : '' }}"></span>
                                                <span
                                                    class="fa fa-star {{ $hotel->starRating >= 3 ? 'checked' : '' }}"></span>
                                                <span
                                                    class="fa fa-star {{ $hotel->starRating >= 4 ? 'checked' : '' }}"></span>
                                                <span
                                                    class="fa fa-star {{ $hotel->starRating >= 5 ? 'checked' : '' }}"></span>
                                            </div>
                                            <div class="tooltip-content border">
                                                {{ __('messages.star_property', ['rating' => $hotel->starRating]) }}
                                            </div>
                                        </div>

                                        @if (count($hotel->room) > 0)
                                            <div class="d-flex flex-column gap-1">
                                                <small class="mt-3"
                                                    style="font-size:12px">{{ __('messages.from') }}</small>
                                                <div class="tooltip-main">
                                                    <div class="fs-6 lh-1 fw-bold theme">
                                                        {{ $masaya->convert($hotel->room[0]['price']) }} /
                                                        {{ number_format($hotel->room[0]['masayaPoints']) }} pts</div>
                                                    <div class="tooltip-content border">
                                                        {{ __('messages.use_masaya_points', ['points' => number_format($hotel->room[0]['masayaPoints'])]) }}
                                                        @if (Auth::user())
                                                            <a href="/masayaPoints"
                                                                class="fw-bold theme">{{ __('messages.buy_masaya_points') }}</a>.
                                                        @else
                                                            <a href="#" data-bs-toggle="modal"
                                                                data-bs-target="#loginModal"
                                                                class="fw-bold theme">{{ __('messages.login_to_purchase') }}</a>.
                                                        @endif
                                                    </div>
                                                </div>
                                                <small class=""
                                                    style="font-size:12px">{{ __('messages.per_night') }}</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>
                @if (count($hotels) >= 6)
                    <div class="float-end p-3">

                        <a href="/hotels?destination={{ Request::get('destination') }}&startDate={{ date('Y-m-d') }}">
                            {{ __('messages.see_more') }}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @endif


            </div>
        </section>
    @endif

    {{-- Tours --}}
    <section class="trending">
        @if (count($tours) > 0)
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ $masaya->translate('Best') }}
                                <b class="theme">{{ $masaya->translate('Tours') }}</b>
                                in {{ $masaya->translate(Request::get('destination')) }}
                            </div>
                            <p>
                                {{ $masaya->translate('Book the best hotel rooms for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                unparalleled comfort and luxury.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                Your perfect stay awaits!') }}
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider" id="tours">

                    @foreach ($tours as $voucher)
                        <div class="px-2">
                            <div class="trend-item rounded border box-shadow">
                                <a
                                    href="{{ Module::has('Tours') ? '/tours' : '/tourDetail' }}/{{ $voucher->travelPackage->slug }}">
                                    <div class="trend-image position-relative">
                                        @if (count($voucher->voucherImage) > 0)
                                            <div class="card-bg-img"
                                                style="background-image: url('{{ getImageResource($voucher->voucherImage[0]->imagePath) }}')">
                                            </div>
                                        @else
                                            <div class="card-bg-img"
                                                style="background-image: url('/images/masaya-favicon.png')"></div>
                                        @endif
                                        <div class="color-overlay">
                                        </div>
                                    </div>
                                </a>
                                <div class="trend-content p-3 position-relative">

                                    <div class="d-flex flex-column mb-1">
                                        <small class="theme text-truncate"> {{ $voucher->city }},
                                            {{ $voucher->country }}</small>
                                        <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                            href="{{ Module::has('Tours') ? '/tours' : '/tourDetail' }}/{{ $voucher->travelPackage->slug }}">
                                            @autotransHotel(trim($voucher->voucherName))</a>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        <div class="custom-sm-card">
                                            {{ __('messages.valid_until') }}
                                            {{ date('F j, Y', strtotime($voucher->validUntil)) }}
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-1">
                                        <small style="font-size:12px">{{ __('messages.from') }}</small>
                                        <div class="tooltip-main">
                                            <div class="fs-6 lh-1 fw-bold theme">
                                                {{ $masaya->convert($voucher->price) }} /
                                                {{ number_format($voucher->masayaPoints) }} pts</div>
                                            <div class="tooltip-content border">
                                                {{ __('messages.use_masaya_points', ['points' => number_format($voucher->masayaPoints)]) }}
                                                @if (Auth::user())
                                                    <a href="/masayaPoints"
                                                        class="fw-bold theme">{{ __('messages.buy_masaya_points') }}</a>.
                                                @else
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                                        class="fw-bold theme">{{ __('messages.login_to_purchase') }}</a>.
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                @if (count($tours) >= 6)
                    <div class="float-end p-3">
                        <a
                            href="{{ Module::has('Tours') ? '/tours' : '/listTour' }}?location={{ Request::get('destination') }}">
                            {{ __('messages.see_more') }}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </section>


    {{-- Restaurant --}}
    <section class="trending">
        @if (count($dinings) > 0)
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ $masaya->translate('Best') }}
                                <b class="theme">{{ $masaya->translate('Dinings') }}</b>
                                in {{ $masaya->translate(Request::get('destination')) }}
                            </div>
                            <p>
                                {{ $masaya->translate('Book the best restaurants in') }}
                                {{ $masaya->translate(Request::get('destination')) }}
                                {{ $masaya->translate('for every taste. Great food is waiting for you!') }}
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider" id="dinings">

                    @foreach ($dinings as $dining)
                        @if ($dining->vouchers->count() > 0)
                            <div class="px-2">
                                <div class="trend-item rounded border box-shadow">
                                    <a href="/dining/restaurant/{{ $dining->slug }}">
                                        <div class="trend-image position-relative">
                                            @if (count($dining->featuredImage) > 0)
                                                <div class="card-bg-img"
                                                    style="background-image: url('{{ getImageResource($dining->featuredImage->first()->path) }}')">
                                                </div>
                                            @else
                                                <div class="card-bg-img"
                                                    style="background-image: url('/images/masaya-favicon.png')"></div>
                                            @endif
                                            <div class="color-overlay">
                                            </div>
                                        </div>
                                    </a>
                                    <div class="trend-content p-3 position-relative">

                                        <div class="d-flex flex-column mb-1">
                                            <small class="theme text-truncate"> @autotransCity($dining->city),
                                                @autotransCountry($dining->country->name)</small>
                                            <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                                href="/dining/restaurant/{{ $dining->slug }}">
                                                @autotransHotel(trim($dining->name))</a>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <div class="custom-sm-card">
                                                {{ __('messages.valid_until') }}
                                                {{ date('F j, Y', strtotime($dining->vouchers->first()->validity_to)) }}
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <small style="font-size:12px">{{ __('messages.from') }}</small>
                                            <div class="tooltip-main">
                                                <div class="fs-6 lh-1 fw-bold theme">
                                                    {{ $masaya->convert($dining->vouchers->first()->selling_price) }} /
                                                    {{ number_format($dining->vouchers->first()->masaya_points) }} pts
                                                </div>
                                                <div class="tooltip-content border">
                                                    {{ __('messages.use_masaya_points', ['points' => number_format($dining->vouchers->first()->masaya_points)]) }}
                                                    @if (Auth::user())
                                                        <a href="/masayaPoints"
                                                            class="fw-bold theme">{{ __('messages.buy_masaya_points') }}</a>.
                                                    @else
                                                        <a href="#" data-bs-toggle="modal"
                                                            data-bs-target="#loginModal"
                                                            class="fw-bold theme">{{ __('messages.login_to_purchase') }}</a>.
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>
                @if (count($dinings) >= 6)
                    <div class="float-end p-3">
                        <a href="/dining?location={{ Request::get('destination') }}">
                            {{ __('messages.see_more') }}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" width="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- <section>
        <div class="container">
            <div class="fs-2 mb-3 text-dark">
                <b class="theme">FAQs</b>
                about {{ $destination['country'] }}
            </div>
            <div class="accordion " id="FAQs">
                <div class="accordion-item">
                    <div class="accordion-header">
                        <button class="accordion-button text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBeforeApplicationOne" aria-expanded="true"
                            aria-controls="collapseBeforeApplicationOne">
                            Lorem ipsum dolor sit amet.
                        </button>
                    </div>
                    <div id="collapseBeforeApplicationOne" class="accordion-collapse collapse show" data-bs-parent="#FAQs">
                        <div class="accordion-body">
                            <p class="custom-font-h6 mb-2">
                                Lorem ipsum, dolor sit amet
                                consectetur adipisicing elit.
                                Pariatur omnis similique quis
                                dignissimos dicta, illo enim
                                recusandae modi accusamus sunt?
                            </p>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-header">
                        <button class="accordion-button collapsed text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDuringApplicationTwo"
                            aria-expanded="false" aria-controls="collapseDuringApplicationTwo">
                            Lorem ipsum dolor sit amet.
                        </button>
                    </div>
                    <div id="collapseDuringApplicationTwo" class="accordion-collapse collapse" data-bs-parent="#FAQs">
                        <div class="accordion-body">
                            <p class="custom-font-h6 mb-2">
                                Lorem ipsum, dolor sit amet
                                consectetur adipisicing elit.
                                Pariatur omnis similique quis
                                dignissimos dicta, illo enim
                                recusandae modi accusamus sunt?
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

@endsection

@section('jsPlugin')
    <script src="{{ asset('customer/js/plugin.js') }}"></script>
@endsection

@section('customPageJS')
    <script>
        function scrollContent(direction) {
            const container = document.querySelector('.scroll-row');
            const scrollAmount = container.offsetWidth / 2;

            if (direction === 'left') {
                container.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            } else {
                container.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }

            // Update button visibility
            updateScrollButtons();
        }

        function updateScrollButtons() {
            const container = document.querySelector('.scroll-row');
            const scrollContainer = document.querySelector('.scroll-container');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');

            // Check if scrolling is possible
            const canScrollLeft = container.scrollLeft > 0;
            const canScrollRight = container.scrollLeft < (container.scrollWidth - container.clientWidth);

            // Add/remove has-scroll class
            if (container.scrollWidth > container.clientWidth) {
                scrollContainer.classList.add('has-scroll');
            } else {
                scrollContainer.classList.remove('has-scroll');
            }

            // Update button visibility
            prevBtn.style.display = canScrollLeft ? 'flex' : 'none';
            nextBtn.style.display = canScrollRight ? 'flex' : 'none';



        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            updateScrollButtons();

            // Update on resize
            window.addEventListener('resize', updateScrollButtons);

            // Update on scroll
            document.querySelector('.scroll-row').addEventListener('scroll', updateScrollButtons);
        });
    </script>
@endsection
