@extends('layout')
@section('title', 'Edit Transaction')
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
                                    <li class="breadcrumb-item active">Edit Transaction</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Transaction</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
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

                                <h4 class="header-title mt-0">Edit Transaction</h4>
                                <form autocomplete="off" action="/transaction/travelPackage/update/{{ $transaction['id'] }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" name="transactionNumber"
                                        value="{{ $transaction['transactionNumber'] }}" readonly>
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
                                                                class="fa fa-user mr-2"></i>{{ optional($transaction['user'])['firstName'] }}
                                                            {{ optional($transaction['user'])['lastName'] }}</p>
                                                        <p><i
                                                                class="fa fa-phone mr-2"></i>{{ optional($transaction['user'])['mobileNumber'] }}
                                                        </p>
                                                    <td>
                                                        <p><i
                                                                class="fa fa-envelope mr-2"></i>{{ optional($transaction['user'])['email'] }}
                                                        </p>
                                                        <p>Masaya Points Balance: {{ $userPoints }}</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" class="text-primary">Tour Booking Details</th>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p><i class="fa fa-building mr-2"></i>
                                                            {{ data_get($travelPackage, 'merchant.merchantName', '-') }}
                                                        </p>
                                                        <p><i
                                                                class="fa fa-bell mr-2"></i>{{ ucfirst(data_get($travelPackage, 'tourCategory', '-')) }}
                                                            {{ ucfirst(data_get($travelPackage, 'tourSubCategory', '')) }}
                                                            -
                                                            {{ strtoupper(data_get($travelPackage, 'touristCategory', '')) }}
                                                        </p>
                                                        <p><i
                                                                class="fa fa-camera-retro mr-2"></i>{{ data_get($voucher, 'voucherName', '-') }}
                                                            @if ($travelPackage)
                                                                <small>See details <a target="_blank"
                                                                        href="/travelPackage/{{ $travelPackage['tourCategory'] }}/{{ $travelPackage['tourSubCategory'] }}/{{ $travelPackage['touristCategory'] }}/edit/{{ Crypt::encryptString($travelPackage['id']) }}">here.</a></small>
                                                            @endif
                                                        </p>
                                                    <td>
                                                        <p><i class="fa fa-bullseye mr-2"></i>
                                                            {{ $transaction['transaction_deal'][0]['transaction_travel_package_detail'][0]['desiredDate'] != null ? date('M d, Y', strtotime($transaction['transaction_deal'][0]['transaction_travel_package_detail'][0]['desiredDate'])) : '--' }}
                                                        </p>
                                                        <p><i class="fa fa-calendar mr-2"></i>
                                                            @if (data_get($voucher, 'validFrom') && data_get($voucher, 'validUntil'))
                                                                {{ date('M d', strtotime($voucher['validFrom'])) }} to
                                                                {{ date('M d, Y', strtotime($voucher['validUntil'])) }}
                                                            @else
                                                                --
                                                            @endif
                                                        </p>
                                                    </td>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    <h6 class="pt-4 text-primary">Payment Details</h6>

                                    <div class="mb-3">
                                        <label for="paymentReferenceNo" class="form-label payment-label required">Payment
                                            Reference No.</label>
                                        <input type="text" name="paymentReferenceNo" class="form-control payment-details"
                                            id="paymentReferenceNo" value="{{ $transaction['paymentReferenceNo'] }}"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="paymentMethod" class="form-label payment-label required">Payment
                                            Method</label>
                                        <select name="paymentMethod" id="paymentMethod" class="form-control payment-details"
                                            required>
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
                                        <label for="currency" class="form-label payment-label required">Currency</label>
                                        <select name="currency" id="currency" class="form-control payment-details"
                                            required>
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
                                            <label for="amountPaid" class="form-label payment-label required">Amount
                                                Paid</label>
                                            <input type="number" name="amountPaid" class="form-control payment-details"
                                                id="amountPaid" value="{{ $transaction['amountPaid'] }}" required>
                                        </div>
                                    @else
                                        <div class="mb-3">
                                            <label for="amountPaid" class="form-label payment-label required">Amount to
                                                pay</label>
                                            <input type="number" name="amountPaid" class="form-control payment-details"
                                                id="amountPaid" value="{{ $transaction['totalPrice'] }}" required>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label for="accumulatedMasayaPoints"
                                            class="form-label payment-label required">Accumulated Masaya Points</label>
                                        <input type="number" name="accumulatedMasayaPoints"
                                            class="form-control payment-details" id="accumulatedMasayaPoints"
                                            value="{{ $transaction['accumulatedMasayaPoints'] }}" required readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="transactionStatusId" class="form-label required">Payment
                                            Status</label>
                                        <select name="transactionStatusId" id="transactionStatusId" class="form-control"
                                            required>
                                            @foreach ($transactionStatuses as $status)
                                                @if ($status['id'] != $likes)
                                                    {{-- remove add to likes --}}
                                                    @if (
                                                        $transaction['transactionStatusId'] == $paid ||
                                                            $transaction['transactionStatusId'] == $cancelled ||
                                                            $transaction['transactionStatusId'] == $cancelledByMasaya)
                                                        {{-- paid transactions can either be cancelled, cancelled by masyaa or used --}}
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
                                                        {{-- cart and unpaid only --}}
                                                        @if ($status['id'] == $cart || $status['id'] == $unpaid || $status['id'] == $paid)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @elseif($transaction['transactionStatusId'] == $used)
                                                        {{-- cart and unpaid only --}}
                                                        @if ($status['id'] == $earn || $status['id'] == $used || $status['id'] == $forfeited)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @else
                                                        @if ($status['id'] == $earn || $status['id'] == $forfeited)
                                                            <option value="{{ $status['id'] }}"
                                                                @if ($status['id'] == $transaction['transactionStatusId']) {{ 'selected' }} @endif>
                                                                {{ $status['transactionStatus'] }}</option>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="transactionStatusId" class="form-label required">Booking
                                            Status</label>
                                        <select name="transactionStatusId" id="transactionStatusId" class="form-control"
                                            required>
                                            <option value="">Booked</option>
                                            <option value="">Cancelled</option>
                                            <option value="">Pending</option>
                                            {{-- @foreach ($bookingStatus as $status)
                                                    <option value="{{ $status['id'] }}">{{ $status['name'] }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>

                                    <h6 class="pt-4 text-primary">Guest Information</h6>
                                    @php
                                        $fullName = $transaction['guest_information'][0]['fullName'] ?? '';

                                        // Split full name into parts
                                        $nameParts = explode(' ', trim($fullName));

                                        // Get first and last names safely
                                        $firstName = $nameParts[0] ?? '';
                                        $lastName = isset($nameParts[1])
                                            ? implode(' ', array_slice($nameParts, 1)) // handles multiple words
                                            : '';
                                    @endphp
                                    <div class="mb-3">
                                        <label for="firstName" class="form-label guest-label required">First Name</label>
                                        <input type="text" name="firstName" class="form-control guest-information"
                                            id="firstName" value="{{ isset($firstName) ? $firstName : '' }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="lastName" class="form-label guest-label required">Last Name</label>
                                        <input type="text" name="lastName" class="form-control guest-information"
                                            id="lastName" value="{{ isset($lastName) ? $lastName : '' }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="mobileNo" class="form-label guest-label required">Mobile No</label>
                                        <input type="text" name="mobileNo" class="form-control guest-information"
                                            id="mobileNo"
                                            value="{{ $transaction['guest_information'] == null ? '' : $transaction['guest_information'][0]['mobileNo'] }}"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label guest-label required">Email</label>
                                        <input type="email" name="email" class="form-control guest-information"
                                            id="email"
                                            value="{{ $transaction['guest_information'] == null ? '' : $transaction['guest_information'][0]['email'] }}"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="specialRequest" class="form-label">Special Request</label>
                                        <textarea name="specialRequest" id="specialRequest" cols="30" rows="3" class="form-control">{{ $transaction['specialRequest'] }}</textarea>
                                    </div>

                                    <h6 class="pt-4 text-primary">Transaction Details</h6>
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label quantity-label required">Quantity</label>
                                        <input type="number" name="quantity" class="form-control transaction-details"
                                            id="quantity"
                                            value="{{ data_get($voucher, 'quantity', 0) >= data_get($transaction, 'transaction_deal.0.transaction_travel_package_detail.0.count', 0) ? data_get($transaction, 'transaction_deal.0.transaction_travel_package_detail.0.count', 0) : data_get($voucher, 'quantity', 0) }}"
                                            max="{{ data_get($voucher, 'quantity', 9999) }}" min="1"
                                            title="Maximum availability is: {{ data_get($voucher, 'quantity', 'N/A') }}"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="orderDate" class="form-label transaction-label required">Order /
                                            Booking Date</label>
                                        <input type="date" name="orderDate" class="form-control transaction-details"
                                            id="orderDate" value="{{ $transaction['orderDate'] }}" required>
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="cancelledDate"
                                            class="form-label cancellation-label required">Cancellation Date</label>
                                        <input type="date" name="cancelledDate"
                                            class="form-control cancellation-details" id="cancelledDate"
                                            value="{{ $transaction['cancelledDate'] }}">
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="reasonForCancellation"
                                            class="form-label cancellation-label required">Reason for Cancellation</label>
                                        <textarea name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="3"
                                            class="form-control cancellation-details">{{ $transaction['reasonForCancellation'] }}</textarea>
                                    </div>

                                    {{-- <div class="mb-3">
                                        <input type="checkbox" name="isEmailEnabled" id="isEmailEnabled"> <span class="text-warning">Send notification email to customer and hotel?</span>
                                    </div> --}}

                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/transaction/travelPackage" class="btn btn-primary w-100 mb-2"
                                                type="button">Back</a>
                                        </div>
                                        {{-- <div class="col-md-3 offset-md-6">
                                            <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                                        </div> --}}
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

            if (transactionStatus == cart || transactionStatus == unpaid) {
                if (status == cart || status == unpaid) {
                    $('.transaction-details, .payment-details, .cancellation-details, .guest-information').attr('required',
                        false)
                    $('.transaction-details, .payment-details, .cancellation-details').attr('disabled', true)
                    $('.transaction-label, .payment-label, .cancellation-label').removeClass('required')
                    $("#accumulatedMasayaPoints").val(0)
                    $('#quantity').attr('disabled', false)
                } else {
                    $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                    $('.transaction-details, .payment-details').attr('disabled', false)
                    $('.transaction-label, .payment-label').addClass('required')
                    $('#accumulatedMasayaPoints').attr('readonly', true)
                    computeAmountToPay();
                }
            } else if (transactionStatus == paid || transactionStatus == used || transactionStatus === earn) {
                $('.transaction-details, .payment-details, .cancellation-details').attr('readonly', true)
                $('#currency, #paymentMethod').attr('disabled', true)

                $('.cancellation-div').attr('hidden', true)
                $('.cancellation-details').attr('required', false)
                if (transactionStatus == paid) {
                    $("#accumulatedMasayaPoints").val(0)
                }

                if (transactionStatus == earn) {
                    $('.guest-information').attr('readonly', true)
                    $('#currency, #paymentMethod, #btnSubmit, #specialRequest').attr('disabled', true)
                }
                if (status == cancelledByMasaya || status == cancelled) {
                    $('.cancellation-div').attr('hidden', false)
                    $('.cancellation-details').attr('required', true)
                    $('.cancellation-details').attr('readonly', false)
                } else if (status == used || status == earn) {
                    computeMasayaPoints()
                }
            } else if (transactionStatus == cancelled || transactionStatus == cancelledByMasaya) {
                $('.transaction-details, .payment-details').attr('readonly', true)
                $('#currency, #paymentMethod').attr('disabled', true)

                $('.cancellation-div').attr('hidden', false)
                $('.cancellation-details').attr('required', true)
                $('#accumulatedMasayaPoints').attr('readonly', true)
                $("#accumulatedMasayaPoints").val(0)

                if (status == paid || status == used) {
                    $('.cancellation-div').attr('hidden', true)
                    $('.cancellation-details').attr('required', false)
                    if (amountPaid == null) {
                        $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                        $('.transaction-details, .payment-details').attr('readonly', false)
                        $('.transaction-label, .payment-label').addClass('required')
                        $('#currency, #paymentMethod').attr('disabled', false)
                        computeAmountToPay();
                    }
                }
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
            var masayaPoints = 0
            var amountToPay = 0;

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
