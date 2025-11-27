@extends('regularUser/layout')
@section('title', 'OOZ Deals | Voucher Item')

@section('customPageCSS')
    <style>
        #days, #hours, #mins, #secs, .timerColon{
            color: rgb(255, 145, 0) !important;
        }


        @media (max-width: 991px){
            .list-feature{
                columns: 1;
                -webkit-columns: 1;
                -moz-columns: 1;
            }  
        }

        @media (min-width: 992px) { 
            .list-feature{
                columns: 2;
                -webkit-columns: 2;
                -moz-columns: 2;
                column-gap: 2rem;
            }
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
            <div class="col-12 mb-4">
                <div class="card shadow-sm p-3 border-0" style="width: 100%;">
                    <p class="h4 mb-1">{{ $voucher['voucherName'] }}</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 fw-bold">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="/voucher/categories">All</a></li>
                            <li class="breadcrumb-item"><a href="/voucher/category/{{Crypt::encryptString($voucher['categoryId'])}}">{{$voucher['voucher_category']['category']}}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $voucher['voucherName'] }}</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="col-12">
                <div class="card w-100 border-0 shadow-sm">
                    <div class="row w-100 mx-auto">
                        <div class="col-12 col-lg-8 px-3 py-4">
                            <div class="row">
                                <div class="col-12 col-lg-8 my-auto">
                                    @if (count($voucher['voucher_image'])==1)
                                        <img src="{{ Storage::url($voucher['voucher_image'][0]['imagePath']) }}" alt="" class="card-img-top">
                                    @else
                                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="true">
                                        <div class="carousel-indicators">
                                         <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                         <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                         <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                       </div>
                                       <div class="carousel-inner rounded">
                                           @for ($i = 0; $i < count($voucher['voucher_image']); $i++)
                                               <div class="carousel-item {{ $i==0 ? "active":"" }}">
                                                   <img src="{{ Storage::url($voucher['voucher_image'][$i]['imagePath']) }}" class="d-block w-100" alt="...">
                                               </div>
                                           @endfor
                                       </div>
                                       <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                         <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                         <span class="visually-hidden">Previous</span>
                                       </button>
                                       <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                         <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                         <span class="visually-hidden">Next</span>
                                       </button> 
                                    </div> 
                                    @endif
                                    
                                </div>
                                <div class="col text-center">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-center flex-column flex-sm-row py-2 px-1 py-lg-3">
                                            <p class="h1 fw-bold text-success mb-0 ">₱{{ $price }}</p>
                                            <small class="text-decoration-line-through text-muted text-center ps-sm-2 mb-0 ">
                                                <small class="">
                                                    <span class="btn btn-sm btn-warning p-1">
                                                        {{intval($voucher['percentDiscount'])}}% off
                                                    </span>
                                                    <br>
                                                    ₱{{$voucher['originalPrice']}}
                                                </small>
                                            </small>
                                        </li>
                                    </ul>
                                    <hr>
                                    <div class="px-0 py-2">
                                        <small class="">
                                            <i class="bi bi-wallet2"></i>
                                             You save: ₱{{ $voucher['originalPrice'] - $price }}
                                        </small>
                                    </div>
                                    <hr>
                                    <div class="px-0 pb-2">
                                        <div class="pb-3 fw-bold">
                                            <small class="m-0" id="count-down-timer" style="letter-spacing:1px;">
                                                Time left to buy: 
                                                <span id="days"></span><span class="timerColon">:</span><span id="hours"></span><span class="timerColon">:</span><span id="mins"></span><span class="timerColon">:</span><span id="secs"></span>
                                            </small>
                                        </div>
                                        <a href="{{ Auth::guard('customer')->check() ? "/voucher/buy/".Crypt::encryptString($voucher['id']):"/regularUser/signup" }}" class="btn p-0 pt-1 w-100" id="buyNow"><i class="bi h2 bi-bag"></i> Buy Now</a>
                                        <button class="btn p-0 pt-1 w-100" id="addToCart"><i class="bi h2 {{ in_array($voucher['id'], $cart) ? 'bi-cart-fill':'bi-cart' }}" id="cartIcon"></i> {{ in_array($voucher['id'], $cart) ? 'Added to Cart':'Add to Cart'}}</button>
                                        <button class="btn p-0 pt-1 w-100" id="addToFavorite"><i class="bi h2 {{ in_array($voucher['id'], $favorites) ? 'bi-heart-fill':'bi-heart' }}" id="favoriteIcon"></i> {{ in_array($voucher['id'], $favorites) ? 'Added to Favorites':'Add to Favorites'}}</button>
                                        <small class="text-muted ms-sm-auto pt-1 pt-sm-0 fst-italic"><b class="text-success fw-bold">{{$voucherSaleCount}}</b> bought</small>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col bg-light rounded-end">
                            <div class="row p-0 h-100 py-3 px-4">
                                <div class="col p-0 my-auto">
                                    <p>SOLD BY:</p>
                                    <p class="h5 fw-bold">{{ $voucher['hotel']['hotelName'] }}</p>
                                    <div class="row p-0 pt-3 m-0">
                                        <div class="col-1 my-auto text-center">
                                            <i class="bi bi-geo-alt h2"></i>
                                        </div>
                                        <div class="col my-auto mx-auto ps-4">
                                            <p class="mb-0 h6">{{ $voucher['hotel']['address1'] }}</p>
                                        </div>

                                        <hr class="my-4">

                                        <div class="col-1 my-auto text-center">
                                            <i class="bi bi-telephone h2"></i>
                                        </div>
                                        <div class="col my-auto mx-auto ps-4">
                                            {{-- <p class="mb-0 h6">(02) XXXX-XXXX</p> --}}
                                            <p class="mb-0 h6">{{ $voucher['hotel']['contactNumber'] }}</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 mt-3">
                <div class="card border-0 shadow-sm p-1 p-md-2">
                    <div class="card-body">
                      <h5 class="card-title fw-bold py-3">Highlights</h5>
                        <div class="row">
                            <div class="col-12">
                                {{ $voucher['voucher_highlight'][0]['highlights'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-12 mt-4">
                <div class="row p-0 m-0">
                    <p class="ps-2 pe-0 pb-0 text-center text-sm-start mb-1">Recommended Deals:</p>
                    @for ($i = 0; $i < 4; $i++)
                        <div class="col-12 col-sm-6 col-xl-3 mb-3 p-0 px-2">
                            <a href="/voucher" class="text-decoration-none">
                                <div class="card shadow-sm" style="width: 100%;">
                                    <img src="https://dummyimage.com/286x180/222/aaa" class="card-img-top" alt="...">
                                    <div class="card-body text-dark">
                                        <p class="card-text fw-bold mb-1">Lorem Ipsum Title</p>
                                        <p class="card-text ">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                                            <p class="fs-4 fw-bold text-warning mb-0 ">₱1000</p>
                                            <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">
                                                100000
                                                <br>
                                                <small class="">
                                                    <span class="btn btn-sm btn-outline-success p-1">
                                                        75% off
                                                    </span>
                                                </small>
                                            </small>
                                            <small class="text-muted ms-sm-auto pt-1 pt-sm-0">10000 bought</small>
                                        </li>
                                    </ul>
                                </div>
                            </a>
                        </div> 
                    @endfor
                </div>
            </div> --}}
        </div>
    </div>

    <script>
        // The data/time we want to countdown to
        var promoEnd = "{{ $promoEnd.' 23:59:59' }}";
        var countDownDate1 = new Date(promoEnd).getTime();
        
        // FOR AM Countdown
        // Run myfunc every second
        var myfunc = setInterval(function() {

            var now1 = new Date().getTime();
            var timeleft = countDownDate1 - now1;
                
            // Calculating the days, hours, minutes and seconds left
            var days1 = Math.floor(timeleft / (1000 * 60 * 60 * 24));
            var hours1 = Math.floor((timeleft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes1 = Math.floor((timeleft % (1000 * 60 * 60)) / (1000 * 60));
            var seconds1 = Math.floor((timeleft % (1000 * 60)) / 1000);

            function makeMeTwoDigits(n){
                return (n < 10 ? "0" : "") + n;
            }

            // Result is output to the specific element
            $('#countdownContent').text('THE INAUGURATION WILL BEGIN IN');
            document.getElementById("days").innerHTML = makeMeTwoDigits(days1);
            document.getElementById("hours").innerHTML = makeMeTwoDigits(hours1);
            document.getElementById("mins").innerHTML = makeMeTwoDigits(minutes1);
            document.getElementById("secs").innerHTML = makeMeTwoDigits(seconds1);

                
            // Display the message when countdown is over
            if (timeleft < 0) {
                clearInterval(myfunc);
                document.getElementById("days").innerHTML = ""
                document.getElementById("hours").innerHTML = "" 
                document.getElementById("mins").innerHTML = ""
                document.getElementById("secs").innerHTML = ""
                document.getElementById("timerPlaceholder").style.display = "none";
                $('#countdownContent').text('');
            }
        }, 1000);
    </script>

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