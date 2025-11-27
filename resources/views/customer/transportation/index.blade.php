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

                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    Nissan Versa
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
                        {{-- Review --}}
                        <div class="custom-font-h2 theme mt-5 pt-3 mb-2">Showing 20 guest comments
                        </div>


                        <div class="row g-3">
                            <div class="col-12">
                                <div class="border rounded p-3">
                                    <div class="d-flex gap-2">
                                        <div class="cover-image-main rounded"
                                            style="background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg'); height: 3rem; width:3rem;">
                                        </div>
                                        <div class="">
                                            <div class="text-black fs-6"> Eren Jaeger</div>
                                            <div class="rating" id="hotelDetails">
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="custom-font-h6 mt-2">Lorem ipsum dolor sit amet
                                        consectetur adipisicing elit. Ratione saepe quas
                                        nostrum
                                        reprehenderit facere? Facilis doloremque deserunt possimus
                                        dolorum odit!</p>
                                    <small class=" mt-3" style="font-size: 12px">August 28,
                                        2024</small>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="border rounded p-3">
                                    <div class="d-flex gap-2">
                                        <div class="cover-image-main rounded"
                                            style="background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg'); height: 3rem; width:3rem;">
                                        </div>
                                        <div class="">
                                            <div class="text-black fs-6">Monkey D. Luffy</div>
                                            <div class="rating" id="hotelDetails">
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                                <span class="fa fa-star"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="custom-font-h6 mt-2">Lorem ipsum dolor sit amet
                                        consectetur adipisicing elit. Ratione saepe quas
                                        nostrum
                                        reprehenderit facere? Facilis doloremque deserunt possimus
                                        dolorum odit!</p>
                                    <small class=" mt-3" style="font-size: 12px">August 28,
                                        2024</small>
                                </div>
                            </div>
                        </div>


                        {{-- Question --}}
                        {{-- <div class="custom-font-h2 theme mt-6 mb-1">Frequently asked questions</div>
                        <div class="accordion mt-2" id="questions">
                            <div class="accordion-item">
                                <div class="accordion-header fs-2">
                                    <button class="accordion-button" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#bookTicket"
                                        aria-expanded="true" aria-controls="bookTicket">
                                        Lorem ipsum dolor sit amet?
                                    </button>
                                </div>
                                <div id="bookTicket" class="accordion-collapse collapse show"
                                    data-bs-parent="#questions">
                                    <div class="accordion-body">
                                        <ul>
                                            <li class="py-1">Lorem ipsum dolor, sit amet consectetur
                                                adipisicing elit. Velit, laudantium.</li>
                                            <li class="py-1">Lorem ipsum dolor, sit amet consectetur
                                                adipisicing elit. Velit, laudantium.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header fs-2">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#cancelTicket"
                                        aria-expanded="false" aria-controls="cancelTicket">
                                        Lorem ipsum dolor sit amet consectetur?
                                    </button>
                                </div>
                                <div id="cancelTicket" class="accordion-collapse collapse"
                                    data-bs-parent="#questions">
                                    <div class="accordion-body">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                        Reiciendis, necessitatibus.
                                    </div>
                                </div>
                            </div>
                        </div> --}}


                    </div>


                </div>
                <!-- sidebar starts -->
                <div class="col-lg-5 col-xl-4">
                    <div class="sidebar-sticky">
                        <div class="list-sidebar">
                            <div class="border rounded bg-title mt-5 p-4 py-6">
                                <div class="text-center custom-font-h2 fw-bold text-white">
                                    Book Your Car Now
                                </div>
                                {{-- <div class="my-3">
                                    <label for="date" class="text-white">Date</label>
                                    <input type="date" id="date" name="date"
                                        placeholder="Pickup Date & Time  - Drop-off Date & Time"
                                        required>
                                </div> --}}

                                <div class="my-3 p-2 bg-white rounded">
                                    <div class="mb-1 text-dark">Price Detail</div>
                                    <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                                        <div class="custom-font-h6">3 days</div>
                                        <div class="custom-font-h6">₱ 8,200.00</div>
                                    </div>
                                    <div class="d-flex justify-content-between p-1">
                                        <div class="custom-font-h6">Total</div>
                                        <div class="custom-font-h2 fw-bold text-dark">₱ 8,200.00</div>
                                    </div>
                                </div>
                                <button type="button" class="nir-btn-black w-100">Next</button>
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
@endsection
