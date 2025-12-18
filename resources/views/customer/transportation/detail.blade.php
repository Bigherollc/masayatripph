@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Transportation Detail')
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
            font-size: 14px !important;
        }

        .cover-image-main {
            height: 25rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            width: 100%;
        }

        @media (max-width: 768px) {
            .cover-image-main {
                height: 18rem;
            }
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }

        .rating-main {
            position: relative;
            cursor: pointer;
            display: inline-block;
        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .customInput {
            border: 1px solid #dcdcdc !important;
            height: 45px !important;
            display: flex;
            align-items: center;
            width: 100%;
            padding: 0.375rem 0.75rem;
            border-radius: 0.25rem;
        }

        .customInput:focus {
            border: 1px solid #F614CD !important;
            outline: none;
        }

        .theme {
            color: #F614CD !important;
        }

        .bg-title {
            background-color: #F614CD;
        }

        .nir-btn-black {
            background: #000;
            color: #fff;
            padding: 12px 25px;
            border-radius: 5px;
            display: inline-block;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .nir-btn-black:hover {
            background: #F614CD;
            color: #fff;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row">
                <div class="col-lg-7 col-xl-8">
                    <div class="single-content">
                        <nav aria-label="breadcrumb" class="mt-1">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('customer.transportation.list') }}">{{ $masaya->translate('Transportation') }}</a>
                                </li>
                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    {{ $transportation->voucher->voucherName }}
                                </li>
                            </ul>
                        </nav>

                        {{-- Image Section --}}
                        <div id="carouselExampleAutoplaying" class="carousel slide w-100 carousel-fade mt-1"
                            data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @php
                                    $images = $transportation->voucher->voucherImage;
                                    if ($images->isEmpty()) {
                                        // create a dummy collection if empty to show placeholder
                                        $images = collect([(object) ['imagePath' => null]]);
                                    }
                                @endphp
                                @foreach ($images as $key => $image)
                                    @php
                                        $imagePath = $image->imagePath
                                            ? getImageResource($image->imagePath)
                                            : asset('images/no-image-available.png');
                                    @endphp
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <div class="cover-image-main rounded"
                                            style="background-image: url('{{ $imagePath }}');">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if ($images->count() > 1)
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>

                        <div class="fs-4 lh-1 fw-bold mt-2 text-dark">{{ $transportation->voucher->voucherName }}</div>
                        <small
                            class="theme">{{ $transportation->transportationCategory->name ?? 'Transportation' }}</small>

                        <div class="d-flex gap-2 mt-1">
                            <div class="rating" id="hotelDetails">
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                            </div>
                            <span>(No Reviews Yet)</span>
                        </div>

                        {{-- Description --}}
                        @if ($transportation->voucher->description)
                            <div class="custom-font-h2 theme mt-4">{{ $masaya->translate('Description') }}</div>
                            <div class="custom-font-h6">{!! $transportation->voucher->description !!}</div>
                        @endif

                        {{-- Routes / Itinerary --}}
                        <div class="position-relative border rounded p-4 mt-3">
                            <div class="custom-font-h2 theme mb-1">{{ $masaya->translate('Trip Schedules & Routes') }}
                            </div>
                            <div class="d-flex flex-column ps-2 gap-3 text-dark">
                                @if ($transportation->references->count() > 0)
                                    @foreach ($transportation->references as $trip)
                                        <div class="mb-2">
                                            <div class="fw-bold fs-6 theme">{{ $trip->starting_point }} <i
                                                    class="fa fa-arrow-right mx-2"></i> {{ $trip->end_point }}</div>
                                            <div class="text-muted"><span
                                                    class="material-icons-outlined text-sm align-middle me-1"
                                                    style="font-size: 16px;">schedule</span>
                                                {{ \Carbon\Carbon::parse($trip->start_time)->format('h:i A') }} -
                                                {{ \Carbon\Carbon::parse($trip->end_time)->format('h:i A') }}
                                            </div>
                                            <div class="text-muted"><span
                                                    class="material-icons-outlined text-sm align-middle me-1"
                                                    style="font-size: 16px;">place</span>
                                                {{ $trip->city }}, {{ $trip->country }}
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="mb-2">
                                        <div class="fw-bold fs-6 theme">{{ $transportation->startingPoint }} <i
                                                class="fa fa-arrow-right mx-2"></i> {{ $transportation->endPoint }}</div>
                                        @if ($transportation->startTime && $transportation->endTime)
                                            <div class="text-muted"><span
                                                    class="material-icons-outlined text-sm align-middle me-1"
                                                    style="font-size: 16px;">schedule</span>
                                                {{ \Carbon\Carbon::parse($transportation->startTime)->format('h:i A') }} -
                                                {{ \Carbon\Carbon::parse($transportation->endTime)->format('h:i A') }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Inclusions --}}
                        <div class="row gy-4 mt-1">
                            @if ($transportation->voucher->custom_inclusions)
                                <div class="col-md-12">
                                    <div class="h-100 border rounded p-4 w-full">
                                        <div class="custom-font-h2 theme mb-1">{{ $masaya->translate('Features') }} </div>
                                        <div class="d-flex flex-wrap gap-3 align-items-center">
                                            @foreach (collect(json_decode($transportation->voucher->custom_inclusions)) as $inclusion)
                                                <div class="d-flex gap-2 align-items-center text-dark custom-font-h6">
                                                    <i class="fa fa-check fs-5 theme"></i>
                                                    <div>{{ $inclusion }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4">
                    <div class="sidebar-sticky">
                        <form action="{{ route('customer.transportation.checkout', $transportation->id) }}" method="GET">
                            <div class="border rounded bg-title mt-5 p-4 py-6">
                                <div class="text-center custom-font-h2 fw-bold text-white mb-3">
                                    {{ $masaya->translate('Book Your Ride') }}
                                </div>

                                <div class="my-3">
                                    <label for="date" class="text-white mb-1">{{ $masaya->translate('Date') }}</label>
                                    <input type="text" id="date" name="date" class="customInput form-control"
                                        placeholder="{{ $masaya->translate('Select Date') }}" required>
                                </div>

                                {{-- @if ($transportation->schedules && $transportation->schedules->count() > 0) --}}
                                <div class="my-3">
                                    <label for="time_slot"
                                        class="text-white mb-1">{{ $masaya->translate('Time Slot') }}</label>
                                    <select name="time_slot" id="time_slot" class="customInput form-select" required>
                                        <option value="">{{ $masaya->translate('Select Time') }}</option>
                                        @foreach ($transportation->schedules as $schedule)
                                            <option value="{{ $schedule->start_time }}">
                                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- @endif --}}

                                <div class="my-3">
                                    <label for="passengers"
                                        class="text-white mb-1">{{ $masaya->translate('No. of Passengers') }}</label>
                                    <input type="number" id="passengers" name="passengers"
                                        class="customInput form-control" min="1"
                                        max="{{ $transportation->voucher->quantity }}" value="1" required>
                                    <small class="text-white-50 mt-1 d-block">{{ $masaya->translate('Max Capacity') }}:
                                        {{ $transportation->voucher->quantity }}</small>
                                </div>

                                <div class="my-3 p-3 bg-white rounded">
                                    <div class="mb-2 text-dark">{{ $masaya->translate('Price Detail') }}</div>
                                    <div class="d-flex justify-content-between p-1"
                                        style="border-bottom:1px dashed #ddd;">
                                        <div class="custom-font-h6">{{ $masaya->translate('Price / Pax') }}</div>
                                        <div class="custom-font-h6 text-dark fw-bold">
                                            {{ $masaya->convert($transportation->voucher->price)->format() }}
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between p-1 pt-2">
                                        <div class="custom-font-h6">{{ $masaya->translate('Est. Total') }}</div>
                                        <div class="custom-font-h2 fw-bold text-dark" id="totalPriceDisplay">
                                            {{-- Initial calculation --}}
                                            {{ $masaya->convert($transportation->voucher->price)->format() }}
                                        </div>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="nir-btn-black w-100">{{ $masaya->translate('Book Now') }}</button>
                            </div>
                        </form>

                        {{-- Help Box --}}
                        <div class="border rounded mt-3 p-4 py-3 bg-white">
                            <div class="mb-1 text-dark custom-font-h2">
                                <span class="material-icons-outlined align-middle me-1">live_help</span>
                                {{ $masaya->translate('Need Help?') }}
                            </div>
                            <p class="custom-font-h6 text-dark mb-0">
                                Call us at <b
                                    class="theme">{{ $transportation->merchant->contactNo ?? '+123 456 7890' }}</b>
                                <br>
                                Email: {{ $transportation->merchant->email ?? 'support@masayatrip.com' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('customPageJS')
    {{-- Date Range --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {
            minDate: "today",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "F j, Y",
        });


        const passengerInput = document.getElementById('passengers');
    </script>
@endsection
