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
                <label for="deadline" class="mt-2 mb-2 required">Number of days allowed to cancel <span
                        class="text-danger">*</span></label>
                <input type="number" wire:model.live="daysToCancel" name="daysToCancel"
                    class="form-control required-field" placeholder="" required value="{{ old('daysToCancel') }}">
                <div>
                    @error('daysToCancel')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Cancellation Fee --}}
                <label for="cancellation" class="mt-2 mb-2 required">Cancellation Fee Policy <span
                        class="text-danger">*</span></label><br>
                <input type="checkbox" wire:model.live="isWithCancellationFee" name="isWithCancellationFee"
                    class="cancellation" required @if (old('isWithCancellationFee') == 1) {{ 'checked' }} @endif> With
                Cancellation Fee
                @if ($isWithCancellationFee)
                    <input type="text" wire:model.live="cancellationFee" name="cancellationFee" id="cancellationFee"
                        class="form-control mt-2 mb-2" placeholder="Cancellation Fee (in percentage)" max="100"
                        value="{{ !empty(old('cancellationFee')) ? old('cancellationFee') : '0' }}">
                @endif
                <div>
                    @error('isWithCancellationFee')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                    @error('cancellationFee')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                {{-- Refund policy --}}
                <label for="refundable" class="mt-2 mb-2 required">Refund Policy <span
                        class="text-danger">*</span></label><br>
                <input type="checkbox" wire:model.live="isRefundable" name="isRefundable" class="refundable" required
                    @if (old('isRefundable') == 1) {{ 'checked' }} @endif> Refundable
                @if ($isRefundable)
                    <input type="text" wire:model.live="refund" name="refund" id="refund"
                        class="form-control mt-2 mb-2" placeholder="Refundable (in percentage)" max="100"
                        value="{{ !empty(old('refund')) ? old('refund') : '0' }}"><br>
                @endif
                <div>
                    @error('isRefundable')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                    @error('refund')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                <label for="policy">Policy</label>
                <div wire:ignore>
                    <div id="editor-policy" style="height: 400px;">
                        {!! $policy ?? '' !!}
                    </div>
                    <input type="hidden" name="policy" id="policy" wire:model="policy">
                </div>
                @error('policy')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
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
                <div wire:ignore>
                    <div id="editor-termsAndConditions" style="height: 400px;">
                        {!! $termsAndConditions ?? '' !!}
                    </div>
                    <input type="hidden" name="termsAndConditions" id="termsAndConditions"
                        wire:model="termsAndConditions">
                </div>
                @error('termsAndConditions')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button wire:loading.attr="disableda" wire:click="back" class="btn btn-primary m-1"> <i
                            class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button wire:loading.attr="disabled" wire:click="next"
                        class="btn btn-success m-1"><span>Next</span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
