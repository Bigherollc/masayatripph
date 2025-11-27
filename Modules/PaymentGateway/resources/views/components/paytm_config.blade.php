<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="method_type" value="PAYTM">

                <input type="hidden" name="types[]" value="PAYTM_ENVIRONMENT">
                <label class="primary_input_label" for="">Paytm Environment</label>
                <input name="PAYTM_ENVIRONMENT" class="primary_input_field" value="{{ env('PAYTM_ENVIRONMENT') }}"
                       placeholder="Paytm Environment" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <input type="hidden" name="name" value="Paytm">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYTM_MERCHANT_ID">
                <label class="primary_input_label" for="">Merchant ID</label>
                <input name="PAYTM_MERCHANT_ID" class="primary_input_field" value="{{ env('PAYTM_MERCHANT_ID') }}"
                       placeholder="Merchant ID" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYTM_MERCHANT_WEBSITE">
                <label class="primary_input_label" for="">Merchant Website</label>
                <input name="PAYTM_MERCHANT_WEBSITE" class="primary_input_field"
                       value="{{ env('PAYTM_MERCHANT_WEBSITE') }}"
                       placeholder="Merchant Website" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYTM_MERCHANT_KEY">
                <label class="primary_input_label" for="">Merchant Key</label>
                <input name="PAYTM_MERCHANT_KEY" class="primary_input_field" value="{{ env('PAYTM_MERCHANT_KEY') }}"
                       placeholder="Merchant Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYTM_CHANNEL">
                <label class="primary_input_label" for="">Paytm Channel</label>
                <input name="PAYTM_CHANNEL" class="primary_input_field" value="{{ env('PAYTM_CHANNEL') }}"
                       placeholder="Paytm Channel" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYTM_INDUSTRY_TYPE">
                <label class="primary_input_label" for="">Paytm Industry Type</label>
                <input name="PAYTM_INDUSTRY_TYPE" class="primary_input_field" value="{{ env('PAYTM_INDUSTRY_TYPE') }}"
                       placeholder="Paytm Industry Type" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166 PX)</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="Paytm_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoPaytm">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoPaytm" data-preview="logoPaytmDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'PayTM')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'PayTM')->first()->logo)
                    <img id="logoPaytmDiv" class=""
                         src="{{ $gateway_activations->where('method', 'PayTM')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoPaytmDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i>Update</button>
        </div>
    </div>
</form>
