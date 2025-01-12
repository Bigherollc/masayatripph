@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotels')

@section('customPageCSS')
    <style>
        .custom-font-h1 {
            font-weight: 500;
            font-size: 16px;
            color: #000000;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 14px;
            color: #000000;
        }

        .custom-font-h7 {
            font-weight: 400;
            font-size: 12px;
        }

        .headerBg {
            position: relative;
            background-image: url({{ asset('images/header/header1.png') }});
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .search-container {
            background: rgba(255, 255, 255, 0.8);
            /* white with 30% opacity */
            backdrop-filter: blur(5px);
            /* adjust the blur amount as needed */
            z-index: 10 !important;
            border: rgba(255, 255, 255, 0.7) 1px solid;

        }

        .custom-label {

            font-weight: 500;
        }

        .custom-zIndex-11 {
            z-index: 11 !important;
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

        .hotel-custom-select {
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            cursor: pointer;
            transition: 0.3s;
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

        span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: none;
        }

        p.text-sm.text-gray-700.leading-5 {
            display: none;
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

        .wrapper {
            position: relative;
        }

        .wrapper .container {
            position: relative;
            width: 100%;
            margin-top: 30px;
        }

        input[type="range"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 100%;
            outline: none;
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            background-color: transparent;
            pointer-events: none;
        }

        /* Add consistent height to the slider track for proper alignment */
        .slider-track {
            width: 100%;
            height: 5px; /* Ensures the track has a visible height */
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            left: 0;
            border-radius: 5px;
        }

        input[type="range"]::-webkit-slider-runnable-track {
            -webkit-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-moz-range-track {
            -moz-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-ms-track {
            appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        /* Style for slider thumbs */
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 16px; /* Ensures the thumb is large enough to be clickable */
            width: 16px; /* Matches the thumb's width */
            background-color: #3264fe;
            cursor: pointer;
            margin-top: -5px; /* Aligns the thumb vertically with the track */
            margin-left: -14px; /* Aligns the thumb vertically with the track */
            pointer-events: auto;
            border-radius: 50%;
        }

        input[type="range"]::-moz-range-thumb {
            -webkit-appearance: none;
            height: 16px; /* Same height as the Webkit thumb */
            width: 16px; /* Same width as the Webkit thumb */
            cursor: pointer;
            margin-left: -25px;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        input[type="range"]::-ms-thumb {
            appearance: none;
            height: 16px; /* Matches the thumb size for consistency */
            width: 16px;
            cursor: pointer;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        /* Active state styling for thumb */
        input[type="range"]:active::-webkit-slider-thumb {
            background-color: #ffffff;
            border: 3px solid #3264fe; /* Adds a border for better feedback on drag */
        }


    </style>
@endsection

@section('content')

    <form action="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}" method="GET" id="searchForm">
        <div class="container-fluid px-2 bg-dark headerBg ">
            <div class="container w-100 position-absolute top-50 start-50 translate-middle p-2">
                <div class="search-container p-4 shadow rounded">
                    <div class="row g-3 g-md-5 customSearch">
                        {{-- <div class="col-md-6 col-lg-3">
                        <label for="destination" class="text-dark custom-label">{{ $masaya->translate('Destination') }}</label>
                        <input type="text" list="hotels" name="destination" id="destination" value="{{ Request::get('destination') }}" placeholder="{{ $masaya->translate('Where are you going?') }}">
                        <datalist id="hotels">
                            @foreach ($masaya->hotels() as $hotel)
                                <option value="{{ $hotel['hotelName'] }}">
                                    {{ $hotel['address'] }} {{ $hotel['city'] }},
                                    {{ $hotel['country'] }}</option>
                            @endforeach
                        </datalist>
                    </div> --}}
                        <div class="col-md-6 col-lg-3">
                            <div class="position-relative">
                                <label for="destination"
                                       class="text-dark custom-label">{{ $masaya->translate('Destination') }}</label>
                                <input type="text" name="destination" id="destination"
                                       value="{{ Request::get('destination') }}" autocomplete="off"
                                       placeholder="{{ $masaya->translate('Where are you going?') }}">

                                <div id="hotel-list"
                                     class="position-absolute w-100 rounded bg-white shadow border d-none animate__animated">
                                    @foreach ($masaya->hotels() as $hotel)
                                        <div class="border-bottom py-1 list-item"
                                             data-search="{{ strtolower($hotel['hotelName']) }} {{ strtolower($hotel['address']) }} {{ strtolower($hotel['city']) }} {{ strtolower($hotel['country']) }}"
                                             data-hotel="{{ $hotel['hotelName'] }}">
                                            <div class="text-dark one-truncated px-3">{{ $hotel['hotelName'] }}</div>
                                            <p class="custom-font-h7 one-truncated px-3">{{ $hotel['address'] }} {{ $hotel['city'] }}
                                                ,
                                                {{ $hotel['country'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-6">
                            <label for="date"
                                   class="text-dark custom-label">{{ $masaya->translate('Check In - Out') }}</label>
                            <input type="text" class="customInput" name="dates" required id="date"
                                   placeholder="{{ $masaya->translate('Select date range') }}"
                                   value="{{ Request::get('dates') }}">
                        </div>

                        {{-- <div class="col-md-6 col-lg-3">
                        <label for="">{{ $masaya->translate('Rooms and Guests') }}</label>
                        <div class="hotel-custom-dropdown">
                            <div class="hotel-custom-select border rounded">
                                <input class="border-0" value="{{ Request::get('others') }}" name="others" readonly />
                                <div class="hotel-custom-caret"></div>
                            </div>
                            <div class="hotel-custom-menu d-flex gap-4 flex-column shadow border rounded p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">{{ $masaya->translate('Rooms') }}</div>
                                    <button class="bg-white minus-room" disabled>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </button>
                                    <div class="d-flex justify-content-center room-count" style="width: 2rem">1</div>
                                    <button class="bg-white plus-room">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">{{ $masaya->translate('Adults') }}</div>
                                    <button class="bg-white minus-adult">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </button>
                                    <div class="d-flex justify-content-center adult-count" style="width: 2rem">2</div>
                                    <button class="bg-white plus-adult">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </button>
                                </div>
                                <button class="custom-close-dropdown btn bg-theme text-white mt-3">{{ $masaya->translate('Done') }}</button>
                            </div>
                        </div>
                    </div> --}}

                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-end h-100">
                                <button type="button"
                                        class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center"
                                        style="height: 48.1px; margin-bottom: 1px;"
                                        onclick="search()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                    </svg>

                                    <div>{{ $masaya->translate('Search') }}</div>
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- </form> --}}
                </div>
            </div>
        </div>
        <div class="container">
            <section class="trending">
                <div class="container-fluid px-4" style="max-width: 1920px;">
                    {{-- <form action="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}" method="GET" id="sortHotel"> --}}
                    {{--                <div class="row ">--}}
                    {{--                    <div class="col-md-8 col-xl-10 mb-md-0 px-1 mb-1">--}}
                    {{--                        <div class="list-results-sort">--}}
                    {{--                            <p class="m-0">Showing {{ count($hotels) }} of {{ $total }} results</p>--}}
                    {{--                        </div>--}}
                    {{--                    </div>--}}
                    {{--                    <div class="col-md-4 col-xl-2 px-1 mb-1">--}}
                    {{--                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">--}}
                    {{--                            <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">--}}
                    {{--                                <select class="niceSelect " name="sortBy" id="sortBy">--}}
                    {{--                                    <option value="" hidden disabled>{{ $masaya->translate('Sort By') }}</option>--}}
                    {{--                                    <option value="rating|asc" @if (Request::get('sortBy') == 'rating|asc') {{ 'selected' }} @endif>{{ $masaya->translate('Rating: low to high') }}</option>--}}
                    {{--                                    <option value="rating|desc" @if (Request::get('sortBy') == 'rating|desc') {{ 'selected' }} @endif>{{ $masaya->translate('Rating: high to low') }}</option>--}}
                    {{--                                    --}}{{-- <option value="price|asc" @if (Request::get('sortBy') == 'price|asc') {{ 'selected' }} @endif>{{ $masaya->translate('Price: low to high') }}</option>--}}
                    {{--                                    <option value="price|desc" @if (Request::get('sortBy') == 'price|desc') {{ 'selected' }} @endif>{{ $masaya->translate('Price: high to low') }}</option> --}}
                    {{--                                </select>--}}
                    {{--                            </div>--}}
                    {{--                        </div>--}}
                    {{--                    </div>--}}
                    {{--                </div>--}}
                    {{-- </form> --}}

                    <div class="row g-3">
                        <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
                            {{-- <form action="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}" method="GET" id="searchProperty" class="gap-4 p-2"> --}}

                        </div>
                    </div>

                    <div class="row g-3">

                        {{-- Filter --}}
                        <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
                            {{-- <form action="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}" method="GET" id="searchProperty" class="gap-4 p-2"> --}}
                            <div class="w-100 bg-white border rounded">
                                <div class="w-100 p-3  border-b ">
                                    <div class="custom-font-h1 text-start">{{ $masaya->translate('Filter by:') }} </div>
                                </div>
                                {{--PROPERTY TYPE--}}
                                <div class="w-100 p-3 border-b">
                                    <div
                                        class="custom-font-h2 text-start">{{ $masaya->translate('Property Type') }} </div>
                                    <div class="mt-2">
                                        <div class="d-flex flex-column gap-2">
                                            @foreach ($propertyTypes as $propertyType)
                                                <div class="d-flex align-items-center gap-2">
                                                    <input type="checkbox" name="propertyType[]"
                                                           onclick="searchProperty()" value=" {{ $propertyType['id'] }}"
                                                    @if (!empty(Request::get('propertyType')) && in_array($propertyType['id'], Request::get('propertyType')) == 1)
                                                        {{ 'checked' }}
                                                        @endif />
                                                    <small>{{ $masaya->translate($propertyType['propertyType']) }}</small>
                                                    <span class="ms-auto">{{ $propertyType['count'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                {{--BUDGET--}}
                                <div class="w-100 p-3 border-b">
                                    <div
                                        class="custom-font-h2 text-start">{{ $masaya->translate('Your Budget (per night)') }} </div>
                                    <div class="mt-2">
                                        <div class="wrapper">
                                            <div class="values">
                                                <span id="range1">
                                                    {{$masaya->convert(800)}}
                                                </span>
                                                <span> &dash; </span>
                                                <span id="range2">4000</span>
                                            </div>
                                            <div class="container">
                                                <div class="slider-track"></div>
                                                <!-- The two range inputs for the slider -->
                                                <input name="minPrice" type="range" min="0" max="6000" step="100" value="{{Request::get('minPrice') ? Request::get('minPrice') : '800'}}" id="slider-1" oninput="slideOne()">
                                                <input name="maxPrice" type="range" min="0" max="6000" step="100" value="{{Request::get('maxPrice') ? Request::get('maxPrice') : '4000'}}" id="slider-2" oninput="slideTwo()">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--RATING--}}
                                <div class="w-100 p-3 border-b">
                                    <div
                                        class="custom-font-h2 text-start">{{ $masaya->translate('Star Rating') }} </div>
                                    <div class="mt-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <div class="d-flex gap-2 mb-1">
                                                <input onclick="searchRating()" value="{{$i}}" name="rating[]"
                                                       type="checkbox" class="mr-1"
                                                @if (!empty(Request::get('rating')) && in_array($i, Request::get('rating')))
                                                    {{ 'checked' }}
                                                    @endif
                                                />
                                                @for ($j = 1; $j <= 5; $j++)
                                                    <span class="fa fa-star {{$i >= $j ? 'checked' : ''}}"></span>
                                                @endfor
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                {{--REVIEW SCORE--}}
                                <div class="w-100 p-3 border-b">
                                    <div
                                        class="custom-font-h2 text-start">{{ $masaya->translate('Review Score') }} </div>
                                    <div class="mt-2">
                                    </div>
                                </div>
                                {{--HOTEL AMENITY--}}
                                <div class="w-100 p-3 border-b">
                                    <div
                                        class="custom-font-h2 text-start">{{ $masaya->translate('Hotel Amenity') }} </div>
                                    <div class="mt-2">
                                    </div>
                                </div>

                            </div>

                            {{-- </form> --}}
                        </div>
    </form>

    {{-- List Hotel --}}
    <div class="col-sm-12 col-lg-9 p-2">
        <div class="row">
            @foreach ($hotels as $hotel)
                <div class="col-md-4  col-xl-4 p-1">
                    <div class="trend-item rounded border box-shadow">
                        <a href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ Crypt::encryptString($hotel['id']) }}?destination={{ Request::get('destination') }}&dates={{ Request::get('dates') }}">
                            <div class="trend-image position-relative">

                                <div class="card-bg-img"
                                     style="background-image: url('{{ Storage::url($hotel['hotel_image'][0]['imagePath']) }}')">
                                </div>

                                <div class="color-overlay"></div>

                            </div>
                        </a>
                        <div class="trend-content p-3 position-relative">

                            <div class=" d-flex flex-column">
                                <small class="theme text-truncate"> {{ $hotel['city'] }}
                                    , {{ $hotel['country'] }}</small>
                                <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                   href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ Crypt::encryptString($hotel['id']) }}?destination={{ Request::get('destination') }}&dates={{ Request::get('dates') }}">{{ $hotel['hotelName'] }}
                                </a>
                            </div>

                            <div class="tooltip-main d-flex align-items-center mb-1">
                                <div class="rating">
                                    <span
                                        class="fa fa-star @if ($hotel['starRating'] >= 1) {{ 'checked' }} @endif"></span>
                                    <span
                                        class="fa fa-star @if ($hotel['starRating'] >= 2) {{ 'checked' }} @endif"></span>
                                    <span
                                        class="fa fa-star @if ($hotel['starRating'] >= 3) {{ 'checked' }} @endif"></span>
                                    <span
                                        class="fa fa-star @if ($hotel['starRating'] >= 4) {{ 'checked' }} @endif"></span>
                                    <span
                                        class="fa fa-star @if ($hotel['starRating'] >= 5) {{ 'checked' }} @endif"></span>
                                </div>
                                <div class="tooltip-content-auto border">
                                    {{ $hotel['starRating'] }}-star property.
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <small class="mt-3" style="font-size:12px">From</small>
                                <div class="tooltip-main d-flex flex-column gap-1">
                                    <div
                                        class="fs-6 lh-1 fw-bold theme"> {{ $masaya->convert($hotel['room'][0]['minPrice']) }}
                                        /
                                        {{ number_format($hotel['room'][0]['masayaPoints']) }}pts
                                    </div>

                                    <div class="tooltip-content border">
                                        Use <b>{{ number_format($hotel['room'][0]['masayaPoints']) }}</b> Masaya points
                                        to book this hotel!
                                        @if (Auth::user())
                                            <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                        @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                               class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                        @endif
                                    </div>
                                </div>
                                <small class="" style="font-size:12px">Per Night</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
        <div class="d-flex align-items-center justify-content-center mt-2">
            {{ $paginatedItems->links() }}
        </div>
    </div>
    </div>

    </div>
    </div>
    </section>
@endsection
@section('customPageJS')
    {{-- Search Destination --}}
    @include('customer.components.searchScript')

    {{-- <script>
        function calculateDays() {
            const checkInDate = document.getElementById('check-in').value;
            const checkOutDate = document.getElementById('check-out').value;
            const dayCountSpan = document.getElementById('day-count');

            if (checkInDate && checkOutDate) {
                const date1 = new Date(checkInDate);
                const date2 = new Date(checkOutDate);
                const timeDiff = date2.getTime() - date1.getTime();
                const dayDiff = timeDiff / (1000 * 3600 * 24);

                dayCountSpan.textContent = `${dayDiff} day${dayDiff !== 1 ? 's' : ''}`;
            }
        }

        function disablePastDates() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('check-in').setAttribute('min', today);
            document.getElementById('check-out').setAttribute('min', today);
        }

        // Disable past dates on page load
        window.onload = disablePastDates;
    </script> --}}

    {{-- Date Range --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function getDefaultDateRange() {
            const today = new Date();
            const tomorrow = new Date();
            tomorrow.setDate(today.getDate() + 1); // Set tomorrow's date

            return [today, tomorrow]; // Return an array with today and tomorrow
        }

        const existingDateRange = document.getElementById('date').value;

        flatpickr("#date", {
            mode: "range",
            minDate: "today",
            dateFormat: "D M d, Y",
            showMonths: window.innerWidth < 768 ? 1 : 2,
            defaultDate: existingDateRange ? existingDateRange.split(' to ') : getDefaultDateRange(),
            onChange: function (selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });
    </script>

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('button[id^="categoryButton"]');

            buttons.forEach(button => {
                button.addEventListener('click', function () {
                    const categoryId = this.id.replace('categoryButton', '');
                    const contentDiv = document.getElementById(`categoryContent${categoryId}`);
                    const icon = this.querySelector('.category-icon');
                    const isTranslated = document.getElementById(`translation${categoryId}`)
                    var facilities = document.getElementsByClassName('facility' + categoryId)
                    var strings = []
                    for (var x = 0; x < facilities.length; x++) {
                        strings[x] = facilities[x].innerHTML
                    }

                    if (contentDiv.style.display === 'none' || contentDiv.style.display === '') {
                        contentDiv.style.display = 'block';
                        icon.style.transform = 'rotate(180deg)';

                        if (isTranslated.value == 0) {
                            $('.facility' + categoryId).attr('hidden', true)
                            $('.loading' + categoryId).attr('hidden', false)
                            $('.loading' + categoryId).html('Loading...')
                            $.ajax({
                                type: 'GET',
                                url: '/translate',
                                data: {
                                    strings: strings
                                },
                                success: function (data) {
                                    for (var x = 0; x < facilities.length; x++) {
                                        facilities[x].innerHTML = data[x]
                                    }
                                    $('.facility' + categoryId).attr('hidden', false)
                                    $('.loading' + categoryId).attr('hidden', true)
                                    isTranslated.value = 1
                                }
                            });
                        }

                    } else {
                        contentDiv.style.display = 'none';
                        icon.style.transform = 'rotate(0deg)';
                    }
                });
            });
        });
    </script>

    {{-- Filter --}}
    <script>
        document.getElementById('propertyFilterTypeButton').addEventListener('click', function () {
            const propertyFilterTypeDiv = document.getElementById('propertyFilterTypeDiv');
            const propertyFilterTypeIcon = document.getElementById('propertyFilterTypeIcon');


            if (propertyFilterTypeDiv.style.display === 'none') {
                propertyFilterTypeDiv.style.display = 'block';
                propertyFilterTypeIcon.style.transform = 'rotate(180deg)';
            } else {
                propertyFilterTypeDiv.style.display = 'none';
                propertyFilterTypeIcon.style.transform = 'rotate(0deg)';
            }
        });

        document.getElementById('facSerFilterTypeButton').addEventListener('click', function () {
            const facSerFilterTypeDiv = document.getElementById('facSerFilterTypeDiv');
            const facSerFilterTypeIcon = document.getElementById('facSerFilterTypeIcon');


            if (facSerFilterTypeDiv.style.display === 'none') {
                facSerFilterTypeDiv.style.display = 'block';
                facSerFilterTypeIcon.style.transform = 'rotate(180deg)';
            } else {
                facSerFilterTypeDiv.style.display = 'none';
                facSerFilterTypeIcon.style.transform = 'rotate(0deg)';
            }
        });


        function search() {

            document.getElementById('searchForm').submit()
        }

        function searchFacility() {
            document.getElementById('searchForm').submit()
        }

        function searchProperty() {
            document.getElementById('searchForm').submit()
        }

        function searchRating() {
            document.getElementById('searchForm').submit()
        }

        $('#sortBy').on('change', function () {
            document.getElementById('searchForm').submit()
        })
    </script>

    <script>
        window.onload = function () {
            slideOne();
            slideTwo();
        }

        let sliderOne = document.getElementById("slider-1");
        let sliderTwo = document.getElementById("slider-2");
        let displayValOne = document.getElementById("range1");
        let displayValTwo = document.getElementById("range2");
        let minGap = 0;
        let sliderTrack = document.querySelector(".slider-track");
        let sliderMaxValue = document.getElementById("slider-1").max;

        function slideOne() {
            if (parseInt(sliderTwo.value) - parseInt(sliderOne.value) <= minGap) {
                sliderOne.value = parseInt(sliderTwo.value) - minGap;
            }
            displayValOne.textContent = sliderOne.value; // Updates the displayed value
            fillColor(); // Updates the track color
        }

        function slideTwo() {
            if (parseInt(sliderTwo.value) - parseInt(sliderOne.value) <= minGap) {
                sliderTwo.value = parseInt(sliderOne.value) + minGap;
            }
            displayValTwo.textContent = sliderTwo.value; // Updates the displayed value
            fillColor(); // Updates the track color
        }

        function fillColor() {
            // Dynamically calculate percentages to color the slider track
            percent1 = (sliderOne.value / sliderMaxValue) * 100;
            percent2 = (sliderTwo.value / sliderMaxValue) * 100;
            sliderTrack.style.background = `linear-gradient(to right, #dadae5 ${percent1}%, #3264fe ${percent1}%, #3264fe ${percent2}%, #dadae5 ${percent2}%)`;
        }
        sliderTwo.addEventListener("mouseup", () => {
            document.getElementById('searchForm').submit()
        });
    </script>

@endsection
