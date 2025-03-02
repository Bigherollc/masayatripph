<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Affiliation</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="starRating" class="form-label required">Star Rating <span class="text-danger">*</span></label>
                    <select wire:model.live="starRating" name="starRating" id="starRating" class="form-control required-field" required>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{$i}}"@if($i == old('starRating')) {{ "selected" }} @endif>{{ $i }}</option>
                        @endfor
                    </select>
                    @error('starRating') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="contractExpiration" class="form-label required">Contract Expiration <span class="text-danger">*</span></label>
                    <input wire:model.live="contractExpiration" type="date" name="contractExpiration" class="form-control required-field" id="contractExpiration" value="{{ old('contractExpiration') }}" required>
                    @error('contractExpiration') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="contract" class="form-label required">Contract <span class="text-danger">*</span></label>
                    <input wire:model="contract" type="file" name="contract" class="form-control required-field" id="contract" >
                    @error('contract') <small style="color:red">{{ $message }}</small><br> @enderror
                    @if (session('response')!== NULL && session('response')['message'] == 'Error')
                        <small style="color: red">Due to the errors encountered. We cannot save your recent upload. Please re-upload hotel contract.</small>
                    @endif
                </div>
{{--                <div class="mb-3">--}}
{{--                    <label for="savedContract">Contract Preview</label>--}}
{{--                    <iframe src="" frameborder="0" width="100%" height="400px" id="contractPreview"></iframe>--}}
{{--                </div>--}}
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button  wire:click="back" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button wire:click="next"  class="btn btn-success m-1"><span>Next</span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
