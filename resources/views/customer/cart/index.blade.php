@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Cart')
@section('customPageCSS')
    
<style>
    /* The container */
    .cart-container {
      display: block;
      position: relative;
      padding-left: 35px;
      margin-bottom: 12px;
      cursor: pointer;
      font-size: 22px;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }
    
    /* Hide the browser's default checkbox */
    .cart-container input {
      position: absolute;
      opacity: 0;
      cursor: pointer;
      height: 0;
      width: 0;
    }
    
    /* Create a custom checkbox */
    .checkmark {
      position: absolute;
      top: 0;
      left: 0;
      height: 25px;
      width: 25px;
      background-color: #eee;
    }
    
    /* On mouse-over, add a grey background color */
    .cart-container:hover input ~ .checkmark {
      background-color: #F614CD ;
    }
    
    /* When the checkbox is checked, add a blue background */
    .cart-container input:checked ~ .checkmark {
      background-color: #F614CD ;
    }
    
    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
      content: "";
      position: absolute;
      display: none;
    }
    
    /* Show the checkmark when checked */
    .cart-container input:checked ~ .checkmark:after {
      display: block;
    }
    
    /* Style the checkmark/indicator */
    .cart-container .checkmark:after {
      left: 9px;
      top: 5px;
      width: 5px;
      height: 10px;
      border: solid white;
      border-width: 0 3px 3px 0;
      -webkit-transform: rotate(45deg);
      -ms-transform: rotate(45deg);
      transform: rotate(45deg);
    }
    </style>
@endsection
@section('content')
<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url(customer/images/bg/bg1.jpg);">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(customer/images/shape8.png);"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">{{ $masaya->translate('Cart') }}</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">{{ $masaya->translate('Home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $masaya->translate('Cart') }}</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 

<!-- about-us starts -->
<section class="about-us pt-6" style="background-image:url(customer/images/background_pattern.png); background-position:bottom right;">
    <div class="container">
        <div class="about-image-box">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="post-tabs">
                    <!-- tab navs -->
                    <ul class="nav nav-tabs nav-pills nav-fill" id="postsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button aria-controls="cart" aria-selected="false" class="nav-link active" data-bs-target="#cart" data-bs-toggle="tab" id="cart-tab" role="tab" type="button">{{ $masaya->translate('Cart') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button aria-controls="likes" aria-selected="true" class="nav-link" data-bs-target="#likes" data-bs-toggle="tab" id="likes-tab" role="tab"type="button">{{ $masaya->translate('Likes') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button aria-controls="orders" aria-selected="true" class="nav-link" data-bs-target="#orders" data-bs-toggle="tab" id="orders-tab" role="tab"type="button">{{ $masaya->translate('Orders') }}</button>
                        </li>
                    </ul>
                    <!-- tab contents -->
                    <div class="tab-content blog-full" id="postsTabContent">
                        {{-- RESPONSE MESSAGE STARTS HERE --}}
                        @if (session('response') !== null)
                            @if (session('response')['message'] != 'Error')
                                <div class="alert alert-success mb-5 pt-2 pb-2 theme" role="alert">
                                    <i data-feather="info" class="align-self-center menu-icon "></i>
                                    {{ session('response')['message'] }}
                                </div>
                            @else
                                <div class="alert alert-danger mb-5 pb-2 pt-2" role="alert">
                                    <i data-feather="info" class="align-self-center menu-icon"></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                    <ul>
                                        @foreach (session('response')['errors'] as $error)
                                            <li> {{ $error[0] }}</li><br>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endif
                        {{-- ENDS HERE --}}

                        <!-- Profile -->
                        <div aria-labelledby="cart-tab" class="tab-pane fade active show" id="cart" role="tabpanel">
                            @include('customer.cart.cart')
                        </div>
                        <!-- Likes -->
                        <div aria-labelledby="likes-tab" class="tab-pane fade" id="likes" role="tabpanel">
                            @include('customer.cart.likes')
                        </div>
                        {{-- Orders --}}
                        <div aria-labelledby="orders-tab" class="tab-pane fade" id="orders" role="tabpanel">
                            @include('customer.cart.bookings')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customPageJS')
    <script>
        $('#btnUpdateProfile').on('click', function(){
            document.getElementById('formProfile').submit()
        })
    </script>
       
    <script>
        function checkout(id, roomTypeId)
        {
            var check = document.getElementById('checkout'+id).checked 
            $('#checkout'+id).attr('checked', !check)
            var sellingPrice = parseFloat($('#priceVal').val());
            var masayaPoints = parseFloat($('#masayaPointsVal').val())
            var discountRate = 0;
            var discount = 0;
            var count = 0;  
            var totalDiscount = parseFloat($('#discountVal').val())
            var totalPrice = parseFloat($('#totalPriceVal').val())

            $.ajax({
                type: 'GET',
                url: '/room/availability/'+ roomTypeId,
                data: {
                    date: $('#date'+id).val()
                },
                success: function(data) {
                    var thisSellingPrice = data['details']['sellingPrice'];
                    var thisCount = $('#count'+id).val()
                    var thisDiscount = 0;
                    var thisDiscountRate = 0;
                    if(data['details']['discountRateId'] > 0)
                    {
                        thisDiscountRate = data['details']['discount_rate']['rate']
                        thisDiscount = thisSellingPrice * thisDiscountRate / 100;
                    }
                    var thisTotalDiscount = thisDiscount * thisCount;
                    var thisTotalPrice = (thisSellingPrice * thisCount) - thisTotalDiscount;
                    var thisMasayaPoints = parseFloat(data['details']['masayaPoints']) * thisCount

                    if(!check)
                    {

                        sellingPrice += thisSellingPrice * thisCount
                        totalPrice += thisTotalPrice
                        totalDiscount += thisTotalDiscount
                        masayaPoints += thisMasayaPoints
                    }
                    else
                    {
                        sellingPrice -= thisSellingPrice * thisCount
                        totalPrice -= thisTotalPrice
                        totalDiscount -= thisDiscount
                        masayaPoints -= thisMasayaPoints
                    }
                    $("#priceVal").val(sellingPrice)
                    $("#discountVal").val(totalDiscount)
                    $("#totalPriceVal").val(totalPrice)
                    $("#masayaPointsVal").val(masayaPoints)

                    $('#price').html(sellingPrice.toLocaleString())
                    $('#discount').html(totalDiscount.toLocaleString())
                    $('#totalPrice').html(totalPrice.toLocaleString())
                    $('#masayaPoints').html(masayaPoints.toLocaleString())

                }
            });

            
        }

        function removeFromCart(id)
        {
            $.ajax({
                type: 'GET',
                url: '/cart/delete/'+ id,
                success: function(data) {
                    // console.log(data)
                    $('.cart-item-'+data['id']).remove()
                }
            })
        }
    </script>
@endsection