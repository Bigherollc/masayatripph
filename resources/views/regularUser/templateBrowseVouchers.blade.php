@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | Template Homepage')


@section('customPageHeaderJS')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

@endsection

@section('customPageCSS')
    <style>
        .swiper-button-next{
            right: -40px;
        }
        .swiper-button-prev{
            left: -40px;
        }

        .swiper-button-prev, .swiper-button-next {
            position: absolute;
            top: 40%;
            width: 32px;
            height: 32px;
            transform: translateY(-50%);
            margin-top: 0px;
            background-color: #fff;
            border: 1px solid #e6e6e6;
            border-radius: 50%;
            color: #757575;
            cursor: pointer;
        }

        .swiper-button-next::after, .swiper-button-prev::after{
            display: none;
        }

        .swiper-button-disabled {
            visibility: hidden;
            opacity: 0;
            transition: 0.3s ease-in-out;
        }
    </style>
@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    @include('regularUser/components.templateNavigation')

    <div class="container-fluid px-0" style="margin-top:90px;">
        {{-- Search Function --}}
        <div class="row m-0 main-banner">
            <div class="col-12 m-auto">
                <div class="banner-content mx-auto text-white text-center">
                    <div class="banner-title m-0 ">
                        <h1 class="mb-0 display-3 fw-bolder">Your world of joy</h1>
                    </div>
                    <div class="banner-description m-0">
                        <p class="mb-2 fs-6 fw-semibold">
                            From local escapes to far-flung adventures, find what makes you happy anytime, anywhere
                        </p>
                    </div>
                    <form autocomplete="off" class="banner-search mx-auto">
                        <div class="input-group input-search-group border-0 shadow-sm mb-0">
                            <span class="input-group-text bg-transparent border-0 text-body-secondary"><i class="bi bi-search"></i></span>
                            <input type="text" id="inputSearch" class="form-control border-0 search-input p-0" placeholder="Search vouchers">
                            <button class="btn btn-search border-0 rounded-3 py-2 px-4 fw-bold text-white" type="button" id="button-search">Search</button>
                            
                            <ul class="listSearch list-group w-100"></ul>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="container-xl mx-auto mt-5 pt-5">
            {{-- Voucher Highlights --}}
            <h3 class="fw-bold mb-3 text-md-start text-center">Amazing Experiences</h3>
            <div class="swiper-container h-100 w-100 d-block position-relative mx-auto mb-5 pb-3">
                <div class="swiperVoucher swiper mb-1 pb-3">
                    <div class="swiper-wrapper mb-4" >
                        @foreach ($vouchers['vouchers'] as $voucher)
                        @php
                        $price = $voucher['originalPrice'] - ($voucher['originalPrice'] * ( $voucher['percentDiscount']/100))
                        @endphp
                        <div class="swiper-slide">
                            <a href="/voucher/deals/{{Crypt::encryptString($voucher['id'])}}">
                                <div class="card card-browse-vouchers mx-auto rounded-4 shadow-sm " style="color:#474747; border: solid 1px #e0e0e0 !important;">
                                    <img src={{ Storage::url($voucher['voucher_image'][0]['imagePath']) }} class="card-img-top rounded-top-4" style="height:200px !important">
                                    <div class="card-body py-2">
                                        <small class="text-body-secondary">{{ $voucher['voucher_category']['category'] }}</small>
                                        <h6 class="fw-bold mt-1 voucher-view-title">{{ $voucher['voucherName'] }} </h6>
                                        <div class="d-flex d-flex justify-content-start mb-2">
                                            <small class="" style="color:#daa30d;">
                                                <i class="bi bi-star-fill"></i> 4.8
                                            </small>
                                            <small class="text-body-secondary">
                                                &nbsp; (147,789) &nbsp;
                                            </small>
                                            <small class="text-body-secondary">• 100 Booked</small>
                                        </div>
                                        <p class="btn btn-sm rounded-3 fw-medium text-black-50 border-0 fw-bold" style="background-color:#e4e4e4;">Bestseller</p>
                                        <div class="d-flex d-flex justify-content-start">
                                            <p class="mb-2 ">From &nbsp;</p>
                                            <p class="mb-2 fw-bold"> ₱{{$price}}  &nbsp;</p>
                                            <p class="mb-2 text-decoration-line-through">₱{{$voucher['originalPrice']}}</p>
                                        </div>
                                        <p class="btn btn-sm rounded-3 fw-bold mb-3" style="background-color:rgb(255, 232, 157); color:rgb(161, 123, 0);">{{intval($voucher['percentDiscount'])}}% OFF</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    <!-- If we need pagination -->
                    <div class="swiper-pagination"></div>

                    <!-- If we need scrollbar -->
                    {{-- <div class="swiper-scrollbar"></div> --}}
                </div>
                <!-- If we need navigation buttons -->
                <div class="swiper-button-prev" id="swiper-button-prev-voucher">
                    <i class="bi bi-chevron-left"></i>
                </div>
                <div class="swiper-button-next" id="swiper-button-next-voucher">
                    <i class="bi bi-chevron-right"></i>
                </div>
                <div class="col-12 mt-3">
                    <div class="mx-auto" style="max-width:450px;">
                        <a href="/template-filter" class="btn btn-outline-dark btn-sm fw-bold py-2 rounded-3 w-100" >See more</a>
                    </div>
                </div>
            </div>

            {{-- Activity Highlights --}}
            <h3 class="fw-bold mb-3 text-md-start text-center">More to explore</h3>
            <div class="swiper-container h-100 w-100 d-block position-relative mx-auto  mb-5 pb-3">
                <div class="swiperActivty swiper mb-5 pb-3">
                    <div class="swiper-wrapper mb-4" >
                        @for ($i = 0; $i < 8; $i++)
                        <div class="swiper-slide">
                            <div class="card card-highlight-voucher mx-auto rounded-4 shadow-sm " style="color:#474747; border: solid 1px #e0e0e0 !important;">
                                <div class="card-body p-4 text-white h-100 d-flex align-items-start flex-column">
                                    <h4 class="mt-1 voucher-view-title">Rediscover Boracay </h4>
                                    {{-- <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6> --}}
                                    <p class="card-text">
                                        Experience your world of joy along the white sand beach of Boracay
                                    </p>
                                    <a href="javascript:void(0);" class="btn btn-light btn-sm text-dark align-text-bottom mt-auto">See activities</a>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                    <!-- If we need pagination -->
                    <div class="swiper-pagination"></div>

                    <!-- If we need scrollbar -->
                    {{-- <div class="swiper-scrollbar"></div> --}}
                </div>
                <!-- If we need navigation buttons -->
                <div class=" swiper-button-prev" id="swiper-button-prev-activity">
                    <i class="bi bi-chevron-left"></i>
                </div>
                <div class=" swiper-button-next" id="swiper-button-next-activity">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </div>


            {{-- Vouchers Browse --}}
            <div class="row">
                <h3 class="fw-bold mb-3 text-md-start text-center">Popular Vouchers</h3>
                @for ($i = 0; $i < 8; $i++)
                    <div class="col-lg-3 col-md-4 col-6 mb-4 py-0 px-xl-3 px-1">
                        <div class="card card-browse-vouchers mx-auto rounded-4 shadow-sm" style="">
                            <img src={{asset('images/template/room.jpg')}} class="card-img-top rounded-top-4">
                            <div class="card-body py-2">
                                <small class="text-body-secondary">Accomodations</small>
                                <h6 class="fw-bold mt-1 voucher-view-title">Hong Kong Disneyland Park Tickets </h6>
                                <div class="d-flex d-flex justify-content-start mb-2">
                                    <small class="" style="color:#daa30d;">
                                        <i class="bi bi-star-fill"></i> 4.8
                                    </small>
                                    <small class="text-body-secondary">
                                        &nbsp; (147,789) &nbsp;
                                    </small>
                                    <small class="text-body-secondary">• 100 Booked</small>
                                </div>
                                <p class="btn btn-sm rounded-3 fw-medium text-black-50 border-0 fw-bold" style="background-color:#e4e4e4;">Bestseller</p>
                                <div class="d-flex d-flex justify-content-start">
                                    <p class="mb-2 ">From &nbsp;</p>
                                    <p class="mb-2 fw-bold"> ₱4,080  &nbsp;</p>
                                    <p class="mb-2 text-decoration-line-through">₱4,555</p>
                                </div>
                                <p class="btn btn-sm rounded-3 fw-bold mb-3" style="background-color:rgb(255, 232, 157); color:rgb(161, 123, 0);">Hong Kong Night Treats</p>
                            </div>
                        </div>
                    </div>
                @endfor
                <div class="col-12 mt-3">
                    <div class="mx-auto" style="max-width:450px;">
                        <a href="javascript:void(0);" class="btn btn-outline-dark btn-sm fw-bold py-2 rounded-3 w-100" >See more</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('regularUser/components.templateFooter')
