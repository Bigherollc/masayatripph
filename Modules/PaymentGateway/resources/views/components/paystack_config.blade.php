<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="method_type" value="PAYSTACK">

                <input type="hidden" name="types[]" value="PAYSTACK_MERCHANT_EMAIL">
                <label class="primary_input_label" for="">Paystack Merchant Email</label>
                <input name="PAYSTACK_MERCHANT_EMAIL" class="primary_input_field"
                       value="{{ env('PAYSTACK_MERCHANT_EMAIL') }}"
                       placeholder="Paystack Merchant Email" type="email">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYSTACK_KEY">
                <label class="primary_input_label" for="">Paystack Key</label>
                <input name="PAYSTACK_KEY" class="primary_input_field" value="{{ env('PAYSTACK_KEY') }}"
                       placeholder="Paystack Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <input type="hidden" name="name" value="Paystack">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYSTACK_SECRET">
                <label class="primary_input_label" for="">Paystack Secret Key</label>
                <input name="PAYSTACK_SECRET" class="primary_input_field" value="{{ env('PAYSTACK_SECRET') }}"
                       placeholder="Paystack Secret Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="PAYSTACK_PAYMENT_URL">
                <label class="primary_input_label" for="">Paystack Payment URL</label>
                <input name="PAYSTACK_PAYMENT_URL" class="primary_input_field" value="{{ env('PAYSTACK_PAYMENT_URL') }}"
                       placeholder="Paystack Payment URL" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166)PX</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="logoPaystack_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoPaystack">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoPaystack" data-preview="logoPaystackDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'PayStack')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'PayStack')->first()->logo)
                    <img id="logoPaystackDiv" class=""
                         src="{{ $gateway_activations->where('method', 'PayStack')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoPaystackDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i>Update</button>
        </div>
        <div class="col-lg-12">
            <div class="alert alert-warning mt-30 text-center">
                PAYSTACK PAYMENT URL: https://api.paystack.co
            </div>
            <div class="alert alert-warning mt-30 text-center">
                Callback URL: {{url('/')}}/paystack-redirect
            </div>
        </div>
    </div>
</form>
