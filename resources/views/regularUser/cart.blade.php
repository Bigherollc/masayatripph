@extends('regularUser/layout')
@section('title', 'OOZ Deals | Cart')

@section('customPageCSS')
    <style>
        .sku-item {
            font-size: 0.875em !important;
        }

        @media (min-width: 1px) { 
            .price-total{
                font-size:1.10rem;
            }
        }


        @media (min-width: 576px) { 
            .price-total{
                font-size:1.25rem;
            }
        }
    </style>
@endsection

@section('content')
    @include('regularUser/components.login')
    @include('regularUser/components.navBar')

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-12">
                <div class="card w-100 border-0 shadow-sm">

                    <form action="/cart/checkout" method="POST">
                    @csrf
                        <div class="card-body">
                            <p class="h2 pb-0"> 
                                <i class="bi bi-cart4"></i> Cart
                            </p>
                            <hr class="mb-2">
                            <div class="p-0 m-0 d-none d-md-block">
                                <div class="row">
                                    <div class="col-12 col-md d-flex justify-content-start mb-3 mb-md-0">
                                    </div>
                                    <div class="col-8 col-sm-3 col-md-2 my-auto text-end text-sm-center">
                                        <p class="mb-0 fw-bold">Price</p>
                                    </div>
                                    <div class="col-4 col-sm-3 my-auto text-center">
                                        <p class="mb-0 fw-bold">Quantity</p>
                                    </div>
                                    <div class="d-none d-sm-block col-2 col-md-1 my-auto text-center">
                                    </div>
                                    <div class="d-none d-sm-block col-6 col-sm-3 col-md-2 my-auto text-start">
                                        <p class="mb-0 fw-bold">Total</p>
                                    </div>
                                </div>
                                <hr class="mt-2">
                            </div>
                            @php
                                $total = 0;
                                $ctr = 0;
                            @endphp
                            @foreach ($carts['cart'] as $cart)
                            @php
                                $voucherPrice = $cart['voucher']['originalPrice'] - ($cart['voucher']['originalPrice'] * ($cart['voucher']['percentDiscount'])/100);
                                $totalPrice = $cart['quantity'] * $voucherPrice;
                                $total += $totalPrice;
                            @endphp
                            <div class="row">
                                <div class="col-12 col-md d-flex justify-content-start mb-3 mb-md-0">
                                    <div class="my-auto">
                                        <a href="/voucher/deals/{{Crypt::encryptString($cart['voucherId'])}}" class="text-decoration-none text-dark">
                                            <img src="{{ Storage::url($cart['voucher']['voucher_image'][0]['imagePath']) }}" class="img-fluid rounded" alt="{{ $cart['voucher']['voucherName'] }}" style="min-height: 100px !important; min-width: 150px !important; max-width: 150px">
                                        </a>
                                    </div>
                                    <div class="ps-3 my-auto">
                                        <a href="/voucher" class="text-decoration-none text-dark">
                                            <p class="fw-bold mb-0 sku-seller">{{ $cart['voucher']['voucherName'] }}</p>
                                            <p class="lh-sm mb-0 sku-item">{{ $cart['voucher']['description'] }}</p>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-8 col-sm-3 col-md-2 my-auto text-end text-sm-center">
                                    <p class="mb-0 text-success fw-bold">₱{{ $voucherPrice }}</p>
                                    <small class="mb-0 fw-bold" style="color: gray"><strike>₱{{ intval($cart['voucher']['originalPrice']) }}</strike>
                                        <br><span class="badge rounded-pill bg-warning">{{ intval($cart['voucher']['percentDiscount']) }}% OFF</span>
                                    </small>
                                    <div class="pe-3 p-sm-0 m-0">
                                        <button type="button" class="btn p-0 pt-1"><i class="bi h5 {{ in_array($cart['voucherId'], $favorites) ? "bi-heart-fill":"bi-heart" }}" id="favorite{{$ctr}}" onclick="addToFavorite({{$ctr}})"></i></button>
                                        <button type="button" class="btn p-0" onclick="deleteVoucher({{$ctr}})"><i class="bi bi-trash3-fill h5"></i></button>
                                    </div>
                                    <input type="hidden" id="originalPrice{{$ctr}}" value="{{$cart['voucher']['originalPrice']}}">
                                    <input type="hidden" id="percent{{$ctr}}" value="{{$cart['voucher']['percentDiscount']}}">
                                    <input type="hidden" name="id[]" id="id{{$ctr}}" value="{{$cart['id']}}">
                                    <input type="hidden" id="voucherId{{$ctr}}" value="{{$cart['voucherId']}}">
                                    <input type="hidden" id="hotelId{{$ctr}}" value="{{$cart['hotelId']}}">
                                </div>
                                <div class="col-4 col-sm-3 my-auto">
                                    <div class="input-group ms-auto mx-sm-auto text-auto" style="max-width:100px;">
                                        <button type="button" class="btn btn-number border-0 p-0 pt-1 pe-1"  data-type="minus" data-field="quantity{{ $cart['id'] }}" onclick="subtractQuantity({{$ctr}})">
                                            <i class="bi bi-dash-circle-fill h5"></i>
                                        </button>
                                        <input type="text" name="quantity{{ $cart['id'] }}"  id="quantity{{ $ctr }}" class="form-control input-number p-0 rounded text-center" value="{{ $cart['quantity'] }}" min="1" max="99">
                                        <button type="button" class="btn btn-number border-0 p-0 pt-1 ps-1" data-type="plus" data-field="quantity{{ $cart['id'] }}" onclick="addQuantity({{ $ctr }})">
                                            <i class="bi bi-plus-circle-fill h5"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="d-none d-sm-block col-2 col-md-1 my-auto text-center">
                                    <p class="mb-0">=</p>
                                </div>
                                <div class="d-none d-sm-block col-6 col-sm-4 col-md-2 my-auto text-center text-md-start">
                                    <p class="mb-0 fw-bold" id="totalPrice{{$ctr}}">₱{{ $totalPrice }}</p>
                                    <input type="hidden" name="totalPriceVal{{$ctr}}" id="totalPriceVal{{$ctr}}" value="{{ $totalPrice }}">
                                </div>
                            </div>
                            <hr class="mt-2 mb-3">
                            @php
                                $ctr++;
                            @endphp
                            @endforeach

                            <div class="row mb-3">
                                <div class="col-10 col-md mb-3 mb-md-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Enter Voucher Code" aria-label="voucher code" aria-describedby="button-addon2">
                                        <button class="btn btn-sm btn-success" type="button" id="button-addon2">APPLY</button>
                                    </div>
                                    {{-- <div class="ps-1 form-text mt-0">Enter your voucher code here.</div> --}}
                                </div>
                                <div class="col-2 d-block d-md-none "></div>
                                <div class="col my-auto text-end">
                                    <p class="mb-0 fw-bold price-total">Voucher Total : </p>
                                </div>
                                <div class="col-6 col-sm-4 col-md-2 my-auto text-center text-md-start">
                                    <p class="mb-0 text-success fw-bold price-total" id="total">₱{{ $total }}</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-10 col-md mb-3 mb-md-0 d-none d-md-block"></div>
                                <div class="col my-auto text-end"></div>
                                <div class="col-12 col-sm-4 my-auto text-end">
                                    <input type="hidden" name="amount" id="amount" value="{{ $total }}">
                                    <button  type="submit" class="btn btn-sm btn-success fw-bold w-100" {{ $total == 0 ? 'hidden':'' }}>CHECKOUT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.btn-number').click(function(e){
            e.preventDefault();
            
            fieldName = $(this).attr('data-field');
            type      = $(this).attr('data-type');
            var input = $("input[name='"+fieldName+"']");
            var currentVal = parseInt(input.val());
            if (!isNaN(currentVal)) {
                if(type == 'minus') {
                    
                    if(currentVal > input.attr('min')) {
                        input.val(currentVal - 1).change();
                    } 
                    if(parseInt(input.val()) == input.attr('min')) {
                        $(this).attr('disabled', true);
                    }

                } else if(type == 'plus') {

                    if(currentVal < input.attr('max')) {
                        input.val(currentVal + 1).change();
                    }
                    if(parseInt(input.val()) == input.attr('max')) {
                        $(this).attr('disabled', true);
                    }

                }
            } else {
                input.val(0);
            }
        });

        $('.input-number').focusin(function(){
            $(this).data('oldValue', $(this).val());
        });

        $('.input-number').change(function() {
            
            minValue =  parseInt($(this).attr('min'));
            maxValue =  parseInt($(this).attr('max'));
            valueCurrent = parseInt($(this).val());
            
            name = $(this).attr('name');
            if(valueCurrent >= minValue) {
                $(".btn-number[data-type='minus'][data-field='"+name+"']").removeAttr('disabled')
            } else {
                alert('Sorry, the minimum value was reached');
                $(this).val($(this).data('oldValue'));
            }
            if(valueCurrent <= maxValue) {
                $(".btn-number[data-type='plus'][data-field='"+name+"']").removeAttr('disabled')
            } else {
                alert('Sorry, the maximum value was reached');
                $(this).val($(this).data('oldValue'));
            }
        });
        $(".input-number").keydown(function (e) {
            // Allow: backspace, delete, tab, escape, enter and .
            if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
                // Allow: Ctrl+A
                (e.keyCode == 65 && e.ctrlKey === true) || 
                // Allow: home, end, left, right
                (e.keyCode >= 35 && e.keyCode <= 39)) {
                    // let it happen, don't do anything
                    return;
            }
            // Ensure that it is a number and stop the keypress
            if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                e.preventDefault();
            }
        });
    </script>

    <script>
        function addQuantity(ctr)
        {
            var id = $('#id'+ctr).val()
            var price = $('#originalPrice'+ctr).val()
            var discount = $('#percent'+ctr).val()
            var quantity = $('#quantity'+ctr).val()
            quantity = parseInt(quantity) + 1
            var discountedPrice = price - (price * (discount/100))
            var totalPrice = discountedPrice * quantity
            $('#totalPrice'+ctr).text('₱'+totalPrice.toFixed(2))
            $('#totalPriceVal'+ctr).val(totalPrice.toFixed(2))
            var total = 0;

            for(var i = 0; i< @php echo count($carts['cart']) @endphp; i++)
            {
                total += parseFloat($('#totalPriceVal'+i).val())
                $('#total').text('₱'+total.toFixed(2))
            }

            $.ajax({
                type:'POST',
                url:'/cart/add/quantity',
                data:{"id":id, "_token": "{{ csrf_token() }}",},
                success:function(data){
                // location.reload()
                console.log(data);
                }
            });
        }

        function subtractQuantity(ctr)
        {
            var id = $('#id'+ctr).val()
            var price = $('#originalPrice'+ctr).val()
            var discount = $('#percent'+ctr).val()
            var quantity = $('#quantity'+ctr).val()
            quantity = parseInt(quantity) - 1
            var discountedPrice = price - (price * (discount/100))
            var totalPrice = discountedPrice * quantity
            $('#totalPrice'+ctr).text('₱'+totalPrice.toFixed(2))
            $('#totalPriceVal'+ctr).val(totalPrice.toFixed(2))
            var total = 0;

            for(var i = 0; i< @php echo count($carts['cart']) @endphp; i++)
            {
                total += parseFloat($('#totalPriceVal'+i).val())
                $('#total').text('₱'+total.toFixed(2))
            }

            $.ajax({
                type:'POST',
                url:'/cart/sub/quantity',
                data:{"id":id, "_token": "{{ csrf_token() }}",},
                success:function(data){
                // location.reload()
                console.log(data);
                }
            });
        }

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

        function addToFavorite(ctr)
        {  
            var voucherId = $('#voucherId'+ctr).val();
            var hotelId = $('#hotelId'+ctr).val();
            // var voucherId = "<?= Crypt::encryptString("+vId+") ?>"
            // var hotelId = `<?= Crypt::encryptString(`+hId.value()+`) ?>`
            // console.log(hId)
            var status = document.getElementById('favorite'+ctr).classList[2];
            if(status == "bi-heart")
            {
                $('#favorite'+ctr).removeClass('bi-heart')
                $('#favorite'+ctr).addClass('bi-heart-fill')

                $.ajax({
                    type:'POST',
                    url:'/favorites/store',
                    data:{"voucherId": voucherId,"hotelId": hotelId ,"_token": "{{ csrf_token() }}",},
                    success:function(data){
                    // location.reload()
                    console.log(data);
                    }
                });
            }
            else
            {
                $('#favorite'+ctr).removeClass('bi-heart-fill')
                $('#favorite'+ctr).addClass('bi-heart')

                $.ajax({
                    type:'GET',
                    url:'/favorites/delete',
                    data:{"voucherId": voucherId,"hotelId": hotelId ,"_token": "{{ csrf_token() }}",},
                    success:function(data){
                    // location.reload()
                    console.log(data);
                    }
                });
            }
        }
    </script>
@endsection