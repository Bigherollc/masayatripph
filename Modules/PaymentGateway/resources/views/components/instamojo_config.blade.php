<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="method_type" value="INSTAMOJO">

                <input type="hidden" name="types[]" value="IM_API_KEY">
                <label class="primary_input_label" for="">API Key</label>
                <input name="IM_API_KEY" class="primary_input_field" value="{{ env('IM_API_KEY') }}"
                       placeholder="API Key" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <input type="hidden" name="name" value="Instamojo">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="IM_AUTH_TOKEN">
                <label class="primary_input_label" for="">Auth Token</label>
                <input name="IM_AUTH_TOKEN" class="primary_input_field" value="{{ env('IM_AUTH_TOKEN') }}"
                       placeholder="Auth Token" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="IM_URL">
                <label class="primary_input_label" for="">Instamojo URL</label>
                <input name="IM_URL" class="primary_input_field" value="{{ env('IM_URL') }}"
                       placeholder="Instamojo URL" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166 PX)</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="Instamojo_file"
                           placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logoInstamojo">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logoInstamojo" data-preview="logoInstamojoDiv"/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'Instamojo')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'Instamojo')->first()->logo)
                    <img id="logoInstamojoDiv" class=""
                         src="{{ $gateway_activations->where('method', 'Instamojo')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="logoInstamojoDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i>Update</button>
        </div>
        <div class="col-lg-12">
            <div class="alert alert-warning mt-30 text-center">
                Live URL: https://www.instamojo.com/api/1.1/
            </div>
            <div class="alert alert-warning mt-30 text-center">
                Sandbox URL: https://test.instamojo.com/api/1.1/
            </div>
        </div>
    </div>
</form>
