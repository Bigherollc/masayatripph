@extends('customer.components.layout')
@section('title', 'Masaya Trip - Transportation')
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


        .cover-image-main {
            height: 25rem;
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



        .symbol {
            margin-left: 5px;
            font-weight: bold;
        }

        .accordion-button {
            outline: none;
            box-shadow: none;
        }

        .accordion-button:not(.collapsed) {
            background-color: transparent;
            color: black !important;
        }

        .accordion-button:not(.collapsed)::after {
            color: black !important;
        }

        .accordion-button::after {
            ccolor: black !important;
        }

        .accordion-button:focus {
            outline: none;
            box-shadow: none;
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
            width: 1.5rem;
        }

        .custom-sm-card {
            font-size: 14px;
            background: #d7ffe2;
            color: #169100;
            padding: 1px 6px;
            border-radius: 6px;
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

        .form-select:focus {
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
                <div class="col-lg-7 col-xl-8">
                    <div class="single-content">
                        <nav aria-label="breadcrumb" class="d-block mt-3">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Transportation</a></li>
                                <li class="breadcrumb-item"><a href="#">Nissan Versa</a></li>
                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    Checkout
                                </li>
                            </ul>
                        </nav>

                        <div class="row h-100 align-items-center mt-2">
                            <div class="col-md-4 h-100 ">
                                <img src="https://media.istockphoto.com/id/1150425295/photo/3d-illustration-of-generic-hatchback-car-perspective-view.jpg?s=612x612&w=0&k=20&c=vws8oDFjcfGpqNAybWPxsA9XROdcBh2MXW2PGEDgk-8="
                                    style="max-height: 200px;" alt="image" class="w-100 img-fluid">
                            </div>
                            <div class="col-md-8 h-100">

                                <small class="theme ">Compact</small>
                                <div class="mb-1">
                                    <div class="text-truncate w-100 fs-5 text-dark" style="font-weight:550;">
                                        Toyota Corolla
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mb-2 w-100 ">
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
                            </div>
                        </div>
                    </div>
                    <div class="custom-font-h2 theme mt-5 pt-3 mb-2">Pick-up and Drop-off
                    </div>
                    <div class="d-flex flex-column ps-5 gap-3">
                        <div class="position-relative border rounded p-2">

                            <div class="mb-2 text-dark fw-bold">Pick-up: Location</div>

                            <div class="d-flex align-items-center gap-1">
                                Date:
                                <b class="text-dark theme custom-font-h6 fw-bold"> January 09 2024 : 10:00 am</b>
                            </div>

                            <div class="position-absolute top-0 start-0 translate-middle pe-5 me-2 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="20" class="theme">
                                    <path fill-rule="evenodd"
                                        d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                        clip-rule="evenodd" />
                                </svg>

                            </div>


                        </div>
                        <div class="position-relative border rounded p-2">

                            <div class="mb-2 text-dark fw-bold">Drop-off: Location</div>

                            <div class="d-flex align-items-center gap-1">
                                Date:
                                <b class="text-dark theme custom-font-h6 fw-bold"> January 10 2024 : 10:00 am</b>
                            </div>

                            <div class="position-absolute top-0 start-0 translate-middle pe-5 me-2 mt-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" height="20" class="theme">
                                    <path fill-rule="evenodd"
                                        d="M12.963 2.286a.75.75 0 0 0-1.071-.136 9.742 9.742 0 0 0-3.539 6.176 7.547 7.547 0 0 1-1.705-1.715.75.75 0 0 0-1.152-.082A9 9 0 1 0 15.68 4.534a7.46 7.46 0 0 1-2.717-2.248ZM15.75 14.25a3.75 3.75 0 1 1-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 0 1 1.925-3.546 3.75 3.75 0 0 1 3.255 3.718Z"
                                        clip-rule="evenodd" />
                                </svg>

                            </div>


                        </div>
                    </div>
                    <div class="d-flex flex-column border mt-4 p-3 rounded">
                        <div class="custom-font-h2 mb-1 theme">Driver's info</div>
                        <p class="custom-font-h6">
                            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ipsa, itaque?
                        </p>

                        <div class="row mt-2">
                            <div class="col-md-2">
                                <div class="form-group mb-2">
                                    <label class="custom-font-h6 m-0" for="title">
                                        Title <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select py-2 px-4 rounded" id="title">
                                        <option selected="">Mr</option>
                                        <option value="">Mrs</option>
                                        <option value="">Ms</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group mb-2">
                                    <label class="custom-font-h6 m-0" for="firstName">
                                        First Name (as an passport) <span class="text-danger">*</span></label>
                                    <input class="customInput" type="text" id="firstName" placeholder="last Name" required>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group mb-2">
                                    <label class="custom-font-h6 m-0" for="lastName">
                                        Last Name (as an passport) <span class="text-danger">*</span></label>
                                    <input class="customInput" type="text" id="lastName" placeholder="last Name" required>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="custom-font-h6 m-0" for="age">
                                        Driver Age <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select py-2 px-4 rounded" id="age">
                                        <option selected="">Between 18-30</option>
                                        <option value="">Between 30-65</option>
                                        <option value="">Between 65-80</option>
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group mb-2">
                                    <label class="custom-font-h6 m-0" for="email">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input class="customInput" type="text" id="email" placeholder="Email Address" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-2 w-100 d-flex flex-column gap-1">
                                    <label class="custom-font-h6 m-0" for="phone">
                                        Phone Number <span class="text-danger">*</span>
                                    </label>
                                    <input class="customInput" type="tel" id="phone" placeholder="Phone Number" class="w-100" required>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- Button Here --}}
                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4 ">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="border rounded mt-5 p-4 py-6">
                                <div class="mb-1 text-dark custom-font-h2">Price Details</div>
                                <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                    <div class="custom-font-h6">3 days</div>
                                    <div class="custom-font-h6">₱ 8,200.00</div>
                                </div>
                                <div class="d-flex justify-content-between p-1">
                                    <div class="custom-font-h6">Total</div>
                                    <div class="custom-font-h2 fw-bold text-dark">₱ 8,200.00</div>
                                </div>

                            </div>
                            <div class="border rounded mt-3 p-4 py-6">

                                <div class="mb-1 text-dark custom-font-h2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                    </svg>
                                    Non-Cancellation

                                </div>
                                <p class="custom-font-h6">
                                    Vouchers are non-cancellable and non-refundable. Please ensure that all details are correct before completing your purchase. </p>
                            </div>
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
            enableTime: true,
            dateFormat: "D M d, Y H:i",
            time_24hr: true,
            showMonths: window.innerWidth < 768 ? 1 : 2,
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected range:", selectedDates);
            }
        });

        function updateShowMonths() {
            let showMonthsValue = window.innerWidth < 768 ? 1 : 2;
            datepicker.set("showMonths", showMonthsValue);
        }
        window.addEventListener("resize", updateShowMonths);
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
