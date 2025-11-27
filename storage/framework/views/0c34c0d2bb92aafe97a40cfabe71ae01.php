<?php $__env->startSection('title', 'Edit Transaction'); ?>
<?php $__env->startSection('content'); ?>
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

                                
                                <?php if(session('response') !== null): ?>
                                    <?php if(session('response')['message'] != 'Error'): ?>
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            <?php echo e(session('response')['message']); ?>

                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                            <ul>
                                                <?php $__currentLoopData = session('response')['errors']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li> <?php echo e($error[0]); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                

                                <h4 class="header-title mt-0">Edit Transaction</h4>
                                <form autocomplete="off" action="/transaction/travelPackage/update/<?php echo e($transaction['id']); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="transactionNumber" value="<?php echo e($transaction['transactionNumber']); ?>" readonly>
                                    <div class="row pb-2">
                                        <div class="col-md-12">
                                            <h6>Transaction No.: <?php echo e($transaction['transactionNumber']); ?></h6>
                                            <table class="table">
                                                <tr>
                                                    <th colspan="2" class="text-primary">Booked By:</th>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p><i class="fa fa-user mr-2"></i><?php echo e(optional($transaction['user'])['firstName']); ?> <?php echo e(optional($transaction['user'])['lastName']); ?></p>
                                                        <p><i class="fa fa-phone mr-2"></i><?php echo e(optional($transaction['user'])['mobileNumber']); ?> </p>
                                                    <td>
                                                        <p><i class="fa fa-envelope mr-2"></i><?php echo e(optional($transaction['user'])['email']); ?>  </p>
                                                        <p>Masaya Points Balance: <?php echo e($userPoints); ?></p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th colspan="2" class="text-primary">Tour Booking Details</th>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <p><i class="fa fa-building mr-2"></i> <?php echo e(optional($travelPackage['merchant'])['merchantName']); ?></p>
                                                        <p><i class="fa fa-bell mr-2"></i><?php echo e(ucfirst($travelPackage['tourCategory'])); ?> <?php echo e(ucfirst($travelPackage['tourSubCategory'])); ?> - <?php echo e(strtoupper($travelPackage['touristCategory'])); ?></p>
                                                        <p><i class="fa fa-camera-retro mr-2"></i><?php echo e($voucher['voucherName']); ?> <small>See details <a target="_blank" href="/travelPackage/<?php echo e($travelPackage['tourCategory']); ?>/<?php echo e($travelPackage['tourSubCategory']); ?>/<?php echo e($travelPackage['touristCategory']); ?>/edit/<?php echo e(Crypt::encryptString($travelPackage['id'])); ?>">here.</a></small></p>
                                                    <td>
                                                        <p><i class="fa fa-bullseye mr-2"></i> <?php echo e($transaction['transaction_deal'][0]['transaction_travel_package_detail'][0]['desiredDate'] != null ? date('M d, Y', strtotime($transaction['transaction_deal'][0]['transaction_travel_package_detail'][0]['desiredDate'] )) : '--'); ?></p>
                                                        <p><i class="fa fa-calendar mr-2"></i><?php echo e(date('M d', strtotime($voucher['validFrom'] ))); ?> to  <?php echo e(date('M d, Y', strtotime($voucher['validUntil'] ))); ?></p></td>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>

                                    <h6 class="pt-4 text-primary">Payment Details</h6>

                                    <div class="mb-3">
                                        <label for="paymentReferenceNo" class="form-label payment-label required">Payment Reference No.</label>
                                        <input type="text" name="paymentReferenceNo" class="form-control payment-details" id="paymentReferenceNo" value="<?php echo e($transaction['paymentReferenceNo']); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="paymentMethod" class="form-label payment-label required">Payment Method</label>
                                        <select name="paymentMethod" id="paymentMethod" class="form-control payment-details" required>
                                            <option value="<?php echo e($transaction['paymentMethod']); ?>" <?php echo e($transaction['paymentMethod'] != null ? 'selected' : ''); ?>><?php echo e($transaction['paymentMethod']); ?></option>
                                            <option value="Paymaya" <?php echo e($transaction['paymentMethod'] == 'Paymaya' ? 'selected' : ''); ?>>Paymaya</option>
                                            <option value="Masaya Points" class="masayaOption" <?php echo e($transaction['paymentMethod'] == 'Masaya Points' ? 'selected' : ''); ?><?php echo e($userPoints == 0 || $userPoints < $masayaPoints ? 'hidden' : ''); ?>>Masaya Points</option>
                                            <option value="Epic Points" <?php echo e($transaction['paymentMethod'] == 'Epic Points' ? 'selected' : ''); ?>>Epic Points</option>
                                        </select>
                                    </div>
                                    <input type="hidden" name="paymentMethodValue" id="paymentMethodValue" value="<?php echo e($transaction['paymentMethod']); ?>">

                                    <div class="mb-3">
                                        <label for="currency" class="form-label payment-label required">Currency</label>
                                        <select name="currency" id="currency" class="form-control payment-details" required>
                                            <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($currency); ?>"><?php echo e($currency); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <option value="MP" class="masayaOption" <?php echo e($userPoints == 0 || $userPoints < $masayaPoints ? 'hidden' : ''); ?>>Masaya Points</option>
                                            <option value="EP">Epic Points</option>
                                        </select>
                                    </div>
                                    <input type="hidden" name="currencyValue" id="currencyValue" value="<?php echo e($transaction['currency']); ?>">

                                    <?php if($transaction['amountPaid'] != null): ?>
                                    <div class="mb-3">
                                        <label for="amountPaid" class="form-label payment-label required">Amount Paid</label>
                                        <input type="number" name="amountPaid" class="form-control payment-details" id="amountPaid" value="<?php echo e($transaction['amountPaid']); ?>" required>
                                    </div>
                                    <?php else: ?>
                                    <div class="mb-3">
                                        <label for="amountPaid" class="form-label payment-label required">Amount to pay</label>
                                        <input type="number" name="amountPaid" class="form-control payment-details" id="amountPaid" value="<?php echo e($transaction['totalPrice']); ?>" required>
                                    </div>
                                    <?php endif; ?>

                                    <div class="mb-3">
                                        <label for="accumulatedMasayaPoints" class="form-label payment-label required">Accumulated Masaya Points</label>
                                        <input type="number" name="accumulatedMasayaPoints" class="form-control payment-details" id="accumulatedMasayaPoints" value="<?php echo e($transaction['accumulatedMasayaPoints']); ?>" required readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="transactionStatusId" class="form-label required">Payment Status</label>
                                        <select name="transactionStatusId" id="transactionStatusId" class="form-control" required>
                                            <?php $__currentLoopData = $transactionStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($status['id'] != $likes): ?>  
                                                    <?php if($transaction['transactionStatusId'] == $paid || $transaction['transactionStatusId'] == $cancelled || $transaction['transactionStatusId'] == $cancelledByMasaya): ?>
                                                        
                                                        <?php if($status['id'] == $cancelled || $status['id'] == $cancelledByMasaya || $status['id'] == $used || $status['id'] == $paid): ?>
                                                            <option value="<?php echo e($status['id']); ?>" <?php if($status['id'] == $transaction['transactionStatusId']): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($status['transactionStatus']); ?></option>
                                                        <?php endif; ?>
                                                    <?php elseif($transaction['transactionStatusId'] == $cart || $transaction['transactionStatusId'] == $unpaid): ?>
                                                        
                                                        <?php if($status['id'] == $cart || $status['id'] == $unpaid || $status['id'] == $paid): ?>
                                                            <option value="<?php echo e($status['id']); ?>" <?php if($status['id'] == $transaction['transactionStatusId']): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($status['transactionStatus']); ?></option>
                                                        <?php endif; ?>

                                                    <?php elseif($transaction['transactionStatusId'] == $used): ?>
                                                        
                                                        <?php if($status['id'] == $earn || $status['id'] == $used || $status['id'] == $forfeited): ?>
                                                            <option value="<?php echo e($status['id']); ?>" <?php if($status['id'] == $transaction['transactionStatusId']): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($status['transactionStatus']); ?></option>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <?php if($status['id'] == $earn || $status['id'] == $forfeited): ?>
                                                            <option value="<?php echo e($status['id']); ?>" <?php if($status['id'] == $transaction['transactionStatusId']): ?> <?php echo e("selected"); ?> <?php endif; ?>><?php echo e($status['transactionStatus']); ?></option>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="transactionStatusId" class="form-label required">Booking Status</label>
                                        <select name="transactionStatusId" id="transactionStatusId" class="form-control" required>
                                            <option value="">Booked</option>
                                            <option value="">Cancelled</option>
                                            <option value="">Pending</option>
                                            
                                        </select>
                                    </div>

                                    <h6 class="pt-4 text-primary">Guest Information</h6>
                                    <?php
                                        $fullName = $transaction['guest_information'][0]['fullName'] ?? '';

                                        // Split full name into parts
                                        $nameParts = explode(' ', trim($fullName));

                                        // Get first and last names safely
                                        $firstName = $nameParts[0] ?? '';
                                        $lastName = isset($nameParts[1])
                                            ? implode(' ', array_slice($nameParts, 1)) // handles multiple words
                                            : '';
                                    ?>
                                    <div class="mb-3">
                                        <label for="firstName" class="form-label guest-label required">First Name</label>
                                        <input
                                            type="text"
                                            name="firstName"
                                            class="form-control guest-information"
                                            id="firstName"
                                            value="<?php echo e(isset($firstName) ? $firstName : ''); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="lastName" class="form-label guest-label required">Last Name</label>
                                        <input
                                            type="text"
                                            name="lastName"
                                            class="form-control guest-information"
                                            id="lastName"
                                            value="<?php echo e(isset($lastName) ? $lastName : ''); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="mobileNo" class="form-label guest-label required">Mobile No</label>
                                        <input type="text" name="mobileNo" class="form-control guest-information" id="mobileNo" value="<?php echo e($transaction['guest_information'] == null ? '' : $transaction['guest_information'][0]['mobileNo']); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label guest-label required">Email</label>
                                        <input type="email" name="email" class="form-control guest-information" id="email" value="<?php echo e($transaction['guest_information'] == null ? '' : $transaction['guest_information'][0]['email']); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="specialRequest" class="form-label">Special Request</label>
                                        <textarea name="specialRequest" id="specialRequest" cols="30" rows="3" class="form-control"><?php echo e($transaction['specialRequest']); ?></textarea>
                                    </div>

                                    <h6 class="pt-4 text-primary">Transaction Details</h6>
                                    <div class="mb-3">
                                        <label for="quantity" class="form-label quantity-label required">Quantity</label>
                                        <input type="number" name="quantity" class="form-control transaction-details" id="quantity" value="<?php echo e($voucher['quantity'] >= $transaction['transaction_deal'][0]['transaction_travel_package_detail'][0]['count'] ? $transaction['transaction_deal'][0]['transaction_travel_package_detail'][0]['count'] : $voucher['quantity']); ?>" max="<?php echo e($voucher['quantity']); ?>" min="1" title="Maximum availability is: <?php echo e($voucher['quantity']); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="orderDate" class="form-label transaction-label required">Order / Booking Date</label>
                                        <input type="date" name="orderDate" class="form-control transaction-details" id="orderDate" value="<?php echo e($transaction['orderDate']); ?>" required>
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="cancelledDate" class="form-label cancellation-label required">Cancellation Date</label>
                                        <input type="date" name="cancelledDate" class="form-control cancellation-details" id="cancelledDate" value="<?php echo e($transaction['cancelledDate']); ?>">
                                    </div>

                                    <div class="mb-3 cancellation-div">
                                        <label for="reasonForCancellation" class="form-label cancellation-label required">Reason for Cancellation</label>
                                        <textarea name="reasonForCancellation" id="reasonForCancellation" cols="30" rows="3" class="form-control cancellation-details"><?php echo e($transaction['reasonForCancellation']); ?></textarea>
                                    </div>

                                    

                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/transaction/travelPackage" class="btn btn-primary w-100 mb-2" type="button">Back</a>
                                        </div>
                                        
                                    </div>
                                </form>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customPageJS'); ?>
