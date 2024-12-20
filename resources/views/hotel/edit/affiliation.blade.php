<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Affiliation</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="starRating" class="form-label required">Star Rating</label>
                    <select name="starRating" id="starRating" class="form-control required-field" required>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" @if($hotel['starRating'] == $i) {{ "selected" }} @endif>{{ $i }}</option>
                        @endfor
                    </select>
                    @error('starRating') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="contractExpiration" class="form-label required">Contract Expiration</label>
                    <input type="date" name="contractExpiration" class="form-control required-field" id="contractExpiration" value="{{ $hotel['contractExpiration'] }}" required>
                    @error('contractExpiration') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="contract" class="form-label required">Contract</label>
                    <input type="file" name="contract" class="form-control" id="contract" value="{{ old('contract') }}" onchange="showContractPreview(event)">
                </div>

                <div class="mb-3">
                    <input type="hidden" name="oldContract" class="form-control" id="oldContract" value="{{ $hotel['contract'] }}">
                </div>
                @if (session('response')!== NULL && session('response')['message'] == 'Error')
                    <small style="color: red">Did you upload new contract? Due to the errors encountered. We cannot save your recent upload. Please re-upload hotel contract.</small>
                @endif
                <div class="mb-3">
                    <label for="savedContract">Uploaded Contract</label>
                    <iframe src="{{ Storage::url($hotel['contract']) }}" frameborder="0" width="100%" height="400px" id="contractPreview"></iframe>
                </div>
                <div class="mb-3">
                    <label for="savedContract">Download Contract?</label><br>
                    <a href="/hotel/download/contract/{{Crypt::encryptString($hotel['id'])}}" class="btn btn-primary"><i class="fa fa-download"></i> Download Contract</a>
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="affiliationBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="affiliationNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>