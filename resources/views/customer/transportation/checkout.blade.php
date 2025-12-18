@extends('customer.components.layout')
@section('title', 'Masaya Trip - Dining')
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

        .custom-truncate {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 3em;
            line-height: 1.5em;
            word-wrap: break-word;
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
            box-shadow: none !important;
        }

        .form-control:focus {
            border: 1px solid #F614CD !important;
            outline: none;
            box-shadow: none !important;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-xl-8 ">
                    <div class="single-content">
                        <nav aria-label="breadcrumb" class="d-block">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a
                                        href="{{ route('customer.transportation.list') }}">Transportation</a></li>
                                <li class="breadcrumb-item">
                                    <a
                                        href="{{ route('customer.transportation.show', $transportation->id) }}">{{ $transportation->voucher->voucherName }}</a>
                                </li>
                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    Checkout</li>
                            </ul>
                        </nav>

                        <div class="row h-100 align-items-center mt-2">
                            <div class="col-md-4 h-100 ">
                                <div id="carouselExampleAutoplaying" class="carousel slide w-100 carousel-fade"
                                    data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @forelse($transportation->voucher->images as $key => $image)
                                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                <div class="cover-image-main"
                                                    style="background-image: url('{{ getImageResource($image->imagePath) }}');">
                                                </div>
                                            </div>
                                        @empty
                                            <div class="carousel-item active">
                                                <div class="cover-image-main"
                                                    style="background-image: url('{{ asset('images/no-image-available.png') }}');">
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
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
                                </div>
                            </div>
                            <div class="col-md-8 h-100">
                                <div class="fs-5 lh-1 fw-bold mt-2 text-dark text-truncate">
                                    {{ $transportation->voucher->voucherName }}</div>
                                {{-- <div class="d-flex gap-2 mt-1">
                                    <div class="rating" id="hotelDetails">
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                        <span class="fa fa-star"></span>
                                    </div>
                                    <span>(0 Reviews)</span>
                                </div> --}}

                                <p class="mt-2 custom-truncate" style="font-size: 14px">
                                    {{ strip_tags($transportation->voucher->description) }}
                                </p>
                                <div class="d-flex my-2 gap-2 align-items-center">
                                    <div class="custom-font-h5">{{ $transportation->startingPoint }} -
                                        {{ $transportation->endPoint }}</div>
                                </div>
                            </div>
                        </div>



                        @inject('masaya', 'App\Services\MasayaServices')
                        <form action="{{ route('customer.transportation.processCheckout') }}" method="POST"
                            id="checkoutForm">
                            @csrf
                            <input type="hidden" name="transportation_id" value="{{ $transportation->id }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="time_slot" value="{{ $timeSlot }}">
                            <input type="hidden" name="passengers" value="{{ $passengers ?? 1 }}">

                            <div class="d-flex flex-column border mt-4 p-3 rounded">
                                <div class="custom-font-h2 mb-1 theme">Guest Info ({{ $passengers ?? 1 }} Pax)</div>
                                {{-- <p class="custom-font-h6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquid, eaque.</p> --}}

                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="custom-font-h6 m-0" for="firstName">
                                                First Name <span class="text-danger">*</span>
                                            </label>
                                            <input class="customInput" type="text" name="first_name" id="firstName"
                                                placeholder="First Name"
                                                value="{{ Auth::check() ? Auth::user()->firstName : '' }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="custom-font-h6 m-0" for="lastName">
                                                Last Name <span class="text-danger">*</span></label>
                                            <input class="customInput" type="text" name="last_name" id="lastName"
                                                placeholder="Last Name"
                                                value="{{ Auth::check() ? Auth::user()->lastName : '' }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group mb-2">
                                            <label class="custom-font-h6 m-0" for="email">
                                                Email <span class="text-danger">*</span>
                                            </label>
                                            <input class="customInput" type="email" name="email" id="email"
                                                placeholder="Email Address"
                                                value="{{ Auth::check() ? Auth::user()->email : '' }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-2 w-100 d-flex flex-column gap-1">
                                            <label class="custom-font-h6 m-0" for="phone">
                                                Phone Number <span class="text-danger">*</span>
                                            </label>
                                            <input class="customInput" type="tel" name="phone" id="phone"
                                                placeholder="Phone Number" class="w-100"
                                                value="{{ Auth::check() ? Auth::user()->phoneNumber : '' }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-column border mt-4 p-3 rounded">
                                <div class="d-flex gap-1 align-items-center mb-1">
                                    <div class="custom-font-h2 theme">Additional details</div> <small class="text-muted"
                                        style="font-size: 12px;">(Optional)</small>
                                </div>
                                <p class="custom-font-h6">Do you have special requirements?</p>

                                <div class="mt-2">
                                    <textarea class="form-control" name="special_request" rows="3"></textarea>
                                </div>
                            </div>
                        </form>



                    </div>


                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4 ">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="border rounded mt-5 p-4 py-6">
                                <div class="mb-1 text-dark custom-font-h2">Price Details</div>
                                @if ($date)
                                    <div class="d-flex justify-content-between p-1"
                                        style="border-bottom:1px dashed black;">
                                        <div class="custom-font-h6">Date</div>
                                        <div class="custom-font-h6">{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}
                                        </div>
                                    </div>
                                @endif
                                @if ($timeSlot)
                                    <div class="d-flex justify-content-between p-1"
                                        style="border-bottom:1px dashed black;">
                                        <div class="custom-font-h6">Time</div>
                                        <div class="custom-font-h6">
                                            {{ \Carbon\Carbon::parse($timeSlot)->format('h:i A') }}</div>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                    <div class="custom-font-h6">Passengers</div>
                                    <div class="custom-font-h6">{{ $passengers ?? 1 }} Pax</div>
                                </div>
                                <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                    <div class="custom-font-h6">Price / Pax</div>
                                    <div class="custom-font-h6">
                                        {{ $masaya->convert($transportation->voucher->price)->format() }}</div>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <div class="custom-font-h6">Total</div>
                                    <div class="custom-font-h2 fw-bold text-dark">
                                        {{ $masaya->convert($transportation->voucher->price * ($passengers ?? 1))->format() }}
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="submit" form="checkoutForm"
                                        class="btn bg-theme text-white w-100 py-2 rounded">Confirm Booking</button>
                                </div>

                            </div>
                            <div class="border rounded mt-3 p-4 py-6">

                                <div class="mb-1 text-dark custom-font-h2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" height="22">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                    </svg>
                                    Non-Cancellation

                                </div>
                                <p class="custom-font-h6">
                                    Vouchers are non-cancellable and non-refundable. Please ensure that all details are
                                    correct before completing your purchase. </p>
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
            const countryListItems = document.querySelectorAll(
                '.iti__country-list .iti__country');

            countryListItems.forEach(function(item) {
                const countryName = item.querySelector('.iti__country-name')
                    .textContent;
                if (countryName.includes('(') && countryName.includes(')')) {
                    item.remove(); // Remove the country from the dropdown list
                }
            });
        });
    </script>
@endsection
