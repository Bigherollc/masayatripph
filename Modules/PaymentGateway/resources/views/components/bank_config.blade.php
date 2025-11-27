<form action="{{ route('payment_gateway.configuration') }}" method="POST" enctype="multipart/form-data" class="payment_method_form">
    @csrf
    <div class="row">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="method_type" value="BANK">

                <input type="hidden" name="types[]" value="BANK_NAME">
                <label class="primary_input_label" for="">Bank Name</label>
                <input name="BANK_NAME" class="primary_input_field" value="{{ env('BANK_NAME') }}" placeholder="Bank Name" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="BRANCH_NAME">
                <label class="primary_input_label" for="">Branch Name</label>
                <input name="BRANCH_NAME" class="primary_input_field" value="{{ env('BRANCH_NAME') }}" placeholder="Branch Name" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <input type="hidden" name="name" value="Bank Payment">
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="ACCOUNT_NUMBER">
                <label class="primary_input_label" for="">Account Number</label>
                <input name="ACCOUNT_NUMBER" class="primary_input_field" value="{{ env('ACCOUNT_NUMBER') }}" placeholder="Account Number" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="primary_input mb-25">
                <input type="hidden" name="types[]" value="ACCOUNT_HOLDER">
                <label class="primary_input_label" for="">Account Holder</label>
                <input name="ACCOUNT_HOLDER" class="primary_input_field" value="{{ env('ACCOUNT_HOLDER') }}" placeholder="Account Holder" type="text">
                <span class="text-danger" id="edit_name_error"></span>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="primary_input mb-25">
                <label class="primary_input_label" for="">Gateway Logo (400x166)PX</label>
                <div class="primary_file_uploader">
                    <input class="primary-input" type="text" id="bank_image_file" placeholder="Gateway Logo" readonly="" />
                    <button class="" type="button">
                        <label class="primary-btn small fix-gr-bg" for="logobank">Browse</label>
                        <input type="file" class="d-none file-input" name="logo" id="logobank" data-preview="BankImgDiv/>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <input type="hidden" name="id" value="{{ $gateway_activations->where('method', 'Bank Payment')->first()->id }}">
            <div class="logo_div">
                @if ($gateway_activations->where('method', 'Bank Payment')->first()->logo)
                    <img id="BankImgDiv" class="" src="{{ $gateway_activations->where('method', 'Bank Payment')->first()->paymentMethodLogo }}" alt="">
                @else
                    <img id="BankImgDiv" class="" src="{{ asset('backend/img/default.png') }}" alt="">
                @endif
            </div>
        </div>
        <div class="col-lg-12 text-center">
            <button class="primary_btn_2 mt-2"><i class="ti-check"></i> Update</button>
        </div>
    </div>
</form>