<script>
    const cancelled = "<?php echo $cancelled; ?>";
    const cancelledByMasaya = "<?php echo $cancelledByMasaya; ?>";
    const cart = "<?php echo $cart; ?>";
    const unpaid = "<?php echo $unpaid; ?>";
    const used = "<?php echo $used; ?>";
    const earn = "<?php echo $earn; ?>";
    const paid = "<?php echo $paid; ?>";
    const transactionStatus = "<?php echo $transaction['transactionStatusId']; ?>";
    const userPoints = parseFloat("<?php echo $userPoints ?>")
    const amountPaid = "<?php echo $transaction['amountPaid'] ?>"

    $(document).ready(function(){
        changeStatus()
        changeMethod()
    })

    $('#transactionStatusId').on('change', function(){
       changeStatus()
    })

    function changeStatus(){
        var status = $('#transactionStatusId').val();

        $('.cancellation-div').attr('hidden', true)

        if(transactionStatus == cart || transactionStatus == unpaid){
            if(status == cart || status == unpaid){
                $('.transaction-details, .payment-details, .cancellation-details, .guest-information').attr('required', false)
                $('.transaction-details, .payment-details, .cancellation-details').attr('disabled', true)
                $('.transaction-label, .payment-label, .cancellation-label').removeClass('required')
                $("#accumulatedMasayaPoints").val(0)
                $('#quantity').attr('disabled', false)
            }  else {
                $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                $('.transaction-details, .payment-details').attr('disabled', false)
                $('.transaction-label, .payment-label').addClass('required')
                $('#accumulatedMasayaPoints').attr('readonly', true)
                computeAmountToPay();
            }
        }
        else if(transactionStatus == paid || transactionStatus == used || transactionStatus === earn){
            $('.transaction-details, .payment-details, .cancellation-details').attr('readonly', true)
            $('#currency, #paymentMethod').attr('disabled', true)

            $('.cancellation-div').attr('hidden', true)
            $('.cancellation-details').attr('required', false)
            if(transactionStatus == paid){
                $("#accumulatedMasayaPoints").val(0)
            }

            if(transactionStatus == earn) {
                $('.guest-information').attr('readonly', true)
                $('#currency, #paymentMethod, #btnSubmit, #specialRequest').attr('disabled', true)
            }
            if(status == cancelledByMasaya || status == cancelled){
                $('.cancellation-div').attr('hidden', false)
                $('.cancellation-details').attr('required', true)
                $('.cancellation-details').attr('readonly', false)
            }else if(status == used || status == earn){
                computeMasayaPoints()
            }
        } else if(transactionStatus == cancelled || transactionStatus == cancelledByMasaya){
            $('.transaction-details, .payment-details').attr('readonly', true)
            $('#currency, #paymentMethod').attr('disabled', true)

            $('.cancellation-div').attr('hidden', false)
            $('.cancellation-details').attr('required', true)
            $('#accumulatedMasayaPoints').attr('readonly', true)
            $("#accumulatedMasayaPoints").val(0)

            if(status == paid || status == used) {
                $('.cancellation-div').attr('hidden', true)
                $('.cancellation-details').attr('required', false)
                if(amountPaid == null){
                    $('.transaction-details, .payment-details, .guest-information').attr('required', true)
                    $('.transaction-details, .payment-details').attr('readonly', false)
                    $('.transaction-label, .payment-label').addClass('required')
                    $('#currency, #paymentMethod').attr('disabled', false)
                    computeAmountToPay();
                }
            }
        }
    }

    function computeMasayaPoints(){
        var method = $('#paymentMethod').val()
        var status = $('#transactionStatusId').val();

        if(method != "Masaya Points" && (status == used || status == earn)){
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

        // change if not yet paid
        if(status == paid && transactionStatus != paid) {
            computeAmountToPay()
        }
        computeMasayaPoints()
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

        // change if not yet paid
        if(status == paid && transactionStatus != paid) {
            computeAmountToPay()
        }

        computeMasayaPoints()
    })

    $('#quantity').on('change', function(){
        var status = $('#transactionStatusId').val();
        computeAmountToPay()
    })

    function computeAmountToPay(){
        var count = $('#quantity').val()
        var currency = $('#currency').val()
        var paymentMethod = $('#paymentMethod').val()
        var unitPrice = "<?php echo $transaction['unitPrice'] ?>"
        var masayaPoints = 0
        var amountToPay = 0;

        $('.masayaOption').attr('hidden', userPoints < (masayaPoints * count))

        if(paymentMethod == 'Masaya Points'){
            amountToPay = masayaPoints * count
            if(userPoints < amountToPay){
                alert('Insufficient Masaya Point Balance.')
                $('.masayaOption').attr('hidden', true)
                $('#amountPaid').val("")
            }
            else{
                $('.masayaOption').attr('hidden', false)
                $('#amountPaid').val(amountToPay)
            }
        } else {
            amountToPay = unitPrice * count
            if(currency == 'PHP' || currency == 'EP'){
                $('#amountPaid').val(amountToPay)
            }else{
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/transaction/travelPackage/edit.blade.php ENDPATH**/ ?>