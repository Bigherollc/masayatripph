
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
                <label for="deadline" class="mt-2 mb-2 required">Number of days allowed to cancel <span class="text-danger">*</span></label>
                <input type="number" name="daysToCancel" class="form-control required-field" placeholder="" required value="{{ old('daysToCancel') }}">
                @error('daysToCancel') <small style="color:red">{{ $message }}</small> @enderror

                {{-- Cancellation Fee --}}
                <label for="cancellation" class="mt-2 mb-2 required">Cancellation Fee Policy <span class="text-danger">*</span></label><br>
                <input type="radio" name="isWithCancellationFee" class="cancellation" value="0" required @if (old('isWithCancellationFee') == 0) {{ "checked" }} @endif> Free Cancellation
                <input type="radio" name="isWithCancellationFee" class="cancellation" value="1" required @if (old('isWithCancellationFee') == 1) {{ "checked" }} @endif> With Cancellation Fee
                <input type="text" name="cancellationFee" id="cancellationFee" class="form-control mt-2 mb-2" placeholder="Cancellation Fee (in percentage)" max="100" readonly value="{{ !empty(old('cancellationFee')) ? old('cancellationFee') : '0'  }}">

                {{-- Refund policy --}}
                <label for="refundable" class="mt-2 mb-2 required">Refund Policy <span class="text-danger">*</span></label><br>
                <input type="radio" name="isRefundable" class="refundable"  value="0" required @if (old('isRefundable') == 0) {{ "checked" }} @endif> Non-Refundable
                <input type="radio" name="isRefundable" class="refundable"  value="1" required @if (old('isRefundable') == 1) {{ "checked" }} @endif> Refundable
                <input type="text" name="refund" id="refund" class="form-control mt-2 mb-2" placeholder="Refundable (in percentage)" max="100" readonly value="{{ !empty(old('refund')) ? old('refund') : '0'  }}"><br>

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
                {{-- <input type="text" name="title" class="form-control mt-2 mb-2" placeholder="General Terms and Conditions" required value="{{ old('title') }}"> --}}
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
