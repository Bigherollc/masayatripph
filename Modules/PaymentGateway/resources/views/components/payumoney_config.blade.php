<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <input type="hidden" name="name" value="PayUMoney">

        <div class="col-lg-2 mt-20 mb-30">
            <input type="hidden" name="method_type" value="PAYU_MONEY">

            <input type="hidden" name="types[]" value="PAYU_MONEY_MODE">
            <div class="input-effect">
                <div class="text-left float-left">
                    <input type="radio" name="PAYU_MONEY_MODE" @if (env("PAYU_MONEY_MODE")=="TEST_MODE" ) checked @endif
                    id="PAYU_MONEY_MODE_mode_check_1" value="TEST_MODE" class="common-radio relationButton read-only-input">
                    <label for="PAYU_MONEY_MODE_mode_check_1">Test Mode</label>
                </div>
            </div>
        </div>
        <div class="col-lg-2 mt-20 mb-30">
            <div class="input-effect">
                <div class="text-left float-left">
                    <input type="radio" name="PAYU_MONEY_MODE" id="PAYU_MONEY_MODE_live_mode_check_1" @if (env("PAYU_MONEY_MODE")=="LIVE_MODE" ) checked @endif value="LIVE_MODE" class="common-radio relationButton read-only-input">
                    <label for="PAYU_MONEY_MODE_live_mode_check_1">Live Mode</label>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYU_MONEY_KEY">
                <label class="primary_input_label" for="">PayUMoney Key</label>
                <input name="PAYU_MONEY_KEY" class="primary_input_field" value="{{ env('PAYU_MONEY_KEY') }}"
                       placeholder="PayUMoney Key" type="text">
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYU_MONEY_SALT">
                <label class="primary_input_label" for="">PayUMoney Salt</label>
                <input name="PAYU_MONEY_SALT" class="primary_input_field" value="{{ env('PAYU_MONEY_SALT') }}"
                       placeholder="PayUMoney Salt" type="text">
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYU_MONEY_AUTH">
                <label class="primary_input_label" for="">PayUMoney Auth</label>
                <input name="PAYU_MONEY_AUTH" class="primary_input_field" value="{{ env('PAYU_MONEY_AUTH') }}"
                       placeholder="PayUMoney Auth" type="text">
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166 PX)</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="logoPayUmoney_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoPayUmoney">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoPayUmoney" data-preview="logoPayUmoneyDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'PayUMoney')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'PayUMoney')->first()->logo)
                    <img id="logoPayUmoneyDiv" class=""
                         src="{{ $gateway_activations->where('method', 'PayUMoney')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoPayUmoneyDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i>Update</button>
        </div>
    </div>
</form>
