<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <input type="hidden" name="method_type" value="FLUTTERWAVE">

        <input type="hidden" name="name" value="FlutterWave">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="FLW_PUBLIC_KEY">
                <label class="primary_input_label" for="">Public Key</label>
                <input name="FLW_PUBLIC_KEY" class="primary_input_field" value="{{ env('FLW_PUBLIC_KEY') }}"
                       placeholder="Public Key" type="text">
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="FLW_SECRET_KEY">
                <label class="primary_input_label" for="">Secret Key</label>
                <input name="FLW_SECRET_KEY" class="primary_input_field" value="{{ env('FLW_SECRET_KEY') }}"
                       placeholder="Secret Key" type="text">
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="FLW_SECRET_HASH">
                <label class="primary_input_label" for="">Secret Hash</label>
                <input name="FLW_SECRET_HASH" class="primary_input_field" value="{{ env('FLW_SECRET_HASH') }}"
                       placeholder="Secret Hash" type="text">
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166)PX</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="logoFlutterWave_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoFlutterWave">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoFlutterWave" data-preview="logoFlutterWaveDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'FlutterWave')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'FlutterWave')->first()->logo)
                    <img id="logoFlutterWaveDiv" class=""
                         src="{{$gateway_activations->where('method', 'FlutterWave')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoFlutterWaveDiv" class="" src="{{ asset('backend/img/default.png') }}"
                         alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i> Update</button>
        </div>
        <div class="col-lg-12">
            <div class="alert alert-warning mt-30 text-center">
                Webhook URL: {{url('/')}}/flutterwave/callback
            </div>
        </div>
    </div>
</form>
