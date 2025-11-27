@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | Template Product')


@section('customPageHeaderJS')
    <script src={{asset('js/simplyCountdown.min.js')}}></script>
@endsection

@section('customPageCSS')

@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    @include('regularUser/components.templateNavigation')

    <div class="container-fluid px-0 pt-md-4" style="margin-top:90px; min-height:70vh;">
        <div class="container-xl mx-auto mt-5 pt-5">
            {{-- OTP Page --}}
            <div class="h-100 w-100 d-block position-relative mx-auto mb-5 pb-3">
                <div class="card card-browse-product mx-auto rounded-4 shadow-sm">
                    <div class="card-body py-5 px-4">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="#">Home</a></li>
                              <li class="breadcrumb-item"><a href="#">{{ $voucher['voucher_category']['category'] }}</a></li>
                              <li class="breadcrumb-item active" aria-current="page">{{ $voucher['voucherName'] }}</li>
                            </ol>
                        </nav>
                        <h2 class="modal-title fw-bold" id="">{{ $voucher['voucherName'] }}</h2>
                        <div class="d-flex d-flex justify-content-start mb-2">
                            <small class="" style="color:#daa30d;">
                                <i class="bi bi-star-fill"></i> 4.8
                            </small>
                            <small class="text-body-secondary">
                                &nbsp; (147,789) &nbsp;
                            </small>
                            <small class="text-body-secondary">• 100 Booked</small>
                        </div>
                        <p class="btn btn-sm rounded-3 fw-medium text-black-50 border-0 fw-bold" style="background-color:#bfbfbf;">Bestseller</p>
                        <div class="row p-0">
                            <div class="col-8 pe-0">
                                <div class="h-100">
                                    <img src={{ Storage::url($voucher['voucher_image'][0]['imagePath']) }} class="card-img rounded-4 h-100">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="row p-0 h-100">
                                    <div class="col-12 mb-2">
                                        <div class="h-100">
                                            <img src={{ Storage::url($voucher['voucher_image'][1]['imagePath']) }} class="card-img rounded-4 h-100">
                                        </div>
                                    </div>
                                    <div class="col-12 ">
                                        <div class="h-100">
                                            <img src={{ Storage::url($voucher['voucher_image'][2]['imagePath']) }} class="card-img rounded-4 h-100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row p-0 mt-3">
                            <div class="col-md-8 col-12 order-md-1 order-2">
                                <h4 class="modal-title fw-bold py-3" id="">Item Description</h4>
                                <p>
                                    {{ $voucher['description'] }}
                                </p>
                                <p>
                                    {{ $voucher['voucher_highlight'][0]['highlights'] }}
                                </p>
                                {{-- <ul class="">
                                    <li>This is a list.</li>
                                    <li>It appears completely unstyled.</li>
                                    <li>Structurally, it's still a list.</li>
                                    <li>However, this style only applies to immediate child elements.</li>
                                </ul>
                                <p>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto at magni perspiciatis doloribus neque officiis aspernatur, consequatur aliquid placeat earum eius, quis natus? Optio tempora veritatis inventore, id maiores quam?
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto at magni perspiciatis doloribus neque officiis aspernatur, consequatur aliquid placeat earum eius, quis natus? Optio tempora veritatis inventore, id maiores quam?
                                </p> --}}
                            </div>
                            <div class="col-md-4 col-12 order-md-2 order-1">
                                <div class="card card-browse-buy border-0 mx-auto shadow-sm w-100 px-3 py-md-4 py-2">
                                    <div class="">
                                        <div class="d-flex d-flex justify-content-start align-items-end mb-0">
                                            <p class="mb-0 fw-bold text-cart-total fs-4"> ₱ {{ $price }} &nbsp;</p>
                                            <p class="mb-0 text-decoration-line-through text-muted">₱  {{$voucher['originalPrice']}}</p>
                                        </div>
                                        <p class="mb-0 text-muted fw-bold" style="font-size:0.90rem;">
                                            Availability: In Stock
                                        </p> 
                                    </div>
                                    
                                    <div class="w-100 mb-3 mt-mb-0 mt-3">
                                        <p class="mb-0 lh-1 fw-bold text-muted mb-1" style="font-size:0.85rem;">Promo ends in</p>
                                        <div class="countdown d-flex justify-content-start"></div>
                                    </div>

                                    {{-- <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2"><i class="bi bi-cart2"></i> Add to cart</button> --}}
                                    {{-- <a href="/cart/store" type="submit" class="btn btn-search w-100 text-white fw-bold mt-2"><i class="bi bi-cart2"></i> Add to cart</a> --}}
                                    <form action="/cart/store" method="POST">
                                        @csrf
                                        <input type="hidden" name="voucherId" value="{{ Crypt::encryptString($voucher['id']) }}">
                                        <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2"><i class="bi bi-cart2"></i> Add to cart</a>
                                    </form>
                                    <form action="/favorites/store" method="POST">
                                    @csrf
                                        <input type="hidden" name="voucherId" value="{{ Crypt::encryptString($voucher['id']) }}">
                                        <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2"><i class="bi bi-heart"></i> Add to wishlist</button>
                                    </form>
                                </div>
                                
                            </div>
                        </div>
                        <hr>
                        <div class="row p-0 mt-3">
                            <div class="col-12 mb-3">
                                <h4 class="modal-title fw-bold py-3" id="">Reviews</h4>
                                <p class="fs-5 mb-0 fw-bold">4.9/5</p>
                                <p class="fs-4" style="color:#daa30d;">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <small class="text-body-secondary fs-6">
                                        4K+ Reviews &nbsp;
                                    </small>
                                </p>
                            </div>
                            @for ($i = 0; $i < 3; $i++)
                                <div class="col-12 mb-4">
                                    <div class="d-flex justify-content-start align-items-center mb-1">
                                        <div class="reviewer-photo rounded-circle bg-success text-white me-3">
                                            <div class="text-center h-100 w-100 d-flex align-items-center">
                                                <i class="bi bi-person align-middle fs-3 m-auto"></i>
                                            </div>
                                        </div>
                                        <div class="reviewer-name">
                                            <p class="mb-0 fw-bold lh-1">Andrew</p>
                                            <small class="lh-1">23 Nov</small>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-start align-items-center mb-1">
                                        <p class="fs-6 pe-2 mb-0" style="color:#daa30d;">
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                            <i class="bi bi-star-fill"></i>
                                        </p>
                                        <p class="mb-0" style="font-size:0.9rem;">Highly recommended</p>
                                    </div>
                                    <p>
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto at magni perspiciatis doloribus neque officiis aspernatur, consequatur aliquid placeat earum eius, quis natus? Optio tempora veritatis inventore, id maiores quam?
                                    </p>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('regularUser/components.templateFooter')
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
    </script>


    {{-- Timer Script --}}
    <script>
        // This is an example with default parameters
        // You'll always have to call simplyCountdown using ID's, no classes.
        simplyCountdown('.countdown', {
                year: {{date('Y', strtotime($promoEnd))}}, // required
                month: {{date('m', strtotime($promoEnd))}}, // required
                day: {{date('d', strtotime($promoEnd))}}, // required
                hours: 0, // Default is 0 [0-23] integer
                minutes: 0, // Default is 0 [0-59] integer
                seconds: 0, // Default is 0 [0-59] integer
                words: { //words displayed into the countdown
                    days: { singular: 'Day', plural: 'Days' },
                    hours: { singular: 'hr', plural: 'hrs' },
                    minutes: { singular: 'min', plural: 'min' },
                    seconds: { singular: 'sec', plural: 'sec' }
                },
                plural: true, //use plurals
                inline: false, //set to true to get an inline basic countdown like : 24 days, 4 hours, 2 minutes, 5 seconds
                inlineClass: 'simply-countdown-inline', //inline css span class in case of inline = true
                // in case of inline set to false
                enableUtc: false,
                onEnd: function () {
                    // your code
                    return;
                },
                refresh: 1000, //default refresh every 1s
                sectionClass: 'simply-section', //section css class
                amountClass: 'simply-amount', // amount css class
                wordClass: 'simply-word', // word css class
                zeroPad: false,
                countUp: false, // enable count up if set to true
        });

        // // Also, you can init with already existing Javascript Object.
        // let myElement = document.querySelector('.my-countdown');
        // simplyCountdown(myElement, { /* options */ });

        // let multipleElements = document.querySelectorAll('.my-countdown');
        // simplyCountdown(multipleElements, { /* options */ });
    </script>
@endsection

