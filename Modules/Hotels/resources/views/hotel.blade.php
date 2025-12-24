@extends('masayapoints::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel')
{{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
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

        .btn-circular {
            width: auto;
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        button.btn-cicular:hover {
            color: #fff;
            background: rgba(246, 20, 205, 0.5);
        }

        .btn-circular .fa-share-nodes {
            font-size: 20px;
        }

        /* Ensure lightbox appears above bootstrap modal */
        #lightboxOverlay,
        .lightboxOverlay {
            z-index: 99999 !important;
        }

        #lightbox,
        .lightbox {
            z-index: 100000 !important;
        }
    </style>
@endsection
@section('content')

    {{-- About  --}}
    <section style="margin-top: -60px;">
        <div class="container">
            <nav aria-label="breadcrumb mb-2" class="d-block">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">{{ $masaya->translate('Home') }}</a></li>
                    <li class="breadcrumb-item"><a href="/hotels">{{ $masaya->translate('Hotels') }}</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"> {{ $hotel['hotelName'] }}</li>
                </ul>
            </nav>

            {{-- Gallery --}}
            <div class="position-relative ">
                <div class="row">
                    <div class="col-lg-6 p-2">
                        <a href="{{ str_replace(' ', '%20', getImageResource($hotel->hotelImage[0]->imagePath)) }}"
                            data-lightbox="gallery" data-title="{{ $hotel['hotelName'] }}">
                            <div class="cover-image-main"
                                style="background-image: url('{{ str_replace(' ', '%20', getImageResource($hotel->hotelImage[0]->imagePath)) }}');">
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 p-2 d-none d-lg-block">
                        <div class="row h-100">
                            @php
                                $count = count($hotel->hotelImage);
                                $maxImages = min(5, $count); // Limit the maximum number of images to 4
                            @endphp

                            @if ($count > 1)
                                @for ($x = 1; $x < $maxImages; $x++)
                                    <div class="col-md-6 px-1 {{ $x == 1 || $x == 2 ? 'pb-1' : '' }}">
                                        <a href="{{ str_replace(' ', '%20', getImageResource($hotel->hotelImage[$x]->imagePath)) }}"
                                            data-lightbox="gallery" data-title="{{ $hotel['hotelName'] }}">
                                            <div class="cover-image"
                                                style="background-image: url('{{ str_replace(' ', '%20', getImageResource($hotel->hotelImage[$x]->imagePath)) }}');">
                                            </div>
                                        </a>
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
                        <button type="button" class="btn text-white " data-bs-toggle="modal"
                            style="background-color: rgba(0, 0, 0, 0.5)" data-bs-target="#galleryModal">
                            <div class="d-none d-lg-block">+{{ $noOfImagesWeb }} Images</div>
                            <div class="d-block d-lg-none">+{{ $noOfImagesPhone }} Images</div>
                        </button>
                    </div>
                @endif

            </div>
            {{-- Share Link --}}
            <div class="row">
                <div class="col"></div>
                <div class="col"></div>
                <div class="col col-lg-2 d-flex justify-content-end">
                    <div class="share-content">
                        <button class="btn example-popover theme d-inline-flex align-items-center"
                            data-bs-placement="bottom" aria-expanded="false" type="button" role="button"
                            aria-label="Share this link" tabindex="0">
                            <i class="fa-solid fa-share me-2"></i>
                            <div>Share</div>
                        </button>

                        <div hidden>
                            <div id="mypopover-content" class="container">
                                <div class="row">
                                    <div class="col-sm text-center">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(Request::fullUrl()) }}"
                                            target="_blank" aria-label="facebook" class="theme">
                                            <i class="fab fa-facebook" aria-hidden="true" style="font-size: 1rem;"></i>
                                            <p class="link-opacity-100-hover">Facebook</p>
                                        </a>
                                    </div>
                                    <div class="col-sm text-center">
                                        <a href="https://wa.me/?text=Check%20this%20hotel%20at%20Masayatrip%20Philippines%20!%20{{ urlencode(Request::fullUrl()) }}"
                                            target="_blank" rel="noopener noreferrer" aria-label="whatsapp" class="theme">
                                            <i class="fab fa-whatsapp" aria-hidden="true" class="my-1"
                                                style="font-size: 1rem;"></i>
                                            <p class="link-opacity-100-hover">WhatsApp</p>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm text-center">
                                        <a href="https://x.com/intent/tweet?text=Check%20this%20hotel%20at%20Masayatrip%20Philippines%20!&url={{ urlencode(Request::fullUrl()) }}"
                                            target="_blank" aria-label="twitter" class="theme">
                                            <i class="fab fa-twitter" aria-hidden="true" style="font-size: 1rem;"
                                                class="my-1"></i>
                                            <p class="link-opacity-100-hover">Twitter</p>
                                        </a>
                                    </div>
                                    <div class="col-sm text-center">
                                        <a type="button" onclick="copyLink()" id="copyLink" aria-label="copy link"
                                            class="theme">
                                            <i class="fas fa-link" aria-hidden="true" style="font-size: 1rem;"
                                                class="my-1"></i>
                                            <p class="link-opacity-100-hover">Copy link</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                            {!! $hotel['description'] !!}
                        </p>
                        <div class="custom-font-h2 theme mt-4 mb-2">{{ $masaya->translate('Popular Amenities') }}</div>
                        <div class="d-flex gap-4 flex-wrap">
                            {{-- List Amenities --}}
                            @foreach ($hotel->hotelFacility as $hotelFacility)
                                @if ($hotelFacility['isHighlight'] == 1)
                                    <div class="d-flex align-items-center text-dark">
                                        <i
                                            class="hotel-icon {{ $hotelFacility['facility']['category']['icon'] ? $hotelFacility['facility']['category']['icon'] : 'fa fa-check' }} text-dark"></i>
                                        <p class="custom-font-h6 mb-0">{{ $hotelFacility['facility']['facility'] }}</p>
                                    </div>
                                @endif
                            @endforeach
                            <div class=""></div>
                        </div>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#amenetiesModal"
                            class=" bg-transparent mt-2 theme d-flex align-items-center mb-5 mb-lg-0">
                            <div class=" custom-font-h6">{{ $masaya->translate('See all property amenities') }}</div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" height=16>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>
                {{-- Map --}}
                <div class="single-map mb-4">
                    <div class="border border-dark map rounded overflow-hidden">
                        <div id="map" style="height: 200px; width: 100%;"></div>
                        <div class="custom-font-h3 text-dark p-3">
                            {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg> --}}
                            {{ $hotel['address'] }}
                            <div>
                                <a id="map-link"
                                    href="https://www.google.com/maps?q={{ $hotel['latitude'] }},{{ $hotel['longitude'] }}"
                                    target="_blank" class="text-primary">
                                    View in Maps
                                </a>
                            </div>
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
                    <div class="modal-title fs-5" id="galleryModalLabel">{{ $masaya->translate('Masaya Hotel Gallery') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        @foreach ($hotel->hotelImage as $hotelImage)
                            <div class="col-md-6 col-lg-4 px-1">
                                <a href="{{ str_replace(' ', '%20', getImageResource($hotelImage['imagePath'])) }}"
                                    data-lightbox="gallery" data-title="{{ $hotel['hotelName'] }}" class="d-block">
                                    <div class="cover-modal-image "
                                        style="background-image: url('{{ str_replace(' ', '%20', getImageResource($hotelImage['imagePath'])) }}');">
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-theme text-white"
                        data-bs-dismiss="modal">{{ $masaya->translate('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="amenetiesModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="amenetiesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title custom-font-h2" style="color: black" id="amenetiesModalLabel">
                        {{ $masaya->translate('Service & Amenities') }}</div>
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
                                        <i
                                            class="hotel-icon {{ $categories[$i]['icon'] ? $categories[$i]['icon'] : 'fa fa-check' }}"></i>
                                        {{ $categories[$i]['category'] ? $categories[$i]['category'] : '' }}
                                    @else
                                        <i class="hotel-icon 'fa fa-check'"></i>
                                    @endif
                                </div>
                                @foreach ($hotel->hotelFacility as $hotelFacility)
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
                                        <i
                                            class="hotel-icon {{ $categories[$i]['icon'] ? $categories[$i]['icon'] : 'fa fa-check' }}"></i>
                                        {{ $categories[$i]['category'] ? $categories[$i]['category'] : '' }}
                                    @else
                                        <i class="hotel-icon 'fa fa-check'"></i>
                                    @endif
                                </div>
                                @foreach ($hotel->hotelFacility as $hotelFacility)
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
        <div id="app-hotels" class="trending container" style="margin-top: -60px; z-index: 2;">
            @php
                $translations = [
                    'makeabooking' => $masaya->translateVue('MAKE A BOOKING'),
                    'booking_failed' => $masaya->translateVue('Booking Failed'),
                    'valid_date_and_rooms' => $masaya->translateVue('Please select a valid date and number of rooms.'),
                    'dates' => $masaya->translateVue('Dates'),
                    'select_date' => $masaya->translateVue('Select date range'),
                    'adults' => $masaya->translateVue('Adults 12 + Yrs'),
                    'children' => $masaya->translateVue('Children 2 - 12 Yrs'),
                    'no_of_rooms' => $masaya->translateVue('No. Of Rooms'),
                    'maximum_rooms' => $masaya->translateVue('You have reached the maximum number of rooms.'),
                    'maximum_adults' => $masaya->translateVue(
                        'You have reached the maximum number of adults, please add more rooms.',
                    ),
                    'maximum_children' => $masaya->translateVue(
                        'You have reached the maximum number of children, please add more rooms.',
                    ),
                    'price_details' => $masaya->translateVue('Price Detail'),
                    'room' => $masaya->translateVue('Room'),
                    'night' => $masaya->translateVue('Night'),
                    'breakdown' => $masaya->translateVue('Breakdown'),
                    'total' => $masaya->translateVue('Total'),
                    'booknow' => $masaya->translateVue('Book Now'),
                ];
            @endphp

            <rooms :hotel-id="{{ $hotel['id'] }}" :hotel="{{ json_encode($hotel) }}" :rooms="{{ json_encode($rooms) }}"
                :authenticated="{{ auth()->check() ? 1 : 0 }}" :start_date="'{{ session('startDate') }}'"
                :end_date="'{{ session('endDate') }}'" :total_adults="'{{ request()->adults }}'"
                :total_children="'{{ request()->children }}'" :total_rooms="'{{ request()->rooms }}'"
                :translations="{{ json_encode($translations) }}" :currency="'{{ session('currency') }}'" />
        </div>
    @endif



    {{-- Policy --}}
    <section style="z-index: 1;">
        <div class="container">
            <div class="custom-font-h1 text-center mb-2">{{ $masaya->translate('Policy') }}</div>
            <ul class="rounded">
                <li class="list-group-item ">
                    <div class="row p-2 g-2">
                        <div class="col-md-4 p-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor"height="20">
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
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" height="20">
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

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" height="20">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>

                            {{ $masaya->translate('Cancellation / prepayment') }}
                        </div>
                        <div class="col-md-8 p-0">
                            @if (!empty($hotel['cancellation']) && isset($hotel['cancellation'][0]))
                                <p class="custom-font-h6">
                                    {{ $hotel['cancellation'][0]['cancellationFee'] == 0 ? 'Free Cancellation' : $hotel['cancellation'][0]['cancellationFee'] . '% Cancellation Fee' }}
                                </p>
                                <p class="custom-font-h6">
                                    {{ $hotel['cancellation'][0]['daysToCancel'] > 0 ? 'Cancellation is allowed ' . $hotel['cancellation'][0]['daysToCancel'] . ' days prior to your booked date.' : '' }}
                                </p>
                                <div class="custom-font-h6 text-dark cancellation-policy" id="cancellation-policy">
                                    {!! $hotel['cancellation'][0]['policy'] !!}
                                </div>
                            @endif
                            {{--                            <button id="cancellation-policy-btn" class="bg-transparent mt-2 theme custom-font-h6"> {{ $masaya->translate('See More +') }}</button> --}}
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
    @vite(['resources/assets/js/app.js'], 'build-hotel')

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


    {{--    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_maps_api_key') }}"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous">
    </script>

    <script>
        let popover = new bootstrap.Popover(document.querySelector('.example-popover'), {
            container: 'body',
            html: true,
            content: document.getElementById('mypopover-content'),
        });
    </script>

    <script>
        function copyLink() {
            const url = window.location.href;
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    const linkElement = document.getElementById('copyLink');
                    const textElement = linkElement.querySelector('p');
                    const originalText = textElement.innerText;

                    textElement.innerText = 'Copied!';

                    setTimeout(() => {
                        textElement.innerText = originalText;
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy: ', err);
                    alert('Link copied to clipboard!');
                });
            } else {
                // Fallback
                const tempInput = document.createElement("input");
                tempInput.value = url;
                document.body.appendChild(tempInput);
                tempInput.select();
                try {
                    document.execCommand("copy");
                    const linkElement = document.getElementById('copyLink');
                    const textElement = linkElement.querySelector('p');
                    const originalText = textElement.innerText;
                    textElement.innerText = 'Copied!';
                    setTimeout(() => {
                        textElement.innerText = originalText;
                    }, 2000);
                } catch (e) {
                    alert('Link copied to clipboard!');
                }
                document.body.removeChild(tempInput);
            }
        }
    </script>
    {{--    <script> --}}
    {{--        let map; --}}
    {{--        let marker; --}}
    {{--        let latitude = parseFloat("<?php echo $hotel['latitude']; ?>") --}}
    {{--        let longitude = parseFloat("<?php echo $hotel['longitude']; ?>") --}}
    {{--        console.log('latitude',latitude) --}}

    {{--        function initMap() { --}}
    {{--            map = new google.maps.Map(document.getElementById('map'), { --}}
    {{--                center: { --}}
    {{--                    lat: latitude, --}}
    {{--                    lng: longitude --}}
    {{--                }, --}}
    {{--                zoom: 20 --}}
    {{--            }); --}}
    {{--            marker = new google.maps.Marker({ --}}
    {{--                map: map, --}}
    {{--                position: map.getCenter(), --}}
    {{--                draggable: false --}}
    {{--            }); --}}
    {{--        } --}}

    {{--        function copyLink() { --}}
    {{--            const url = "{{ Request::fullUrl() }}"; --}}
    {{--            navigator.clipboard.writeText(url).then(() => { --}}
    {{--            const popoverContent = document.createElement('div'); --}}
    {{--            popoverContent.innerHTML = 'Link copied!'; --}}
    {{--            const popover = new bootstrap.Popover(document.getElementById('copyLink'), { --}}
    {{--                container: 'body', --}}
    {{--                html: true, --}}
    {{--                content: popoverContent, --}}
    {{--                trigger: 'manual' --}}
    {{--            }); --}}
    {{--            popover.show(); --}}
    {{--            setTimeout(() => { --}}
    {{--                popover.hide(); --}}
    {{--            }, 2000); --}}
    {{--            }); --}}
    {{--        } --}}


    {{--        let popover = new bootstrap.Popover(document.querySelector('.example-popover'), { --}}
    {{--            container: 'body', --}}
    {{--            html: true, --}}
    {{--            content: document.getElementById('mypopover-content'), --}}
    {{--       });

{{--        window.onload = initMap; --}}


    {{--    </script> --}}
    <script>
        (g => {
            var h, a, k, p = "The Google Maps JavaScript API",
                c = "google",
                l = "importLibrary",
                q = "__ib__",
                m = document,
                b = window;
            b = b[c] || (b[c] = {});
            var d = b.maps || (b.maps = {}),
                r = new Set,
                e = new URLSearchParams,
                u = () => h || (h = new Promise(async (f, n) => {
                    await (a = m.createElement("script"));
                    e.set("libraries", "places"); // Add "places" library for autocomplete
                    for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                    e.set("callback", "initMap");
                    a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                    d[q] = f;
                    a.onerror = () => h = n(Error(p + " could not load."));
                    a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                    m.head.append(a);
                }));
            d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
                d[l](f, ...n))
        })({
            key: "AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI",
            v: "weekly",
        });
    </script>
    <script>
        let map;
        let marker;

        document.addEventListener("DOMContentLoaded", function() {
            initMap();

            Livewire.hook('message.processed', (message, component) => {
                initMap();
            });
        });

        async function initMap() {

            const {
                Map
            } = await google.maps.importLibrary("maps");

            let lat = parseFloat("<?php echo $hotel['latitude']; ?>")
            let lng = parseFloat("<?php echo $hotel['longitude']; ?>")


            map = new Map(document.getElementById("map"), {
                center: {
                    lat: lat,
                    lng: lng
                },
                zoom: 12,
            });

            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: true
            });

            google.maps.event.addListener(marker, 'dragend', function(event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
            initAutocomplete();
        }

        function initAutocomplete() {
            let inputAddress = document.getElementById('address');
            let autocomplete = new google.maps.places.Autocomplete(inputAddress);

            autocomplete.addListener('place_changed', function() {
                let place = autocomplete.getPlace();
                if (!place.geometry) {
                    return;
                }

                let lat = place.geometry.location.lat();
                let lng = place.geometry.location.lng();

                inputAddress.value = place.name;
                inputAddress.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                // window.Livewire.dispatch('test',  place.formatted_address );

                let latInput = document.getElementById("latitude");
                let lngInput = document.getElementById("longitude");

                latInput.value = lat;
                lngInput.value = lng;

                latInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                lngInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));

                place.address_components.forEach((component) => {
                    if (component.types.includes("locality")) {
                        document.getElementById("city").value = component.long_name; // City
                        document.getElementById("city").dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                    }
                    if (component.types.includes("country")) {
                        document.getElementById("country").value = component.long_name; // Country
                        document.getElementById("country").dispatchEvent(new Event('input', {
                            bubbles: true
                        }));
                    }
                })
                google.maps.event.trigger(inputAddress, 'blur');
                setTimeout(() => autocomplete.close(), 100);
                // Update map with new location
                updateMap(lat, lng);

            });
        }

        function updateMap(lat, lng) {
            let location = new google.maps.LatLng(lat, lng);
            map.setCenter(location);
            marker.setPosition(location);
        }
    </script>
@endsection
