@php
    $config = json_decode($activeGateways[$method]->paymentMethodCredentials->last()?->credentials);
@endphp

<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <div class="col-lg-2 mt-20 mb-30">
            <input type="hidden" name="method_type" value="STRIPE">

            <input type="hidden" name="types[]" value="STRIPE_MODE">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="STRIPE_MODE" @if (($config->STRIPE_MODE ?? '') === "sandbox") checked @endif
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
                        <input type="radio" name="STRIPE_MODE" id="live_mode_check_1" @if (($config->STRIPE_MODE ?? '') === "live") checked @endif value="live" class="common-radio relationButton read-only-input">
                        <label for="live_mode_check_1">Live</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="STRIPE_KEY">
                <label class="primary_input_label" for="">Stripe Public Key</label>
                <input name="STRIPE_KEY" class="primary_input_field" value="{{ ($config->STRIPE_KEY ?? '') }}"
                       placeholder="Stripe Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <input type="hidden" name="name" value="Stripe">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="STRIPE_SECRET">
                <label class="primary_input_label" for="">Stripe Secret Key</label>
                <input name="STRIPE_SECRET" class="primary_input_field" value="{{ ($config->STRIPE_SECRET ?? '') }}"
                       placeholder="Stripe Secret Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="STRIPE_WEB_HOOK">
                <label class="primary_input_label" for="">Stripe Webhook</label>
                <input name="STRIPE_WEB_HOOK" class="primary_input_field" value="{{ ($config->STRIPE_WEB_HOOK ?? '') }}"
                       placeholder="Stripe Secret Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="STRIPE_WEB_HOOK_SECRET">
                <label class="primary_input_label" for="">Stripe Webhook Secret</label>
                <input name="STRIPE_WEB_HOOK_SECRET" class="primary_input_field" value="{{ ($config->STRIPE_WEB_HOOK_SECRET ?? '') }}"
                       placeholder="Stripe Webhook Secret" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166)PX</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="logoStripe_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoStripe">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoStripe" data-preview="logoStripeDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'Stripe')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'Stripe')->first()->logo)
                    <img id="logoStripeDiv" class=""
                         src="{{ $gateway_activations->where('method', 'Stripe')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoStripeDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i> Update</button>
        </div>
    </div>
</form>