@endsection


@section('customPageJS')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    {{-- Swiper JS --}}
    <script>
        const swiperVoucher = new Swiper(".swiperVoucher", {
            // Optional parameters
            direction: "horizontal",
            grabCursor: true,
            slidesPerView: 1,
            slidesPerGroup: 1,
            centeredSlides: false,
            loop: false,
            spaceBetween: 10,
            mousewheel: {
                forceToAxis: true
            },
            breakpoints: {
                520: {
                slidesPerView: 2,
                spaceBetween: 10,
                },
                768: {
                slidesPerView: 3,
                spaceBetween: 10,
                },
                992: {
                slidesPerView: 4,
                spaceBetween: 10,
                },
            },
            speed: 700,
            // slideActiveClass: "is-active",
            // slideDuplicateActiveClass: "is-active",
            pagination: {
                el: '.swiper-pagination',
                clickable: true, /* false by deafult */
                // dynamicBullets: true,
                renderBullet: function(index, className) {
                return '<span class="' + className + '">' + "</span>";
                // return '<span class="' + className + '">' + (index + 1) + "</span>";
            }
            },
            navigation: {
                nextEl: '#swiper-button-next-voucher',
                prevEl: '#swiper-button-prev-voucher',
            },
            scrollbar: {
                el: '.swiper-scrollbar',
            },
        });

        const swiperActivty = new Swiper(".swiperActivty", {
            // Optional parameters
            direction: "horizontal",
            grabCursor: true,
            slidesPerView: 1,
            slidesPerGroup: 1,
            centeredSlides: false,
            loop: false,
            spaceBetween: 20,
            mousewheel: {
                forceToAxis: true
            },
            breakpoints: {
                767: {
                slidesPerView: 2,
                spaceBetween: 24,
                },
                992: {
                slidesPerView: 3,
                spaceBetween: 24,
                },
            },
            speed: 700,
            // slideActiveClass: "is-active",
            // slideDuplicateActiveClass: "is-active",
            pagination: {
                el: '.swiper-pagination',
                clickable: true, /* false by deafult */
                // dynamicBullets: true,
                renderBullet: function(index, className) {
                return '<span class="' + className + '">' + "</span>";
                // return '<span class="' + className + '">' + (index + 1) + "</span>";
            }
            },
            navigation: {
                nextEl: '#swiper-button-next-activity',
                prevEl: '#swiper-button-prev-activity',
            },
            scrollbar: {
                el: '.swiper-scrollbar',
            },
        });
    </script>

    <script>
        $(document).ready(function(){
            $('#nav-icon, #nav-icon-overlay').click(function(){
                if ($('#nav-icon-overlay').hasClass('.open') == 1) {
                    $('#nav-icon-overlay').toggleClass('open');
                }else{}
                $('#nav-icon').toggleClass('open');
                $('.menu-overlay').toggleClass('d-none');
            });
        });

        let names = [
            "Ayla",
            "Ay",
            "Jake",
            "Sean",
            "Henry",
            "Brad",
            "Stephen",
            "Taylor",
            "Timmy",
            "Cathy",
            "John",
            "Amanda",
            "Amara",
            "Sam",
            "Sandy",
            "Danny",
            "Ellen",
            "Camille",
            "Chloe",
            "Emily",
            "Nadia",
            "Mitchell",
            "Harvey",
            "Lucy",
            "Amy",
            "Glen",
            "Peter",
        ];
        //Sort names in ascending order
        let sortedNames = names.sort();
        //reference
        let input = document.getElementById("inputSearch");
        //Execute function on keyup
        input.addEventListener("keyup", (e) => {
            //loop through above array
            //Initially remove all elements ( so if user erases a letter or adds new letter then clean previous outputs)
            removeElements();
            for (let i of sortedNames) {
                //convert input to lowercase and compare with each string
                if (
                i.toLowerCase().startsWith(input.value.toLowerCase()) &&
                input.value != ""
                ) {
                //create li element
                let listItem = document.createElement("li");
                //One common class name
                listItem.classList.add("list-group-item");
                listItem.style.cursor = "pointer";
                listItem.setAttribute("onclick", "displayNames('" + i + "')");
                //Display matched part in bold
                let word = "<b>" + i.substr(0, input.value.length) + "</b>";
                word += i.substr(input.value.length);
                //display the value in array
                listItem.innerHTML = word;
                document.querySelector(".listSearch").appendChild(listItem);
                }
            }
        });
        function displayNames(value) {
            input.value = value;
            removeElements();
        }
        function removeElements() {
            //clear all the item
            let items = document.querySelectorAll(".list-group-item");
            items.forEach((item) => {
                item.remove();
            });
        }
    </script>
@endsection

