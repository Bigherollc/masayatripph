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
    </style>
@endsection
@section('content')
    {{-- <x-language-prompt /> --}}

    <div class="hero">
        <div class="hero-video">
            @if (!empty($banners))
                @if ($banners[0]['banner'] == 'video')
                    <video autoplay muted loop id="vid">
                        <source src="{{ Storage::url($banners[0]['path']) }}" type="video/mp4">
                    </video>
                @else
                    <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($banners as $banner)
                                <div class="carousel-item " data-bs-interval="5000">
                                    <div class="hero-carousel"
                                        style="background-image: url('https://images.squarespace-cdn.com/content/v1/569e766e69492e9dd5373ef6/1462270073092-BDJLTMJTG5ULR05OUJMI/paris-alexander--web_25.jpg?format=1500w');">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <video autoplay muted loop id="vid">
                    <source src="{{ asset('customer/images/tour.mp4') }}" type="video/mp4">
                </video>

            @endif

            <div class="hero-gradient"></div>
            <div class="hero-content">
                <div class="text-white">Masaya trip</div>
                <div class="fs-1 fw-bold text-white text-center">
                    {{ $masaya->translate('Find your perfect stay with us today.') }}
                </div>
            </div>
        </div>

        <div class="container search-container w-100 ">
            <div class="bg-white p-4 shadow rounded">
                <form action="/listHotel" method="GET" id="searchForm">
                    <div class="row g-3 customSearch">
                        {{-- <div class="col-lg-3">
                        <label for="searchDestination">{{ $masaya->translate('Destination') }}</label>
                        <input type="text" list="hotels" name="destination" id="destination" class="customInput" value="" placeholder="{{ $masaya->translate('Where are you going?') }}" >
                        <datalist id="hotels">
                            @foreach ($masaya->hotels() as $hotel)
                                <option value="{{ $hotel['hotelName'] }}">
                                    {{ $hotel['address'] }} {{ $hotel['city'] }},
                                    {{ $hotel['country'] }}</option>
                            @endforeach
                        </datalist>
                    </div> --}}
                        <div class="col-lg-3">
                            <div class="position-relative">
                                <label for="destination">{{ $masaya->translate('Destination') }}</label>
                                <input type="text" name="destination" id="destination" class="customInput form-control" autocomplete="off"
                                    placeholder="{{ $masaya->translate('Where are you going?') }}">

                                <div id="hotel-list" class="position-absolute w-100 rounded bg-white shadow border d-none animate__animated">
                                    @foreach ($masaya->hotels() as $hotel)
                                        <div class="border-bottom py-1 list-item"
                                            data-search="{{ strtolower($hotel['hotelName']) }} {{ strtolower($hotel['address']) }} {{ strtolower($hotel['city']) }} {{ strtolower($hotel['country']) }}"
                                            data-hotel="{{ $hotel['hotelName'] }}">
                                            <div class="text-dark one-truncated px-3">{{ $hotel['hotelName'] }}</div>
                                            <p class="custom-font-h7 one-truncated px-3">{{ $hotel['address'] }} {{ $hotel['city'] }},
                                                {{ $hotel['country'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- <datalist id="hotels">
                            @foreach ($masaya->hotels() as $hotel)
                                <option value="{{ $hotel['hotelName'] }}">
                                    {{ $hotel['address'] }} {{ $hotel['city'] }},
                                    {{ $hotel['country'] }}</option>
                            @endforeach
                        </datalist> --}}
                        </div>
                        <div class="col-lg-6">
                            <label for="date">{{ $masaya->translate('Check In - Out') }}</label>
                            <input type="text" name="dates" class="customInput" id="date" placeholder="{{ $masaya->translate('Select date range') }}" required>
                        </div>
                        {{-- <div class="col-lg-3">
                        <label for="">{{ $masaya->translate('Rooms and Guests') }}</label>
                        <div class="hotel-custom-dropdown">
                            <div class="hotel-custom-select border rounded">
                                <input class="border-0" name="others" value="1 Room, 2 Adults" readonly />
                                <div class="hotel-custom-caret"></div>
                            </div>
                            <div class="hotel-custom-menu d-flex gap-4 flex-column shadow border rounded p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">{{ $masaya->translate('Room') }}</div>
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
                        <div class="col-lg-3">
                            <div class="d-flex align-items-end h-100">
                                <button type="submit" class="nir-btn w-100" style="height: 56.1px;" onclick="search()"><i class="fa fa-search mr-2"></i>
                                    {{ $masaya->translate('Search Now') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- Featured Hotels --}}
    @if (!empty($featuredHotels))
        <section class="trending">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-3 ">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-lg-start">
                            <div class="fs-2 text-dark">
                                {{ $masaya->translate('Featured') }}
                                <b class="theme">{{ $masaya->translate('Hotels') }}</b> {{ $masaya->translate('just for you') }}


                            </div>
                            <p>
                                {{ $masaya->translate('Book the best hotel rooms for unparalleled comfort and luxury. Your perfect stay awaits!') }}

                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                    </div>
                </div>
                <div class="item-slider">
                    @foreach ($featuredHotels as $featuredHotel)
                        <div class="px-2">
                            <div class="trend-item rounded border box-shadow">
                                <a href="/hotelPage/{{ Crypt::encryptString($featuredHotel['id']) }}" aria-label=" {{ $featuredHotel['hotelName'] }} Image">
                                    <div class="trend-image position-relative">
                                        <div class="card-bg-img" style="background-image: url('{{ Storage::url($featuredHotel['hotel_image'][0]['imagePath']) }}')">
                                        </div>
                                        <div class="color-overlay">
                                        </div>
                                    </div>
                                </a>
                                <div class="trend-content p-3 position-relative">

                                    <small class="theme "> {{ $featuredHotel['city'] }}, {{ $featuredHotel['country'] }}</small>
                                    <div class="d-flex">
                                        <a href="/hotelPage/{{ Crypt::encryptString($featuredHotel['id']) }}" class="text-truncate w-100 fs-5" style="font-weight:550;">
                                            {{ $featuredHotel['hotelName'] }}
                                        </a>
                                    </div>

                                    <div class="tooltip-main d-flex align-items-center mb-1">
                                        <div class="rating">
                                            <span class="fa fa-star @if ($featuredHotel['starRating'] >= 1) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($featuredHotel['starRating'] >= 2) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($featuredHotel['starRating'] >= 3) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($featuredHotel['starRating'] >= 4) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($featuredHotel['starRating'] >= 5) {{ 'checked' }} @endif"></span>
                                        </div>
                                        <div class="tooltip-content-auto border text-center">
                                            {{ $featuredHotel['starRating'] }}-star property.
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-1">
                                        <small class="mt-2" style="font-size:12px">From</small>
                                        <div class="tooltip-main">
                                            <div class=" fs-6 lh-1 fw-bold theme">
                                                {{ $masaya->convert($featuredHotel['room'][0]['minPrice']) }} /
                                                {{ number_format($featuredHotel['room'][0]['minMasayaPoints']) }}pts

                                            </div>
                                            <div class="tooltip-content border">
                                                Use <b>{{ number_format($featuredHotel['room'][0]['masayaPoints']) }}</b> Masaya points to book this hotel!
                                                @if (Auth::user())
                                                    <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                                @else
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                                @endif
                                            </div>
                                        </div>

                                        <small class="" style="font-size:12px">Per
                                            Night</small>
                                    </div>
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
                <div class="col-lg-7">
                    <div class="section-title text-center text-lg-start">
                        <div class="fs-2 text-dark">

                            {{ $masaya->translate('Popular') }}
                            <b class="theme"> {{ $masaya->translate('Destination') }}</b>
                        </div>
                        <p>
                            {{ $masaya->translate('Discover and book your next adventure in just a few clicks.') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                </div>
            </div>
            <div class="row g-3">
                @php
                    $i = 0;
                @endphp
                @foreach ($listDestinations as $destination)
                    <div class="col-md-6 col-lg-4">
                        <a href="/destinationDetail/{{ $destination['id'] }}?destination={{ $destination['country'] }}">
                            <div class="destination-card rounded" style=" background-image: url('{{ $destination['images'][0] }}');">
                                <div class="destination-card-content">
                                    <h1 class="fw-bold text-white">{{ $destination['country'] }}</h1>
                                </div>
                                @if(count($destinationCount))
                                    <div class="destination-description">{{ $destinationCount[$i]['hotel'] }} Hotels | {{ $destinationCount[$i]['tours'] }} Tours</div>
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
            <a href="{{ Auth::check() ? '/masayaPoints#epicPoints' : '#' }}" @unless (Auth::check()) data-bs-toggle="modal" data-bs-target="#loginModal" @endunless
                class=" d-flex justify-content-center">
                <img src="{{ asset('images/landingAssets/epicBanner.jpg') }}" alt="epic rewards banner" class="reward-banner">
            </a>
        </div>
    </section>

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

@section('customPageJS')
    {{-- Search Destination --}}
    @include('customer.components.searchScript')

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
