@extends('layout')
@section('title', 'Create Transaction')
@section('customPageCSS')

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <style>
        div>.required::after
        {
            content: '*';
            color: red
        }
    </style>
@endsection
@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/transaction">Transactions</a></li>
                                    <li class="breadcrumb-item active">Create Transaction</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Transaction</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error' && session('response')['message'] != 'DB Error'  && session('response')['message'] != 'Validation Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @elseif(session('response')['message'] == 'DB Error')
                                        <div class="alert alert-danger" role="alert"><i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                                {{-- ENDS HERE --}}

                                <h4 class="header-title mt-0">Create Transaction</h4>
                                <form autocomplete="off" action="/transaction/room/store" method="POST">
                                    @csrf
                                    <h6 class="text-primary">Booking Details</h6>
                                    <div class="mb-3">
                                        <label for="userId" class="form-label">User</label>
                                        <select name="userId" id="userId" class="form-control" required>
                                            @foreach ($users['users'] as $user)
                                                <option value="{{ $user['id'] }}">{{ $user['firstName'] }} {{ $user['lastName'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="hotelId" class="form-label">Hotel</label>
                                        <select name="hotelId" id="hotelId" class="form-control" required>
                                            <option value="" hidden>Select a Hotel</option>
                                            @if (Auth::user()->isHotelAdmin())
                                            <option value="{{ Auth::user()->hotelDetails()->hotelId }}">{{ Auth::user()->hotelDetails()->hotel->hotelName }}</option>
                                            @else
                                                @foreach ($hotels['hotels'] as $hotel)
                                                    <option value="{{ $hotel['id'] }}">{{ $hotel['hotelName'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div class="mb-3 room-dropdown" style="display: none">
                                        <label for="roomTypePlan" class="form-label">Room Type and Plan</label>
                                        <select name="roomTypePlan" id="roomTypePlan" class="form-control" required>
                                            <option value="" hidden>Select a Room</option>
                                        </select>
                                    </div>
                
                                    <div class="mb-3 room-dropdown" style="display: none">
                                        <label for="roomId" class="form-label">Date</label>
                                        <input type="text" name="dates" id="dates" class="form-control">
                                    </div>

                                    <h6 class="pt-4 text-primary">Payment Details</h6>

                                    <div class="mb-3">
                                        <label for="paymentReferenceNo" class="form-label payment-label required">Payment Reference No.</label>
                                        <input type="text" name="paymentReferenceNo" class="form-control payment-details" id="paymentReferenceNo" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="paymentMethod" class="form-label payment-label required">Payment Method</label>
                                        <select name="paymentMethod" id="paymentMethod" class="form-control payment-details" required>
                                            <option value="Paymaya">Paymaya</option>
                                            <option value="Masaya Points" class="masayaOption">Masaya Points</option>
                                            <option value="Epic Points">Epic Points</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="currency" class="form-label payment-label required">Currency</label>
                                        <select name="currency" id="currency" class="form-control payment-details" required>
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency }}">{{ $currency }}</option>
                                            @endforeach
                                            <option value="MP" class="masayaOption">Masaya Points</option>
                                            <option value="EP">Epic Points</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="amountPaid" class="form-label payment-label required">Amount to pay</label>
                                        <input type="number" name="amountPaid" class="form-control payment-details" id="amountPaid" required>
                                    </div>
                                    
                                    @if (Auth::user()->isSuperAdmin())
                                    <div class="mb-3">
                                        <label for="accumulatedMasayaPoints" class="form-label payment-label required">Accumulated Masaya Points</label>
                                        <input type="number" name="accumulatedMasayaPoints" class="form-control payment-details" id="accumulatedMasayaPoints" required readonly>
                                    </div>
                                    @endif

                                    <div class="mb-3">
                                        <label for="transactionStatusId" class="form-label required">Payment Status</label>
                                        <select name="transactionStatusId" id="transactionStatusId" class="form-control" required>
                                            @foreach ($transactionStatuses as $status)
                                                @if ($status['id'] != $likes  && $status['id'] != $unpaid && $status['id'] != $cancelled && $status['id'] != $cancelledByMasaya)  {{-- remove add to likes --}}
                                                    <option value="{{ $status['id'] }}">{{ $status['transactionStatus'] }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <h6 class="pt-4 text-primary">Guest Information</h6>
                                    <div class="mb-3">
                                        <label for="firstName" class="form-label guest-label required">First Name</label>
                                        <input type="text" name="firstName" class="form-control guest-information" id="firstName" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="lastName" class="form-label guest-label required">Last Name</label>
                                        <input type="text" name="lastName" class="form-control guest-information" id="lastName" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="mobileNo" class="form-label guest-label required">Mobile No</label>
                                        <input type="text" name="mobileNo" class="form-control guest-information" id="mobileNo" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label guest-label required">Email</label>
                                        <input type="email" name="email" class="form-control guest-information" id="email" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="specialRequest" class="form-label">Special Request</label>
                                        <textarea name="specialRequest" id="specialRequest" cols="30" rows="3" class="form-control"></textarea>
                                    </div>
                                    
                                    <h6 class="pt-4 text-primary">Transaction Details</h6>
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label quantity-label required">Quantity</label>
                                        <input type="number" name="quantity" class="form-control transaction-details" id="quantity" value="1" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="orderDate" class="form-label transaction-label required">Order / Booking Date</label>
                                        <input type="date" name="orderDate" class="form-control transaction-details" id="orderDate" required>
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="cancelledDate" class="form-label cancellation-label required">Cancellation Date</label>
                                        <input type="date" name="cancelledDate" class="form-control cancellation-details" id="cancelledDate" >
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="reasonForCancellation" class="form-label cancellation-label required">Reason for Cancellation</label>
                                        <textarea name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="3" class="form-control cancellation-details"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <input type="checkbox" name="isEmailEnabled" id="isEmailEnabled"> <span class="text-warning">Send notification email to customer and hotel?</span>
                                    </div>
                                    <input type="hidden" name="originalTotalPrice" id="originalTotalPrice">
                                    <input type="hidden" name="originalSubtotal" id="originalSubtotal">

                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/transaction/room"
                                                class="btn btn-primary w-100 mb-2" type="button">Back</a>
                                        </div>
                                        @if (Auth::user()->isSuperAdmin())
                                        <div class="col-md-3 offset-md-6">
                                            <button type="submit" class="btn btn-success w-100 mb-2" id="btnSubmit">Submit</button>
                                        </div>
                                        @endif
                                    </div>
                                </form>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')

    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        const cancelled = "<?php echo $cancelled; ?>";
        const cancelledByMasaya = "<?php echo $cancelledByMasaya; ?>";
        const cart = "<?php echo $cart; ?>";
        const unpaid = "<?php echo $unpaid; ?>";
        const used = "<?php echo $used; ?>";
        const earn = "<?php echo $earn; ?>";
        const paid = "<?php echo $paid; ?>";

        $(document).ready(function(){
            changeStatus()
            changeMethod()
        })

        $('#hotelId, #roomTypePlan, #dates, #quantity, #userId').on('change', function(){
            computeAmountToPay()
        })

        $('#transactionStatusId').on('change', function(){
           changeStatus()
        })

        function changeStatus(){
            var status = $('#transactionStatusId').val();
            
            $('.cancellation-div').attr('hidden', true)
            
            if(status == cart || status == unpaid){
                $('.transaction-details, .payment-details, .cancellation-details').attr('required', false)
                $('.transaction-details, .payment-details, .cancellation-details').attr('disabled', true)
                $('.transaction-label, .payment-label, .cancellation-label').removeClass('required')
                $("#accumulatedMasayaPoints").val(0)
                $('#quantity').attr('disabled', false)
            }  
            else if(status == paid || status == used || status === earn){
                $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                $('.transaction-details, .payment-details, guest-information').attr('disabled', false)
                $('.transaction-label, .payment-label, guest-label').addClass('required')
                $('#accumulatedMasayaPoints').attr('readonly', true)
                computeAmountToPay();

            } else if(status == cancelled || status == cancelledByMasaya){
                $('.transaction-details, .payment-details, .guest-information').attr('readonly', false)
                $('#currency, #paymentMethod').attr('disabled', false)

                $('.cancellation-div').attr('hidden', false)
                $('.cancellation-details').attr('required', true)
                $('#accumulatedMasayaPoints').attr('readonly', true)
                $("#accumulatedMasayaPoints").val(0)
            }
        }

        function computeMasayaPoints(){
            var method = $('#paymentMethod').val()
            var status = $('#transactionStatusId').val();
            var currency = $('#currency').val();
            var amountPaid = $('#amountPaid').val()

            if(method != "Masaya Points" && (status == used || status == earn)){
                $.ajax({
                type: 'GET',
                url: '/transaction/computeMasayaPoints',
                data: {
                    paymentMethod: method,
                    currency: currency,
                    amountPaid: amountPaid,
                },
                success: function(data) {
                    console.log(data)
                    $("#accumulatedMasayaPoints").val(data)
                }
            });
            } else {
                $("#accumulatedMasayaPoints").val(0)
            }
        }

        $('#paymentMethod').on('change', function(){
            changeMethod()
        })

        function changeMethod(){
            var status = $('#transactionStatusId').val();
            var method = $('#paymentMethod').val()
            
            if(method == "Masaya Points"){
                $('#currency').val("MP")
            } else if(method == "Epic Points") {
                $('#currency').val("EP")
            } else {
                $('#currency').val("PHP")
            }
            computeAmountToPay()
        }

        $('#currency').on('change', function(){
            var status = $('#transactionStatusId').val()
            var currency = $(this).val()
            
            if(currency == "MP"){
                $('#paymentMethod').val("Masaya Points")
            } else if(currency == "EP") {
                $('#paymentMethod').val("Epic Points")
            } else {
                $('#paymentMethod').val("Paymaya")
            }

            computeAmountToPay() 
        })

        $('#hotelId').on('change', function(){
            var id = $(this).val()
            $('#dates').attr('readonly', true)
            $.ajax({
                type: 'GET',
                url: '/transaction/getRooms/' + id,
                success: function(data) {
                    // console.log(data)
                    $('.options').remove()
                    $('.room-dropdown').show()
                    $('#dates').attr('readonly', false)
                    var str = '';
                    for (var roomType of data) {
                        for(var plan of roomType['room']) {
                            str += '<option class="options" value='+plan['roomTypeId']+'|'+plan['ratePlanId']+'>'+roomType['type']+' - '+ plan['rate_plan']['planName'] +'</option>'
                        }
                    }
                    $('#roomTypePlan').append(str)
                }
            });
        })

        $('#roomTypePlan').on('change', function(){
            $('#dates').attr('readonly', true)
            var roomTypePlan = $(this).val().split('|')
            var roomTypeId = roomTypePlan[0]
            var ratePlanId = roomTypePlan[1]

             $.ajax({
                type: 'GET',
                url: '/transaction/getRoomDates',
                data: {
                    ratePlanId: ratePlanId,
                    roomTypeId: roomTypeId,
                    currency: 'PHP',
                },
                success: function(data) {
                    $('#dates').attr('readonly', false)
                    $('input[name="dates"]').daterangepicker({
                        isInvalidDate: function(date){
                            const validDates = data['dates'];

                            if (!validDates.includes(date.format('YYYY-MM-DD'))) {
                                return true; // Disable all other dates
                            }
                            
                            return false; // Show the valid dates
                        }
                    });
                }
            });
        })

        function computeAmountToPay()
        {
            $('#btnSubmit').attr('disabled', true)
            var currency = $('#currency').val()
            var roomTypePlan = $('#roomTypePlan').val().split('|')
            var roomTypeId = roomTypePlan[0]
            var ratePlanId = roomTypePlan[1]
            var userId = $('#userId').val()
            $.ajax({
                type: 'GET',
                url: '/room/availability',
                data: {
                    date: $('#dates').val().replace('-', 'to'),
                    ratePlanId: ratePlanId,
                    roomTypeId: roomTypeId,
                    currency: currency == 'EP' || currency == 'MP' ? 'PHP' : currency,
                    noOfRooms: parseFloat($('#quantity').val())
                },
                success: function(data) {
                    console.log(data)
                    var totalMasayaPoints = data['masayaPoints'] * parseFloat($('#quantity').val())

                    $.ajax({
                        type: 'GET',
                        url: '/transaction/getUserPoints/' + userId,
                        data: {
                        },
                        success: function(points) {
                            if(points < totalMasayaPoints){
                                if(currency == 'MP'){
                                    alert('Insufficient Masaya Points Balance')
                                }
                                $('.masayaOption').attr('hidden', true)
                            } else {
                                $('.masayaOption').attr('hidden', false)
                            }
                        }
                    });

                    if(currency != 'MP'){
                        $('#amountPaid').val(data['converted'])
                    } else {
                        $('#amountPaid').val(totalMasayaPoints)
                    }
                    $('#quantity').attr('max', data['minimumAvailability'])

                    $('.rooms').remove()
                    var str = ''
                    data.details.forEach(element => {
                        str += '<input type="hidden" name="rooms[]" class="rooms" value="' + element.id + '">'
                    });
                    $('form').append(str)

                    var quantity = $('#quantity').val()
                    $('#originalSubtotal').val(data['originalPrice'] / parseFloat(quantity))
                    $('#originalTotalPrice').val(data['originalPrice'])

                    computeMasayaPoints()
                    $('#btnSubmit').attr('disabled', false)
                }
            });
        }
        
    </script>
@endsection
