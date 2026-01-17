@extends('layout')
@section('title', 'Show Transaction')
@section('customPageCSS')
    <style>
        div>.required::after {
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
                                    <li class="breadcrumb-item active">Transaction Details</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Transaction Details</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error' &&
                                            session('response')['message'] != 'DB Error' &&
                                            session('response')['message'] != 'Validation Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @elseif(session('response')['message'] == 'DB Error')
                                        <div class="alert alert-danger" role="alert"><i data-feather="info"
                                                class="align-self-center menu-icon "></i> <span
                                                class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                                class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                                {{-- ENDS HERE --}}

                                <h4 class="header-title mt-0">Transaction Details</h4>
                                <p {{ $transaction['transactionStatusId'] != $earn ? 'hidden' : '' }} class="text-success">
                                    This transaction is complete and cannot be changed.</p>
                                <form autocomplete="off" action="/transaction/room/saveDetails/{{ $transaction['id'] }}"
                                    method="POST">
                                    @csrf
                                    <div class="row pb-2">
                                        <div class="col-md-12">
                                            <h6>Transaction No.: {{ $transaction['transactionNumber'] }}</h6>
                                            <table class="table">
                                                <tr>
                                                    <th colspan="2" class="text-primary">Booked By:</th>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p><i
                                                                class="fa fa-user mr-2"></i>{{ $transaction['user']['firstName'] }}
                                                            {{ $transaction['user']['lastName'] }}</p>
                                                        <p><i
                                                                class="fa fa-phone mr-2"></i>{{ $transaction['user']['mobileNumber'] }}
                                                        </p>
                                                    </td>

                                                    @if (Auth::user()->isSuperAdmin())
                                                        <td>
                                                            <p><i
                                                                    class="fa fa-envelope mr-2"></i>{{ $transaction['user']['email'] }}
                                                            </p>
                                                            <p>Masaya Points Balance: {{ $userPoints }}</p>
                                                        </td>
                                                    @endif
                                                </tr>
                                                <tr>
                                                    <th colspan="2" class="text-primary">Hotel Booking Details</th>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p><i class="fa fa-building mr-2"></i>
                                                            {{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['room_type']['hotel']['hotelName'] }}
                                                        </p>
                                                        <p><i class="fa fa-bell mr-2"></i>
                                                            {{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['rate_plan']['planName'] }}
                                                            <small>See plan details <a target="_blank"
                                                                    href="/hotel/ratePlan/view/{{ Crypt::encryptString($transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['hotelId']) }}/{{ Crypt::encryptString($transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['ratePlanId']) }}">here.</a></small>
                                                        </p>
                                                    <td>
                                                        <p><i class="fa fa-bed mr-2"></i>
                                                            {{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['room_type']['type'] }}
                                                        </p>
                                                        <div class="form-group mb-2">
                                                            <label class="mb-1">Check In</label>
                                                            <input type="date" name="checkIn"
                                                                class="form-control transaction-details"
                                                                value="{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['checkIn'] }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="mb-1">Check Out</label>
                                                            <input type="date" name="checkOut"
                                                                class="form-control transaction-details"
                                                                value="{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['checkOut'] }}">
                                                        </div>
                                                    </td>

                                                </tr>
                                            </table>
                                            @if ($transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['hotel']['cancellation'][0]['policy'] != null)
                                                <div class="mb-3 cancellation-div">
                                                    <label for="reasonForCancellation"
                                                        class="form-label cancellation-label required">Cancellation
                                                        Policy</label>
                                                    <textarea disabled name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="6"
                                                        class="form-control cancellation-details">{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['hotel']['cancellation'][0]['policy'] }}</textarea>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <h6 class="pt-4 text-primary">Hotel Confirmation Number</h6>
                                    <div class="mb-3">
                                        <input disabled type="text" name="hotelConfirmationNo"
                                            placeholder="Enter Hotel Confirmation Number"
                                            class="form-control payment-details" id="hotelConfirmationNo"
                                            value="{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['hotelConfirmationNo'] ?? '' }}">
                                    </div>
                                    <h6 class="pt-4 text-primary">Payment Details</h6>
                                    <div class="mb-3">
                                        <label for="paymentReferenceNo" class="form-label payment-label">Payment Reference
                                            No.</label>
                                        <input disabled type="text" name="paymentReferenceNo"
                                            class="form-control payment-details" id="paymentReferenceNo"
                                            value="{{ $transaction['paymentReferenceNo'] }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="paymentMethod" class="form-label payment-label">Payment Method</label>
                                        <select disabled name="paymentMethod" id="paymentMethod"
                                            class="form-control payment-details">
                                            <option value="{{ $transaction['paymentMethod'] }}"
                                                {{ $transaction['paymentMethod'] != null ? 'selected' : '' }}>
                                                {{ $transaction['paymentMethod'] }}</option>
                                            <option value="Paymaya"
                                                {{ $transaction['paymentMethod'] == 'Paymaya' ? 'selected' : '' }}>Paymaya
                                            </option>
                                            <option value="Masaya Points" class="masayaOption"
                                                {{ $transaction['paymentMethod'] == 'Masaya Points' ? 'selected' : '' }}{{ $userPoints == 0 || $userPoints < $masayaPoints ? 'hidden' : '' }}>
                                                Masaya Points</option>
                                            <option value="Epic Points"
                                                {{ $transaction['paymentMethod'] == 'Epic Points' ? 'selected' : '' }}>Epic
                                                Points</option>
                                        </select>
                                    </div>
                                    <input type="hidden" name="paymentMethodValue" id="paymentMethodValue"
                                        value="{{ $transaction['paymentMethod'] }}">

                                    <div class="mb-3">
                                        <label for="currency" class="form-label payment-label">Currency</label>
                                        <select disabled name="currency" id="currency"
                                            class="form-control payment-details">
                                            @foreach ($currencies as $currency)
                                                <option value="{{ $currency }}">{{ $currency }}</option>
                                            @endforeach
                                            <option value="MP" class="masayaOption"
                                                {{ $userPoints == 0 || $userPoints < $masayaPoints ? 'hidden' : '' }}>
                                                Masaya Points</option>
                                            <option value="EP">Epic Points</option>
                                        </select>
                                    </div>
                                    <input type="hidden" name="currencyValue" id="currencyValue"
                                        value="{{ $transaction['currency'] }}">

                                    @if ($transaction['amountPaid'] != null)
                                        <div class="mb-3">
                                            <label for="amountPaid" class="form-label payment-label">Amount Paid</label>
                                            <input disabled type="number" name="amountPaid"
                                                class="form-control payment-details" id="amountPaid"
                                                value="{{ $transaction['amountPaid'] }}">
                                        </div>
                                    @else
                                        <div class="mb-3">
                                            <label for="amountPaid" class="form-label payment-label">Amount to pay</label>
                                            <input disabled type="number" name="amountPaid"
                                                class="form-control payment-details" id="amountPaid"
                                                value="{{ $transaction['totalPrice'] }}">
                                        </div>
                                    @endif

                                    @if (Auth::user()->isSuperAdmin())
                                        <div class="mb-3">
                                            <label for="accumulatedMasayaPoints"
                                                class="form-label payment-label">Accumulated Masaya Points</label>
                                            <input disabled type="number" name="accumulatedMasayaPoints"
                                                class="form-control payment-details" id="accumulatedMasayaPoints"
                                                value="{{ $transaction['accumulatedMasayaPoints'] }}" readonly>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label for="transactionStatusId" class="form-label">Payment Status</label>
                                        <select disabled name="transactionStatusId" id="transactionStatusId"
                                            class="form-control">
                                            @foreach ($transactionStatuses as $status)
                                                @if ($status['id'] != $likes && $status['id'] != $unpaid)
                                                    @if (
                                                        $transaction['transactionStatusId'] == $paid ||
                                                            $transaction['transactionStatusId'] == $cancelled ||
                                                            $transaction['transactionStatusId'] == $cancelledByMasaya)
                                                        @if (
                                                            $status['id'] == $cancelled ||
                                                                $status['id'] == $cancelledByMasaya ||
                                                                $status['id'] == $used ||
                                                                $status['id'] == $paid)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @elseif($transaction['transactionStatusId'] == $cart || $transaction['transactionStatusId'] == $unpaid)
                                                        @if ($status['id'] == $cart || $status['id'] == $unpaid || $status['id'] == $paid)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @elseif($transaction['transactionStatusId'] == $used)
                                                        @if ($status['id'] == $earn || $status['id'] == $used)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @else
                                                        @if ($status['id'] == $earn)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <h6 class="pt-4 text-primary">Guest Information</h6>
                                    <div class="mb-3">
                                        @php
                                            $fullName = isset($transaction['guest_information'][0]['fullName'])
                                                ? $transaction['guest_information'][0]['fullName']
                                                : '';
                                            $name = explode(' ', $fullName);
                                        @endphp
                                        <label for="firstName" class="form-label guest-label">First Name</label>
                                        <input disabled type="text" name="firstName"
                                            class="form-control guest-information" id="firstName"
                                            value="{{ $name[0] }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="lastName" class="form-label guest-label">Last Name</label>
                                        <input disabled type="text" name="lastName"
                                            class="form-control guest-information" id="lastName"
                                            value="{{ isset($name[1]) ? $name[1] : '' }}">
                                    </div>

                                    @if (Auth::user()->isSuperAdmin())
                                        <div class="mb-3">
                                            <label for="mobileNo" class="form-label guest-label">Mobile No</label>
                                            <input disabled type="text" name="mobileNo"
                                                class="form-control guest-information" id="mobileNo"
                                                value="{{ isset($transaction['guest_information'][0]['mobileNo']) ? $transaction['guest_information'][0]['mobileNo'] : '' }}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label guest-label">Email</label>
                                            <input disabled type="email" name="email"
                                                class="form-control guest-information" id="email"
                                                value="{{ isset($transaction['guest_information'][0]['email']) ? $transaction['guest_information'][0]['email'] : '' }}">
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label for="specialRequest" class="form-label">Special Request</label>
                                        <textarea disabled name="specialRequest" id="specialRequest" cols="30" rows="3" class="form-control">{{ $transaction['specialRequest'] }}</textarea>
                                    </div>

                                    <h6 class="pt-4 text-primary">Transaction Details</h6>
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label quantity-label">Quantity</label>
                                        <input disabled type="number" name="quantity"
                                            class="form-control transaction-details" id="quantity"
                                            value="{{ $minimum > $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['count'] ? $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['count'] : $minimum }}"
                                            max="{{ $minimum }}" min="1"
                                            title="Maximum availability is: {{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['availability'] }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="orderDate" class="form-label transaction-label">Order / Booking
                                            Date</label>
                                        <input disabled type="date" name="orderDate"
                                            class="form-control transaction-details" id="orderDate"
                                            value="{{ $transaction['orderDate'] ?? date('Y-m-d', strtotime($transaction['created_at'])) }}">
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="cancelledDate"
                                            class="form-label cancellation-label required">Cancellation Date</label>
                                        <input disabled type="date" name="cancelledDate"
                                            class="form-control cancellation-details" id="cancelledDate"
                                            value="{{ $transaction['cancelledDate'] }}">
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="reasonForCancellation"
                                            class="form-label cancellation-label required">Reason for Cancellation</label>
                                        <textarea disabled name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="3"
                                            class="form-control cancellation-details">{{ $transaction['reasonForCancellation'] }}</textarea>
                                    </div>

                                    {{--                                    <div class="mb-3"> --}}
                                    {{--                                        <input disabled type="checkbox" name="isEmailEnabled" id="isEmailEnabled"> <span class="text-warning">Send notification email to customer and hotel?</span> --}}
                                    {{--                                    </div> --}}

                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/transaction/room" class="btn btn-primary w-100 mb-2"
                                                type="button">Back</a>
                                        </div>
                                        @if (Auth::check())
                                            <div class="col-md-3 offset-md-6">
                                                <input type="hidden" name="roomId"
                                                    value="{{ $transaction['transaction_deal'][0]['transaction_hotel_detail'][0]['room']['id'] }}">
                                                <button type="submit" class="btn btn-success w-100 mb-2"
                                                    id="btnSubmit">Update Details</button>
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
    <script>
        const cancelled = "<?php echo $cancelled; ?>";
        const cancelledByMasaya = "<?php echo $cancelledByMasaya; ?>";
        const cart = "<?php echo $cart; ?>";
        const unpaid = "<?php echo $unpaid; ?>";
        const used = "<?php echo $used; ?>";
        const earn = "<?php echo $earn; ?>";
        const paid = "<?php echo $paid; ?>";
        const transactionStatus = "<?php echo $transaction['transactionStatusId']; ?>";
        const userPoints = parseFloat("<?php echo $userPoints; ?>")
        const amountPaid = "<?php echo $transaction['amountPaid']; ?>"
        const isAdmin = true;

        $('#hotelId').on('change', function() {
            var id = $(this).val()
            $.ajax({
                type: 'GET',
                url: '/transaction/getRooms/' + id,
                success: function(data) {
                    $('#roomId').attr('disabled', false)
                    var str = '';
                    for (var room of data) {
                        str += '<option value=' + room['id'] + '>' + room['room_type']['type'] + ' - ' +
                            room['date'] + '</option>'
                    }
                    $('#roomId').append(str)
                }
            });
        })
        $(document).ready(function() {
            changeStatus()
            changeMethod()
        })

        $('#transactionStatusId').on('change', function() {
            changeStatus()
        })

        function changeStatus() {
            var status = $('#transactionStatusId').val();

            $('.cancellation-div').attr('hidden', true)

            // If Admin, enable everything by default
            if (isAdmin) {
                $('.transaction-details, .payment-details, .guest-information').attr('readonly', false);
                $('.transaction-details, .payment-details, .guest-information').attr('disabled', false);
                $('#currency, #paymentMethod, #transactionStatusId, #specialRequest').attr('disabled', false);
                $('#transactionStatusId').removeAttr('disabled');
            }

            if (transactionStatus == cart || transactionStatus == unpaid) {
                if (status == cart || status == unpaid) {
                    $('.transaction-details, .payment-details, .cancellation-details, .guest-information').attr('required',
                        false)
                    $('.transaction-details, .payment-details, .cancellation-details').attr('disabled', true)
                    $('.transaction-label, .payment-label, .cancellation-label').removeClass('required')
                    $("#accumulatedMasayaPoints").val(0)
                    $('#quantity').attr('disabled', false)
                } else {
                    // $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                    $('.transaction-details, .payment-details').attr('disabled', false)
                    // $('.transaction-label, .payment-label').addClass('required')
                    $('#accumulatedMasayaPoints').attr('readonly', true)
                    computeAmountToPay();
                }
            } else if (transactionStatus == paid || transactionStatus == used || transactionStatus === earn) {
                if (!isAdmin) {
                    $('.transaction-details, .payment-details, .cancellation-details').attr('readonly', true)
                    $('#currency, #paymentMethod').attr('disabled', true)
                }

                $('.cancellation-div').attr('hidden', true)
                $('.cancellation-details').attr('required', false)
                if (transactionStatus == paid) {
                    $("#accumulatedMasayaPoints").val(0)
                }

                if (transactionStatus == earn) {
                    if (!isAdmin) $('.guest-information').attr('readonly', true)
                    if (!isAdmin) $('#currency, #paymentMethod, #btnSubmit, #specialRequest').attr('disabled', true)
                }
                if (status == cancelledByMasaya || status == cancelled) {
                    // $('.cancellation-details').attr('required', true)
                    $('.cancellation-details').attr('readonly', false)
                } else if (status == used || status == earn) {
                    computeMasayaPoints()
                }
            } else if (transactionStatus == cancelled || transactionStatus == cancelledByMasaya) {
                if (!isAdmin) {
                    $('.transaction-details, .payment-details').attr('readonly', true)
                    $('#currency, #paymentMethod').attr('disabled', true)
                }

                $('.cancellation-div').attr('hidden', false)
                // $('.cancellation-details').attr('required', true)
                $('#accumulatedMasayaPoints').attr('readonly', true)
                $("#accumulatedMasayaPoints").val(0)

                if (status == paid || status == used) {
                    $('.cancellation-div').attr('hidden', true)
                    $('.cancellation-details').attr('required', false)
                    if (amountPaid == null) {
                        // $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                        $('.transaction-details, .payment-details').attr('readonly', false)
                        // $('.transaction-label, .payment-label').addClass('required')
                        $('#currency, #paymentMethod').attr('disabled', false)
                        computeAmountToPay();
                    }
                }
            }

            // Re-apply admin rights to ensure nothing was re-disabled
            if (isAdmin) {
                $('.transaction-details, .payment-details, .guest-information').attr('readonly', false);
                $('.transaction-details, .payment-details, .guest-information').attr('disabled', false);
                $('#currency, #paymentMethod, #transactionStatusId, #specialRequest').attr('disabled', false);
                $('#transactionStatusId').removeAttr('disabled');
            }
        }

        function computeMasayaPoints() {
            var method = $('#paymentMethod').val()
            var status = $('#transactionStatusId').val();

            if (method != "Masaya Points" && (status == used || status == earn)) {
                $.ajax({
                    type: 'GET',
                    url: '/transaction/computeMasayaPoints',
                    data: {
                        paymentMethod: $('#paymentMethod').val(),
                        currency: $('#currency').val(),
                        amountPaid: $('#amountPaid').val(),
                    },
                    success: function(data) {
                        $("#accumulatedMasayaPoints").val(data)
                    }
                });
            } else {
                $("#accumulatedMasayaPoints").val(0)
            }
        }

        $('#paymentMethod').on('change', function() {
            changeMethod()
        })

        function changeMethod() {
            var status = $('#transactionStatusId').val();
            var method = $('#paymentMethod').val()

            if (method == "Masaya Points") {
                $('#currency').val("MP")
            } else if (method == "Epic Points") {
                $('#currency').val("EP")
            } else {
                $('#currency').val("PHP")
            }

            // change if not yet paid
            if (status == paid && transactionStatus != paid) {
                computeAmountToPay()
            }
            computeMasayaPoints()
        }

        $('#currency').on('change', function() {
            var status = $('#transactionStatusId').val()
            var currency = $(this).val()

            if (currency == "MP") {
                $('#paymentMethod').val("Masaya Points")
            } else if (currency == "EP") {
                $('#paymentMethod').val("Epic Points")
            } else {
                $('#paymentMethod').val("Paymaya")
            }

            // change if not yet paid
            if (status == paid && transactionStatus != paid) {
                computeAmountToPay()
            }

            computeMasayaPoints()
        })

        $('#quantity').on('change', function() {
            var status = $('#transactionStatusId').val();
            computeAmountToPay()
        })

        function computeAmountToPay() {
            var count = $('#quantity').val()
            var currency = $('#currency').val()
            var paymentMethod = $('#paymentMethod').val()
            var unitPrice = "<?php echo $transaction['unitPrice']; ?>"
            var rooms = <?php echo json_encode($transaction['transaction_deal'][0]['transaction_hotel_detail']); ?>;
            var masayaPoints = 0
            var amountToPay = 0;
            rooms.forEach(element => {
                masayaPoints += parseFloat(element['room']['masayaPoints'])
            });

            $('.masayaOption').attr('hidden', userPoints < (masayaPoints * count))

            if (paymentMethod == 'Masaya Points') {
                amountToPay = masayaPoints * count
                if (userPoints < amountToPay) {
                    alert('Insufficient Masaya Point Balance.')
                    $('.masayaOption').attr('hidden', true)
                    $('#amountPaid').val("")
                } else {
                    $('.masayaOption').attr('hidden', false)
                    $('#amountPaid').val(amountToPay)
                }
            } else {
                amountToPay = unitPrice * count
                if (currency == 'PHP' || currency == 'EP') {
                    $('#amountPaid').val(amountToPay)
                } else {
                    $.ajax({
                        type: 'GET',
                        url: '/transaction/convertPrice',
                        data: {
                            currency: currency,
                            amount: amountToPay
                        },
                        success: function(data) {
                            $('#amountPaid').val(data)
                        }
                    });
                }
            }
        }
    </script>
@endsection
