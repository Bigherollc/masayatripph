@extends('customer.components.layout')
@section('title', 'Masaya Trip - Dining')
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

        .menu-card {
            width: 100%;
            aspect-ratio: 1 / 1;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        /* menu modal */
        /* The Modal (background) */
        .menu-modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 100;
            /* Sit on top */
            padding-top: 100px;
            /* Location of the box */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgba(0, 0, 0, 0.9);
            /* Black w/ opacity */
        }

        /* Modal Content (the image) */
        .menu-modal-content {
            margin: auto;
            display: block;
            max-width: 80%;
            max-height: 80%;
            border-radius: 8px;
        }

        /* Caption of Modal Image */
        #caption {
            margin: auto;
            display: block;
            text-align: center;
            color: #ccc;
            padding: 10px 0;
            height: 150px;
        }

        /* Add Animation - Zoom in the Modal */
        .menu-modal-content {
            animation-name: zoom;
            animation-duration: 0.6s;
        }

        @keyframes zoom {
            from {
                transform: scale(0)
            }

            to {
                transform: scale(1)
            }
        }

        /* The Close Button */
        .menu-modal-close {
            position: absolute;
            top: 30px;
            right: 35px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
        }

        .menu-modal-close:hover,
        .menu-modal-close:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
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
                                <li class="breadcrumb-item"><a href="#">Dining</a></li>

                                <li class="breadcrumb-item active text-muted" aria-current="page">
                                    Wowprime
                                </li>
                            </ul>
                        </nav>

                        <div id="carouselExampleAutoplaying"
                            class="carousel slide w-100 carousel-fade mt-1" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <div class="cover-image-main"
                                        style="background-image: url('https://images.pexels.com/photos/1640772/pexels-photo-1640772.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                    </div>

                                </div>
                                <div class="carousel-item">
                                    <div class="cover-image-main"
                                        style="background-image: url('https://images.pexels.com/photos/1279330/pexels-photo-1279330.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                    </div>

                                </div>
                                <div class="carousel-item">
                                    <div class="cover-image-main"
                                        style="background-image: url('https://images.pexels.com/photos/1099680/pexels-photo-1099680.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                    </div>

                                </div>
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

                        <div class="fs-4 lh-1 fw-bold mt-2 text-dark">Wowprime</div>


                        <div class="d-flex gap-2 mt-1">
                            <div class="rating" id="hotelDetails">
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                            </div>
                            <span>(1,186 Reviews)</span>
                        </div>
                        {{-- Description --}}
                        <div class="custom-font-h2 theme mt-6">Description</div>
                        <div class="custom-font-h6">Lorem ipsum dolor, sit amet consectetur adipisicing
                            elit. Aliquid possimus amet commodi veritatis
                            inventore
                            quibusdam cum, nisi optio beatae minus.
                        </div>
                        <div class="d-flex my-2 gap-2 align-items-center">
                            <img src="{{ asset('images/hotelsvg/ring bell.svg') }}" class="hotel-icon"
                                alt="ring bell">
                            <div class="custom-font-h5">Fine Dining Restaurants</div>
                        </div>
                        {{-- Menu --}}
                        <div class="custom-font-h2 theme mt-6">Menu</div>

                        <div class="row g-3">
                            <div class="col-6 col-md-3 col-xl-2 px-2">
                                <div class="menu-card rounded"
                                    style=" background-image: url('https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                </div>
                                <div class="text-dark custom-font-h6 mt-1 text-truncate">Garlic Butter
                                    Shrimp</div>
                            </div>
                            <div class="col-6 col-md-3 col-xl-2 px-2">
                                <div class="menu-card rounded"
                                    style=" background-image: url('https://images.pexels.com/photos/376464/pexels-photo-376464.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                </div>
                                <div class="text-dark custom-font-h6 mt-1 text-truncate">Stuffed
                                    Mushroom Caps</div>
                            </div>
                            <div class="col-6 col-md-3 col-xl-2 px-2">
                                <div class="menu-card rounded"
                                    style=" background-image: url('https://images.pexels.com/photos/1279330/pexels-photo-1279330.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                </div>
                                <div class="text-dark custom-font-h6 mt-1 text-truncate">Lorem ipsum
                                    dolor sit amet consectetur adipisicing elit. Deleniti, est.
                                </div>
                            </div>
                        </div>

                        {{-- Map --}}
                        <div class="row mt-5 pt-3">

                            <div id="single-map" class=" col-xl-6 single-map">

                                <div class="map rounded overflow-hidden">
                                    <div style="width: 100%; max-height: 300px; overflow: hidden;">
                                        <iframe class=" rounded overflow-hidden" height="300"
                                            src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=+(mangal%20bazar)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 d-flex flex-column justify-content-center gap-5">
                                <div class="mt-2 mt-lg-0 ">
                                    <div class="mb-1 fs-5 theme">Address</div>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        1 Jasmine Dr, Pasay, 1309 Metro Manila, Newport City Manila
                                        Newport City, Philippines</d>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="mb-1 fs-5 theme">Contact Information </div>
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        info.hiexmanila.nc@rwmanila.com
                                    </div>
                                    <div class="mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                        0279088600
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Review --}}
                        <div class="custom-font-h2 theme mt-5 pt-3 mb-2">Showing 20 guest comments
                        </div>
                        <div class=""></div>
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
                                <div class="text-center custom-font-h2 fw-bold text-white">MAKE A
                                    BOOKING
                                </div>
                                {{-- <div class="my-3">
                                    <label for="date" class="text-white">Reservation Date</label>
                                    <input type="date" id="date" name="date"
                                        placeholder="Select Date">
                                </div>
                                <div class="my-3">
                                    <label for="" class="text-white">No. Of Guest</label>
                                    <input type="number" class="customInput" id=""
                                        name="" value="1" placeholder="">
                                </div> --}}
                                <div class="my-3 p-2 bg-white rounded">
                                    <div class="mb-1 text-dark">Price Detail</div>
                                    <div class="d-flex justify-content-between p-1"
                                        style="border-bottom:1px dashed black;">
                                        <div class="custom-font-h6">Reservation</div>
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
    {{-- Menu Modal --}}
    <div id="myModal" class="menu-modal">
        <span class="menu-modal-close">&times;</span>
        <img class="menu-modal-content" id="modaImg">
        <div id="caption"></div>
    </div>
@endsection


@section('customPageJS')
    <script>
        var modal = document.getElementById("myModal");


        var modalImg = document.getElementById("modaImg");
        var captionText = document.getElementById("caption");

        var menuCards = document.querySelectorAll(".menu-card");

        menuCards.forEach(function(card) {
            card.addEventListener('click', function() {
                modal.style.display = "block";
                modalImg.src = this.style.backgroundImage.slice(5, -
                    2);
                captionText.innerHTML = this.nextElementSibling
                    .innerText;
            });
        });


        var span = document.getElementsByClassName("menu-modal-close")[0];


        span.onclick = function() {
            modal.style.display = "none";
        }
    </script>
    {{-- Date --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#date", {

            minDate: "today",
            dateFormat: "D M d",
            onChange: function(selectedDates, dateStr, instance) {

                console.log("Selected date:", selectedDates[0]);
            }
        });
    </script>

@endsection
