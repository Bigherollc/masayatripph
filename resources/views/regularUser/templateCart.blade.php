@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | Template Cart')


@section('customPageHeaderJS')

@endsection

@section('customPageCSS')

@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    @include('regularUser/components.templateNavigation')

    <div class="container-fluid px-0 pt-md-4" style="margin-top:90px; min-height:70vh;">
        <div class="container-xl mx-auto mt-3 pt-5">
            {{-- OTP Page --}}
            <div class="h-100 w-100 d-block position-relative mx-auto mb-5 pb-3">
                <div class="card card-cart mx-auto rounded-4 shadow-sm">
                    <div class="card-body py-md-5 px-md-4">
                        <h2 class="modal-title fw-bold lh-sm" id="">Shopping cart</h2>
                        <p class="text-muted lh-sm mb-0" style="font-size:0.9em;">Total summary of your order</p>
                        <form action="/cart/checkout" method="POST">
                            @csrf
                            <div class="table-responsive mt-3">
                                <table class="table table-cart">
                                    <tr>
                                        <th style="width:20px;"></th>
                                        <th>Item / Voucher</th>
                                        {{-- <th>Redeem Date</th> --}}
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Price</th>
                                        <th class="text-center">Subtotal</th>
                                    </tr>
                                    @php
                                        $ctr = 0;
                                        $total = 0;
                                    @endphp
                                    @foreach($carts['cart'] as $cart)
                                    @php
                                        $voucherPrice = $cart['voucher']['originalPrice'] - ($cart['voucher']['originalPrice'] * ($cart['voucher']['percentDiscount'])/100);
                                        $totalPrice = $cart['quantity'] * $voucherPrice;
                                        $total += $totalPrice;
                                    @endphp
                                    <tr>
                                        <td class="text-center" >
                                            <a href="javascript:void(0);" class="text-muted fw-bold fs-5">
                                                <i class="bi bi-x" onclick="deleteVoucher({{$ctr}})"></i>
                                            </a>
                                        </td>
                                        <td style="max-width:300px; min-width:150px;">
                                            <a href="javascript:void(0);" class="text-decoration-none">
                                                <div class="row p-0 m-0" >
                                                    <div class="col p-0" style="max-width:100px;">
                                                        <div class="cart-img-thumb" style="width:100px;">
                                                            <img src="{{ Storage::url($cart['voucher']['voucher_image'][0]['imagePath']) }}" class="card-img rounded-2">
                                                        </div>
                                                    </div>
                                                    <div class="col p-0 my-auto">
                                                        <p class="cart-description text-black mb-0 ps-md-3 ps-1 lh-sm mt-md-0 mt-2">
                                                            {{ $cart['voucher']['voucherName'] }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                        {{-- <td>Dec. 24, 2023</td> --}}
                                        <td class="text-center" style="width:30px;">
                                            <input type="number" class="form-control" id="quantity{{$ctr}}" placeholder="" value="{{ $cart['quantity'] }}" onchange="changeQuantity({{$ctr}})">
                                        </td>
                                        <td class="text-center">
                                            PHP {{ number_format($voucherPrice, 2, '.', '') }}
                                        </td>
                                        <td class="text-center" id="totalPrice{{$ctr}}">
                                            PHP {{ number_format($totalPrice, 2, '.', '') }}
                                        </td>
                                    </tr>
                                    <input type="hidden" id="originalPrice{{$ctr}}" value="{{$cart['voucher']['originalPrice']}}">
                                    <input type="hidden" id="percent{{$ctr}}" value="{{$cart['voucher']['percentDiscount']}}">
                                    <input type="hidden" name="id[]" id="id{{$ctr}}" value="{{$cart['id']}}">
                                    <input type="hidden" id="voucherId{{$ctr}}" value="{{$cart['voucherId']}}">
                                    <input type="hidden" id="hotelId{{$ctr}}" value="{{$cart['hotelId']}}">
                                    <input type="hidden" name="totalPriceVal{{$ctr}}" id="totalPriceVal{{$ctr}}" value="{{ $totalPrice }}">
                                    @php
                                        $ctr++;
                                    @endphp
                                    @endforeach
    
                                    <tr class="d-md-table-row d-none">
                                        <td colspan="2">
                                            <div class="input-group input-group-sm align-middle my-auto" style="max-width:350px;">
                                                <input type="text" class="form-control" placeholder="Enter promo code" aria-label="promo" aria-describedby="button-promo">
                                                <button class="btn btn-promo" type="button" id="button-promo" style="font-size: 0.85em;">Apply</button>
                                            </div>
                                        </td>
                                        <td colspan="4" class="text-end">
                                            <p class="mb-0">
                                                Discount: PHP 0.00
                                            </p> 
                                            <p class="mb-0 fs-5 fw-bold">
                                                Total: &nbsp;&nbsp; <span class="text-cart-total" id="total">PHP {{ number_format($total, 2, '.', '') }}</span>
                                                <input type="hidden" name="amount" id="amount" value="{{ $total }}">
                                            </p> 
                                        </td>
                                    </tr>
    
                                    <tr class="d-md-none d-table-row border-bottom-0">
                                        <td colspan="6" class="border-bottom-0 pt-4">
                                            <div class="input-group input-group-sm align-middle my-auto" style="max-width:250px;">
                                                <input type="text" class="form-control" placeholder="Enter promo code" aria-label="promo" aria-describedby="button-promo">
                                                <button class="btn btn-promo" type="button" id="button-promo" style="font-size: 0.85em;">Apply</button>
                                            </div>
                                        </td>
                                    </tr>
    
                                    <tr class="d-md-none d-table-row border-top-0">
                                        <td colspan="6" class="border-top-0 pb-3">
                                            <p class="mb-0">
                                                Discount: PHP 0.00
                                            </p> 
                                            <p class="mb-0 fs-5 fw-bold">
                                                Total: &nbsp;&nbsp; <span class="text-cart-total">PHP 60,000.00</span>
                                            </p> 
                                        </td>
                                        </tr>
                                        <tr>
                                        <td colspan="6" class="text-md-end py-4">
                                            <a href="/"  class="btn btn-signup text-white py-2">Continue Shopping</a>
                                            {{-- <button type="submit" class="btn btn-signup text-white py-2">Checkout</button> --}}
                                            <button type="submit" class="btn btn-signup text-white py-2">Checkout</a>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </form>

                        {{-- Display if no Items in Cart --}}
                        {{-- <hr>
                        <div class="mx-auto my-4 text-center">
                            <p class="mb-1">There are no items in this cart</p>
                            <button type="button" class="btn btn-signup rounded-pill text-white mx-1 py-2">Continue shopping</button>
                        </div>
                        <hr> --}}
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

    <script>
        function deleteVoucher(ctr)
        {
            var id = $('#id'+ctr).val()
            $.ajax({
                type:'GET',
                url:'/cart/delete',
                data:{"id":id, "_token": "{{ csrf_token() }}",},
                success:function(data){
                location.reload()
                // console.log(data);
                }
            });
        }

        function changeQuantity(ctr)
        {
            var id = $('#id'+ctr).val()
            var price = $('#originalPrice'+ctr).val()
            var discount = $('#percent'+ctr).val()
            var quantity = $('#quantity'+ctr).val()
            quantity = parseInt(quantity)
            var discountedPrice = price - (price * (discount/100))
            var totalPrice = discountedPrice * quantity
            $('#totalPrice'+ctr).text('PHP '+totalPrice.toFixed(2))
            $('#totalPriceVal'+ctr).val(totalPrice.toFixed(2))
            var total = 0;

            for(var i = 0; i< @php echo count($carts['cart']) @endphp; i++)
            {
                total += parseFloat($('#totalPriceVal'+i).val())
                $('#total').text('PHP '+total.toFixed(2))
            }

            $.ajax({
                type:'POST',
                url:'/cart/update/quantity',
                data:{"id":id, "_token": "{{ csrf_token() }}", "quantity":quantity},
                success:function(data){
                // location.reload()
                console.log(data);
                }
            });
        }
    </script>
@endsection

