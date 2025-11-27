<?php
    $config = json_decode($activeGateways[$method]->paymentMethodCredentials->last()->credentials ?? '{}');

?>
<form action="<?php echo e(route('payment_gateway.configuration')); ?>" method="POST" enctype="multipart/form-data" class="payment_method_form">
    <?php echo csrf_field(); ?>
    <div class="row">
        <div class="col-lg-2 mt-20 mb-30">
            <input type="hidden" name="method_type" value="AIRWALLEX">

            <input type="hidden" name="types[]" value="AIRWALLEX_MODE">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="AIRWALLEX_MODE" <?php if(($config->AIRWALLEX_MODE ?? '') === "sandbox" ): ?> checked <?php endif; ?>
                        id="mode_check_1" value="sandbox" class="common-radio relationButton read-only-input">
                        <label for="mode_check_1">Sandbox</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 mt-20 mb-30">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="AIRWALLEX_MODE" id="live_mode_check_1" <?php if(($config->AIRWALLEX_MODE ?? '') === "live" ): ?> checked <?php endif; ?> value="live" class="common-radio relationButton read-only-input">
                        <label for="live_mode_check_1">Live</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="AIRWALLEX_CLIENT_ID">
                <label class="primary_input_label" for="">Airwallex Client ID</label>
                <input name="AIRWALLEX_CLIENT_ID" class="primary_input_field" value="<?php echo e($config->AIRWALLEX_CLIENT_ID ?? ''); ?>"
                       placeholder="Airwallex Client ID" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <input type="hidden" name="name" value="Airwallex">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="AIRWALLEX_CLIENT_SECRET">
                <label class="primary_input_label" for="">Airwallex API Key</label>
                <input name="AIRWALLEX_CLIENT_SECRET" class="primary_input_field" value="<?php echo e($config->AIRWALLEX_CLIENT_SECRET ?? ''); ?>"
                       placeholder="Airwallex Client Secret" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166)PX</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="thumbnail_image_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="paypal_logo">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="paypal_logo" data-preview="logoAirwallexdiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="<?php echo e($gateway_activations->where('method', 'Airwallex')->first()->id); ?>">
            <div class="logo_div">
                <!--[if BLOCK]><![endif]--><?php if($gateway_activations->where('method', 'Airwallex')->first()->logo): ?>
                    <img id="logoAirwallexdiv" class=""
                         src="<?php echo e($gateway_activations->where('method', 'Airwallex')->first()->paymentMethodLogo); ?>" alt="">
                <?php else: ?>
                    <img id="logoAirwallexdiv" class="" src="<?php echo e(asset('backend/img/default.png')); ?>" alt="">
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i> Update</button>
        </div>
    </div>
</form>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/PaymentGateway/resources/views/components/airwallex_config.blade.php ENDPATH**/ ?>