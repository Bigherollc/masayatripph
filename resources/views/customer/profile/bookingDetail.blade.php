@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel Booking Details')
@section('customPageCSS')
    <style>
        .bg-profile {
            position: relative;
            background-image: url({{ asset('images/header/profile.jpeg') }});
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            height: 3rem;
            width: 3rem;
        }

        b input::placeholder {
            opacity: 0.5;
        }

        input::-ms-input-placeholder {
            opacity: 0.5;
        }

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



        .cover-image-main {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .rating-main {
            position: relative;
            cursor: pointer;
            display: inline-block;
        }

        .tooltip-content {
            visibility: hidden;
            width: 200px;
            background-color: white;
            color: black;
            text-align: center;
            border-radius: 5px;
            font-size: 12px;
            padding: 16px;
            position: absolute;
            z-index: 1;
            text-align: start;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;

        }

        .rating-main:hover .tooltip-content {
            visibility: visible;
            opacity: 1;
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

        .post-rating {
            display: inline-block;
        }

        .post-rating input {
            display: none;
        }

        .custom-font-h7 {
            font-size: 12px;
        }

        .post-rating label {
            float: right;
            cursor: pointer;
            color: #ccc;
            transition: color 0.3s;
        }

        .post-rating label:before {
            content: '\2605';
            font-size: 30px;
        }

        .post-rating input:checked~label,
        .post-rating label:hover,
        .post-rating label:hover~label {
            color: #F614CD;
            transition: color 0.3s;
        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container">
            <nav aria-label="breadcrumb" class="d-block mt-5 mb-2">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/listBooking">My Bookings</a></li>
                    <li class="breadcrumb-item"><a href="/listBooking#containerHotel">Hotel Bookings</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">
                        {{ $masaya->translate('Booking Details') }}
                    </li>
                </ul>
            </nav>
            <div class="row">
                <div class="col-lg-7 col-xl-8 order-2 order-lg-1">
                    <div class="single-content">

                        <div class="row gy-2 h-100 align-items-center">
                            <div class="col-md-4 h-100">
                                <div id="hotelroomCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @for ($x = 0; $x < count($room['room_type']['room_image']); $x++)
                                            <div class="carousel-item @if ($x == 0) {{ 'active' }} @endif">
                                                <div class="cover-image-main" style="background-image: url('{{ Storage::url($room['room_type']['room_image'][$x]['imagePath']) }}');"></div>
                                            </div>
                                        @endfor
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-8 h-100">
                                <div class="fs-5 fw-bold text-dark">{{ $hotel['hotelName'] }}</div>

                                <div class="d-flex gap-2 align-items-center mb-2">
                                    <div class=" d-flex align-items-center">
                                        <div class="">{{ $room['room_type']['type'] }} </div>
                                    </div>
                                    |
                                    <div class="rating" id="hotelDetails">
                                        <span class="fa fa-star @if ($reviews['average'] >= 1) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 2) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 3) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 4) {{ 'checked' }} @endif"></span>
                                        <span class="fa fa-star @if ($reviews['average'] >= 5) {{ 'checked' }} @endif"></span>
                                    </div>
                                    <span class="custom-font-h6">({{ $noOfReviews > 0 ? $noOfReviews . ' Reviews' : 'No Reviews Yet' }})</span>
                                </div>
                                <div class="d-flex gap-1 text-dark">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <p class="custom-font-h6">{{ $hotel['address'] }} {{ $hotel['city'] }}, {{ $hotel['country'] }}</p>
                                </div>
                                <div class="d-flex gap-1 text-dark">
                                    <div class="flex " style="padding-top: 5px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <p class="custom-font-h6 text-break pt-1" id="contact-number">{{ $hotel['contactNumber'] }}</p>
                                        <button class="bg-theme rounded px-2 py-1 text-white bg- border-0 custom-font-h7" id="contact-button" onClick="toggleContactNumbers()">See more +</button>
                                    </div>



                                </div>
                                {{--  Email is disabled now  --}}
                                {{-- <div class="d-flex gap-1 text-dark">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                    <p class="custom-font-h6">{{ $hotel['email'] }}</p>
                                </div> --}}

                            </div>
                        </div>

                        <div class="my-4 d-flex flex-column gap-2">
                            {{-- Show adults, children --}}
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('images/hotelsvg/human.svg') }}" style="height: 2rem" alt="human">
                                <div class="text-dark"><b>{{ $room['room_type']['adultMax'] }}</b> adults, <b>{{ $room['room_type']['childMax'] }}</b>
                                    child/children</div>
                            </div>

                            <div class="d-flex align-items-center gap-2 text-dark">
                                <img src="{{ asset('images/hotelsvg/single bed.svg') }}" style="height: 2rem" alt="single bed">
                                <div>{{ $room['room_type']['bedConfiguration'] }}</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('images/hotelsvg/ring bell.svg') }}" class="hotel-icon" alt="ring bell">
                                <div class="text-dark">From <b> {{ date('D M d', strtotime($room['date'])) }}, {{ date('g:i A', strtotime($hotel['checkIn'])) }}</b> - Until <b>
                                        {{ date('D M d', strtotime('+' . $nights . ' day' . $room['date'])) }}, {{ date('g:i A', strtotime($hotel['checkOut'])) }}
                                    </b></div>
                            </div>

                            {{-- Show this if the Status is Cancelled --}}
                            {{-- <div class="d-flex align-items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="height: 2rem;color:black;">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                        </svg>
                                        <div><b>Sep 13 2024</b></div>

                                    </div> --}}
                        </div>

                        <div class="custom-font-h2 theme mt-5 mb-2">{{ $masaya->translate('Facilities & Amenities') }}</div>
                        <div class="d-flex gap-4 flex-wrap">
                            {{-- List Amenities --}}
                            @foreach ($room['rate_plan']['inclusion'] as $inclusion)
                                <div class="d-flex align-items-center gap-2 text-dark">
                                    <i class="hotel-icon {{ $inclusion['amenity']['icon'] }} text-dark"></i>
                                    {{ $inclusion['amenity']['amenity'] }}
                                </div>
                            @endforeach
                            @foreach ($hotel['hotel_facility'] as $hotelFacility)
                                @if ($hotelFacility['isHighlight'] == 1)
                                    <div class="d-flex align-items-center gap-2 text-dark">
                                        <i class="hotel-icon {{ $hotelFacility['facility']['category']['icon'] ? $hotelFacility['facility']['category']['icon'] : 'fa fa-check' }} text-dark"></i>
                                        {{ $hotelFacility['facility']['facility'] }}
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="row mt-3 ">

                            <div id="single-map" class=" col-12 single-map">
                                <div class="map rounded overflow-hidden bg-danger">
                                    <div id="map" style="height: 350px; width: 100%">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Guest info --}}
                        <div class="border p-3 rounded mt-3">
                            <div class="custom-font-h2 mb-2 theme">{{ $masaya->translate('Guest Info') }}</div>
                            <div class="row text-dark g-3">
                                <div class="col-12 border-bottom ">
                                    <td style="border: none;">
                                        <div class="d-flex">
                                            @if ($transaction['paymentMethod'] == 'Masaya Points')
                                                <div class="bg-dark custom-font-h7 text-white p-1">MT Masaya Points</div>
                                            @elseif($transaction['paymentMethod'] == 'Epic Points')
                                                <div class="bg-dark custom-font-h7 text-white p-1">EP Epic Points</div>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 0 148 43" fill="none">
                                                    <g clip-path="url(#clip0_471_16720)">
                                                        <path
                                                            d="M33.225 0.246094C29.8429 0.245183 26.5947 1.56799 24.1754 3.93151L25.4869 6.42342L24.9492 6.85623C23.8127 4.88731 22.184 3.24764 20.2227 2.09801C18.2614 0.948375 16.035 0.328271 13.7618 0.298547C6.62705 0.298547 0.8563 6.54147 0.8563 13.8598V29.5983C0.850744 29.7324 0.873076 29.8662 0.921861 29.9912C0.970646 30.1162 1.04485 30.2298 1.13976 30.3247C1.23466 30.4196 1.3482 30.4938 1.47324 30.5426C1.59828 30.5914 1.7321 30.6137 1.86621 30.6081H7.03366C7.15988 30.6099 7.28517 30.5863 7.40213 30.5389C7.51909 30.4914 7.62531 30.4209 7.71457 30.3316C7.80382 30.2424 7.87428 30.1361 7.92177 30.0192C7.96926 29.9022 7.99282 29.7769 7.99106 29.6507V13.6893C7.99106 10.0564 10.1944 7.13166 13.9454 7.13166C17.4472 7.13166 19.9523 9.75472 19.9523 13.6238V26.7391C19.9433 26.8691 19.9611 26.9996 20.0043 27.1226C20.0476 27.2455 20.1155 27.3584 20.2039 27.4542C20.2923 27.5499 20.3994 27.6266 20.5185 27.6796C20.6376 27.7325 20.7662 27.7606 20.8966 27.7621H25.7886C25.9189 27.7606 26.0476 27.7325 26.1667 27.6796C26.2858 27.6266 26.3929 27.5499 26.4813 27.4542C26.5697 27.3584 26.6376 27.2455 26.6809 27.1226C26.7242 26.9996 26.7418 26.8691 26.7329 26.7391V13.6238C26.6748 12.7862 26.791 11.9456 27.0742 11.1553C27.3574 10.3649 27.8014 9.6418 28.3783 9.03172C28.9551 8.42163 29.6521 7.9378 30.4254 7.61075C31.1987 7.28371 32.0314 7.12058 32.8709 7.13166C36.6088 7.13166 38.6941 10.1088 38.6941 13.6893V29.6245C38.7043 29.8842 38.8157 30.1297 39.0043 30.3086C39.193 30.4874 39.444 30.5855 39.704 30.5819H44.819C44.9536 30.5895 45.0883 30.5686 45.2143 30.5205C45.3403 30.4725 45.4546 30.3983 45.55 30.303C45.6453 30.2077 45.7194 30.0933 45.7675 29.9673C45.8156 29.8413 45.8365 29.7066 45.8289 29.572V13.8336C45.8289 6.489 40.3073 0.246094 33.225 0.246094Z"
                                                            fill="#75EEA5" />
                                                        <path
                                                            d="M79.5607 0.83599H74.8654C74.7349 0.826886 74.6039 0.845008 74.4808 0.889203C74.3576 0.933398 74.245 1.00271 74.15 1.09273C74.0551 1.18275 73.9799 1.29151 73.9292 1.41213C73.8785 1.53275 73.8534 1.66258 73.8555 1.79341V2.43606L75.5212 5.05914L75.0622 5.50505C73.6872 3.8842 71.9806 2.57716 70.0574 1.67215C68.1343 0.767138 66.0394 0.285208 63.9141 0.258911C59.9523 0.446798 56.2141 2.14989 53.4725 5.01607C50.7309 7.88225 49.1955 11.6923 49.1837 15.6586C49.1719 19.6249 50.6846 23.444 53.4091 26.3264C56.1337 29.2089 59.8616 30.9341 63.8223 31.1456C65.9576 31.1227 68.0633 30.6426 69.9976 29.7377C71.9319 28.8327 73.6498 27.524 75.0359 25.8994L75.4294 26.2142L73.7637 28.9422V29.5455C73.7619 29.6786 73.7869 29.8107 73.837 29.934C73.8871 30.0574 73.9614 30.1694 74.0556 30.2635C74.1497 30.3577 74.2617 30.432 74.3851 30.4821C74.5084 30.5322 74.6405 30.5572 74.7736 30.5554H79.5607C79.6953 30.563 79.83 30.5421 79.956 30.494C80.082 30.446 80.1964 30.3718 80.2917 30.2765C80.387 30.1812 80.4612 30.0668 80.5092 29.9408C80.5573 29.8148 80.5782 29.6801 80.5706 29.5455V1.79341C80.5769 1.66145 80.5547 1.52969 80.5055 1.40711C80.4562 1.28452 80.3811 1.174 80.2852 1.0831C80.1893 0.992211 80.075 0.923085 79.95 0.880438C79.8249 0.83779 79.6921 0.822627 79.5607 0.83599ZM63.8223 24.5092C61.4883 24.5092 59.2499 23.582 57.5995 21.9316C55.9491 20.2812 55.0219 18.0428 55.0219 15.7088C55.0219 13.3748 55.9491 11.1364 57.5995 9.48599C59.2499 7.83559 61.4883 6.90841 63.8223 6.90841C66.1563 6.90841 68.3947 7.83559 70.0451 9.48599C71.6955 11.1364 72.6227 13.3748 72.6227 15.7088C72.6227 18.0428 71.6955 20.2812 70.0451 21.9316C68.3947 23.582 66.1563 24.5092 63.8223 24.5092Z"
                                                            fill="#75EEA5" />
                                                        <path
                                                            d="M146.66 0.83599H141.965C141.835 0.826886 141.704 0.845008 141.58 0.889203C141.457 0.933398 141.345 1.00271 141.25 1.09273C141.155 1.18275 141.08 1.29151 141.029 1.41213C140.978 1.53275 140.953 1.66258 140.955 1.79341V2.43606L142.621 5.05914L142.162 5.50505C140.787 3.8842 139.08 2.57716 137.157 1.67215C135.234 0.767138 133.139 0.285208 131.014 0.258911C126.913 0.258911 122.98 1.88805 120.08 4.78793C117.18 7.6878 115.551 11.6209 115.551 15.7219C115.551 19.823 117.18 23.756 120.08 26.6559C122.98 29.5558 126.913 31.1849 131.014 31.1849C133.149 31.162 135.255 30.6819 137.189 29.777C139.123 28.8721 140.841 27.5633 142.227 25.9388L142.621 26.2536L140.955 28.9816V29.5848C140.953 29.718 140.978 29.8501 141.028 29.9734C141.079 30.0967 141.153 30.2087 141.247 30.3029C141.341 30.397 141.453 30.4713 141.577 30.5215C141.7 30.5716 141.832 30.5965 141.965 30.5947H146.66C146.795 30.6023 146.93 30.5814 147.056 30.5334C147.182 30.4853 147.296 30.4112 147.391 30.3158C147.487 30.2205 147.561 30.1061 147.609 29.9801C147.657 29.8542 147.678 29.7195 147.67 29.5848V1.79341C147.677 1.66145 147.654 1.52969 147.605 1.40711C147.556 1.28452 147.481 1.174 147.385 1.0831C147.289 0.992211 147.175 0.923085 147.05 0.880438C146.925 0.83779 146.792 0.822627 146.66 0.83599ZM131.014 24.5092C128.68 24.5092 126.441 23.582 124.791 21.9316C123.141 20.2812 122.213 18.0428 122.213 15.7088C122.213 13.3748 123.141 11.1364 124.791 9.48599C126.441 7.83559 128.68 6.90841 131.014 6.90841C133.348 6.90841 135.586 7.83559 137.237 9.48599C138.887 11.1364 139.814 13.3748 139.814 15.7088C139.814 18.0428 138.887 20.2812 137.237 21.9316C135.586 23.582 133.348 24.5092 131.014 24.5092Z"
                                                            fill="#75EEA5" />
                                                        <path
                                                            d="M111.692 0.836614H106.879C106.105 0.836614 105.686 1.25631 105.686 1.66289V16.1816C105.754 17.1966 105.606 18.2146 105.252 19.1684C104.898 20.1222 104.346 20.9901 103.632 21.715C102.918 22.44 102.059 23.0054 101.111 23.3741C100.163 23.7428 99.1471 23.9064 98.1311 23.8541C93.908 23.8541 91.18 20.7064 91.18 16.1816V1.66289C91.18 1.25631 90.5242 0.836614 90.1046 0.836614H84.8584C84.6453 0.854468 84.4453 0.947259 84.294 1.09852C84.1428 1.24977 84.05 1.44972 84.0321 1.66289V16.0898C83.99 19.8609 85.4425 23.4954 88.0722 26.1987C90.7018 28.9021 94.2947 30.4545 98.0655 30.5167C101.669 30.52 105.149 29.2044 107.85 26.8181L108.125 27.0673L105.987 29.9789V31.1462C105.987 34.1234 101.515 35.789 98.9049 35.789H97.2393C97.1056 35.7802 96.9714 35.798 96.8447 35.8415C96.7179 35.885 96.6011 35.9533 96.501 36.0424C96.4009 36.1315 96.3195 36.2397 96.2616 36.3605C96.2037 36.4814 96.1705 36.6126 96.1638 36.7465V41.4942C96.1872 41.7609 96.3115 42.0085 96.5114 42.1865C96.7113 42.3645 96.9718 42.4593 97.2393 42.4516H98.9049C106.879 42.4516 112.702 37.8088 112.702 29.0609V1.66289C112.667 1.42429 112.544 1.20747 112.357 1.05471C112.17 0.901952 111.933 0.824202 111.692 0.836614Z"
                                                            fill="#75EEA5" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_471_16720">
                                                            <rect width="146.879" height="42.2314" fill="white" transform="translate(0.804688 0.246094)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            @endif
                                        </div>
                                        <p>{{ substr($transaction['paymentReferenceNo'], 0, 2) }}****************{{ substr($transaction['paymentReferenceNo'], 18) }}</p>
                                    </td>
                                </div>

                                <div class="col-6 ">
                                    <div class="d-flex gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>

                                        <p class="custom-font-h6">{{ $masaya->translate('Guest Name') }}</p>
                                    </div>
                                </div>
                                <div class="col-6 ">
                                    <p class="custom-font-h3 text-break">{{ $transaction['guest_information'][0]['firstName'] }} {{ $transaction['guest_information'][0]['lastName'] }}</p>
                                </div>
                                <div class="col-6 ">
                                    <div class="d-flex gap-1 text-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        <p class="custom-font-h6">{{ $masaya->translate('Email') }}</p>
                                    </div>
                                </div>
                                <div class="col-6 ">
                                    <p class="custom-font-h3 text-break">{{ $transaction['guest_information'][0]['email'] }}</p>
                                </div>
                                <div class="col-6 ">
                                    <div class="d-flex gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                        <p class="custom-font-h6">{{ $masaya->translate('Contact Number') }}</p>
                                    </div>
                                </div>
                                <div class="col-6 ">
                                    <p class="custom-font-h3 text-break">{{ $transaction['guest_information'][0]['mobileNo'] }}</p>
                                </div>
                            </div>

                        </div>

                        {{-- Mobile Cancellation  --}}
                        {{-- <div class="d-block d-lg-none ">
                            @php $daysLeft = (strtotime($room['date']) - strtotime(date('Y-m-d'))) / (60*60*24) + 1; @endphp
                            @if ($transaction['transactionStatusId'] == $paid && $transaction['paymentMethod'] == 'Masaya Points')
                                <div class="border rounded mt-3 p-4 py-6">
                                    <div class="mb-1 text-dark custom-font-h2 lh-1">

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                            style="margin-bottom: 6px;">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                        </svg>

                                        <b>{{ $masaya->translate('Cancel') }}</b> {{ $masaya->translate('Your Booking') }}. <br>
                                        <small class="custom-font-h6">{{ $masaya->translate('This is purchased with Masaya Points hence this booking is non-cancellable and non-refundable.') }}</small>
                                    </div>
                                </div>
                            @elseif ($transaction['transactionStatusId'] == $paid && (!empty($hotel['cancellation']) && $daysLeft >= $hotel['cancellation'][0]['daysToCancel']))
                                <form action="/cancelBooking/{{ Crypt::encryptString($transaction['id']) }}" method="POST" id="cancelBooking">
                                    @csrf
                                    <div class="border rounded mt-3 p-4 py-6">
                                        <div class="mb-1 text-dark custom-font-h2 lh-1">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                style="margin-bottom: 6px;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>

                                            <b>{{ $masaya->translate('Cancel') }}</b> {{ $masaya->translate('Your Booking') }}. <br>
                                        </div>

                                        <p class="custom-font-h6">
                                            {{ $masaya->translate('Are you sure you want to cancel your book order?') }}
                                        </p>
                                        <div class="mb-3">
                                            <textarea class="form-control" id="reason" rows="3" name="reasonForCancellation" required></textarea>
                                            <small id="requiredReason" hidden style="color:red">{{ $masaya->translate('Please fill reason for cancellation') }}</small>
                                        </div>
                                        <button type="submit" class="btn btn-danger text-white mt-1 custom-font-h6" id="btnCancelBooking">{{ $masaya->translate('Cancel My Booking') }}</button>
                                    </div>
                                </form>
                            @endif

                            @if (!empty($hotel['cancellation']) && $daysLeft < $hotel['cancellation'][0]['daysToCancel'] && $transaction['transactionStatusId'] == $paid)
                                <div class="border rounded mt-3 p-4 py-6">
                                    <div class="mb-1 text-dark custom-font-h2 lh-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                            style="margin-bottom: 6px;">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                        </svg>

                                        <b>{{ $masaya->translate('Cancellation') }}</b> {{ $masaya->translate('Expired') }}. <br>
                                    </div>
                                    <small>{{ $masaya->translate('For more details, review cancellation policy') }} <a
                                            href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ Crypt::encryptString($hotel['id']) }}">{{ $masaya->translate('here') }}.</a></small>
                                </div>
                            @endif
                        </div> --}}


                        @if (
                            ($transaction['transactionStatusId'] == $used || $transaction['transactionStatusId'] == $earn) &&
                                date('Y-m-d') >= date('Y-m-d', strtotime('+' . $nights . ' day' . $room['date'])) &&
                                $transaction['hasReview'] == 0)
                            <div class="d-flex flex-column border mt-5 p-3 rounded">
                                <div class="custom-font-h2 mb-1 theme">{{ $masaya->translate('Rate Your Experience') }} </div>
                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Validation Error')
                                        <div class="alert alert-success mb-5 pt-2 pb-2 bg-theme px-5 py-2 text-white rounded" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @else
                                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-5 py-2 rounded" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon"></i> <span
                                                class="font-weight-bold">{{ $masaya->translate("Can't submit, please check the following error(s) first:") }}</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li><br>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                                {{-- ENDS HERE --}}
                                <p class="custom-font-h6">{{ $masaya->translate("We'd love to hear your feedback. Please rate your experience with us!") }}</p>

                                <form action="/submitReview/{{ Crypt::encryptString($hotel['id']) }}" method="POST" id="userReview">
                                    @csrf
                                    <div class="row mt-2">
                                        {{-- Cleanliness --}}
                                        <div class="col-12">
                                            <div class="">{{ $masaya->translate('Cleanliness') }} <span style="color: red">*</span></div>
                                            <div id="cleanlinessError" style="color: red; display: none;"><small>Please select a cleanliness rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="cleanlinessRating" id="cleanlinessRatingStar5" type="radio">
                                                <label for="cleanlinessRatingStar5"></label>

                                                <input value="4" name="cleanlinessRating" id="cleanlinessRatingStar4" type="radio">
                                                <label for="cleanlinessRatingStar4"></label>

                                                <input value="3" name="cleanlinessRating" id="cleanlinessRatingStar3" type="radio">
                                                <label for="cleanlinessRatingStar3"></label>

                                                <input value="2" name="cleanlinessRating" id="cleanlinessRatingStar2" type="radio">
                                                <label for="cleanlinessRatingStar2"></label>

                                                <input value="1" name="cleanlinessRating" id="cleanlinessRatingStar1" type="radio">
                                                <label for="cleanlinessRatingStar1"></label>
                                            </div>

                                        </div>
                                        {{-- Facilities --}}
                                        <div class="col-12">
                                            <div class="">{{ $masaya->translate('Facilities') }} <span style="color: red">*</span></div>
                                            <div id="facilitiesError" style="color: red; display: none;"><small>Please select a facilities rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="facilitiesRating" id="facilitiesRatingStar5" type="radio">
                                                <label for="facilitiesRatingStar5"></label>

                                                <input value="4" name="facilitiesRating" id="facilitiesRatingStar4" type="radio">
                                                <label for="facilitiesRatingStar4"></label>

                                                <input value="3" name="facilitiesRating" id="facilitiesRatingStar3" type="radio">
                                                <label for="facilitiesRatingStar3"></label>

                                                <input value="2" name="facilitiesRating" id="facilitiesRatingStar2" type="radio">
                                                <label for="facilitiesRatingStar2"></label>

                                                <input value="1" name="facilitiesRating" id="facilitiesRatingStar1" type="radio">
                                                <label for="facilitiesRatingStar1"></label>
                                            </div>
                                        </div>
                                        {{-- Value of money --}}
                                        <div class="col-12">
                                            <div class="">{{ $masaya->translate('Value for money') }} <span style="color: red">*</span></div>
                                            <div id="valueOfMoneyError" style="color: red; display: none;"><small>Please select a value of money rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="valueMoneyRating" id="valueMoneyRatingStar5" type="radio">
                                                <label for="valueMoneyRatingStar5"></label>

                                                <input value="4" name="valueMoneyRating" id="valueMoneyRatingStar4" type="radio">
                                                <label for="valueMoneyRatingStar4"></label>

                                                <input value="3" name="valueMoneyRating" id="valueMoneyRatingStar3" type="radio">
                                                <label for="valueMoneyRatingStar3"></label>

                                                <input value="2" name="valueMoneyRating" id="valueMoneyRatingStar2" type="radio">
                                                <label for="valueMoneyRatingStar2"></label>

                                                <input value="1" name="valueMoneyRating" id="valueMoneyRatingStar1" type="radio">
                                                <label for="valueMoneyRatingStar1"></label>
                                            </div>
                                        </div>
                                        {{-- Service --}}
                                        <div class="col-12">
                                            <div class="">{{ $masaya->translate('Service') }} <span style="color: red">*</span></div>
                                            <div id="serviceError" style="color: red; display: none;"><small>Please select a service rate.</small></div>

                                            <div class="post-rating">
                                                <input value="5" name="serviceRating" id="serviceRatingStar5" type="radio">
                                                <label for="serviceRatingStar5"></label>

                                                <input value="4" name="serviceRating" id="serviceRatingStar4" type="radio">
                                                <label for="serviceRatingStar4"></label>

                                                <input value="3" name="serviceRating" id="serviceRatingStar3" type="radio">
                                                <label for="serviceRatingStar3"></label>

                                                <input value="2" name="serviceRating" id="serviceRatingStar2" type="radio">
                                                <label for="serviceRatingStar2"></label>

                                                <input value="1" name="serviceRating" id="serviceRatingStar1" type="radio">
                                                <label for="serviceRatingStar1"></label>
                                            </div>
                                        </div>
                                        {{-- Location --}}
                                        <div class="col-12">
                                            <div class="">{{ $masaya->translate('Location') }} <span style="color: red">*</span></div>
                                            <div id="locationError" style="color: red; display: none;"><small>Please select a location rate.</small></div>
                                            <div class="post-rating">
                                                <input value="5" name="locationRating" id="locationRatingStar5" type="radio">
                                                <label for="locationRatingStar5"></label>

                                                <input value="4" name="locationRating" id="locationRatingStar4" type="radio">
                                                <label for="locationRatingStar4"></label>

                                                <input value="3" name="locationRating" id="locationRatingStar3" type="radio">
                                                <label for="locationRatingStar3"></label>

                                                <input value="2" name="locationRating" id="locationRatingStar2" type="radio">
                                                <label for="locationRatingStar2"></label>

                                                <input value="1" name="locationRating" id="locationRatingStar1" type="radio">
                                                <label for="locationRatingStar1"></label>
                                            </div>
                                        </div>
                                        {{-- Comment --}}
                                        <div class="col-12">
                                            <div class="form-group mb-2">
                                                <label class="custom-font-h6 m-0" for="comment">{{ $masaya->translate('Comment') }} <span style="color: red">*</span></label>
                                                <textarea class="form-control" id="comment" rows="3" name="review"></textarea>
                                                <div id="commentError" style="color: red; display: none;"><small>Comment is required.</small></div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="hidden" name="transactionId" value="{{ Crypt::encryptString($transaction['id']) }}">
                                            <input type="hidden" name="roomTypeId" value="{{ Crypt::encryptString($room['roomTypeId']) }}">
                                            <button type="submit" class="btn bg-theme text-white mt-1 custom-font-h6" id="btnSubmitReview">{{ $masaya->translate('Submit') }}</button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        @endif

                        @if ($transaction['hasReview'] == 1)
                            <div class="d-flex flex-column border mt-5 p-3 rounded">
                                <div class="custom-font-h2 theme mb-3">{{ $masaya->translate('Thank you for your feedback! ') }}</div>
                                {{-- <p class="custom-font-h6">We appreciate you taking time to send us feedback!</p> --}}
                                <div class="col-md-4">
                                    <a href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ Crypt::encryptString($hotel['id']) }}" class="bg-theme px-5 py-2 text-white rounded">{{ $masaya->translate('Book Again') }}</a>
                                </div>
                            </div>
                        @endif

                        <div class="single-review mt-5 pt-3">
                            <div class="custom-font-h2 theme">{{ $masaya->translate('Average Reviews') }}</div>
                            <div class="row d-flex align-items-center">
                                <div class="col-lg-4 col-md-4">
                                    <div class="review-box bg-title text-center py-4 p-2 rounded">
                                        <div class="mb-1 white fs-2 fw-bold"><span>{{ number_format($reviews['average'], 1) }}</span>/5</div>
                                        <h4 class="white mb-1"></h4>
                                        <p class="mb-0 white font-italic">{{ $masaya->translate('From ' . $noOfReviews . '  Reviews') }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <div class="review-progress">
                                        <div class="progress-item mb-1">
                                            <p class="mb-0">{{ $masaya->translate('Cleanliness') }}</p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="cleanliness"
                                                    style="width:{{ $cleanliness }}%">
                                                    <span class="sr-only">{{ $cleanliness }}% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0">{{ $masaya->translate('Facilities') }}</p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="facilities"
                                                    style="width:{{ $facilities }}%">
                                                    <span class="sr-only">{{ $facilities }}% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0">{{ $masaya->translate('Value for money') }}</p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="valueForMoney"
                                                    style="width:{{ $valueForMoney }}%">
                                                    <span class="sr-only">{{ $valueForMoney }}% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item mb-1">
                                            <p class="mb-0">{{ $masaya->translate('Service') }}</p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="service"
                                                    style="width:{{ $service }}%">
                                                    <span class="sr-only">{{ $service }}% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="progress-item">
                                            <p class="mb-0">{{ $masaya->translate('Location') }}</p>
                                            <div class="progress rounded">
                                                <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="location"
                                                    style="width:{{ $location }}%">
                                                    <span class="sr-only">{{ $location }}% Complete</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="custom-font-h2 theme mt-5 pt-3 mb-2">{{ $masaya->translate('Showing ' . $noOfReviews . ' guest comments') }}</div>
                        <div class="row g-3" id="review-container">
                            @foreach ($reviews['hotelUserReviews'] as $hotelUserReviews)
                                @php
                                    $userRating = $hotelUserReviews['userRating'] / 5;
                                @endphp
                                <div class="col-12 review-item d-none">
                                    <div class="border rounded p-3">
                                        <div class="d-flex gap-2">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-theme p-1 bg-profile">

                                            </div>
                                            <div>
                                                <div class="text-black fs-6">{{ $hotelUserReviews['user']['firstName'] }} {{ substr($hotelUserReviews['user']['lastName'], 0, 1) }}.</div>
                                                <div class="rating" id="hotelDetails">
                                                    <span class="fa fa-star @if ($userRating >= 1) {{ 'checked' }} @endif"></span>
                                                    <span class="fa fa-star @if ($userRating >= 2) {{ 'checked' }} @endif"></span>
                                                    <span class="fa fa-star @if ($userRating >= 3) {{ 'checked' }} @endif"></span>
                                                    <span class="fa fa-star @if ($userRating >= 4) {{ 'checked' }} @endif"></span>
                                                    <span class="fa fa-star @if ($userRating >= 5) {{ 'checked' }} @endif"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="custom-font-h6 mt-2">{{ $hotelUserReviews['review'] }}</p>
                                        <small class=" mt-3" style="font-size: 12px">{{ date('F j, Y g:i A', strtotime($hotelUserReviews['created_at'])) }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="float-end p-3">
                            <a href="javascript:void(0)" id="see-more-btn">
                                {{ $masaya->translate('See More') }}
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>


                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4 order-1 order-lg-2 mb-3">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            {{-- Status --}}
                            <div class="border rounded p-4 text-dark">
                                <div class="custom-font-h2 mb-1">{{ $masaya->translate('Booking No') }}. <b class="theme">{{ $transaction['transactionNumber'] }}</b></div>
                                <div class="d-flex gap-2">
                                    @if ($transaction['transactionStatusId'] == $paid)
                                        <div class="custom-font-h2 bg-primary text-white custom-font-h6 px-3 py-1 rounded">{{ $masaya->translate('Upcoming') }}</div>
                                    @elseif($transaction['transactionStatusId'] == $used || $transaction['transactionStatusId'] == $earn)
                                        <div class="custom-font-h2 bg-success text-white custom-font-h6 px-3 py-1 rounded">{{ $masaya->translate('Completed') }}</div>
                                    @else
                                        <div class="custom-font-h2 bg-danger text-white custom-font-h6 px-3 py-1 rounded">{{ $masaya->translate('Cancelled') }}</div>
                                    @endif
                                </div>
                            </div>

                            @if ($transaction['transactionStatusId'] == $cancelled || $transaction['transactionStatusId'] == $cancelledByMasaya)
                                <div class="border rounded mt-5 p-4 text-dark">
                                    <div class="custom-font-h2 mb-1">{{ $masaya->translate('Reason for Cancellation') }}</div>
                                    <div class="d-flex gap-2">
                                        <small>{{ $transaction['reasonForCancellation'] }}</small>
                                    </div>
                                </div>
                            @endif


                            <div class="border rounded mt-3 p-4 py-6">
                                <div class="mb-1 text-dark custom-font-h2">{{ $masaya->translate('Price Details') }}</div>
                                <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                    <div class="custom-font-h6">{{ $noOfRooms }} {{ $masaya->translate('Room') }} x {{ $nights }} {{ $masaya->translate('Night') }}</div>
                                    <div class="custom-font-h6"> {{ $transaction['currency'] }} {{ number_format($transaction['amountPaid']) }}</div>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <div class="custom-font-h6">{{ $masaya->translate('Total') }}</div>
                                    <div class="custom-font-h2 fw-bold text-dark">{{ $transaction['currency'] }} {{ number_format($transaction['amountPaid']) }}</div>
                                </div>

                            </div>
                            {{-- Cancellation  --}}
                            <div class="d-none d-lg-block">
                                @php $daysLeft = (strtotime($room['date']) - strtotime(date('Y-m-d'))) / (60*60*24) + 1; @endphp
                                @if ($transaction['transactionStatusId'] == $paid && $transaction['paymentMethod'] == 'Masaya Points')
                                    <div class="border rounded mt-3 p-4 py-6">
                                        <div class="mb-1 text-dark custom-font-h2 lh-1">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                style="margin-bottom: 6px;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>

                                            <b>{{ $masaya->translate('Cancel') }}</b> {{ $masaya->translate('Your Booking') }}. <br>
                                            <small
                                                class="custom-font-h6">{{ $masaya->translate('This is purchased with Masaya Points hence this booking is non-cancellable and non-refundable.') }}</small>
                                        </div>
                                    </div>
                                @elseif ($transaction['transactionStatusId'] == $paid && (!empty($hotel['cancellation']) && $daysLeft >= $hotel['cancellation'][0]['daysToCancel']))
                                    <form action="/cancelBooking/{{ Crypt::encryptString($transaction['id']) }}" method="POST" id="cancelBooking">
                                        @csrf
                                        <div class="border rounded mt-3 p-4 py-6">
                                            <div class="mb-1 text-dark custom-font-h2 lh-1">

                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                    style="margin-bottom: 6px;">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                                </svg>

                                                <b>{{ $masaya->translate('Cancel') }}</b> {{ $masaya->translate('Your Booking') }}. <br>
                                            </div>

                                            <p class="custom-font-h6">
                                                {{ $masaya->translate('Are you sure you want to cancel your book order?') }}
                                            </p>
                                            <div class="mb-3">
                                                <textarea class="form-control" id="reason" rows="3" name="reasonForCancellation" required></textarea>
                                                <small id="requiredReason" hidden style="color:red">{{ $masaya->translate('Please fill reason for cancellation') }}</small>
                                            </div>
                                            <button type="submit" class="btn btn-danger text-white mt-1 custom-font-h6" id="btnCancelBooking">{{ $masaya->translate('Cancel My Booking') }}</button>
                                        </div>
                                    </form>
                                @endif

                                @if (!empty($hotel['cancellation']) && $daysLeft < $hotel['cancellation'][0]['daysToCancel'] && $transaction['transactionStatusId'] == $paid)
                                    <div class="border rounded mt-3 p-4 py-6">
                                        <div class="mb-1 text-dark custom-font-h2 lh-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22"
                                                style="margin-bottom: 6px;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>

                                            <b>{{ $masaya->translate('Cancellation') }}</b> {{ $masaya->translate('Expired') }}. <br>
                                        </div>
                                        <small>{{ $masaya->translate('For more details, review cancellation policy') }} <a
                                                href="{{ Module::has('Hotels') ? '/hotels' : '/hotelPage' }}/{{ Crypt::encryptString($hotel['id']) }}">{{ $masaya->translate('here') }}.</a></small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>


    <!--Rate Modal -->
    {{-- <div class="modal fade" id="rateModal" tabindex="-1" aria-labelledby="rateModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-body d-flex flex-column align-items-center">
                    <!-- Updated HTML -->
                    <div class="d-flex w-100 justify-content-between">
                        <div class="modal-title fs-5" id="rateModalLabel">How Would You Rate Us?</div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="mt-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="250" viewBox="0 0 573 362" fill="none">
                            <g clip-path="url(#clip0_4008_2)">
                                <path
                                    d="M418.012 88C418.012 122.668 363.822 224.907 332.752 280.678C330.644 284.462 327.564 287.614 323.83 289.809C320.096 292.003 315.843 293.16 311.512 293.16C307.181 293.16 302.928 292.003 299.194 289.809C295.46 287.614 292.38 284.462 290.272 280.678C259.202 224.907 205.012 122.668 205.012 88C205.012 39.399 252.694 1.52588e-05 311.512 1.52588e-05C370.33 1.52588e-05 418.012 39.399 418.012 88Z"
                                    fill="#F614CD" />
                                <path d="M312.012 145C344.044 145 370.012 119.033 370.012 87C370.012 54.9675 344.044 29 312.012 29C279.979 29 254.012 54.9675 254.012 87C254.012 119.033 279.979 145 312.012 145Z" fill="white" />
                                <path d="M69.9817 139.479C89.1679 139.479 104.721 123.926 104.721 104.74C104.721 85.5535 89.1679 70 69.9817 70C50.7955 70 35.2421 85.5535 35.2421 104.74C35.2421 123.926 50.7955 139.479 69.9817 139.479Z" fill="#FF6584" />
                                <path d="M311.512 361.347C357.955 361.347 395.604 358.441 395.604 354.856C395.604 351.271 357.955 348.364 311.512 348.364C265.069 348.364 227.42 351.271 227.42 354.856C227.42 358.441 265.069 361.347 311.512 361.347Z" fill="#F614CD" />
                                <path opacity="0.4" d="M62.9084 135.633C64.6765 124.738 57.2773 114.472 46.3819 112.704C35.4865 110.936 25.2207 118.335 23.4526 129.23C21.6845 140.126 29.0837 150.392 39.9791 152.16C50.8745 153.928 61.1403 146.529 62.9084 135.633Z" fill="#F614CD" />
                                <path opacity="0.4" d="M467.641 196.235C479.747 196.235 489.561 186.421 489.561 174.315C489.561 162.209 479.747 152.395 467.641 152.395C455.534 152.395 445.72 162.209 445.72 174.315C445.72 186.421 455.534 196.235 467.641 196.235Z" fill="#F614CD" />
                                <path d="M470.081 342.921C471.775 349.183 477.578 353.061 477.578 353.061C477.578 353.061 480.633 346.787 478.939 340.525C477.245 334.263 471.443 330.385 471.443 330.385C471.443 330.385 468.388 336.659 470.081 342.921Z" fill="#3F3D56" />
                                <path d="M472.571 341.575C477.219 346.1 477.787 353.056 477.787 353.056C477.787 353.056 470.818 352.675 466.17 348.151C461.522 343.626 460.954 336.67 460.954 336.67C460.954 336.67 467.922 337.05 472.571 341.575Z" fill="#F614CD" />
                                <path d="M268.588 295.852L264.451 288.957L303.065 255.859C331.612 242.118 366.023 246.083 402.359 255.859V265.512L366.503 304.127L325.13 312.401L268.588 295.852Z" fill="#3F3D56" />
                                <path d="M419.451 275.282C426.308 267.654 427.261 260.402 419.451 253.705H406.451V260.509L402.359 255.859L369.261 288.957L363.744 294.473L356.849 322.055L369.261 352.394H432.698V290.336L419.451 275.282Z" fill="#CCCCCC" />
                                <path d="M264.451 288.956H369.261V352.394H264.451C251.771 338.675 258.358 313.671 264.451 288.956Z" fill="#F2F2F2" />
                                <path d="M354.78 308.953H332.715V328.26H354.78V308.953Z" fill="#3F3D56" />
                                <path d="M323.751 308.263H304.444V352.394H323.751V308.263Z" fill="#CCCCCC" />
                                <path d="M282.379 315.159V308.264H274.105V315.159H281.689H282.379Z" fill="#3F3D56" />
                                <path d="M281.689 320.675H274.105V327.571H282.379V320.675H281.689Z" fill="#3F3D56" />
                                <path d="M296.17 308.263H287.895V315.159H296.17V308.263Z" fill="#3F3D56" />
                                <path d="M296.17 320.675H287.895V327.57H296.17V320.675Z" fill="#3F3D56" />
                                <path d="M398.911 315.849V308.953H390.636V315.849H398.221H398.911Z" fill="#3F3D56" />
                                <path d="M398.221 321.365H390.636V328.26H398.911V321.365H398.221Z" fill="#3F3D56" />
                                <path d="M412.702 308.953H404.427V315.848H412.702V308.953Z" fill="#3F3D56" />
                                <path d="M412.702 321.365H404.427V328.26H412.702V321.365Z" fill="#3F3D56" />
                                <path d="M81.966 180.01L75.071 174.493L113.685 140.016H211.599V170.356L148.162 213.108L81.966 180.01Z" fill="#3F3D56" />
                                <path d="M229.451 159.356V140.705H216.451V145.273L211.599 140.016L179.88 174.493L167.469 182.768L148.224 323.371L177.247 352.394H244.697C255.032 300.406 263.227 246.999 244.697 175.872L229.451 159.356Z" fill="#CCCCCC" />
                                <path d="M75.0704 174.493H179.88V352.394H75.0704C63.6013 283.281 57.9999 219.188 75.0704 174.493Z" fill="#F2F2F2" />
                                <path d="M135.06 308.953H115.753V352.394H135.06V308.953Z" fill="#CCCCCC" />
                                <path d="M95.067 321.365V314.47H86.793V321.365H94.378H95.067Z" fill="#3F3D56" />
                                <path d="M94.378 326.881H86.793V333.777H95.067V326.881H94.378Z" fill="#3F3D56" />
                                <path d="M108.858 314.469H100.583V321.365H108.858V314.469Z" fill="#3F3D56" />
                                <path d="M150.92 326.881H143.335V333.777H151.609V326.881H150.92Z" fill="#3F3D56" />
                                <path d="M165.4 314.469H157.125V321.365H165.4V314.469Z" fill="#3F3D56" />
                                <path d="M165.4 326.881H157.125V333.776H165.4V326.881Z" fill="#3F3D56" />
                                <path d="M209.53 183.457V176.562H201.256V183.457H208.841H209.53Z" fill="#3F3D56" />
                                <path d="M208.841 188.974H201.256V195.869H209.53V188.974H208.841Z" fill="#3F3D56" />
                                <path d="M223.321 176.562H215.047V183.457H223.321V176.562Z" fill="#3F3D56" />
                                <path d="M223.321 188.973H215.047V195.869H223.321V188.973Z" fill="#3F3D56" />
                                <path d="M209.53 222.072V215.176H201.256V222.072H208.841H209.53Z" fill="#3F3D56" />
                                <path d="M208.841 227.588H201.256V234.483H209.53V227.588H208.841Z" fill="#3F3D56" />
                                <path d="M223.321 215.176H215.047V222.071H223.321V215.176Z" fill="#3F3D56" />
                                <path d="M223.321 227.587H215.047V234.483H223.321V227.587Z" fill="#3F3D56" />
                                <path d="M209.53 260.686V253.79H201.256V260.686H208.841H209.53Z" fill="#3F3D56" />
                                <path d="M208.841 266.202H201.256V273.097H209.53V266.202H208.841Z" fill="#3F3D56" />
                                <path d="M223.321 253.79H215.047V260.685H223.321V253.79Z" fill="#3F3D56" />
                                <path d="M223.321 266.202H215.047V273.097H223.321V266.202Z" fill="#3F3D56" />
                                <path d="M209.53 299.3V292.404H201.256V299.3H208.841H209.53Z" fill="#3F3D56" />
                                <path d="M208.841 304.816H201.256V311.711H209.53V304.816H208.841Z" fill="#3F3D56" />
                                <path d="M223.321 292.404H215.047V299.299H223.321V292.404Z" fill="#3F3D56" />
                                <path d="M223.321 304.816H215.047V311.711H223.321V304.816Z" fill="#3F3D56" />
                                <path d="M86.7926 183.457H166.779V200.006C141.141 192.93 114.405 193.438 86.7926 200.006V183.457Z" fill="#3F3D56" />
                                <path d="M86.7926 216.555C111.757 223.91 138.419 223.91 166.779 216.555V233.104H86.7926V216.555Z" fill="#3F3D56" />
                                <path d="M86.7926 249.653H166.779V266.202C139.52 257.497 112.83 257.087 86.7926 266.202V249.653Z" fill="#3F3D56" />
                                <path d="M86.7926 282.75C112.879 292.804 139.565 292.386 166.779 282.75V299.299H86.7926V282.75Z" fill="#3F3D56" />
                                <path d="M138.793 102H150.678C162.401 102 173.644 106.657 181.934 114.946C190.223 123.236 194.88 134.479 194.88 146.202H138.793V102Z" fill="#3F3D56" />
                                <path d="M328.793 213H340.678C352.401 213 363.644 217.657 371.934 225.946C380.223 234.236 384.88 245.479 384.88 257.202H328.793V213Z" fill="#3F3D56" />
                                <path d="M572.88 351.71H2.88019V353.71H572.88V351.71Z" fill="#3F3D56" />
                                <path d="M55.4509 272.705H53.4509V351.705H55.4509V272.705Z" fill="#3F3D56" />
                                <path d="M73.9086 282.773C74.0359 310.397 54.6007 332.881 54.6007 332.881C54.6007 332.881 29.7114 310.099 34.8318 282.953C39.9814 255.652 56.0308 232.961 54.1397 232.845C54.1397 232.845 73.7813 255.149 73.9086 282.773Z" fill="#F614CD" />
                                <path d="M255.451 272.705H253.451V351.705H255.451V272.705Z" fill="#3F3D56" />
                                <path d="M273.909 282.773C275.711 310.339 254.601 332.881 254.601 332.881C254.601 332.881 234.959 310.577 234.832 282.953C234.704 255.329 254.14 232.845 254.14 232.845C252.245 240.417 272.45 260.469 273.909 282.773Z" fill="#F614CD" />
                                <path d="M125.513 144.289L212.387 140.039L248.83 170.458L242.387 176.275L184.678 174.976L125.513 144.289Z" fill="#3F3D56" />
                                <path d="M315.513 259.289L402.387 255.039L438.83 285.458L432.387 291.275L374.678 289.976L315.513 259.289Z" fill="#3F3D56" />
                            </g>
                            <defs>
                                <clipPath id="clip0_4008_2">
                                    <rect width="572.88" height="361.347" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div class="text-center">Tap a star to rate your experience,<br> <b>from 1 to 5.</b></div>
                    <div class="post-rating">
                        <input value="5" name="rating" id="star5" type="radio">
                        <label for="star5"></label>
                        <input value="4" name="rating" id="star4" type="radio">
                        <label for="star4"></label>
                        <input value="3" name="rating" id="star3" type="radio">
                        <label for="star3"></label>
                        <input value="2" name="rating" id="star2" type="radio">
                        <label for="star2"></label>
                        <input value="1" name="rating" id="star1" type="radio">
                        <label for="star1"></label>
                    </div>
                    <button type="button" class="btn bg-theme text-white">Submit </button>
                </div>

            </div>
        </div>
    </div> --}}

@endsection


@section('customPageJS')
    <script>
        $('#btnCancelBooking').on('click', function(event) {
            if ($('#reason').val() != "") {
                $('#requiredReason').attr('hidden', true)
                document.getElementById('cancelBooking').submit()
            } else {
                event.preventDefault()
                $('#requiredReason').attr('hidden', false)
            }
            console.log("Cancel Booking BTN was clicked");
        })
        $('#btnSubmitReview').on('click', function(event) {
            // Prevent form submission initially
            event.preventDefault();

            var comment = document.getElementById('comment').value.trim();
            let isValid = true;

            // Validate cleanliness rate
            if (!$('input[name="cleanlinessRating"]:checked').val()) {
                $('#cleanlinessError').show();
                isValid = false;
            } else {
                $('#cleanlinessError').hide();
            }

            // Validate facilities rate
            if (!$('input[name="facilitiesRating"]:checked').val()) {
                $('#facilitiesError').show();
                isValid = false;
            } else {
                $('#facilitiesError').hide();
            }

            // Validate Value of money rate
            if (!$('input[name="valueMoneyRating"]:checked').val()) {
                $('#valueOfMoneyError').show();
                isValid = false;
            } else {
                $('#valueOfMoneyError').hide();
            }

            // Validate Service rate
            if (!$('input[name="serviceRating"]:checked').val()) {
                $('#serviceError').show();
                isValid = false;
            } else {
                $('#serviceError').hide();
            }

            // Validate Location rate
            if (!$('input[name="locationRating"]:checked').val()) {
                $('#locationError').show();
                isValid = false;
            } else {
                $('#locationError').hide();
            }

            // Validate Comment rate
            if (!comment) {
                $('#commentError').show();;
                isValid = false;
            } else {
                $('#commentError').hide();
            }

            // If all validations pass, submit the form
            if (isValid) {
                document.getElementById('userReview').submit();
            }
        });
    </script>
    {{-- Review --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentCount = 5;
            const incrementCount = 5;
            const reviews = document.querySelectorAll('.review-item');
            const seeMoreBtn = document.getElementById('see-more-btn');

            for (let i = 0; i < currentCount && i < reviews.length; i++) {
                reviews[i].classList.remove('d-none');
            }

            if (reviews.length <= currentCount) {
                seeMoreBtn.style.display = 'none';
            }
            document.getElementById('see-more-btn').addEventListener('click', function() {

                for (let i = currentCount; i < currentCount + incrementCount && i < reviews.length; i++) {
                    reviews[i].classList.remove('d-none');
                }
                currentCount += incrementCount;

                if (currentCount >= reviews.length) {
                    this.style.display = 'none';
                }
            });
        });
    </script>
    {{-- Mobile Number --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const contactElement = document.getElementById('contact-number');
            const button = document.getElementById('contact-button');
            let fullContactNumbers = "{{ $hotel['contactNumber'] }}";

            fullContactNumbers = fullContactNumbers.replace(/[^0-9+()\-\s/]+/g, '/');

            const numbers = fullContactNumbers.split('/').filter(Boolean);

            contactElement.textContent = numbers[0];
            contactElement.dataset.fullNumbers = fullContactNumbers;
            if (numbers.length <= 1) {

                button.style.display = 'none';
            } else {

                contactElement.dataset.expanded = "false";
            }
        });

        function toggleContactNumbers() {
            const contactElement = document.getElementById('contact-number');
            const button = document.getElementById('contact-button');
            const fullContactNumbers = contactElement.dataset.fullNumbers;

            if (contactElement.dataset.expanded === "true") {

                const firstNumber = fullContactNumbers.split('/').filter(Boolean)[0];
                contactElement.textContent = firstNumber;
                contactElement.dataset.expanded = "false";
                button.textContent = "See more +";
            } else {

                contactElement.textContent = fullContactNumbers;
                contactElement.dataset.expanded = "true";
                button.textContent = "See less -";
            }
        }
    </script>


    {{-- Google Map --}}
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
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
@endsection
