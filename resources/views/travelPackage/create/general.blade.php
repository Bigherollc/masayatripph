    <div class="card p-2">
        <div class="card-body-main">
            <div class="row py-3">
                <div class="col-md-6">
                    <div class="pb-3">
                        <label for="merchantId" class="form-label required">Merchant</label>
                        <select class="form-control required-field" id="merchantId" name="merchantId" required>
                            <option hidden>Open this select menu</option>
                            @foreach ($merchants as $merchant)
                                <option value="{{ $merchant['id'] }}"
                                    @if (old('merchantId') == $merchant['id']) {{ 'selected' }} @endif>
                                    {{ $merchant['merchantName'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">Package Name</label>
                        <input type="text" name="voucherName" id="voucherName" class="form-control required-field"
                            value="{{ old('voucherName') }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="slug" class="form-label">Slug (Optional - Auto-generated if empty)</label>
                        <input type="text" name="slug" class="form-control" id="slug"
                            value="{{ old('slug') }}">
                        @error('slug')
                            <small style="color:red">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control required-field"
                            value="{{ old('quantity') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">No. of Pax</label>
                        <input type="number" name="noOfPax" id="noOfPax" class="form-control required-field"
                            value="{{ old('noOfPax') }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">Valid From</label>
                        <input type="date" name="validFrom" id="validFrom" class="form-control required-field"
                            value="{{ old('validFrom') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">Valid Until</label>
                        <input type="date" name="validUntil" id="validUntil" class="form-control required-field"
                            value="{{ old('validUntil') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">Price</label>
                        <input type="number" name="price" id="price" class="form-control required-field"
                            value="{{ old('price') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-6">
                        <label for="" class="form-label required">Masaya Points (Price)</label>
                        <input type="number" name="masayaPoints" id="masayaPoints" class="form-control required-field"
                            value="{{ old('masayaPoints') }}" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group mb-6">
                        <label for="image" class="form-label required">Tour Images</label>
                        <input type="file" name="image[]" id="image" class="form-control required-field"
                            value="{{ old('image') }}" required onchange="showPreview(event)" multiple
                            accept="image/*">
                    </div>
                </div>
                <div class="col-md-12 pb-3">
                    <table class="table table-bordered" id="tablePreviews" width="50%">
                        <tr>
                            <th width="10%">Primary Image</th>
                            <th width="50%">Image</th>
                        </tr>
                        <tr>
                            <td colspan="2" id="note">Preview Images will load here</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-12 pb-3">
                    <label for="" class="form-label required">Description</label>
                    @trix(\App\Models\Voucher::class, 'description')
                </div>
                <div class="col-md-12 pb-3">
                    <label for="" class="form-label required">Itinerary</label>
                    @trix(\App\Models\Voucher::class, 'itinerary')
                </div>
            </div>
        </div>
    </div>
