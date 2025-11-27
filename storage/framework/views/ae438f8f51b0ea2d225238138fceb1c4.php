<?php
    $activeGateways = $gateway_activations->where('active_status', 1)->keyBy('method');
    $methods = $activeGateways->where('id', '>', 2)->values();
    $firstMethod = optional($methods->first())->method;
    $paymentMethods = [
        'PayPal', 'Stripe', 'PayStack', 'RazorPay', 'PayTM', 'Instamojo', 'Midtrans', 'PayUMoney',
        'JazzCash', 'Google Pay', 'FlutterWave', 'Bank', 'Bkash', 'SslCommerz', 'Mercado Pago', 'Airwallex',
        'Cash On Delivery', 'Wallet - Masaya Points',
    ];
        $excludedMethods = ['Wallet - Masaya Points', 'Cash On Delivery'];

?>

<div>
    <div class="col-md-12 mb-20">
        <div class="box_header_right">
            <div class="float-none pos_tab_btn justify-content-start">
                <ul class="nav nav-pills mb-3" role="tablist">
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <!--[if BLOCK]><![endif]--><?php if(isset($activeGateways[$method])): ?>
                            <li class="nav-item mb-2">
                                <a class="nav-link rounded-pill <?php echo e($firstMethod === $method ? 'active show' : ''); ?>"
                                   href="#<?php echo e(str_replace(' ', '_', strtolower($method))); ?>Tab"
                                   role="tab" data-toggle="tab">
                                    <?php echo e($method); ?>

                                </a>
                            </li>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                </ul>
            </div>
        </div>
    </div>

    <div class="col-xl-12 pt-5">
        <div class="white_box_30px mb_30">
            <div class="tab-content">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(isset($activeGateways[$method]) && !in_array($method, $excludedMethods)): ?>
                        <div role="tabpanel" class="tab-pane fade <?php echo e($firstMethod === $method ? 'active show' : ''); ?>"
                             id="<?php echo e(str_replace(' ', '_', strtolower($method))); ?>Tab">
                            <div class="box_header common_table_header">
                                <div class="main-title d-md-flex">
                                    <h3 class="mb-0 mr-30 mb_xs_15px mb_sm_20px"><?php echo e($method); ?> Configuration</h3>
                                    <ul class="d-flex p-0">
                                        <div class="img_logo_div">
                                            <img src="<?php echo e($activeGateways[$method]->paymentMethodLogo ?? ''); ?>" alt="">
                                        </div>
                                    </ul>
                                </div>
                            </div>
                            <?php echo $__env->make("paymentgateway::components." . str_replace(' ', '_', strtolower($method)) . "_config", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/PaymentGateway/resources/views/livewire/payment-method-config-form.blade.php ENDPATH**/ ?>