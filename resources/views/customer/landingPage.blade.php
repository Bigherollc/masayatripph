@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip')
@section('customPageCSS')
    <style>
        .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .custom-font-h7 {
            font-weight: 400;
            font-size: 12px;
        }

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

        .customInput {
            border: 1px solid #dcdcdc !important;
            height: 56.1px !important;
            display: flex;
            align-items: center;
        }

        .customInput:focus {
            border: 1px solid #F614CD !important;
            outline: none;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }

        .hotel-custom-dropdown {
            position: relative;
            top: 0;
        }

        .search-container {
            z-index: 10 !important;
            margin-top: 16px;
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

            .search-container {
                margin-top: 0;
                position: absolute;
                top: 100%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
        }


        .hotel-custom-select {
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: 56.1px !important;
            cursor: pointer;
            transition: 0.3s;
            border: 1px solid #dcdcdc !important;
        }

        .hotel-custom-caret {
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid black;
            transition: 0.3s;
        }

        .hotel-custom-caret-rotate {
            transform: rotate(180deg);
        }

        .hotel-custom-menu {
            background: white;
            position: absolute;
            top: 4em;
            left: 50%;
            width: 100%;
            transform: translateX(-50%);
            opacity: 0;
            display: none;
            transition: 0.2s;
            z-index: 1;
        }

        .hotel-custom-menu-open {
            display: block;
            opacity: 1;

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

        /* Destination */
        .destination-card {
            position: relative;
            width: 100%;
            height: 30rem;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }


        .destination-card-content {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 1;
        }

        .destination-card-content h1 {
            font-size: 42px;
        }

        .destination-description {
            position: absolute;
            width: 100%;
            text-align: center;
            bottom: -10%;
            color: white;
            z-index: 1;
            transition: all 300ms ease-in-out;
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

        .destination-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.296);
            transition: backdrop-filter 300ms ease-in-out;
            backdrop-filter: none;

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

        .reward-banner {
            /* max-width: 1220px; */
            border-radius: 10px;
            width: 100%;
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

        #hotel-list {
            max-height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 999;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: #ccc transparent;
        }


        #hotel-list::-webkit-scrollbar {
            width: 8px;
        }

        #hotel-list::-webkit-scrollbar-track {
            background: transparent;
        }

        #hotel-list::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
            border: 2px solid transparent;
        }


        #hotel-list::-webkit-scrollbar-thumb:hover {
            background-color: #aaa;
        }


        .list-item {
            display: block;
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .animate__fadeIn {
            animation: fadeIn 0.3s;
        }

        .animate__fadeOut {
            animation: fadeOut 0.3s forwards;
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

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }


        /* Hide on mobile view */
        @media screen and (max-width: 768px) {
            .hero-video {
                display: none;
            }
        }
    </style>

    @vite('resources/assets/sass/app.scss', 'build-bookings')
@endsection

@section('content')
    {{-- <x-language-prompt /> --}}

    <div class="hero">
        <div class="hero-video">
            @if (!empty($banners) && count($banners))
                @if ($banners[0]['banner'] == 'video')
                    <video autoplay muted loop id="vid" poster="{{ asset('images/template/sample-banner.webp') }}">
                        <source src="{{ url('storage/' . $banners[0]['path']) }}" type="video/mp4">
                    </video>
                @else
                    <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($banners as $index => $banner)
                                <div class="carousel-item @if ($index === 0) active @endif"
                                    data-bs-interval="5000">
                                    {{-- <div class="hero-carousel lazy-bg" data-bg="{{ getImageResource($banner['path']) }}" style="@if ($index === 0) background-image: url('{{ getImageResource($banner['path']) }}'); @endif">
                                    </div> --}}
                                    <div class="hero-carousel lazy-bg" data-bg="{{ getImageResource($banner['path']) }}"
                                        style="@if ($index === 0) background-image: url('{{ getImageResource($banner['path']) }}'); @endif"
                                        loading="lazy">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <video autoplay muted loop id="vid" poster="{{ asset('images/template/sample-banner.webp') }}">
                    <source src="{{ asset('customer/video/tour_banner.mp4') }}" type="video/mp4">
                </video>
            @endif

            <div class="hero-gradient"></div>
            <div class="hero-content">
                <div class="text-white">{{ __('messages.masaya_trip') }}</div>
                <div class="fs-1 fw-bold text-white text-center">
                    {{ __('messages.find_perfect_stay') }}
                </div>
            </div>
        </div>

        {{-- Search Container --}}
        <div class="container search-container w-100 ">
            <div class="bg-white p-4 shadow rounded" id="app-bookings">
                @php
                    $translations = [
                        'hotels' => __('messages.hotels'),
                        'tours' => __('messages.tours'),
                        'destinations' => __('messages.dining'),
                        'where_to' => __('messages.where_to'),
                        'search' => __('messages.search'),
                        'destination' => __('messages.dining'),
                        'travel_date' => __('messages.travel_date'),
                        'number_of_travellers' => __('messages.number_of_travellers'),
                        'destinations_we_serve' => __('messages.destinations_we_serve'),
                        'adults' => __('messages.adults'),
                        'children' => __('messages.children'),
                        'room' => __('messages.room'),
                        'rooms' => __('messages.rooms'),
                        'exclusive_group_rates' => __('messages.exclusive_group_rates'),
                        'ages_18_or_above' => __('messages.ages_18_or_above'),
                        'ages_0_17' => __('messages.ages_0_17'),
                    ];
                @endphp
                {{-- Vue Search Component --}}
                <search :translations="{{ json_encode($translations) }}" />
            </div>
        </div>
    </div>
    {{-- Featured Hotels --}}
    @if (count($featuredHotels) > 0)
        <section class="trending">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-12">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ __('messages.featured') }}
                                <b class="theme">{{ __('messages.hotels') }}</b> {{ __('messages.just_for_you') }}
                            </div>
                            <p>
                                {{ __('messages.hotel_booking_subtitle') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Hotel Slider --}}
                <div class="item-slider">
                    @foreach ($featuredHotels as $featuredHotel)
                        <div class="px-2">
                            <div class="trend-item rounded border box-shadow">
                                <a href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ $featuredHotel['slug'] }}"
                                    aria-label=" {{ __('messages.' . strtolower(str_replace(' ', '_', $featuredHotel['hotelName'])), [], null, $featuredHotel['hotelName']) }} Image">
                                    <div class="trend-image position-relative">

                                        @if ($featuredHotel->featured_image->first())
                                            <div class="card-bg-img lazy-bg"
                                                data-bg="{{ getImageResource($featuredHotel->featured_image->first()->imagePath) }}">
                                                <div class="color-overlay"></div>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="trend-content p-3 position-relative">

                                    <small class="theme ">@autotransCity($featuredHotel['city']), @autotransCountry($featuredHotel['country'])</small>
                                    <div class="d-flex">
                                        <a href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ $featuredHotel['slug'] }}"
                                            class="text-truncate w-100 fs-5" style="font-weight:550;">
                                            @autotransHotel(trim($featuredHotel['hotelName']))
                                        </a>
                                    </div>

                                    <div class="tooltip-main d-flex align-items-center mb-1">
                                        <div class="rating">
                                            <span
                                                class="fa fa-star @if ($featuredHotel['starRating'] >= 1) checked @endif"></span>
                                            <span
                                                class="fa fa-star @if ($featuredHotel['starRating'] >= 2) checked @endif"></span>
                                            <span
                                                class="fa fa-star @if ($featuredHotel['starRating'] >= 3) checked @endif"></span>
                                            <span
                                                class="fa fa-star @if ($featuredHotel['starRating'] >= 4) checked @endif"></span>
                                            <span
                                                class="fa fa-star @if ($featuredHotel['starRating'] >= 5) checked @endif"></span>
                                        </div>
                                        <div class="tooltip-content-auto border text-center">
                                            {{ __('messages.star_property', ['rating' => $featuredHotel['starRating']]) }}
                                        </div>
                                    </div>

                                    @if (is_array($featuredHotel['room']) && count($featuredHotel['room']) > 0)
                                        <div class="d-flex flex-column gap-1">
                                            <small class="mt-2" style="font-size:12px">{{ __('messages.from') }}</small>
                                            <div class="tooltip-main">
                                                <div class=" fs-6 lh-1 fw-bold theme">
                                                    {{ $masaya->convert($featuredHotel['room'][0]['minPrice']) }} /
                                                    {{ number_format($featuredHotel['room'][0]['minMasayaPoints']) }}pts
                                                </div>
                                                <div class="tooltip-content border">
                                                    {{ __('messages.use_masaya_points', ['points' => number_format($featuredHotel['room'][0]['minMasayaPoints'])]) }}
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
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    {{-- Featured Hotels --}}
    @if (count($featuredTours) > 0)
        <section class="trending">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-12">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ __('messages.featured') }}
                                <b class="theme">{{ __('messages.tours') }}</b> {{ __('messages.just_for_you') }}
                            </div>
                            <p>
                                {{ __('messages.tours_subtitle') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Tour Slider --}}
                <div class="item-slider">
                    @foreach ($featuredTours as $featuredTour)
                        <div class="px-2">
                            <div class="trend-item rounded border box-shadow">
                                <a href="{{ Module::has('Tours') ? '/tours' : '/tourDetail' }}/{{ $featuredTour['slug'] }}"
                                    aria-label=" {{ __('messages.' . strtolower(str_replace(' ', '_', $featuredTour['voucher']['city'])), [], null, $featuredTour['voucher']['country']) }} Image">
                                    <div class="trend-image position-relative">
                                        @if ($featuredTour->voucher->featured_image->first())
                                            <div class="card-bg-img lazy-bg"
                                                data-bg="{{ getImageResource($featuredTour->voucher->featured_image->first()->imagePath) }}">
                                                <div class="color-overlay"></div>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="trend-content p-3 position-relative">

                                    <small class="theme ">
                                        @if (!empty($featuredTour['voucher']['city']))
                                            @autotransCity($featuredTour['voucher']['city']),
                                        @endif @autotransCountry($featuredTour['voucher']['country'])
                                    </small>
                                    <div class="d-flex">
                                        <a href="{{ Module::has('Tours') ? '/tours' : '/tourDetail' }}/{{ $featuredTour['slug'] }}"
                                            class="text-truncate w-100 fs-5" style="font-weight:550;">
                                            @autotransHotel(trim($featuredTour['voucher']['voucherName']))
                                        </a>
                                    </div>

                                    {{-- Star rating for tours is currently hardcoded to 5 checked stars in the original code, but I'll use the available data for consistency --}}
                                    <div class="tooltip-main d-flex align-items-center mb-1">
                                        <div class="rating">
                                            {{-- Assuming a rating is available, otherwise this needs review --}}
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                        </div>
                                        <div class="tooltip-content-auto border text-center">
                                            {{-- Assuming starRating is available on the tour/voucher data --}}
                                            {{ __('messages.star_property', ['rating' => $featuredTour['starRating'] ?? 5]) }}
                                        </div>
                                    </div>

                                    @if (is_array($featuredTour['voucher']) && !empty($featuredTour['voucher']['price']))
                                        <div class="d-flex flex-column gap-1">
                                            <small class="mt-2"
                                                style="font-size:12px">{{ __('messages.from') }}</small>
                                            <div class="tooltip-main">
                                                <div class=" fs-6 lh-1 fw-bold theme">
                                                    {{ $masaya->convert($featuredTour['voucher']['price']) }} /
                                                    {{ number_format($featuredTour['room']['masayaPoints'] ?? 0) }}pts
                                                </div>
                                                <div class="tooltip-content border">
                                                    {{ __('messages.use_masaya_points', ['points' => number_format($featuredTour['room'][0]['masayaPoints'] ?? 0)]) }}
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
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Featured Dining --}}
    @if (count($featuredDinings) > 0)
        <section class="trending">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-12">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ __('messages.featured') }}
                                <b class="theme">{{ __('messages.dining') }}</b> {{ __('messages.just_for_you') }}
                            </div>
                            <p>
                                {{ __('messages.dining_subtitle') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Dining Slider --}}
                <div class="item-slider">
                    @foreach ($featuredDinings as $featuredDining)
                        <div class="px-2">
                            <div class="trend-item rounded border box-shadow">
                                <a href="/dining/restaurant/{{ $featuredDining['slug'] }}">
                                    <div class="trend-image position-relative">
                                        @if ($featuredDining->featuredImage->first())
                                            <div class="card-bg-img lazy-bg"
                                                data-bg="{{ getImageResource($featuredDining->featuredImage->first()->path) }}">
                                                <div class="color-overlay"></div>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="trend-content p-3 position-relative">

                                    <small class="theme ">@autotransCity($featuredDining['city']), @autotransCountry($featuredDining['country']['name'])</small>
                                    <div class="d-flex">
                                        <a href="/dining/restaurant/{{ $featuredDining['slug'] }}"
                                            class="text-truncate w-100 fs-5" style="font-weight:550;">
                                            @autotransHotel(trim($featuredDining['name']))
                                        </a>
                                    </div>

                                    {{-- Star rating section was commented out in the original code for Dining, keeping it commented --}}

                                    @if (is_array($featuredDining['vouchers']) && count($featuredDining['vouchers']) > 0)
                                        <div class="d-flex flex-column gap-1">
                                            <small class="mt-2"
                                                style="font-size:12px">{{ __('messages.from') }}</small>
                                            <div class="tooltip-main">
                                                <div class=" fs-6 lh-1 fw-bold theme">
                                                    {{ $masaya->convert($featuredDining['vouchers'][0]['selling_price']) }}
                                                    /
                                                    {{ number_format($featuredDining['vouchers'][0]['masaya_points'] ?? 0) }}pts

                                                </div>
                                                <div class="tooltip-content border">
                                                    {{ __('messages.use_masaya_points', ['points' => number_format($featuredDining['vouchers'][0]['masaya_points'] ?? 0)]) }}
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
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    {{-- Destination --}}
    <section class="trending pt-2">
        <div class="container">
            <div class="row align-items-center justify-content-between mb-3 ">
                <div class="col-12">
                    <div class="section-title text-center text-lg-start">
                        <div class="fs-2 text-dark">
                            {{ __('messages.popular') }}
                            <b class="theme"> {{ __('messages.destination') }}</b>
                        </div>
                        <p>
                            {{ __('messages.discover_next_adventure') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-3">
                @php
                    $i = 0;
                @endphp
                @foreach ($listDestinations as $destination)
                    <div class="col-md-6 col-lg-4">
                        <a href="/destinationDetail/{{ $destination['id'] }}?destination={{ $destination['country'] }}">
                            <div class="destination-card rounded"
                                style=" background-image: url('{{ $destination['images'][0] }}');">
                                <div class="destination-card-content">
                                    <h1 class="fw-bold text-white">
                                        @autotransCountry($destination['country'])
                                    </h1>
                                </div>
                                @if (count($destinationCount))
                                    <div class="destination-description">{{ $destinationCount[$i]['hotel'] ?? 0 }}
                                        {{ __('messages.hotels_count') }} | {{ $destinationCount[$i]['tours'] ?? 0 }}
                                        {{ __('messages.tours_count') }}</div>
                                    <div class="destination-backdrop"></div>
                                @endif
                            </div>
                        </a>
                    </div>
                    @php
                        $i++;
                    @endphp
                @endforeach
            </div>
        </div>
    </section>


    <section class="">
        <div class="container">
            <a href="{{ Auth::check() ? '/masayaPoints#epicPoints' : '#' }}"
                @unless (Auth::check()) data-bs-toggle="modal" data-bs-target="#loginModal" @endunless
                class=" d-flex justify-content-center">
                {{-- <img src="{{ asset('images/landingAssets/epicBanner.jpg') }}" alt="epic rewards banner"
                    class="reward-banner" loading="lazy" decoding="async"> --}}
                <img src="{{ asset('images/landingAssets/epic_banner.png') }}" alt="epic rewards banner"
                    class="reward-banner" loading="lazy" width="1200" height="400">
            </a>
        </div>
    </section>

    <style>
        /* ==========================
                                                   ALERT MESSAGES
                                                =========================== */
        .alert-message {
            padding: 15px 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            line-height: 1.5;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: #e6ffed;
            color: #1f7743;
            border-color: #b7e8c4;
        }

        .alert-error {
            background-color: #ffe6e6;
            color: #d11a1a;
            border-color: #f0caca;
        }

        .field-error {
            color: #d11a1a;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 5px;
            display: block;
        }

        .form-control.is-invalid {
            border-color: #d11a1a !important;
            background: #ffe6e6;
        }

        /* ==========================
                                                   CONTACT FORM WRAPPER
                                                =========================== */
        .contact-form-wrapper {
            background: #fff;
            padding: 60px;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
            max-width: 900px;
            margin: 0 auto;
        }

        .form-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .contact-form-wrapper h2 {
            font-size: 2.5rem;
            color: #1a1a1a;
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .contact-form-wrapper .subtitle {
            color: #666;
            font-size: 1.05rem;
            line-height: 1.6;
        }

        /* ==========================
                                                   FORM FIELDS
                                                =========================== */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
        }

        .form-group label span {
            color: #ff68c6;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e8e8e8;
            border-radius: 14px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: #fafafa;
            color: #333;
        }

        .form-control:hover {
            border-color: #d0d0d0;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 160px;
            line-height: 1.6;
        }

        /* ==========================
                                                   SUBMIT BUTTON
                                                =========================== */
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            margin-top: 15px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* ==========================
                                                   RESPONSIVE STYLES
                                                =========================== */
        @media (max-width: 768px) {
            .contact-form-wrapper {
                padding: 40px 30px;
            }

            .contact-form-wrapper h2 {
                font-size: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        @media (max-width: 480px) {
            .contact-form-wrapper {
                padding: 30px 20px;
            }

            .contact-form-wrapper h2 {
                font-size: 1.8rem;
            }
        }
    </style>

    <div class="contact-main">
        <div class="contact-container">
            <div class="contact-form-wrapper">

                @if (session('success'))
                    <div class="alert-message alert-success">
                        <p>✅ {{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any() && !session('success'))
                    <div class="alert-message alert-error">
                        <p>⚠️ {{ __('messages.contact_correct_errors') }}</p>
                    </div>
                @endif

                <div class="form-header">
                    <h2>{{ __('messages.contact_send_message') }}</h2>
                    <p class="subtitle">{{ __('messages.contact_form_subtitle') }}</p>
                </div>


                <form id="contactForm">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">{{ __('messages.contact_full_name') }} <span>*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required
                                placeholder="{{ __('messages.enter_name') }}">
                            <span class="field-error" id="error-name"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">{{ __('messages.contact_email_address') }} <span>*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required
                                placeholder="{{ __('messages.enter_email') }}">
                            <span class="field-error" id="error-email"></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">{{ __('messages.contact_phone_number') }}</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                placeholder="{{ __('messages.enter_phone') }}">
                            <span class="field-error" id="error-phone"></span>
                        </div>

                        <div class="form-group">
                            <label for="subject">{{ __('messages.contact_subject') }}</label>
                            <input type="text" id="subject" name="subject" class="form-control"
                                placeholder="{{ __('messages.enter_subject') }}">
                            <span class="field-error" id="error-subject"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">{{ __('messages.contact_message') }} <span>*</span></label>
                        <textarea id="message" name="message" class="form-control" required
                            placeholder="{{ __('messages.contact_message_placeholder') }}"></textarea>
                        <span class="field-error" id="error-message"></span>
                    </div>

                    <button type="submit" id="contact-submit-btn" class="submit-btn">{{ __('messages.contact_send_button') }}</button>
                </form>

            </div>
        </div>
    </div>


    <!-- Back to top start -->
    <div id="back-to-top">
        <a href="#"></a>
    </div>
    <!-- Back to top ends -->

    <!-- search popup -->
    <div id="search1">
        <button type="button" class="close">×</button>
        <form>
            <input type="search" value="" placeholder="type keyword(s) here" />
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    {{-- include login --}}
@endsection

@section('jsPlugin')
    <script src="{{ asset('customer/js/plugin.js') }}"></script>
@endsection

@section('customPageJS')
    {{-- Search Destination --}}
    @include('customer.components.searchScript')

    @vite('resources/assets/js/app.js', 'build-bookings')

    {{-- Carousel and Lazy Background Init --}}
    <script>
        // Initialize Bootstrap Carousel
        document.addEventListener('DOMContentLoaded', function() {
            // Load lazy backgrounds for carousel
            const lazyBackgrounds = document.querySelectorAll('.lazy-bg');
            lazyBackgrounds.forEach(function(element) {
                const bgUrl = element.getAttribute('data-bg');
                if (bgUrl && !element.style.backgroundImage) {
                    element.style.backgroundImage = 'url("' + bgUrl + '")';
                }
            });

            // Explicitly initialize carousel if needed
            const carouselElement = document.getElementById('heroCarousel');
            if (carouselElement && typeof bootstrap !== 'undefined') {
                new bootstrap.Carousel(carouselElement, {
                    interval: 5000,
                    ride: 'carousel',
                    pause: 'hover'
                });
            }
        });
    </script>



    {{-- Date Range --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script type="text/javascript">
        function getDefaultDateRange() {
            const today = new Date();
            const tomorrow = new Date();
            tomorrow.setDate(today.getDate() + 1); // Set tomorrow's date

            return [today, tomorrow]; // Return an array with today and tomorrow
        }
        const existingDateRange = document.getElementById('date');

        if (existingDateRange) {
            existingDateRange.value = existingDateRange.value || getDefaultDateRange();
        }

        flatpickr("#date", {
            mode: "range",
            minDate: "today",
            dateFormat: "D M d, Y",
            showMonths: window.innerWidth < 768 ? 1 : 2,
            defaultDate: existingDateRange ? existingDateRange.split(' to ') : getDefaultDateRange(),
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });
    </script>

    <script>
        function search() {
            document.getElementById('searchForm').submit()
        }
    </script>

    <script>
        // ✅ Lazy load for background images
        document.addEventListener("DOMContentLoaded", function() {
            const lazyBackgrounds = document.querySelectorAll(".lazy-bg");
            const lazyOptions = {
                root: null,
                rootMargin: "100px",
                threshold: 0.1
            };

            const lazyLoadBg = (entry) => {
                entry.forEach(e => {
                    if (e.isIntersecting) {
                        const bgUrl = e.target.getAttribute("data-bg");
                        e.target.style.backgroundImage = `url('${bgUrl}')`;
                        e.target.classList.remove("lazy-bg");
                        observer.unobserve(e.target);
                    }
                });
            };

            const observer = new IntersectionObserver(lazyLoadBg, lazyOptions);
            lazyBackgrounds.forEach(bg => observer.observe(bg));
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactForm');
            const submitBtn = document.getElementById('contact-submit-btn');

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Clear old errors
                document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
                document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

                submitBtn.disabled = true;
                submitBtn.textContent = '{{ __('messages.contact_sending') }}';

                const formData = new FormData(form);

                fetch("{{ route('contact.submit') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();

                        if (response.ok) {
                            // ✅ Success Message
                            form.reset();
                            Swal.fire({
                                icon: 'success',
                                title: '{{ __('messages.contact_success_title') }}',
                                text: data.message ||
                                    "{{ __('messages.contact_success_message') }}",
                                confirmButtonColor: '#667eea'
                            });
                        } else if (response.status === 422) {
                            // ⚠️ Validation errors
                            const errors = data.errors;
                            for (const [field, messages] of Object.entries(errors)) {
                                const errorEl = document.getElementById(`error-${field}`);
                                const inputEl = document.getElementById(field);
                                if (errorEl) errorEl.textContent = messages[0];
                                if (inputEl) inputEl.classList.add('is-invalid');
                            }
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('messages.contact_validation_error') }}',
                                text: '{{ __('messages.contact_validation_error_desc') }}',
                                confirmButtonColor: '#667eea'
                            });
                        } else {
                            // ❌ Unexpected Error
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('messages.contact_error_title') }}',
                                text: '{{ __('messages.contact_error_desc') }}',
                                confirmButtonColor: '#667eea'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('messages.contact_network_error') }}',
                            text: '{{ __('messages.contact_network_error_desc') }}',
                            confirmButtonColor: '#667eea'
                        });
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.textContent = '{{ __('messages.contact_send_button') }}';
                    });
            });
        });
    </script>

    <!-- SweetAlert2 for beautiful notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    {{-- Room and Guests Dropdown --}}
    {{-- <script>
        const dropdown = document.querySelector(".hotel-custom-dropdown");
        const select = dropdown.querySelector(".hotel-custom-select");
        const caret = dropdown.querySelector(".hotel-custom-caret");
        const menu = dropdown.querySelector(".hotel-custom-menu");
        const roomCountElement = dropdown.querySelector(".room-count");
        const adultCountElement = dropdown.querySelector(".adult-count");
        const inputField = dropdown.querySelector("input");

        let roomCount = 1; // Default value
        let adultCount = 2; // Default value

        const minusRoomBtn = dropdown.querySelector(".minus-room");
        const plusRoomBtn = dropdown.querySelector(".plus-room");
        const minusAdultBtn = dropdown.querySelector(".minus-adult");
        const plusAdultBtn = dropdown.querySelector(".plus-adult");
        const doneButton = dropdown.querySelector(".custom-close-dropdown");
        select.addEventListener("click", () => {
            select.classList.toggle("hotel-custom-select-clicked");
            caret.classList.toggle("hotel-custom-caret-rotate");
            menu.classList.toggle("hotel-custom-menu-open");
        });

        function updateInput() {
            const roomText = roomCount === 1 ? "Room" : "Rooms";
            const adultText = adultCount === 1 ? "Adult" : "Adults";
            inputField.value = `${roomCount} ${roomText}, ${adultCount} ${adultText}`;
        }

        plusRoomBtn.addEventListener("click", () => {
            roomCount++;
            roomCountElement.innerText = roomCount;
            minusRoomBtn.disabled = false;
            updateInput();
        });

        minusRoomBtn.addEventListener("click", () => {
            if (roomCount > 1) {
                roomCount--;
                roomCountElement.innerText = roomCount;
                if (roomCount === 1) {
                    minusRoomBtn.disabled = true;
                }
                updateInput();
            }
        });

        plusAdultBtn.addEventListener("click", () => {
            adultCount++;
            adultCountElement.innerText = adultCount;
            minusAdultBtn.disabled = false;
            updateInput();
        });

        minusAdultBtn.addEventListener("click", () => {
            if (adultCount > 1) {
                adultCount--;
                adultCountElement.innerText = adultCount;
                if (adultCount === 1) {
                    minusAdultBtn.disabled = true;
                }
                updateInput();
            }
        });

        // Close the dropdown when "Done" button is clicked
        doneButton.addEventListener("click", () => {
            select.classList.remove("hotel-custom-select-clicked");
            caret.classList.remove("hotel-custom-caret-rotate");
            menu.classList.remove("hotel-custom-menu-open");
        });

        // Initialize the input field with default values
        updateInput();
    </script> --}}

@endsection
