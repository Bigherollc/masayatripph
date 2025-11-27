@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel')
@section('customPageCSS')
    <style>
        .custom-font-h1 {
            font-weight: 600 !important;
            font-size: 32px;
            color: black !important;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 20px;
        }

        .custom-font-h3 {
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

        .search-container {

            z-index: 10 !important;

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

        .cover-image-main {
            height: 25rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        @media (max-width: 768px) {
            .cover-image-main {
                height: 18rem;
            }

        }

        @media (max-width: 425) {
            .cover-image-main {
                height: 10rem;
            }

        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-modal-image {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }


        .check-list {
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin: 0;
            padding-left: 0.8rem;
        }

        .check-list li {
            position: relative;
            list-style-type: none;
            padding-left: 1rem;
            font-size: 14px;
        }

        .check-list li:before {
            content: '';
            display: block;
            position: absolute;
            left: 0;

            width: 5px;
            height: 11px;
            border-width: 0 2px 2px 0;
            border-style: solid;
            border-color: #F614CD;
            transform-origin: bottom left;
            transform: rotate(45deg);
        }

        .hotel-icon {
            width: 2rem
        }

        button.theme {
            background-color: transparent;
            margin-top: 0.5rem;
            cursor: pointer;
        }

        button.theme:focus {
            outline: none;
        }

        .policy-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .policy-item::before {
            content: "-";
            padding-right: 10px;
            color: #F614CD;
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

    <section>
        <div class="container w-100 ">
            <div class="search-container bg-white p-4 shadow rounded">
                <form action="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}" method="GET" id="searchForm">
                    <div class="row g-3 g-md-5 customSearch">
                        {{-- <div class="col-md-6 col-lg-3">
                        <label for="destination" class="">{{ $masaya->translate('Destination') }}</label>
                        <input type="text" list="hotels" name="destination" id="destination" value="{{ Session::get('destination') }}" placeholder="{{ $masaya->translate('Where are you going?') }}">
                        <datalist id="hotels">
                            @foreach ($masaya->hotels() as $masayaHotel)
                                <option value="{{ $masayaHotel['hotelName'] }}">
                                    {{ $masayaHotel['address'] }} {{ $masayaHotel['city'] }},
                                    {{ $masayaHotel['country'] }}</option>
                            @endforeach
                        </datalist>
                    </div> --}}
                        <div class="col-md-6 col-lg-3">
                            <div class="position-relative">
                                <label for="destination" class="">{{ $masaya->translate('Destination') }}</label>
                                <input type="text" list="hotels" name="destination" id="destination" autocomplete="off" value="{{ Session::get('destination') }}"
                                    placeholder="{{ $masaya->translate('Where are you going?') }}">

                                <div id="hotel-list" class="position-absolute w-100 rounded bg-white shadow border d-none animate__animated">
                                    @foreach ($masaya->hotels() as $masayaHotel)
                                        <div class="border-bottom py-1 list-item"
                                            data-search="{{ strtolower($masayaHotel['hotelName']) }} {{ strtolower($masayaHotel['address']) }} {{ strtolower($masayaHotel['city']) }} {{ strtolower($masayaHotel['country']) }}"
                                            data-hotel="{{ $masayaHotel['hotelName'] }}">
                                            <div class="text-dark one-truncated px-3">{{ $masayaHotel['hotelName'] }}</div>
                                            <p class="custom-font-h7 one-truncated px-3">{{ $masayaHotel['address'] }} {{ $masayaHotel['city'] }},
                                                {{ $masayaHotel['country'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6 col-lg-6">
                            <label for="date">{{ $masaya->translate('Check In - Out') }}</label>
                            <input type="text" class="customInput" name="dates" required id="date" placeholder="{{ $masaya->translate('Select date range') }}"
                                value="{{ Request::get('dates') }}">
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="d-flex align-items-end h-100">
                                <button type="button" class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center" style="height: 48.1px; margin-bottom: 1px;"
                                    onclick="search()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>

                                    <div>{{ $masaya->translate('Search') }}</div>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    {{-- About  --}}
    <section style="margin-top: -60px;">
        <div class="container">
            <nav aria-label="breadcrumb mb-2" class="d-block">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">{{ $masaya->translate('Home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ Module::has('Hotels') ? '/hotels' : '/listHotel' }}">{{ $masaya->translate('Hotels') }}</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"> {{ $hotel['hotelName'] }}</li>
                </ul>
            </nav>


            {{-- Gallery --}}
            <div class="position-relative ">
                <div class="row">
                    <div class="col-lg-6 p-2">
                        <div class="cover-image-main" style="background-image: url({{ Storage::url($hotel['hotel_image'][0]['imagePath']) }});"></div>
                    </div>
                    <div class="col-lg-6 p-2 d-none d-lg-block">
                        <div class="row h-100">
                            @php
                                $count = count($hotel['hotel_image']);
                                $maxImages = min(5, $count); // Limit the maximum number of images to 4
                            @endphp

                            @if ($count > 1)
                                @for ($x = 1; $x < $maxImages; $x++)
                                    <div class="col-md-6 px-1 {{ $x == 1 || $x == 2 ? 'pb-1' : '' }}">
                                        <div class="cover-image" style="background-image: url({{ Storage::url($hotel['hotel_image'][$x]['imagePath']) }});"></div>
                                    </div>
                                @endfor
                            @endif
                        </div>

                    </div>
                </div>

                @if ($count > 4)
                    @php
                        $noOfImagesWeb = $count - 5;
                        $noOfImagesPhone = $count - 1;
                    @endphp
                    <div class="position-absolute  bottom-0 end-0 mb-3 me-2">
                        <button type="button" class="btn text-white " data-bs-toggle="modal" style="background-color: rgba(0, 0, 0, 0.5)" data-bs-target="#galleryModal">
                            <div class="d-none d-lg-block">+{{ $noOfImagesWeb }} Images</div>
                            <div class="d-block d-lg-none">+{{ $noOfImagesPhone }} Images</div>
                        </button>
                    </div>
                @endif

            </div>
            {{-- About --}}
            <div class="row mt-6">
                <div class="col-lg-8">
                    <div class="about-content">
                        <div class="custom-font-h2 theme">{{ $masaya->translate('Get To Know Us') }}</div>
                        <div class="border-b custom-font-h1">{{ $hotel['hotelName'] }}</div>
                        <div class="rating" id="hotelDetails">
                            <span class="fa fa-star  @if ($hotel['starRating'] >= 1) {{ 'checked' }} @endif"></span>
                            <span class="fa fa-star  @if ($hotel['starRating'] >= 2) {{ 'checked' }} @endif"></span>
                            <span class="fa fa-star  @if ($hotel['starRating'] >= 3) {{ 'checked' }} @endif"></span>
                            <span class="fa fa-star  @if ($hotel['starRating'] >= 4) {{ 'checked' }} @endif"></span>
                            <span class="fa fa-star  @if ($hotel['starRating'] >= 5) {{ 'checked' }} @endif"></span>
                        </div>
                        <p class="border-b my-2 pb-2 custom-font-h6">
                            {{ $hotel['description'] }}
                        </p>
                        <div class="custom-font-h2 theme mt-4 mb-2">{{ $masaya->translate('Popular Amenities') }}</div>
                        <div class="d-flex gap-4 flex-wrap">
                            {{-- List Amenities --}}
                            @foreach ($hotel['hotel_facility'] as $hotelFacility)
                                @if ($hotelFacility['isHighlight'] == 1)
                                    <div class="d-flex align-items-center text-dark">
                                        <i class="hotel-icon {{ $hotelFacility['facility']['category']['icon'] ? $hotelFacility['facility']['category']['icon'] : 'fa fa-check' }} text-dark"></i>
                                        <p class="custom-font-h6 mb-0">{{ $hotelFacility['facility']['facility'] }}</p>
                                    </div>
                                @endif
                            @endforeach
                            <div class=""></div>
                        </div>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#amenetiesModal" class=" bg-transparent mt-2 theme d-flex align-items-center mb-5 mb-lg-0">
                            <div class=" custom-font-h6">{{ $masaya->translate('See all property amenities') }}</div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height=16>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
                {{-- Map --}}
                <div class="col-lg-4">
                    <div class="d-flex flex-column justify-content-center gap-1 text-dark">
                        <div class="custom-font-h2 theme mb-2">{{ $masaya->translate('Explore the area ') }}</div>
                        <div class="custom-font-h6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            {{ $hotel['address'] }} {{ $hotel['city'] }}, {{ $hotel['country'] }}
                        </div>
                        <div class="custom-font-h6 my-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            {{ $hotel['email'] }}

                        </div>
                        <div class="mb-2 custom-font-h6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            {{ $hotel['contactNumber'] }}

                        </div>

                    </div>
                    <div class="single-map mb-4">

                        <div class="map rounded overflow-hidden">
                            <div id="map" style="height: 400px; width: 100%;"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title fs-5" id="galleryModalLabel">{{ $masaya->translate('Masaya Hotel Gallery') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        @foreach ($hotel['hotel_image'] as $hotelImage)
                            <div class="col-md-6 col-lg-4 px-1">
                                <div class="cover-modal-image " style="background-image: url('{{ Storage::url($hotelImage['imagePath']) }}');"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-theme text-white" data-bs-dismiss="modal">{{ $masaya->translate('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="amenetiesModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="amenetiesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title custom-font-h2" style="color: black" id="amenetiesModalLabel">{{ $masaya->translate('Service & Amenities') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">
                    @php
                        $categoryCount = count($categories);
                        $col1 = round($categoryCount / 2);
                    @endphp
                    <div class="col-md-6 d-flex flex-column gap-4 text-dark">
                        @for ($i = 0; $i < $col1; $i++)
                            <div class="">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    @if (!empty($categories))
                                        <i class="hotel-icon {{ $categories[$i]['icon'] ? $categories[$i]['icon'] : 'fa fa-check' }}"></i>
                                        {{ $categories[$i]['category'] ? $categories[$i]['category'] : '' }}
                                    @else
                                        <i class="hotel-icon 'fa fa-check'"></i>
                                    @endif
                                </div>
                                @foreach ($hotel['hotel_facility'] as $hotelFacility)
                                    @if ($hotelFacility['facility']['categoryId'] == $categories[$i]['id'])
                                        <ul class="check-list">
                                            <li class="text-dark">{{ $hotelFacility['facility']['facility'] }}</li>
                                        </ul>
                                    @endif
                                @endforeach
                            </div>
                        @endfor
                    </div>
                    <div class="col-md-6 d-flex flex-column gap-4 text-dark">
                        @for ($i = $col1 + 1; $i < $categoryCount; $i++)
                            <div class="">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    @if (!empty($categories))
                                        <i class="hotel-icon {{ $categories[$i]['icon'] ? $categories[$i]['icon'] : 'fa fa-check' }}"></i>
                                        {{ $categories[$i]['category'] ? $categories[$i]['category'] : '' }}
                                    @else
                                        <i class="hotel-icon 'fa fa-check'"></i>
                                    @endif
                                </div>
                                @foreach ($hotel['hotel_facility'] as $hotelFacility)
                                    @if ($hotelFacility['facility']['categoryId'] == $categories[$i]['id'])
                                        <ul class="check-list">
                                            <li class="text-dark">{{ $hotelFacility['facility']['facility'] }}</li>
                                        </ul>
                                    @endif
                                @endforeach
                            </div>
                        @endfor
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- List of Room --}}
    @if (!empty($rooms))
        <div class="trending container" style="margin-top: -60px;">
            <div class="custom-font-h2 theme1 text-center">{{ $masaya->translate('What we offer') }}</div>
            <div class="border-b custom-font-h1 text-center">{{ $hotel['hotelName'] }} {{ $masaya->translate('Rooms') }}</div>
            <form action="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ Crypt::encryptString($hotel['id']) }}" id="sortRoom">
                <div class="row mt-4">
                    <div class="col-md-8 col-lg-9 mb-md-0 p-3">
                        <div class="list-results-sort">
                            <p class="m-0">{{ $masaya->translate('Showing') }} {{ count($rooms) }} {{ $masaya->translate('results') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3 p-3">
                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                            <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">
                                <select class="niceSelect " name="sortBy" id="sortBy">
                                    <option value="" hidden disabled>{{ $masaya->translate('Sort By') }}</option>
                                    {{-- <option value="2">Average rating</option> --}}
                                    <option value="price|asc" @if (Request::get('sortBy') == 'price|asc') {{ 'selected' }} @endif>{{ $masaya->translate('Price: low to high') }}</option>
                                    <option value="price|desc" @if (Request::get('sortBy') == 'price|desc') {{ 'selected' }} @endif>{{ $masaya->translate('Price: high to low') }}</option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="dates" value="{{ Request::get('dates') }}">
                    </div>
                </div>
            </form>
            <div class="row px-2">
                @foreach ($rooms as $room)
                    <div class="col-md-6 col-lg-4 p-1">
                        <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                            <a href="/hotelRoomDetail/{{ Crypt::encryptString($room['id']) }}" aria-label="{{ $hotel['hotelName'] }} Room image">
                                <div class="trend-image position-relative">
                                    <div class="card-bg-img" style="background-image: url('{{ Storage::url($room['room_type']['room_image'][0]['imagePath']) }}')">
                                    </div>

                                    <div class="color-overlay"></div>
                                </div>
                            </a>
                            <div class="trend-content p-3 position-relative mb-6 pb-4">
                                {{-- <div class="d-flex justify-content-end w-100 gap-1">
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                            <path
                                                d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15" />
                                        </svg>
                                    </a>&nbsp;
                                    <a href="#" class="">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                                            <path
                                                d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                        </svg>
                                    </a>
                                </div> --}}

                                <div class=" d-flex flex-column">
                                    <small class="theme text-truncate"> {{ $hotel['city'] }}, {{ $hotel['country'] }} </small>
                                    <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="/hotelRoomDetail/{{ Crypt::encryptString($room['id']) }}?&dates={{Request::get('dates')}}">
                                        {{ $hotel['hotelName'] }}
                                    </a>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="">{{ $room['room_type']['type'] }}</div>
                                    <div class="">|</div>
                                    <div class="tooltip-main d-flex align-items-center">
                                        <div class="rating">
                                            <span class="fa fa-star @if ($room['userRating'] >= 1) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($room['userRating'] >= 2) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($room['userRating'] >= 3) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($room['userRating'] >= 4) {{ 'checked' }} @endif"></span>
                                            <span class="fa fa-star @if ($room['userRating'] >= 5) {{ 'checked' }} @endif"></span>
                                        </div>
                                        <div class="tooltip-content-auto border">

                                            {{ $room['userRating'] > 0 ? 'Received ' . $room['userRating'] . ' ratings from guests.' : 'No reviews yet.' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ asset('images/hotelsvg/human.svg') }}" style="height: 1.2rem" alt="human">
                                        <small class="me-2">{{ $room['room_type']['adultMax'] }} adults, {{ $room['room_type']['childMax'] }}
                                            child/children</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ asset('images/hotelsvg/single bed.svg') }}" style="height: 1.2rem" alt="single bed">
                                        <small>{{ $room['room_type']['bedConfiguration'] }}</small>
                                    </div>

                                    @for ($i = 0; $i < count($room['rate_plan']['inclusion']); $i++)
                                        @if ($i < 3)
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="{{ $room['rate_plan']['inclusion'][$i]['amenity']['icon'] }} text-dark" style="height: 1.2rem"></i>
                                                <small>{{ $room['rate_plan']['inclusion'][$i]['amenity']['amenity'] }}</small>
                                            </div>
                                        @endif
                                    @endfor
                                    {{--
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('images/hotelsvg/tv.svg') }}" style="height: 1.2rem" alt="tv">
                                    <small>Flat-screen TVd</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('images/hotelsvg/wifi.svg') }}" style="height: 1.2rem" alt="wifi">
                                    <small>Free Wifi</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('images/hotelsvg/air conditioner.svg') }}" style="height: 1.2rem" alt="air conditioner">
                                    <small>Air conditioning</small>
                                </div> --}}

                                </div>
                            </div>

                            <div class="position-absolute bottom-0 start-0 p-3 d-flex flex-column gap-1">
                                <small class="mt-3" style="font-size:12px">From</small>
                                <div class="tooltip-main">
                                    <div class="fs-6 lh-1 fw-bold theme"> {{ $masaya->convert($room['price']) }} /
                                        {{ number_format($room['masayaPoints']) }}pts</div>
                                    <div class="tooltip-content border">
                                        Use <b> {{ number_format($room['masayaPoints']) }}</b> Masaya points to book this hotel!
                                        @if (Auth::user())
                                            <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>.
                                        @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                        @endif

                                    </div>
                                </div>
                                <small class="" style="font-size:12px">Per Night</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif


    {{-- Policy --}}
    <section>
        <div class="container">
            <div class="custom-font-h1 text-center mb-2">{{ $masaya->translate('Policy') }}</div>
            <ul class="rounded">
                <li class="list-group-item ">
                    <div class="row p-2 g-2">
                        <div class="col-md-4 p-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                            </svg>
                            {{ $masaya->translate('Check-in') }}
                        </div>
                        <div class="col-md-8 p-0">
                            <b>{{ $masaya->translate('From') }} {{ date('g:i A', strtotime($hotel['checkIn'])) }}</b>
                        </div>
                    </div>
                </li>
                <li class="list-group-item ">
                    <div class="row p-2 g-2">
                        <div class="col-md-4 p-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                            </svg>
                            {{ $masaya->translate('Check-out') }}
                        </div>
                        <div class="col-md-8 p-0">
                            <b>{{ $masaya->translate('Until') }} {{ date('g:i A', strtotime($hotel['checkOut'])) }}</b>
                        </div>
                    </div>
                </li>
                <li class="list-group-item ">
                    <div class="row p-2 g-2">
                        <div class="col-md-4 p-0">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>

                            {{ $masaya->translate('Cancellation / prepayment') }}
                        </div>
                        <div class="col-md-8 p-0">
                            @if (!empty($hotel['cancellation']))
                                <p class="custom-font-h6">
                                    {{ $hotel['cancellation'][0]['cancellationFee'] == 0 ? 'Free Cancellation' : $hotel['cancellation'][0]['cancellationFee'] . '% Cancellation Fee' }}
                                </p>
                                <p class="custom-font-h6">
                                    {{ $hotel['cancellation'][0]['daysToCancel'] > 0 ? 'Cancellation is allowed ' . $hotel['cancellation'][0]['daysToCancel'] . ' days prior to your booked date.' : '' }}
                                </p>
                            @endif
                            <div class="custom-font-h6 text-dark cancellation-policy" id="cancellation-policy">
                                {!! $hotel['cancellation'][0]['policy'] !!}

                            </div>
                            <button id="cancellation-policy-btn" class="bg-transparent mt-2 theme custom-font-h6"> {{ $masaya->translate('See More +') }}</button>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    {{-- Term and Condition --}}
    @if (!empty($hotel['terms_and_conditions']) && $hotel['terms_and_conditions'][0]['termsAndConditions'] != ' ')
        <section>
            <div class="container">
                <div class="custom-font-h1 text-center mb-2">{{ $masaya->translate('Terms and Conditions') }}</div>

                <div class="border rounded p-3">
                    <div id="term-condition" class="term-condition text-dark custom-font-h6">
                        {!! !empty($hotel['terms_and_conditions']) ? $hotel['terms_and_conditions'][0]['termsAndConditions'] : '' !!}
                    </div>
                    <button id="term-condition-btn" class="bg-transparent mt-2 theme custom-font-h6">
                        {{ $masaya->translate('See More +') }}
                    </button>

                </div>
            </div>
        </section>
    @endif


    <div id="back-to-top" style="display: block;">
        <a href="#" aria-label="Back to top"></a>
    </div>
@endsection

@section('customPageJS')
    {{-- <script>
        const policyDiv = document.getElementById('cancellation-policy');
        const toggleButton = document.getElementById('cancellation-policy-btn');

        const lineHeight = parseFloat(window.getComputedStyle(policyDiv).lineHeight); // Get line height
        const maxHeight = lineHeight * 7; // Maximum height for 7 lines

        // Check the content height and toggle button visibility
        if (policyDiv.scrollHeight <= maxHeight) {
            toggleButton.style.display = 'none'; // Hide button if content is less than 7 lines
        } else {
            policyDiv.style.maxHeight = `${maxHeight}px`;
            policyDiv.style.overflow = 'hidden';
        }

        // Toggle between showing full and truncated content
        toggleButton.addEventListener('click', () => {
            if (policyDiv.style.maxHeight) {
                policyDiv.style.maxHeight = '';
                policyDiv.style.overflow = '';
                toggleButton.textContent = '{{ $masaya->translate('See Less -') }}';
            } else {
                policyDiv.style.maxHeight = `${maxHeight}px`;
                policyDiv.style.overflow = 'hidden';
                toggleButton.textContent = '{{ $masaya->translate('See More +') }}';
            }
        });
    </script> --}}

    {{-- Search Destination --}}
    @include('customer.components.searchScript')
    @include('customer.components.termsScript')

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


    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_maps_api_key') }}"></script>
    <script>
        let map;
        let marker;
        let latitude = parseFloat("<?php echo $hotel['latitude']; ?>")
        let longitude = parseFloat("<?php echo $hotel['longitude']; ?>")

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: latitude,
                    lng: longitude
                },
                zoom: 20
            });
            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: false
            });
        }

        window.onload = initMap;
    </script>

    <script>
        function search() {
            document.getElementById('searchForm').submit()
        }
        $('#sortBy').on('change', function() {
            document.getElementById('sortRoom').submit()
        })
    </script>
@endsection
