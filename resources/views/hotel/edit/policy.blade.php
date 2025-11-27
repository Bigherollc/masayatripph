
<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Cancellation Policy</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                {{-- <input type="text" name="title" class="form-control mt-2 mb-2" placeholder="Cancellation Policy"> --}}

                {{-- Deadline --}}
                <label for="deadline" class="mt-2 mb-2 required">Number of days allowed to cancel</label>
                <input type="number" name="daysToCancel" class="form-control required-field" value="{{!empty($hotel['cancellation']) ? $hotel['cancellation'][0]['daysToCancel'] : '0' }}" required>
                @error('daysToCancel') <small style="color:red">{{ $message }}</small> @enderror

                {{-- Cancellation Fee --}}
                <label for="cancellation" class="mt-2 mb-2 required">Cancellation Fee Policy</label><br>
                <input type="radio" name="isWithCancellationFee" class="cancellation" value="0" @if (!empty($hotel['cancellation']) && $hotel['cancellation'][0]['isWithCancellationFee'] == 0) {{ "checked" }} @endif required> Free Cancellation
                <input type="radio" name="isWithCancellationFee" class="cancellation" value="1" @if (!empty($hotel['cancellation']) && $hotel['cancellation'][0]['isWithCancellationFee'] == 1) {{ "checked" }} @endif required> With Cancellation Fee
                <input type="text" name="cancellationFee" id="cancellationFee" class="form-control mt-2 mb-2" placeholder="Cancellation Fee (in percentage)" max="100"  @if (!empty($hotel['cancellation']) && $hotel['cancellation'][0]['isWithCancellationFee'] == 0) {{ "readonly" }} @endif value="{{ !empty($hotel['cancellation']) ? $hotel['cancellation'][0]['cancellationFee'] : '0'}}">

                {{-- Refund policy --}}
                <label for="refundable" class="mt-2 mb-2 required">Refund Policy</label><br>
                <input type="radio" name="isRefundable" class="refundable"  value="0" @if (!empty($hotel['cancellation']) && $hotel['cancellation'][0]['isRefundable'] == 0) {{ "checked" }} @endif required> Non-Refundable
                <input type="radio" name="isRefundable" class="refundable"  value="1"  @if (!empty($hotel['cancellation']) && $hotel['cancellation'][0]['isRefundable'] == 1) {{ "checked" }} @endif required> Refundable
                <input type="text" name="refund" id="refund" class="form-control mt-2 mb-2" placeholder="Refundable (in percentage)" max="100"  @if (!empty($hotel['cancellation']) && $hotel['cancellation'][0]['isRefundable'] == 0) {{ "readonly" }} @endif value="{{ !empty($hotel['cancellation']) ? $hotel['cancellation'][0]['refund'] : '0' }}"><br>

                <label for="policy">Policy</label>
                @trix(\App\Models\CancellationPolicy::class, 'content')
                @error('policy') <small style="color:red">{{ $message }}</small> @enderror
            </div>
            {{-- <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="affiliationBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="affiliationNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div> --}}
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Terms and Conditions</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <label for="termsAndCondtions" class="required">Terms and Conditions</label>
                {{-- <label for="title" class="form-label required">Title</label>
                <input type="text" name="title" class="form-control mt-2 mb-2" placeholder="General Terms and Conditions" value="{{ !empty($hotel['terms_and_conditions']) ? $hotel['terms_and_conditions'][0]['title'] : '' }}"> --}}
                @trix(\App\Models\TermsAndConditions::class, 'content')
                @error('termsAndConditions') <small style="color:red">{{ $message }}</small> @enderror
              </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="policyBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="policyNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>