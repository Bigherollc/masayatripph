@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - My Bookings')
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
            font-weight: 380;
            font-size: 14px;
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

        .tooltip-container {
            position: relative;
            display: inline-block;
        }

        .custom-tooltip {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            background-color: #ffffff;
            color: black;
            max-height: 15rem;
            width: 15rem;
            padding: 8px;
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
            border-radius: 4px;
            white-space: normal;
            overflow: auto;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 1;
            font-size: 14px;
        }

        .tooltip-container:hover .custom-tooltip {
            visibility: visible;
            opacity: 1;
        }

        .transportation-icon {
            height: 1.5rem;
        }

        .filter-container {
            display: block;
            padding-right: 2px;
        }

        .custom-sm-card {
            font-size: 14px;
            background: #d7ffe2;
            color: #169100;
            padding: 1px 6px;
            border-radius: 6px;
        }

        .custom-link {
            color: black;

        }

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 175px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }
    </style>
@endsection
@section('content')
    <section class="trending pt-0">
        @if (Session::get('status') != null)
            <div class="fixed-bottom d-flex justify-content-end">
                <div class="px-3" style="max-width: 380px; z-index: 1000;">
                    <div class="alert alert-success alert-dismissible fade show p-2 rounded" role="alert">
                        <p class="me-5 custom-font-h6 text-success">
                            <b>{{ $masaya->translate('Success') }}! </b>{{ $masaya->translate(Session::get('status')) }}
                        </p>
                        <button type="button" class="btn-close" style="font-size: 12px;" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        @endif


        <div class="container">
            <div class="row ">
                <div class="col">
                    <a href="/membership/my-account" class="tw-text-pink-400 tw-underline"><i class="fa fa-arrow-left"></i> Account overview</a>
                </div>
            </div>
            <div class="row tw-pt-8">
                <div class="col">
                    <div class="mb-1 fs-3">{{ $masaya->translate('Manage booking') }}</div>
                </div>
            </div>
            <div class="row px-3">
                <!-- sidebar starts -->
                <div class="col-lg-3 col-2xl-2 px-1">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="rounded mt-3 ">
                                <div id="hotel" class="px-4 py-3" style="border-left: 5px #F614CD solid; background-color: rgba(246, 20, 205, 0.1);">
                                    <a href="#containerHotel" id="hotelBtn">
                                        {{ $masaya->translate('Hotels') }}
                                    </a>
                                </div>
                                <div id="tour" class="px-4 py-3">
                                    <a href="#containerTour" id="tourBtn">
                                        {{ $masaya->translate('Tours') }}
                                    </a>
                                </div>
                                {{-- <div id="dining" class="px-4 py-1">
                                    <a href="#containerDining" id="diningBtn">
                                        Dining
                                    </a>
                                </div>
                                <div id="visa" class="px-4 py-1">
                                    <a href="#containerVisa" id="visaBtn">
                                        Visa
                                    </a>
                                </div>
                                <div id="transportation" class="px-4 py-1">
                                    <a href="#containerTransportation" id="transportationBtn">
                                        Transportation
                                    </a>
                                </div> --}}


                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-2xl-10 ps-5">

                    <div class="single-content mt-3">
                        <div id="#containerHotel">
                            <x-custom-accordion booking="hotelBooking" successBooking="hotelSuccessBooking" cancelledBooking="hotelCancelledBooking">
                                <x-slot name="slotBooking">
                                    <div class="row mt-3 g-3">
                                        @foreach ($bookings as $booking)
                                            @if ($booking['transactionStatusId'] == $paid && !empty($booking['transaction_deal'][0]['transaction_hotel_detail']))
                                                @php
                                                    $nights = count($booking['transaction_deal'][0]['transaction_hotel_detail']);
                                                    $room = $booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room'];
                                                    $hotel = $booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['hotel'];
                                                @endphp
                                                <div class="col-md-6 col-xl-4 px-1">
                                                    <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                                                        <a href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}" aria-label="Upcoming Image">
                                                            <div class="trend-image position-relative">

                                                                <div class="card-bg-img" style="background-image: url('{{ Storage::url($room['room_type']['room_image'][0]['imagePath']) }}')">
                                                                </div>
                                                                <div class="color-overlay"></div>
                                                            </div>
                                                        </a>
                                                        <div class="trend-content p-3 pt-4 position-relative mb-11">
                                                            <div class="trend-meta bg-primary white px-3 py-2 rounded">
                                                                <small style="font-weight: 550">{{ $masaya->translate('Upcoming') }}</small>
                                                            </div>
                                                            <small class="theme one-truncated">
                                                                {{ $hotel['city'] }}, {{ $hotel['country'] }}
                                                            </small>
                                                            <div class="d-flex">
                                                                <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                                                    href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}">{{ $hotel['hotelName'] }}
                                                                </a>
                                                            </div>
                                                            <div class=" mt-1 d-flex align-items-center gap-3">
                                                                <div class="">{{ $room['room_type']['type'] }} |
                                                                    {{ $room['room_type']['bedConfiguration'] }}</div>

                                                            </div>
                                                            <div class="my-2">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ asset('images/hotelsvg/single bed.svg') }}" style="height: 1.2rem" alt="single bed">
                                                                    <div class="custom-font-h6">{{ $room['room_type']['bedConfiguration'] }}
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ asset('images/hotelsvg/ring bell.svg') }}" style="height: 1.2rem" alt="ring bell">
                                                                    <div class="custom-font-h6">From <b
                                                                            class="theme ">{{ date('F j, Y', strtotime($booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['date'])) }}</b>
                                                                        - Until <b class="theme">
                                                                            {{ date('F j, Y', strtotime('+1 day' . $booking['transaction_deal'][0]['transaction_hotel_detail'][$nights - 1]['room']['date'])) }}
                                                                        </b></div>
                                                                </div>

                                                            </div>

                                                        </div>
                                                        <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                                            <div class="custom-font-h2 fw-bold text-dark">
                                                                {{ $masaya->convert($booking['totalPrice']) }}</div>
                                                            <small class="custom-font-h6">{{ $nights }}
                                                                {{ $nights > 1 ? 'Nights' : 'Night' }}</small><br>
                                                            @if ($booking['paymentMethod'] == 'Masaya Points')
                                                                <small class="custom-font-h6 text-success">This is non-cancellable.</small>
                                                            @elseif (!empty($hotel['cancellation']) && $booking['transactionStatusId'] == $paid)
                                                                <small
                                                                    class="custom-font-h6 text-success">{{ $hotel['cancellation'][0]['isWithCancellationFee'] == 0 ? 'No cancellation fee' : 'With ' . $hotel['cancellation'][0]['cancellationFee'] . '% cancellation fee' }}</small>
                                                            @endif
                                                            <a href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}"
                                                                class="nir-btn-black justify-content-center custom-font-h6 rounded text-white w-100 mt-2">View Booking Details</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </x-slot>
                                <x-slot name="slotSuccess">
                                    <div class="row mt-3 g-3">
                                        {{-- Success --}}
                                        @foreach ($bookings as $booking)
                                            @if (($booking['transactionStatusId'] == $used || $booking['transactionStatusId'] == $earn) && !empty($booking['transaction_deal'][0]['transaction_hotel_detail']))
                                                @php
                                                    $nights = count($booking['transaction_deal'][0]['transaction_hotel_detail']);
                                                    $room = $booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room'];
                                                    $hotel = $booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['hotel'];
                                                @endphp
                                                <div class="col-md-6 col-xl-4 px-1">
                                                    <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                                                        <a href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}" aria-label="Completed Image">
                                                            <div class="trend-image position-relative">
                                                                <div class="card-bg-img" style="background-image: url('{{ Storage::url($room['room_type']['room_image'][0]['imagePath']) }}')">
                                                                </div>

                                                                <div class="color-overlay"></div>
                                                            </div>
                                                        </a>
                                                        <div class="trend-content p-3 pt-4 position-relative mb-11">
                                                            <div class="trend-meta bg-success white px-3 py-2 rounded">
                                                                <small style="font-weight: 550">{{ $masaya->translate('Completed') }}</small>
                                                            </div>
                                                            <small class="theme one-truncated">
                                                                {{ $hotel['city'] }}, {{ $hotel['country'] }}
                                                            </small>

                                                            <div class="d-flex">
                                                                <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                                                    href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}">{{ $hotel['hotelName'] }} </a>
                                                            </div>
                                                            <div class=" mt-1 d-flex align-items-center gap-3">
                                                                <div class="">{{ $room['room_type']['type'] }} |
                                                                    {{ $room['room_type']['bedConfiguration'] }}</div>

                                                            </div>
                                                            <div class="my-2">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ asset('images/hotelsvg/single bed.svg') }}" style="height: 1.2rem" alt="single bed">
                                                                    <div class="custom-font-h6">{{ $room['room_type']['bedConfiguration'] }}
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ asset('images/hotelsvg/ring bell.svg') }}" style="height: 1.2rem" alt="ring bell">
                                                                    <div class="custom-font-h6">From <b
                                                                            class="theme ">{{ date('F j, Y', strtotime($booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['date'])) }}</b>
                                                                        - Until <b class="theme">
                                                                            {{ date('F j, Y', strtotime('+1 day' . $booking['transaction_deal'][0]['transaction_hotel_detail'][$nights - 1]['room']['date'])) }}
                                                                        </b></div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                                            <div class="custom-font-h2 fw-bold text-dark">
                                                                {{ $masaya->convert($booking['totalPrice']) }}</div>
                                                            <small class="custom-font-h6">{{ $nights }}
                                                                {{ $nights > 1 ? 'Nights' : 'Night' }}</small><br>
                                                            {{-- @if ($booking['hasReview'] == 0)
                                                                    <small class="custom-font-h6 theme">Send us your feedback.</small>
                                                                @endif --}}
                                                            <a href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}"
                                                                class="nir-btn-black justify-content-center custom-font-h6 rounded text-white w-100 mt-2">View Booking Details</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </x-slot>
                                <x-slot name="slotCancelled">
                                    <div class="row mt-3 g-3">

                                        {{-- Cancelled --}}
                                        @foreach ($bookings as $booking)
                                            @if (($booking['transactionStatusId'] == $cancelled || $booking['transactionStatusId'] == $cancelledByMasaya) && !empty($booking['transaction_deal'][0]['transaction_hotel_detail']))
                                                @php
                                                    $nights = count($booking['transaction_deal'][0]['transaction_hotel_detail']);
                                                    $room = $booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room'];
                                                    $hotel = $booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['hotel'];
                                                @endphp
                                                <div class="col-md-6 col-xl-4 px-1">
                                                    <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                                                        <a href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}" aria-label="Cancelled Image">
                                                            <div class="trend-image position-relative">
                                                                <div class="card-bg-img" style="background-image: url('{{ Storage::url($room['room_type']['room_image'][0]['imagePath']) }}')">
                                                                </div>
                                                                <div class="color-overlay"></div>
                                                            </div>
                                                        </a>
                                                        <div class="trend-content p-3 pt-4 position-relative mb-11">
                                                            <div class="trend-meta bg-danger white px-3 py-2 rounded">
                                                                <small style="font-weight: 550">{{ $masaya->translate('Cancelled') }}</small>
                                                            </div>
                                                            <small class="theme one-truncated">
                                                                {{ $hotel['city'] }}, {{ $hotel['country'] }}
                                                            </small>
                                                            <div class=" d-flex">
                                                                <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                                                    href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}">{{ $hotel['hotelName'] }} </a>
                                                            </div>
                                                            <div class=" mt-1 d-flex align-items-center gap-3">
                                                                <div class="">{{ $room['room_type']['type'] }} |
                                                                    {{ $room['room_type']['bedConfiguration'] }}</div>

                                                            </div>
                                                            <div class="my-2">
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ asset('images/hotelsvg/single bed.svg') }}" style="height: 1.2rem" alt="single bed">
                                                                    <div class="custom-font-h6">{{ $room['room_type']['bedConfiguration'] }}
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <img src="{{ asset('images/hotelsvg/ring bell.svg') }}" style="height: 1.2rem" alt="ring bell">
                                                                    <div class="custom-font-h6">From <b
                                                                            class="theme ">{{ date('F j, Y', strtotime($booking['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['date'])) }}</b>
                                                                        - Until <b class="theme">
                                                                            {{ date('F j, Y', strtotime('+1 day' . $booking['transaction_deal'][0]['transaction_hotel_detail'][$nights - 1]['room']['date'])) }}
                                                                        </b></div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                                            <div class="custom-font-h2 fw-bold text-dark">
                                                                {{ $masaya->convert($booking['totalPrice']) }}</div>
                                                            <small class="custom-font-h6">{{ $nights }}
                                                                {{ $nights > 1 ? 'Nights' : 'Night' }}</small><br>
                                                            @if (!empty($hotel['cancellation']) && $booking['transactionStatusId'] == $paid)
                                                                <small
                                                                    class="custom-font-h6 text-success">{{ $hotel['cancellation'][0]['isWithCancellationFee'] == 0 ? 'No cancellation fee' : 'With ' . $hotel['cancellation'][0]['cancellationFee'] . '% cancellation fee' }}</small>
                                                            @endif
                                                            <a href="{{ Module::has('Hotels') ? '/hotels/booking/details' : '/bookingDetail' }}/{{ Crypt::encryptString($booking['id']) }}"
                                                                class="nir-btn-black justify-content-center custom-font-h6 rounded text-white w-100 mt-2">View Booking Details</a>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach

                                    </div>
                                </x-slot>
                            </x-custom-accordion>
                        </div>

                        @include('customer.profile.listTour')

                        {{-- <div id="#containerDining" class="d-none">
                            <x-custom-accordion booking="diningBooking" successBooking="diningSuccessBooking" cancelledBooking="diningCancelledBooking">
                                <x-slot name="slotBooking">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="relative trend-item rounded border box-shadow">
                                                <a href="">
                                                    <div class="trend-image position-relative">
                                                        <img src="https://images.pexels.com/photos/1099680/pexels-photo-1099680.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;"
                                                            alt="image" class=" img-fluid">
                                                        <div class="color-overlay">
                                                        </div>
                                                    </div>
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-primary white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Upcoming</small>
                                                    </div>

                                                    <small class="theme">Dining |
                                                        Philippines</small>
                                                    <div class="d-flex">
                                                        <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="">
                                                            Din Tai Fung Xiaolongbao
                                                        </a>
                                                    </div>

                                                    <div class="rating-main d-flex align-items-center gap-1 mb-3">
                                                        <div class="rating">
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                        </div>

                                                        <div style="font-size:12px">
                                                            (2000+)</div>
                                                        <div class="tooltip-content border">
                                                            Lorem ipsum dolor, sit amet
                                                            consectetur adipisicing
                                                            elit. Iusto eos at in aut
                                                            minima ratione error maxime,
                                                            praesentium dignissimos
                                                            provident?
                                                        </div>
                                                    </div>

                                                    <div class="custom-font-h2 fw-bold text-dark">₱ 8,200.00</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                                <x-slot name="slotSuccess">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="relative trend-item rounded border box-shadow">
                                                <a href="">
                                                    <div class="trend-image position-relative">
                                                        <img src="https://images.pexels.com/photos/1099680/pexels-photo-1099680.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;"
                                                            alt="image" class=" img-fluid">
                                                        <div class="color-overlay">
                                                        </div>
                                                    </div>
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-success white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Completed</small>
                                                    </div>

                                                    <small class="theme">Dining |
                                                        Philippines</small>
                                                    <div class="d-flex">
                                                        <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="">
                                                            Din Tai Fung Xiaolongbao
                                                        </a>
                                                    </div>

                                                    <div class="rating-main d-flex align-items-center gap-1 mb-3">
                                                        <div class="rating">
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                        </div>

                                                        <div style="font-size:12px">
                                                            (2000+)</div>
                                                        <div class="tooltip-content border">
                                                            Lorem ipsum dolor, sit amet
                                                            consectetur adipisicing
                                                            elit. Iusto eos at in aut
                                                            minima ratione error maxime,
                                                            praesentium dignissimos
                                                            provident?
                                                        </div>
                                                    </div>

                                                    <div class="custom-font-h2 fw-bold text-dark">₱ 8,200.00</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                                <x-slot name="slotCancelled">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="relative trend-item rounded border box-shadow">
                                                <a href="">
                                                    <div class="trend-image position-relative">
                                                        <img src="https://images.pexels.com/photos/1099680/pexels-photo-1099680.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;"
                                                            alt="image" class=" img-fluid">
                                                        <div class="color-overlay">
                                                        </div>
                                                    </div>
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-danger white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Cancelled</small>
                                                    </div>

                                                    <small class="theme">Dining |
                                                        Philippines</small>
                                                    <div class="d-flex">
                                                        <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="">
                                                            Din Tai Fung Xiaolongbao
                                                        </a>
                                                    </div>

                                                    <div class="rating-main d-flex align-items-center gap-1 mb-3">
                                                        <div class="rating">
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                            <span class="fa fa-star checked"></span>
                                                        </div>

                                                        <div style="font-size:12px">
                                                            (2000+)</div>
                                                        <div class="tooltip-content border">
                                                            Lorem ipsum dolor, sit amet
                                                            consectetur adipisicing
                                                            elit. Iusto eos at in aut
                                                            minima ratione error maxime,
                                                            praesentium dignissimos
                                                            provident?
                                                        </div>
                                                    </div>

                                                    <div class="custom-font-h2 fw-bold text-dark">₱ 8,200.00</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                            </x-custom-accordion>
                        </div>

                        <div id="#containerVisa" class="d-none">
                            <x-custom-accordion booking="visaBooking" successBooking="visaSuccessBooking" cancelledBooking="visaCancelledBooking">
                                <x-slot name="slotBooking">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="relative trend-item rounded border box-shadow">
                                                <a href="">
                                                    <div class="trend-image position-relative">
                                                        <img src="https://images.pexels.com/photos/2260784/pexels-photo-2260784.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;"
                                                            alt="image" class=" img-fluid">
                                                        <div class="color-overlay">
                                                        </div>
                                                    </div>
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-primary white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Upcoming</small>
                                                    </div>

                                                    <small class="theme">Single |
                                                        Canada</small>
                                                    <div class="d-flex">
                                                        <a class="text-truncate w-100 fs-5 " style="font-weight:550;" href="">
                                                            Tourist Visa
                                                        </a>
                                                    </div>


                                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                                        <div class="custom-sm-card">
                                                            Free Cancellation
                                                        </div>
                                                    </div>

                                                    <div class="custom-font-h2 fw-bold text-dark mt-3">₱ 1,200.00</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                                <x-slot name="slotSuccess">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="relative trend-item rounded border box-shadow">
                                                <a href="">
                                                    <div class="trend-image position-relative">
                                                        <img src="https://images.pexels.com/photos/2260784/pexels-photo-2260784.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;"
                                                            alt="image" class=" img-fluid">
                                                        <div class="color-overlay">
                                                        </div>
                                                    </div>
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-success white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Completed</small>
                                                    </div>

                                                    <small class="theme">Single |
                                                        Canada</small>
                                                    <div class="d-flex">
                                                        <a class="text-truncate w-100 fs-5 " style="font-weight:550;" href="">
                                                            Tourist Visa
                                                        </a>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                                        <div class="custom-sm-card">
                                                            Free Cancellation
                                                        </div>
                                                    </div>


                                                    <div class="custom-font-h2 fw-bold text-dark mt-3">₱ 1,200.00</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                                <x-slot name="slotCancelled">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="relative trend-item rounded border box-shadow">
                                                <a href="">
                                                    <div class="trend-image position-relative">
                                                        <img src="https://images.pexels.com/photos/2260784/pexels-photo-2260784.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" style="height: 200px;"
                                                            alt="image" class=" img-fluid">
                                                        <div class="color-overlay">
                                                        </div>
                                                    </div>
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-danger white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Cancelled</small>
                                                    </div>

                                                    <small class="theme">Single |
                                                        Canada</small>
                                                    <div class="d-flex">
                                                        <a class="text-truncate w-100 fs-5" style="font-weight:550;" href="">
                                                            Tourist Visa
                                                        </a>
                                                    </div>

                                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                                        <div class="custom-sm-card">
                                                            Free Cancellation
                                                        </div>
                                                    </div>

                                                    <div class="custom-font-h2 fw-bold text-dark mt-3">₱ 1,200.00</div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </x-slot>
                            </x-custom-accordion>
                        </div>

                        <div id="#containerTransportation" class="d-none">
                            <x-custom-accordion booking="transportationBooking" successBooking="transportationSuccessBooking" cancelledBooking="transportationCancelledBooking">
                                <x-slot name="slotBooking">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="trend-item rounded border box-shadow">
                                                <a href="">
                                                    <img src="https://media.istockphoto.com/id/1150425295/photo/3d-illustration-of-generic-hatchback-car-perspective-view.jpg?s=612x612&w=0&k=20&c=vws8oDFjcfGpqNAybWPxsA9XROdcBh2MXW2PGEDgk-8="
                                                        style="max-height: 200px;" alt="image" class="w-100 img-fluid">
                                                </a>

                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-primary white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Upcoming</small>
                                                    </div>

                                                    <small class="theme ">Compact</small>
                                                    <div class="d-flex mb-2">
                                                        <a href="" class="text-truncate w-100 fs-5 " style="font-weight:550;" href="tour-single.html">
                                                            Toyota Corolla
                                                        </a>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                                        <div class="custom-sm-card">
                                                            Free Cancellation
                                                        </div>
                                                        <div class="custom-sm-card">
                                                            instant Confirmation
                                                        </div>
                                                        <div class="custom-sm-card">
                                                            Electric
                                                        </div>
                                                    </div>
                                                    <div class="mb-2">
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/ac fan.svg') }}" class="transportation-icon" alt="">
                                                            <small>A/C</small>
                                                            <div class="custom-tooltip">
                                                                Equipped with air conditioning for a comfortable
                                                                ride.
                                                            </div>
                                                        </div>
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/gear lever.svg') }}" class="transportation-icon" alt="">
                                                            <small>Auto</small>
                                                            <div class="custom-tooltip">
                                                                Features automatic transmission for easier driving.
                                                            </div>
                                                        </div>
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/seats.svg') }}" class="transportation-icon" alt="">
                                                            <small>4 seats</small>
                                                            <div class="custom-tooltip">
                                                                Can accommodate up to 4 passengers.
                                                            </div>
                                                        </div>
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/car frame.svg') }}" class="transportation-icon" alt="">
                                                            <small>2 Suitcase</small>
                                                            <div class="custom-tooltip">
                                                                Fits up to 2 medium-sized suitcases in the trunk.
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="custom-font-h2 fw-bold text-dark mt-3">₱ 1,200.00</div>

                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </x-slot>

                                <x-slot name="slotSuccess">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="trend-item rounded border box-shadow">
                                                <a href="">
                                                    <img src="https://media.istockphoto.com/id/1150425295/photo/3d-illustration-of-generic-hatchback-car-perspective-view.jpg?s=612x612&w=0&k=20&c=vws8oDFjcfGpqNAybWPxsA9XROdcBh2MXW2PGEDgk-8="
                                                        style="max-height: 200px;" alt="image" class="w-100 img-fluid">
                                                </a>
                                                <div class="trend-content p-3 pt-4 position-relative">
                                                    <div class="trend-meta bg-success white px-3 py-2 rounded">
                                                        <small style="font-weight: 550">Completed</small>
                                                    </div>

                                                    <small class="theme ">Compact</small>
                                                    <div class="d-flex mb-2">
                                                        <a href="" class="text-truncate w-100 fs-5" style="font-weight:550;" href="tour-single.html">
                                                            Toyota Corolla
                                                        </a>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                                        <div class="custom-sm-card">
                                                            Free Cancellation
                                                        </div>
                                                        <div class="custom-sm-card">
                                                            instant Confirmation
                                                        </div>
                                                        <div class="custom-sm-card">
                                                            Electric
                                                        </div>
                                                    </div>
                                                    <div class="mb-2">
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/ac fan.svg') }}" class="transportation-icon" alt="">
                                                            <small>A/C</small>
                                                            <div class="custom-tooltip">
                                                                Equipped with air conditioning for a comfortable
                                                                ride.
                                                            </div>
                                                        </div>
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/gear lever.svg') }}" class="transportation-icon" alt="">
                                                            <small>Auto</small>
                                                            <div class="custom-tooltip">
                                                                Features automatic transmission for easier driving.
                                                            </div>
                                                        </div>
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/seats.svg') }}" class="transportation-icon" alt="">
                                                            <small>4 seats</small>
                                                            <div class="custom-tooltip">
                                                                Can accommodate up to 4 passengers.
                                                            </div>
                                                        </div>
                                                        <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                            <img src="{{ asset('/images/car/car frame.svg') }}" class="transportation-icon" alt="">
                                                            <small>2 Suitcase</small>
                                                            <div class="custom-tooltip">
                                                                Fits up to 2 medium-sized suitcases in the trunk.
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="custom-font-h2 fw-bold text-dark mt-3">₱ 1,200.00</div>

                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </x-slot>

                                <x-slot name="slotCancelled">
                                    <div class="row mt-3 g-3">
                                        <div class="col-md-6 col-xl-4 px-1">
                                            <div class="trend-item rounded border box-shadow">
                                                <a href="">
                                                    <img src="https://media.istockphoto.com/id/1150425295/photo/3d-illustration-of-generic-hatchback-car-perspective-view.jpg?s=612x612&w=0&k=20&c=vws8oDFjcfGpqNAybWPxsA9XROdcBh2MXW2PGEDgk-8="
                                                        style="max-height: 200px;" alt="image" class="w-100 img-fluid">

                                                    <div class="trend-content p-3 pt-4 position-relative">
                                                        <div class="trend-meta bg-danger white px-3 py-2 rounded">
                                                            <small style="font-weight: 550">Cancelled</small>
                                                        </div>

                                                        <small class="theme ">Compact</small>
                                                        <div class="mb-2">
                                                            <div class="text-truncate w-100 fs-5" style="font-weight:550;" href="tour-single.html">
                                                                Toyota Corolla
                                                            </div>
                                                        </div>
                                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                                            <div class="custom-sm-card">
                                                                Free Cancellation
                                                            </div>
                                                            <div class="custom-sm-card">
                                                                instant Confirmation
                                                            </div>
                                                            <div class="custom-sm-card">
                                                                Electric
                                                            </div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                                <img src="{{ asset('/images/car/ac fan.svg') }}" class="transportation-icon" alt="">
                                                                <small>A/C</small>
                                                                <div class="custom-tooltip">
                                                                    Equipped with air conditioning for a comfortable
                                                                    ride.
                                                                </div>
                                                            </div>
                                                            <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                                <img src="{{ asset('/images/car/gear lever.svg') }}" class="transportation-icon" alt="">
                                                                <small>Auto</small>
                                                                <div class="custom-tooltip">
                                                                    Features automatic transmission for easier driving.
                                                                </div>
                                                            </div>
                                                            <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                                <img src="{{ asset('/images/car/seats.svg') }}" class="transportation-icon" alt="">
                                                                <small>4 seats</small>
                                                                <div class="custom-tooltip">
                                                                    Can accommodate up to 4 passengers.
                                                                </div>
                                                            </div>
                                                            <div class="tooltip-container d-flex align-items-center gap-1 text-dark">
                                                                <img src="{{ asset('/images/car/car frame.svg') }}" class="transportation-icon" alt="">
                                                                <small>2 Suitcase</small>
                                                                <div class="custom-tooltip">
                                                                    Fits up to 2 medium-sized suitcases in the trunk.
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="custom-font-h2 fw-bold text-dark mt-3">₱ 1,200.00</div>

                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </x-slot>
                            </x-custom-accordion>
                        </div> --}}

                    </div>


                </div>

            </div>

        </div>
    </section>



@endsection


@section('customPageJS')
    <script>
        document.getElementById("hotelBtn").addEventListener("click", function() {
            showHotels();
        });

        document.getElementById("tourBtn").addEventListener("click", function() {
            showTours()
        });

        function showHotels() {
            document.getElementById("#containerHotel").classList.remove("d-none");
            document.getElementById("#containerTour").classList.add("d-none");
            // document.getElementById("#containerDining").classList.add("d-none");
            // document.getElementById("#containerVisa").classList.add("d-none");
            // document.getElementById("#containerTransportation").classList.add("d-none");

            // Apply active styles to the hotel and remove from tour
            document.getElementById("hotel").style.borderLeft = "5px #F614CD solid";
            document.getElementById("hotel").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
            document.getElementById("tour").style.borderLeft = "none";
            document.getElementById("tour").style.backgroundColor = "transparent";
            // document.getElementById("dining").style.borderLeft = "none";
            // document.getElementById("dining").style.backgroundColor = "transparent";
            // document.getElementById("visa").style.borderLeft = "none";
            // document.getElementById("visa").style.backgroundColor = "transparent";
            // document.getElementById("transportation").style.borderLeft = "none";
            // document.getElementById("transportation").style.backgroundColor = "transparent";

        };

        function showTours() {
            // Display the tour container and hide the hotel container
            document.getElementById("#containerTour").classList.remove("d-none");
            document.getElementById("#containerHotel").classList.add("d-none");
            // document.getElementById("#containerDining").classList.add("d-none");
            // document.getElementById("#containerVisa").classList.add("d-none");
            // document.getElementById("#containerTransportation").classList.add("d-none");

            // Apply active styles to the tour and remove from hotel
            document.getElementById("tour").style.borderLeft = "5px #F614CD solid";
            document.getElementById("tour").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
            // document.getElementById("dining").style.borderLeft = "none";
            // document.getElementById("dining").style.backgroundColor = "transparent";
            // document.getElementById("visa").style.borderLeft = "none";
            // document.getElementById("visa").style.backgroundColor = "transparent";
            // document.getElementById("transportation").style.borderLeft = "none";
            // document.getElementById("transportation").style.backgroundColor = "transparent";
            document.getElementById("hotel").style.borderLeft = "none";
            document.getElementById("hotel").style.backgroundColor = "transparent";

        };

        // document.getElementById("diningBtn").addEventListener("click", function() {

        //     document.getElementById("#containerDining").classList.remove("d-none");
        //     document.getElementById("#containerVisa").classList.add("d-none");
        //     document.getElementById("#containerTransportation").classList.add("d-none");
        //     document.getElementById("#containerHotel").classList.add("d-none");
        //     document.getElementById("#containerTour").classList.add("d-none");

        //     document.getElementById("dining").style.borderLeft = "5px #F614CD solid";
        //     document.getElementById("dining").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
        //     document.getElementById("visa").style.borderLeft = "none";
        //     document.getElementById("visa").style.backgroundColor = "transparent";
        //     document.getElementById("transportation").style.borderLeft = "none";
        //     document.getElementById("transportation").style.backgroundColor = "transparent";
        //     document.getElementById("hotel").style.borderLeft = "none";
        //     document.getElementById("hotel").style.backgroundColor = "transparent";
        //     document.getElementById("tour").style.borderLeft = "none";
        //     document.getElementById("tour").style.backgroundColor = "transparent";
        // });
        // document.getElementById("visaBtn").addEventListener("click", function() {

        //     document.getElementById("#containerVisa").classList.remove("d-none");
        //     document.getElementById("#containerTransportation").classList.add("d-none");
        //     document.getElementById("#containerHotel").classList.add("d-none");
        //     document.getElementById("#containerTour").classList.add("d-none");
        //     document.getElementById("#containerDining").classList.add("d-none");

        //     document.getElementById("visa").style.borderLeft = "5px #F614CD solid";
        //     document.getElementById("visa").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
        //     document.getElementById("transportation").style.borderLeft = "none";
        //     document.getElementById("transportation").style.backgroundColor = "transparent";
        //     document.getElementById("hotel").style.borderLeft = "none";
        //     document.getElementById("hotel").style.backgroundColor = "transparent";
        //     document.getElementById("tour").style.borderLeft = "none";
        //     document.getElementById("tour").style.backgroundColor = "transparent";
        //     document.getElementById("dining").style.borderLeft = "none";
        //     document.getElementById("dining").style.backgroundColor = "transparent";
        // });
        // document.getElementById("transportationBtn").addEventListener("click", function() {

        //     document.getElementById("#containerTransportation").classList.remove("d-none");
        //     document.getElementById("#containerHotel").classList.add("d-none");
        //     document.getElementById("#containerTour").classList.add("d-none");
        //     document.getElementById("#containerDining").classList.add("d-none");
        //     document.getElementById("#containerVisa").classList.add("d-none");

        //     document.getElementById("transportation").style.borderLeft = "5px #F614CD solid";
        //     document.getElementById("transportation").style.backgroundColor = "rgba(246, 20, 205, 0.1)";
        //     document.getElementById("hotel").style.borderLeft = "none";
        //     document.getElementById("hotel").style.backgroundColor = "transparent";
        //     document.getElementById("tour").style.borderLeft = "none";
        //     document.getElementById("tour").style.backgroundColor = "transparent";
        //     document.getElementById("dining").style.borderLeft = "none";
        //     document.getElementById("dining").style.backgroundColor = "transparent";
        //     document.getElementById("visa").style.borderLeft = "none";
        //     document.getElementById("visa").style.backgroundColor = "transparent";
        // });
    </script>
    <script>
        window.onload = function() {
            if (window.location.hash == '#containerTour') {
                showTours();
            } else if (window.location.hash == '#containerHotel') {
                showHotels()
            }
        };
    </script>


@endsection
