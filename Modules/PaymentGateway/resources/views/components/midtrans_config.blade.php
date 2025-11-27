<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">

        <div class="col-lg-2 mt-20 mb-30">
            <input type="hidden" name="method_type" value="MIDTRANS">

            <input type="hidden" name="types[]" value="MIDTRANS_ENVIRONMENT">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="MIDTRANS_ENVIRONMENT" @if (env("MIDTRANS_ENVIRONMENT")=="sandbox" ) checked @endif
                        id="MIDTRANS_ENVIRONMENT_mode_check_1" value="sandbox" class="common-radio relationButton read-only-input">
                        <label for="MIDTRANS_ENVIRONMENT_mode_check_1">Sandbox</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 mt-20 mb-30">
            <div class="input-effect">
                <div class="input-effect">
                    <div class="text-left float-left">
                        <input type="radio" name="MIDTRANS_ENVIRONMENT" id="MIDTRANS_ENVIRONMENT_live_mode_check_1" @if (env("MIDTRANS_ENVIRONMENT")=="live" ) checked @endif value="live" class="common-radio relationButton read-only-input">
                        <label for="MIDTRANS_ENVIRONMENT_live_mode_check_1">Live</label>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" name="name" value="Midtrans">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="MIDTRANS_MERCHANT_KEY">
                <label class="primary_input_label" for="">Merchant Server Key</label>
                <input name="MIDTRANS_MERCHANT_KEY" class="primary_input_field" value="{{ env('MIDTRANS_MERCHANT_KEY') }}" placeholder="Merchant Server Key" type="text">
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="MIDTRANS_CLIENT_KEY">
                <label class="primary_input_label" for="">Merchant Client Key</label>
                <input name="MIDTRANS_CLIENT_KEY" class="primary_input_field" value="{{ env('MIDTRANS_CLIENT_KEY') }}" placeholder="Merchant Client Key" type="text">
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166 PX)</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="logoMidtrans_file" placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoMidtrans">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoMidtrans" data-preview="logoMidtransDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'Midtrans')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'Midtrans')->first()->logo)
                    <img id="logoMidtransDiv" class="" src="{{ $gateway_activations->where('method', 'Midtrans')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoMidtransDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i>Update</button>
        </div>
        <div class="col-lg-12">
            <div class="alert alert-warning mt-30 text-center">
                Success URL: {{ url('/') }}/midtrans-payment-success
            </div>
            <div class="alert alert-warning mt-30 text-center">
                Failed URL: {{ url('/') }}/midtrans-payment-failed
            </div>
        </div>
    </div>
</form>
