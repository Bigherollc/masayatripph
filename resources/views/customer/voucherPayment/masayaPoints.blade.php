@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Hotel Rooms')
@section('customPageCSS')
    <style>
        input::placeholder {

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

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }

        .modal-dialog {
            width: 100% !important;
            max-width: 576px !important;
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


        /* Terms and Condition */
        .term-condition,
        .cancellation-policy {
            height: 7rem;
            overflow: hidden;
            position: relative;
            transition: height 0.3s ease;
        }

        .term-condition::after,
        .cancellation-policy::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2rem;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, white 100%);
        }

        .term-condition.expanded::after,
        .cancellation-policy.expanded::after {
            opacity: 0;
            visibility: hidden;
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

        .iti__country-list {
            display: flex;
            flex-direction: column;
            width: 280px;
            max-height: 500px;
            overflow-y: auto;
            font-size: 12px;
        }

        .iti__country-list .iti__country {
            display: flex;
            align-items: center;
            padding: 8px 10px;
        }

        .iti__country-list .iti__country:hover {
            background-color: #f1f1f1;
        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .disabled {
            position: relative;
            z-index: 1;
            font-size: 14px;
            text-align: center;
            padding: 14px 24px;
            text-transform: capitalize;
            transition: all ease-in-out 0.5s;
            /* background: #F614CD; */
            background: #b7b6b6;
            color: #fff;
            display: inline-block;
            border-radius: 10px;
            border: none;
            box-shadow: 0px 0px 0px 4px rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-xl-8 order-2 order-lg-1">
                    <div class="single-content">
                        <div class="row gy-2 h-100 align-items-center mt-2">
                            <div class="col-md-4 h-100 ">
                                <div id="carouselExampleAutoplaying" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @for ($i = 0; $i < count($voucher['voucher']['voucher_image']); $i++)
                                            <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                                                <div class="cover-image-main" style="background-image: url({{ Storage::url($voucher['voucher']['voucher_image'][$i]['imagePath']) }});">
                                                </div>

                                            </div>
                                        @endfor
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-8 h-100">
                                <div class="fs-5 fw-bold text-dark text-truncate">{{ $voucher['voucher']['voucherName'] }}</div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rating" id="hotelDetails">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <span class="custom-font-h6">({{ $noOfReviews > 0 ? number_format($noOfReviews) . ' Reviews' : 'No Reviews Yet' }})</span>

                                </div>
                                <div class="custom-font-h6 mt-2 mb-2">{!! $voucher['voucher']['description'] !!}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-xl-4 order-1 order-lg-2">
                    <div class="border rounded bg-white p-3 w-100">
                        <div class="d-flex justify-content-center"><img src="{{ asset('images/masaya-logo.jpg') }}"alt="image" style="height: 4rem">
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="text-dark"> {{ $masaya->translate('Available Balance') }}</div>
                            <div class="text-end">
                                <div class="fs-2 fw-bold theme lh-1">
                                    {{ !empty($memberDetails['masaya_points']) ? number_format($memberDetails['masaya_points'][0]['masayaPoints']) : 0 }}
                                </div>

                                <div class="custom-font-h6">{{ $masaya->translate('Points') }}</div>
                            </div>
                        </div>
                        <div class="fs-5 text-dark mt-5 mb-3 fw-bold">
                            {{ $masaya->translate('Pay with Masaya Points') }}
                        </div>
                        <div class="d-flex justify-content-between">
                            <div class="text-dark fw-bold">{{ $masaya->translate('Total') }}</div>
                            <div class="text-end">
                                <div class="fs-2 fw-bold theme lh-1">
                                    {{ number_format($voucher['voucher']['masayaPoints']) }}
                                </div>

                                <div class="custom-font-h6">{{ $masaya->translate('Points') }}</div>
                            </div>
                        </div>

                        <form action="/voucherPayment/{{ $voucherCategory }}/savePayment/{{ $transactionId }}" id="payMasayaPoints" method="POST">
                            @csrf
                            <input type="hidden" name="masayaPoints" value="{{ Crypt::encryptString($voucher['voucher']['masayaPoints']) }}">
                            <button class="nir-btn mt-2 w-100" type="submit" id="btnPay">{{ $masaya->translate('Pay Now') }}</button>
                        </form>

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
            mode: "range",
            minDate: "today",
            dateFormat: "D M d",
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>


    <script>
        // Initialize the plugin
        var input = document.querySelector("#phone");
        var iti = window.intlTelInput(input, {
            initialCountry: "auto",
            separateDialCode: true,
            geoIpLookup: function(callback) {
                fetch('https://ipinfo.io?token=57cb2c4f8d2e69', {
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then((resp) => resp.json())
                    .then((resp) => callback(resp.country))
                    .catch(() => callback('PH'));
            },
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        });

        // Remove country names with parentheses
        input.addEventListener('open:countrydropdown', function() {
            const countryListItems = document.querySelectorAll('.iti__country-list .iti__country');

            countryListItems.forEach(function(item) {
                const countryName = item.querySelector('.iti__country-name').textContent;
                if (countryName.includes('(') && countryName.includes(')')) {
                    item.remove(); // Remove the country from the dropdown list
                }
            });
        });
    </script>

    <script>
        $('#btnPay').on('click', function(event) {
            event.preventDefault()
            var text = "<?php echo $masaya->translate('Processing Payment...'); ?>"
            $(this).attr('disabled', true).text(text);

            document.getElementById('payMasayaPoints').submit()
        })
    </script>
@endsection
