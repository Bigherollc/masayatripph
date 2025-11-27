@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | HW Template Filter Vouchers')


@section('customPageHeaderJS')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

@endsection

@section('customPageCSS')
@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    <div class="menu-overlay vh-100 d-none">
        <div class="row m-0 px-md-5 px-0 pt-md-3 pt-3">
            <div class="col mt-3 mb-4 pt-md-0 pt-2">
                <div class="nav-menu">
                    <div id="nav-icon-overlay" class="open">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="col p-0">
                <div class="nav-logo">
                    <img src={{asset('images/logo-dh-dark.png')}} class="mx-auto nav-logo-overlay" />
                </div>
            </div>
            <div class="col p-0 my-auto d-flex justify-content-end">
                {{-- <div class="text-center">
                    <a class="button book-now-btn offers-btn hidden-xs" href="javascript:void(0);">
                        Offers
                    </a>
                </div>
                <div class="text-center">
                    <a class="button book-now-btn vouchers-btn hidden-xs" href="/vouchers.html">
                        Vouchers
                    </a>
                </div>
                <div class="text-center">
                    <a class="button book-now-btn hidden-xs open-searchbox-338" href="#">
                        Book now
                    </a>
                </div> --}}
            </div>
        </div>
        <div class="row mt-5 m-0">
            <div class="col-12 menu-content p-0">
                <div class="mx-auto menu-items">
                    <ul class="text-md-center">
                        <li>
                            <a href="javascript:void(0);">STAY</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);">SPA</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">MEETINGS & EVENTS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">WEDDINGS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">DINING</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">OFFERS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">DISCOVER</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">VOUCHERS</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">GALLERY</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">CONTACT US</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">ABOUT US</a>    
                        </li>
                        <li>
                            <a href="javascript:void(0);">CHRISTMAS</a>    
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar bg-body-tertiary fixed-top ps-4 p-0 nav-down d-md-block d-none">
        <div class="container-fluid p-0 h-100">
            <div class="row d-flex justify-content-between h-100 w-100">
                <div class="col">
                    <div class="nav-menu" style="padding-top:28px;">
                        <div id="nav-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="nav-logo">
                        <img src={{asset('images/logo-dh.png')}} class="nav-logo-img mx-auto" />
                    </div>
                </div>
                <div class="col">

                </div>
            </div>


            {{-- <div class="cta-container d-block h-100" style="">
                <a class="button book-now-btn offers-btn hidden-xs h-100" href="javascript:void(0);">
                    Offers
                </a>

                <a class="button book-now-btn vouchers-btn hidden-xs h-100" href="/vouchers.html">
                    Vouchers
                </a>
                <a class="button book-now-btn hidden-xs h-100" href="#">
                    Book now
                </a>
            </div> --}}
        </div>
    </nav>
    <nav class="navbar-mobile bg-body-tertiary fixed-top ps-4 p-0 nav-down d-md-none d-block">
        <div class="container-fluid p-0 h-100">
            <div class="row d-flex justify-content-between h-100 w-100">
                <div class="col">
                    <div class="nav-menu" style="padding-top:28px;">
                        <div id="nav-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="nav-logo">
                        <img src={{asset('images/logo-dh.png')}} class="nav-logo-img mx-auto" />
                    </div>
                </div>
                <div class="col">

                </div>
            </div>


            {{-- <div class="cta-container d-block h-100" style="">
                <a class="button book-now-btn offers-btn hidden-xs h-100" href="javascript:void(0);">
                    Offers
                </a>

                <a class="button book-now-btn vouchers-btn hidden-xs h-100" href="/vouchers.html">
                    Vouchers
                </a>
                <a class="button book-now-btn hidden-xs h-100" href="#">
                    Book now
                </a>
            </div> --}}
        </div>
    </nav>
    <div class="container-fluid px-0" style="margin-top:120px;">
        <div class="row my-0 mx-auto" style="max-width:1000px;">
            <div class="col-12 my-0 mx-auto">
                <div class="card-filter-vouchers mx-auto rounded-pill shadow-sm p-2 d-flex justify-content-between">
                    <div>
                        {{-- Sort --}}
                        <div class="btn-group btn-group-filter me-2">
                            <button type="button" class="btn btn-filter dropdown-toggle rounded-pill text-white" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-sort-down"></i> SORT
                            </button>
                            <div class="dropdown-menu dropdown-menu-filter p-3 rounded-4 border-0 shadow-sm">
                                <p class="mb-1 fw-bold">Sort by</p>
                                <div class="form-check">
                                    <input class="form-check-input check-input-filter" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                    Recommended
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input check-input-filter" type="radio" name="flexRadioDefault" id="flexRadioDefault2">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                    Alphabetical: A to Z
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input check-input-filter" type="radio" name="flexRadioDefault" id="flexRadioDefault3">
                                    <label class="form-check-label" for="flexRadioDefault3">
                                    Alphabetical: Z to A
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input check-input-filter" type="radio" name="flexRadioDefault" id="flexRadioDefault4">
                                    <label class="form-check-label" for="flexRadioDefault4">
                                    Price: Low to High
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input check-input-filter" type="radio" name="flexRadioDefault" id="flexRadioDefault5">
                                    <label class="form-check-label" for="flexRadioDefault5">
                                    Price: High to Low
                                    </label>
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-filter btn-filter-clear dropdown-toggle rounded-pill text-white me-1" data-bs-toggle="dropdown" aria-expanded="false">
                                        Clear
                                    </button>
                                    <button type="button" class="btn btn-filter dropdown-toggle rounded-pill text-white px-5" data-bs-toggle="dropdown" aria-expanded="false">
                                        Apply
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Filter --}}
                        <div class="btn-group btn-group-filter me-2">
                            <button type="button" class="btn btn-filter dropdown-toggle rounded-pill text-white" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-funnel"></i> FILTER
                            </button>
                            <div class="dropdown-menu dropdown-menu-filter p-3 rounded-4 border-0 shadow-sm">
                                <p class="mb-1 fw-bold">Categories</p>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input check-input-filter" id="flexRadioDefault21">
                                    <label class="form-check-label" for="flexRadioDefault21">
                                    Monetary Vouchers
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input check-input-filter" id="flexRadioDefault22">
                                    <label class="form-check-label" for="flexRadioDefault22">
                                    Food Vouchers
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input check-input-filter" id="flexRadioDefault23">
                                    <label class="form-check-label" for="flexRadioDefault23">
                                    Accomocation Vouchers
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input check-input-filter" id="flexRadioDefault24">
                                    <label class="form-check-label" for="flexRadioDefault24">
                                    Spa Vouchers
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input check-input-filter" id="flexRadioDefault25">
                                    <label class="form-check-label" for="flexRadioDefault25">
                                    Rural Retreat
                                    </label>
                                </div>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-filter btn-filter-clear dropdown-toggle rounded-pill text-white me-1" data-bs-toggle="dropdown" aria-expanded="false">
                                        Clear
                                    </button>
                                    <button type="button" class="btn btn-filter dropdown-toggle rounded-pill text-white px-5" data-bs-toggle="dropdown" aria-expanded="false">
                                        Apply
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Codes --}}
                        <div class="btn-group btn-group-filter">
                            <button type="button" class="btn btn-filter dropdown-toggle rounded-pill text-white" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-tag-fill"></i> CODES
                            </button>
                            <div class="dropdown-menu dropdown-menu-filter p-3 rounded-4 border-0 shadow-sm">
                                <p class="mb-1 fw-bold">Insert Code</p>
                                <div class="input-group code-form">
                                    <input type="text" class="form-control form-control-sm border-0 me-1 input-code" placeholder="Insert Code" aria-label="Email Address" aria-describedby="buttonSignUp">
                                    <button class="btn btn-signup" type="button" id="buttonSignUp">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="btn btn-filter btn-cart rounded-circle text-white p-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-cart3 fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
            @for ($i = 0; $i < 8; $i++)
                <div class="col-12 my-2">
                    <div class="card card-filter-vouchers mx-auto rounded-4 shadow-sm"  style="color:#474747; border: solid 1px #e0e0e0 !important;">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-md-5 col-12 pb-md-0 pb-4">
                                    <img src={{asset('images/template/dining.jpg')}} class="card-img-top rounded-4" />
                                </div>
                                <div class="col d-flex align-items-start flex-column">
                                    <div class="m-0 p-0">
                                        <h6 class="fw-bold mt-1 voucher-view-title">Hong Kong Disneyland Park Tickets </h6>
                                        <p class="card-text card-text-filter mb-1">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Porro totam, voluptate quia, quis impedit explicabo minima voluptas ipsam sit earum suscipit nulla animi? Accusamus magni porro ipsam harum eveniet eligendi?</p>
                                        <p class="text-end">
                                            <a href="" class="ms-auto card-text-filter text-decoration-none fw-medium">Read More</a>
                                        </p>
                                    </div>
                                    <div class="m-0 p-0 row mt-auto w-100">
                                        <div class="col-6 p-0 d-flex d-flex justify-content-start">
                                            <p class="mb-2">From &nbsp;</p>
                                            <p class="mb-2 fw-bold voucher-price"> ₱4,080  &nbsp;</p>
                                            <p class="mb-2 text-decoration-line-through">₱4,555</p>
                                        </div>
                                        <div class="col-6 p-0 text-end">
                                            <a href="" class="btn btn-add border-0 rounded-3 py-2 px-4 fw-medium text-white">ADD VOUCHER</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endfor
        </div>

        {{-- Footer Section --}}
        <div class="w-100">
            <footer class="footer mt-5 text-light">
                <div class="container">
                        <div class="row">
                            <div class="col-md-4 col-12 mb-md-0 mb-5 pb-3 footer-links">
                                <p class="custom-font-heading fw-bold" style="font-size:20px;">
                                    Diamond Hotel Online Shopping
                                </p>
                                <p class="mb-1 fw-light">
                                    <a href="javascript:void(0);">
                                        About Diamond Hotel Online Shopping
                                    </a>
                                </p>
                                <p class="mb-1 fw-light">
                                    <a href="javascript:void(0);">
                                        Contact Us
                                    </a>
                                </p>
                                <p class="mb-1 fw-light">
                                    <a href="javascript:void(0);">
                                        Privacy Policy
                                    </a>
                                </p>
                                <p class="mb-1 fw-light">
                                    <a href="javascript:void(0);">
                                        Terms & Conditions
                                    </a>
                                </p>
                                <p class="mb-1 fw-light">
                                    <a href="javascript:void(0);">
                                        Back to Website
                                    </a>
                                </p>
                            </div>
                            <div class="col-md-4 col-12 mb-md-0 mb-5 pb-3 footer-signup">
                                <p class="custom-font-heading fw-bold" style="font-size:20px;">
                                    Newsletter Signup
                                </p>
                                <p class="mb-1 fw-light">
                                    To receive news & special offers from Diamond Hotel please enter your email below.
                                </p>
        
                                <div class="input-group mb-3 sign-up-form">
                                    <input type="text" class="form-control form-control-sm border-0 me-1 input-signup" placeholder="Email Address" aria-label="Email Address" aria-describedby="buttonSignUp">
                                    <button class="btn btn-signup" type="button" id="buttonSignUp">Subscribe</button>
                                </div>
                                <span>We'll never share your email address with a third-party.</span>
                            </div>
                            <div class="col-md-4 col-12 mb-md-0 mb-5 pb-3 footer-signup ">
                                <div class="float-md-end">
                                    <p class="custom-font-heading fw-bold" style="font-size:20px;">
                                        Connect with us
                                    </p>

                                    <ul class="social-links">
                                        <li><a href="http://www.facebook.com/diamondhotelph" target="blank_"><i class="fa-brands fa-facebook-f fa-lg"></i></a></li>
                                        <li><a href="http://twitter.com/DiamondHotelPh" target="blank_"><i class="fa-brands fa-x-twitter fa-lg"></i></a></li>
                                        <li><a href="https://www.instagram.com/DiamondHotelPh" target="blank_"><i class="fa-brands fa-instagram fa-lg"></i></a></li>
                                        <li><a href="http://www.pinterest.com/DiamondHotelPh/" target="blank_"><i class="fa-brands fa-pinterest fa-lg"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                </div>
    
            </footer>
            <div class="row m-0">
                <div class="col-12 copyright">
                    <div class="copyright">Diamond Hotel <b>Online Shopping</b> ©Copyright All Rights Reserved 2023</div>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('customPageJS')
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


    $(".dropdown-menu-filter").click(function(event){
        event.stopPropagation();
    });
</script>
    
@endsection

