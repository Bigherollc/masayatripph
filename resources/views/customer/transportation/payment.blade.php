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
            height: 15rem;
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


        button.theme {
            background-color: transparent;
            margin-top: 0.5rem;
            cursor: pointer;
        }

        button.theme:focus {
            outline: none;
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
{{-- Debit/Credit Card Payment Form --}}
<div class="modal fade" id="creditCardModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="creditCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">


                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <div class="d-flex flex-column justify-content-center align-items-center mb-5">
                    <div class="fs-3 fw-bold text-center text-dark">Confirm Payment</div>
                    <p class="text-center">You will be redirected to our secure payment partner (PayMaya) to complete
                        your transaction safely.</p>
                </div>
                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Registration Error' && session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5 pt-2 pb-2 theme rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-2 rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon"></i>
                            <small
                                class="font-weight-bold mb-2">{{ $masaya->translate("Can't submit, please check the following error(s) first:") }}</small><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> <small class="text-danger">- {{ $error[0] }}</small></li><br>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
                {{-- ENDS HERE --}}

                <form
                    action="{{ route('customer.transportation.confirmBankPayment', ['id' => request()->route('id')]) }}"
                    method="POST" id="formCreditCard">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 mt-3">
                            <div class="comment-btn mb-2 pb-2 text-center border-b">
                                <button type="submit" class="btn bg-theme text-white w-100 py-2 rounded">Proceed to
                                    Payment</button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
@section('content')

    <section class="trending pt-0">
        <div class="container">
            <nav aria-label="breadcrumb" class="d-block mt-5">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.transportation.list') }}">Transportation</a>
                    </li>
                    <li class="breadcrumb-item"><a
                            href="{{ route('customer.transportation.show', ['id' => $transportation->id]) }}">{{ $transportation->voucher->voucherName }}</a>
                    </li>
                    <li class="breadcrumb-item active text-muted" aria-current="page"> {{ $masaya->translate('Payment') }}
                    </li>
                </ul>
            </nav>
            <div class="row">
                <div class="col-lg-7 col-xl-8">
                    <div class="single-content">
                        <div class="row align-items-center gy-2 mt-2">
                            <div class="col-xl-4">
                                <div id="transportationCarousel" class="carousel slide carousel-fade"
                                    data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach ($transportation->voucher->images as $key => $image)
                                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                <div class="cover-image-main"
                                                    style="background-image: url('{{ Storage::url($image->imagePath) }}');">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#transportationCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#transportationCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-xl-8">
                                <div class="fs-5 fw-bold text-dark">{{ $transportation->voucher->voucherName }}</div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="">{{ $transportation->transportationCategory->name }}</div>
                                </div>

                                <div class="my-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fa fa-map-marker text-primary"></i>
                                        <div class="text-dark">{{ $transportation->startingPoint }} -
                                            {{ $transportation->endPoint }}</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-2">
                                        <i class="fa fa-calendar text-primary"></i>
                                        <div class="text-dark">Date: <b>{{ date('D M d, Y', strtotime($date)) }}</b></div>
                                    </div>
                                    @if ($timeSlot)
                                        <div class="d-flex align-items-center gap-2 mt-2">
                                            <i class="fa fa-clock text-primary"></i>
                                            <div class="text-dark">Time: <b>{{ date('g:i A', strtotime($timeSlot)) }}</b>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>

                        {{-- Mobile Price --}}
                        <div class="d-block d-lg-none">
                            <div class="border rounded mt-3 p-4 py-6">
                                <div class="mb-1 text-dark custom-font-h2">{{ $masaya->translate('Price Details') }}</div>
                                <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                    <div class="custom-font-h6">Base Price</div>
                                    <div class="custom-font-h6"> {{ $masaya->convert($transportation->voucher->price) }}
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <div class="custom-font-h6">{{ $masaya->translate('Total') }}</div>
                                    <div class="custom-font-h2 fw-bold text-dark">
                                        {{ $masaya->convert($transportation->voucher->price) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column border mt-4 p-3 rounded">
                            {{-- RESPONSE MESSAGE STARTS HERE --}}
                            @if (session('response') !== null)
                                @if (session('response')['message'] != 'Validation Error')
                                    <div class="alert alert-success mb-5 pt-2 pb-2 theme" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon "></i>
                                        {{ session('response')['message'] }}
                                    </div>
                                @else
                                    <div class="alert alert-danger mb-5 pb-2 pt-2 px-2" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon"></i> <small
                                            class="font-weight-bold">{{ $masaya->translate('Booking Failed') }}:</small><br>
                                        <ul>
                                            @foreach (session('response')['errors'] as $error)
                                                <li> <small>{{ $masaya->translate($error[0]) }}</small></li><br>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            @endif

                            <div class="custom-font-h2 mb-1 theme">{{ $masaya->translate('How do you want to pay?') }}
                            </div>
                            <div class="row g-2">
                                <div class="col-md-6 col-xl-4 px-1">
                                    <form
                                        action="/voucherPayment/transportation/paymaya/{{ Crypt::encryptString($transaction->id) }}"
                                        id="payWithMaya" method="POST">
                                        @csrf
                                        <input type="hidden" name="amountPaid"
                                            value="{{ Crypt::encryptString($transaction->totalPrice) }}">
                                        <button type="submit" id="btnPayWithMaya"
                                            class="nir-btn-black d-flex justify-content-center gap-2 custom-font-h6 w-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" width="20">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                            </svg>
                                            {{ $masaya->translate('Debit/Credit Card') }}
                                        </button>
                                    </form>
                                </div>

                                @php
                                    $memberMasayaPoints = !empty($memberDetails['masaya_points'])
                                        ? $memberDetails['masaya_points'][0]['masayaPoints']
                                        : 0;
                                    $count =
                                        $transaction->transactionDeal[0]->transactionTransportationDetails[0]->count;
                                    $totalPointsRequired = $transportation->voucher->masayaPoints * $count;
                                    $diff = $totalPointsRequired - $memberMasayaPoints;
                                @endphp
                                <div class="col-md-6 col-xl-4 px-1">
                                    @if ($diff > 0 || $totalPointsRequired == 0)
                                        <button type="button" data-bs-toggle="modal"
                                            data-bs-target="{{ $checkAvailability['message'] == 'Validation Error' ? '#notAvailable' : '#masayaPointsConfirmation' }}"
                                            id="btnMasayaPoints"
                                            class="nir-btn-black d-flex justify-content-center gap-2 custom-font-h6 w-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" width="20">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                                            </svg>

                                            Masaya {{ $masaya->translate('Points') }}
                                        </button>
                                    @else
                                        <a href="/voucherPayment/transportation/sendOtp/{{ Crypt::encryptString($transaction->id) }}"
                                            id="btnMasayaPoints"
                                            class="nir-btn-black d-flex justify-content-center gap-2 custom-font-h6">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" width="20">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                                            </svg>

                                            Masaya {{ $masaya->translate('Points') }}
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-6 col-xl-4 px-1">
                                    <form
                                        action="/voucherPayment/transportation/epicPoints/{{ Crypt::encryptString($transaction->id) }}"
                                        id="confirmEpicPointsPayment" method="GET">
                                        @csrf
                                        <input type="hidden" name="amountPaid"
                                            value="{{ Crypt::encryptString($masaya->convertValue($transaction->totalPrice)) }}">
                                        <button type="submit" id="btnEpicPoints"
                                            class="nir-btn-black d-flex justify-content-center gap-2 custom-font-h6 w-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" width="20">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m21 7.5-2.25-1.313M21 7.5v2.25m0-2.25-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3 2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75 2.25-1.313M12 21.75V19.5m0 2.25-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25" />
                                            </svg>

                                            {{ $masaya->translate('Epic Points') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            {{-- Web Price --}}
                            <div class="d-none d-lg-block">
                                <div class="border rounded mt-3 p-4 py-6">
                                    <div class="mb-1 text-dark custom-font-h2">{{ $masaya->translate('Price Details') }}
                                    </div>
                                    <div class="d-flex justify-content-between p-1"
                                        style="border-bottom:1px dashed black;">
                                        <div class="custom-font-h6">Base Price</div>
                                        <div class="custom-font-h6">
                                            {{ $masaya->convert($transportation->voucher->price) }}</div>
                                    </div>
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="custom-font-h6">{{ $masaya->translate('Total') }}</div>
                                        <div class="custom-font-h2 fw-bold text-dark">
                                            {{ $masaya->convert($transportation->voucher->price) }}</div>
                                    </div>
                                    @if (Session::get('currency') != 'PHP')
                                        <div class="d-flex justify-content-between p-1">
                                            <small>{{ $masaya->translate("In merchant's currency") }}</small>
                                            <small>₱ {{ number_format($transportation->voucher->price) }}</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- Masaya Modal --}}
    <div class="modal fade" id="masayaPointsConfirmation" tabindex="-1" aria-labelledby="masayaPointsConfirmationLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="masayaPointsConfirmationLabel">
                        {{ $masaya->translate('Insufficient Masaya Points') }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-dark">
                        {{ $masaya->translate('You don’t have enough points to complete this booking. Your current balance is') }}
                        <b class="theme">{{ $memberMasayaPoints != null ? $memberMasayaPoints : 0 }} Masaya
                            {{ $masaya->translate('Points') }}</b>.
                        <br>
                        <br>
                        {{ $masaya->translate('To continue, please click the button below to buy more points in the Masaya Store, or you may choose to go back and explore other options.') }}
                    </p>
                </div>
                <div class="modal-footer">
                    <a href="/masayaPoints?tid={{ Crypt::encryptString($transaction['id']) }}&type=hotel" target="_blank"
                        class="nir-btn-black">{{ $masaya->translate('Visit Masaya Store') }}</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Check Availability Modal --}}
    <div class="modal fade" id="notAvailable" tabindex="-1" aria-labelledby="notAvailableLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="notAvailableLabel">{{ $masaya->translate('Booking Failed') }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-dark">
                        {{ $checkAvailability['message'] == 'Validation Error' ? $masaya->translate($checkAvailability['errors']['availability'][0]) : '' }}
                    </p>
                </div>
                <div class="modal-footer">
                    <button data-bs-dismiss="modal" class="nir-btn-black">{{ $masaya->translate('OK') }}</a>
                </div>
            </div>
        </div>
    </div>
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
        function validateCardNumber(cardNumber) {
            cardNumber = cardNumber.replace(/\D/g, '');
            if (cardNumber.length < 12 || cardNumber.length > 19) return false;
            if (!luhnCheck(cardNumber)) return false;
            return true;
        }

        function luhnCheck(cardNumber) {
            let sum = 0;
            let alternate = false;
            for (let i = cardNumber.length - 1; i >= 0; i--) {
                let digit = parseInt(cardNumber[i], 10);
                if (alternate) {
                    digit *= 2;
                    if (digit > 9) digit -= 9;
                }
                sum += digit;
                alternate = !alternate;
            }
            return sum % 10 === 0;
        }

        function validateCardCode(cvv) {
            cvv = cvv.replace(/\D/g, '');
            if (cvv.length < 3 || cvv.length > 4) return false;
            return true;
        }

        function validateExpirationDate(expirationDate) {
            const dateFormat = /^\d{4}\/(0[1-9]|1[0-2])$/;
            if (!dateFormat.test(expirationDate)) return false;
            const [year, month] = expirationDate.split('/').map(Number);
            const currentDate = new Date();
            const currentYear = currentDate.getFullYear();
            const currentMonth = currentDate.getMonth() + 1;
            if (year < currentYear || (year == currentYear && month < currentMonth)) return false;
            return true;
        }

        function submitCreditCard() {
            document.getElementById('formCreditCard').submit();
        }
        var checkAvailability = '<?php echo $checkAvailability['message']; ?>'
        $('#btnPayWithMaya').on('click', function(event) {
            event.preventDefault()
            if (checkAvailability == 'Validation Error') {
                $('#notAvailable').modal('show')
                return false
            }
            document.getElementById('payWithMaya').submit()
        })

        // $('#btnBankPayment').on('click', function(event) {
        //     event.preventDefault()
        //     document.getElementById('confirmBankPayment').submit()
        // })

        $('#btnEpicPoints').on('click', function(event) {
            event.preventDefault()
            if (checkAvailability == 'Validation Error') {
                $('#notAvailable').modal('show')
                return false
            }
            document.getElementById('confirmEpicPointsPayment').submit()
        })

        $('#btnMasayaPoints').on('click', function(event) {
            // event.preventDefault() // Let it open modal or link
            if (checkAvailability == 'Validation Error') {
                $('#notAvailable').modal('show')
                return false
            }
        })
        $('#btnXenditPayment').on('click', function(event) {
            event.preventDefault()
            document.getElementById('confirmXenditPayment').submit()
        })
    </script>
    <script src="https://www.paypal.com/sdk/js?client-id=CLIENT_ID&currency=PHP"></script>
    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '10.00' // Set the price here
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    alert('Transaction completed by ' + details.payer.name.given_name);
                    // You can redirect to a success page or handle payment success here
                });
            }
        }).render('#paypal-button-container');
    </script>
@endsection
