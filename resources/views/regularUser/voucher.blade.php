@extends('regularUser/layout')
@section('title', 'OOZ Deals | Voucher')

@section('customPageHeaderJS')
    <!-- Tempus Dominus Styles -->
    <link href="{{asset('js/datetimepicker/css/tempus-dominus.min.css') }}" rel="stylesheet" crossorigin="anonymous">

    <!-- Tempus Dominus JavaScript -->
    <script src="{{asset('js/datetimepicker/js/tempus-dominus.min.js') }}"></script>
@endsection

@section('customPageCSS')
    <style>
        .sku-item {
            font-size: 0.875em !important;
        }

        @media (min-width: 1px) { 
            .price-total{
                font-size:1.10rem;
            }

            #nav-tab > .nav-link {
                font-size:0.9rem
            }
        }

        @media (min-width: 576px) { 
            .price-total{
                font-size:1.25rem;
            }

            #nav-tab > .nav-link {
                font-size:1rem
            }
        }

        .tab-pane{
            outline: none;
            box-shadow: none;
        }
    </style>
@endsection

@section('content')
    @include('regularUser/components.login')
    @if (Auth::guard('customer')->check())
    @include('regularUser/components.navBar')
    @else
    @include('regularUser/components.navBarGuest')
    @endif

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-12">
                <div class="card w-100 border-0 shadow-sm bg-light bg-gradient">
                    <div class="card-body">
                        <p class="h2 pb-0 mb-4 mt-2"> 
                            {{ $voucher['voucherName'] }}
                        </p>
                        <div class="row" style="margin-top:5%;">
                            <div class="col-6">
                                <img src="{{ Storage::url($voucher['voucher_image'][0]['imagePath']) }}" alt="" class="card-img-top">
                            </div>
                            <div class="col-3">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                                        <p class="text-warning mb-0 " style="font-size: 40pt">₱{{ $price }}</p>&nbsp;
                                            <small class="">
                                                <span class="btn btn-lg btn-success p-1">
                                                    {{intval($voucher['percentDiscount'])}}% off
                                                </span><br>&nbsp;
                                                <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">
                                                    {{$voucher['originalPrice']}}
                                            </small>
                                        </small>
                                    </li> 
                                    <li class="list-group-item text-center py-2 px-3 py-lg-3">
                                        <a href="/voucher/buy/{{ Crypt::encryptString($voucher['id']) }}" class="btn p-0 pt-1"><i class="bi h2 bi-bag"></i> Buy Now</a>
                                    </li>
                                    <li class="list-group-item text-center py-2 px-3 py-lg-3">
                                        <button class="btn p-0 pt-1" id="addToCart"><i class="bi h2 {{ in_array($voucher['id'], $cart) ? 'bi-cart-fill':'bi-cart' }}" id="cartIcon"></i> {{ in_array($voucher['id'], $cart) ? 'Added to Cart':'Add to Cart'}}</button>
                                    </li>
                                    <li class="list-group-item text-center py-2 px-3 py-lg-3">
                                        <button class="btn p-0 pt-1" id="addToFavorite"><i class="bi h2 {{ in_array($voucher['id'], $favorites) ? 'bi-heart-fill':'bi-heart' }}" id="favoriteIcon"></i> {{ in_array($voucher['id'], $favorites) ? 'Added to Favorites':'Add to Favorites'}}</button>
                                    </li>
                                    <li class="list-group-item text-center py-2 px-3 py-lg-3">
                                        <p class=" p-0 pt-1"> {{$voucherSaleCount}} bought </p>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-3">
                                <h5>Sold By:</h5>
                                <p><b>{{ $voucher['hotel']['hotelName'] }}</b></p>
                                <p><i class="bi bi-geo-alt"></i> {{ $voucher['hotel']['address1'] }}</p>
                                <p><i class="bi bi-telephone"></i> {{ $voucher['hotel']['contactNumber'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:5%;">
            <div class="col-12">
                <div class="card w-100 border-0 shadow-sm bg-light bg-gradient">
                    <div class="card-body">
                        <p class="h2 pb-0 mb-4 mt-2"> 
                            Highlights
                        </p>
                        <div class="row" style="margin-top:5%;">
                            <div class="col-12">
                                {{ $voucher['voucher_highlight'][0]['highlights'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script>
        $('#addToCart').on('click', function(){
            var auth = <?= Auth::guard('customer')->check() ? '1':'0' ?>;
            if(auth==0)
            {
                window.location.href = '/regularUser/signup'
            }
            else
            {
                var status = document.getElementById('cartIcon').classList[2];
                var hotelId= "<?= Crypt::encryptString($voucher['hotelId']) ?>";
                var voucherId = "<?= Crypt::encryptString($voucher['id']) ?>";
                var customerId = "<?= Crypt::encryptString(Auth::guard('customer')->id()) ?>";
                if(status=="bi-cart")
                {
                    $.ajax({
                        type:'POST',
                        url:'/cart/store',
                        data:{"voucherId":voucherId, "hotelId":hotelId, "customerId":customerId, "_token": "{{ csrf_token() }}"},
                        success:function(data){
                        // location.reload()
                        $('#cartIcon').removeClass('bi-cart')
                        $('#cartIcon').addClass('bi-cart-fill')
                        alert("Voucher Added to Cart!")
                        console.log(data);
                    }
                    });
                }
                else
                {
                    alert("Voucher already added to cart!")
                }
                
            }
        })
        $('#addToFavorite').on('click', function(){
            var auth = <?= Auth::guard('customer')->check() ? '1':'0' ?>;
            if(auth==0)
            {
                window.location.href = '/regularUser/signup'
            }
            else
            {
                var status = document.getElementById('favoriteIcon').classList[2];
                var hotelId= "<?= $voucher['hotelId'] ?>";
                var voucherId = "<?= $voucher['id'] ?>";
                var customerId = "<?= Auth::guard('customer')->id() ?>";
                if(status=="bi-heart")
                {
                    $.ajax({
                        type:'POST',
                        url:'/favorites/store',
                        data:{"voucherId":voucherId, "hotelId":hotelId, "customerId":customerId, "_token": "{{ csrf_token() }}"},
                        success:function(data){
                        // location.reload()
                        $('#favoriteIcon').removeClass('bi-heart')
                        $('#favoriteIcon').addClass('bi-heart-fill')
                        alert("Voucher Added to Favorites!")
                        console.log(data);
                    }
                    });
                }
                else
                {
                    alert("Voucher already added to Favorites!")
                }
                
            }
        })
    </script>
@endsection