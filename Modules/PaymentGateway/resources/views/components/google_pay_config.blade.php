<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <div class="col-lg-2 mt-20 mb-30">
            <input type="hidden" name="method_type" value="GOOGLE_PAY">

            <input type="hidden" name="types[]" value="GOOGLE_PAY_ENVIRONMENT">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="GOOGLE_PAY_ENVIRONMENT" @if (env("GOOGLE_PAY_ENVIRONMENT") == "TEST") checked @endif id="mode_check_5" value="TEST" class="common-radio relationButton read-only-input">
                        <label for="mode_check_5">Test</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 mt-20 mb-30">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="GOOGLE_PAY_ENVIRONMENT" id="live_mode_check_6" @if (env("GOOGLE_PAY_ENVIRONMENT") == "PRODUCTION") checked @endif value="PRODUCTION" class="common-radio relationButton read-only-input">
                        <label for="live_mode_check_6">Live</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="GOOGLE_PAY_GATEWAY">
                <label class="primary_input_label" for="">Gateway Name</label>
                <input name="GOOGLE_PAY_GATEWAY" class="primary_input_field" value="{{ env('GOOGLE_PAY_GATEWAY') }}" placeholder="Gateway Name" type="text">
            </div>
        </div>
        <input type="hidden" name="name" value="Google Pay">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="GOOGLE_PAY_MERCHANT_ID">
                <label class="primary_input_label" for="">Merchant ID</label>
                <input name="GOOGLE_PAY_MERCHANT_ID" class="primary_input_field" value="{{ env('GOOGLE_PAY_MERCHANT_ID') }}" placeholder="Merchant ID" type="text">
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="GOOGLE_PAY_MERCHANT_NAME">
                <label class="primary_input_label" for="">Merchant Name</label>
                <input name="GOOGLE_PAY_MERCHANT_NAME" class="primary_input_field" value="{{ env('GOOGLE_PAY_MERCHANT_NAME') }}" placeholder="Merchant Name" type="text">
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166 PX)</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="googlePay_file" placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logogooglePay">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logogooglePay" data-preview="logogooglePayDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ @$gateway_activations->where('method', 'Google Pay')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'Google Pay')->first()->logo)
                    <img id="logogooglePayDiv" class="" src="{{ @$gateway_activations->where('method', 'Google Pay')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logogooglePayDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i>Update</button>
        </div>
    </div>
</form>
