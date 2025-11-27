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
    @include('regularUser/components.navBar')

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
                            <form action="/voucher/checkout" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-8 col-lg-4 my-auto">
                                        <img src="{{ Storage::url($voucher['voucher_image'][0]['imagePath']) }}" alt="" class="card-img-top">
                                    </div>
                                    <div class="col">
                                        <div class="p-0 m-0 d-none d-md-block">
                                            <div class="row">
                                                <div class="col-8 col-sm-5 col-md-2 my-auto text-end text-sm-center">
                                                    <p class="mb-0 fw-bold">Price</p>
                                                </div>
                                                <div class="col-4 col-sm-5 my-auto text-center">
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
                                        <div class="row">
                                            <div class="col-8 col-sm-5 col-md-2 my-auto text-end text-sm-center">
                                                <p class="mb-0 fw-bold">₱{{ $price }}</p>
                                                </small>
                                            </div>
                                            <div class="col-4 col-sm-5 my-auto">
                                                <div class="input-group ms-auto mx-sm-auto text-auto" style="max-width:100px;">
                                                    <button type="button" class="btn btn-number border-0 p-0 pt-1 pe-1"  data-type="minus" data-field="quantity" onclick="subtract()">
                                                        <i class="bi bi-dash-circle-fill h5"></i>
                                                    </button>
                                                    <input type="text" name="quantity"  id="quantity" class="form-control input-number p-0 rounded text-center" value="1" min="1" max="99">
                                                    <button type="button" class="btn btn-number border-0 p-0 pt-1 ps-1" data-type="plus" data-field="quantity" onclick="add()">
                                                        <i class="bi bi-plus-circle-fill h5"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="d-none d-sm-block col-2 col-md-1 my-auto text-center">
                                                <p class="mb-0">=</p>
                                            </div>
                                            <div class="d-none d-sm-block col-6 col-sm-4 col-md-2 my-auto text-center text-md-start">
                                                <p class="mb-0 fw-bold" id="totalPrice">₱{{ $price }}</p>
                                                <input type="hidden" name="totalPriceVal" id="totalPriceVal" value="{{ $price }}">
                                            </div>
                                        </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-10 col-md mb-3 mb-md-0 d-none d-md-block"></div>
                                            <div class="col my-auto text-end"></div>
                                            <div class="col-12 col-sm-4 my-auto text-end">
                                                <input type="hidden" name="id" value="{{Crypt::encryptString($voucher['id'])}}">
                                                <button  type="submit" class="btn btn-sm btn-success fw-bold w-100">CHECKOUT</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
        function add()
        {
            var quantity = $('#quantity').val()
            var price = "{{$price}}";
            var total = (parseInt(quantity) + 1) * parseInt(price);
            $('#totalPrice').text('₱'+total)
            $('#totalPriceVal').val(total)

        }

        function subtract()
        {
            var quantity = $('#quantity').val()
            var price = "{{$price}}";
            var total = (parseInt(quantity) - 1) * parseInt(price);
            $('#totalPrice').text('₱'+total)
            $('#totalPriceVal').val(total)
        }
    </script>
@endsection