<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="voucherName" class="form-label required">Voucher Name</label>
                    <input type="text" name="voucherName" id="voucherName" class="form-control" value="{{ old('voucherName') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <label for="merchantId" class="form-label required">Merchant</label>
                <select class="form-control" id="merchantId" name="merchantId" required>
                    @foreach ($merchants as $merchant)
                        <option value="{{ $merchant['id'] }}">{{ $merchant['merchantName'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validFrom" class="form-label required">Valid From</label>
                    <input type="date" name="validFrom" id="validFrom" class="form-control" value="{{ old('validFrom') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validUntil" class="form-label required">Valid Until</label>
                    <input type="date" name="validUntil" id="validUntil" class="form-control" value="{{ old('validUntil') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="noOfPax" class="form-label required">No. of Pax</label>
                    <input type="number" name="noOfPax" id="noOfPax" class="form-control" value="{{ old('noOfPax') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="quantity" class="form-label required">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price" class="form-label required">Price</label>
                    <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Masaya Points (Price)</label>
                    <input type="number" name="masayaPoints" id="masayaPoints" class="form-control required-field" value="{{ old('masayaPoints') }}" required>
                </div>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required">Description</label>
                @trix(\App\Models\Voucher::class, 'description')
            </div>
            <div class="col-md-12">
                <div class="form-group mb-6">
                    <label for="image" class="form-label required">Dining Images</label>
                    @if (old('image'))
                        @for ($ctr = 0; $ctr < count(old('image')); $ctr++)
                            <input type="file" name="image[]" id="image" class="form-control required-field" value="{{ old('image'.$ctr) }}" required onchange="showPreview(event)" multiple accept="image/*">
                        @endfor
                    @else
                        <input type="file" name="image[]" id="image" class="form-control required-field" value="{{ old('image') }}" required onchange="showPreview(event)" multiple accept="image/*">
                    @endif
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
        </div>
        {{-- <div class="card-footer">
            <div class="btn-toolbar form-group mb-0 float-left">
                <a href="/dining" class="btn btn-p  imary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
            </div>
            <div class="btn-toolbar form-group mb-0 float-right">
                <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
            </div>
        </div> --}}
    </div>
</div>