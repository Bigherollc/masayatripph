<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-6 pb-3">
                <label for="" class="form-label required">Voucher Name</label>
                <input type="text" class="form-control required-field" id="voucherName" name="voucherName" value="{{ old('voucherName') }}" required>
                {{-- <small style="color:red">error</small> --}}
            </div>
            <div class="col-md-6 pb-3">
                <label for="merchantId" class="form-label required">Merchant</label>
                <select class="form-control required-field" id="merchantId" name="merchantId" required>
                    <option hidden>Open this select menu</option>
                    @foreach ($merchants as $merchant)
                        <option value="{{$merchant['id']}}" @if (old('merchantId') == $merchant['id']) {{ 'selected' }} @endif>{{ $merchant['merchantName'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required required">Description</label>
                @trix(\App\Models\Voucher::class, 'description')
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validFrom" class="form-label required">Valid From</label>
                    <input type="date" name="validFrom" id="validFrom" class="form-control required-field" value="{{ old('validFrom') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validUntil" class="form-label required">Valid Until</label>
                    <input type="date" name="validUntil" id="validUntil" class="form-control required-field" value="{{ old('validUntil') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="noOfPax" class="form-label required">No. of Pax / Capacity</label>
                    <input type="number" name="noOfPax" id="noOfPax" class="form-control required-field" value="{{ old('noOfPax') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="quantity" class="form-label required">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control required-field" value="{{ old('quantity') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price" class="form-label required">Price</label>
                    <input type="number" name="price" id="price" class="form-control required-field" value="{{ old('price') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price" class="form-label required">Masaya Points (Price)</label>
                    <input type="number" name="masayaPoints" id="masayaPoints" class="form-control required-field" value="{{ old('masayaPoints') }}" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-6">
                    <label for="image" class="form-label required">Images</label>
                    <input type="file" name="image[]" id="image" class="form-control required-field" value="{{ old('image') }}" required onchange="showPreview(event)" multiple accept="image/*">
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
                <label for="" class="form-label required">Transportation Category</label>
                <select class="form-control required-field" id="transportationCategoryId" name="transportationCategoryId" required>
                    <option hidden>Open this select menu</option>
                    @foreach ($categories as $category)
                        <option value="{{$category['id']}}"  @if (old('transportationCategoryId') == $category['id']) {{ 'selected' }} @endif>{{$category['transportationCategory']}}</option>
                    @endforeach
                </select>
            </div>

            {{-- If Car Rental Add This --}}
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Car Model</label>
                    <input type="text" name="carModel" id="carModel" class="form-control inp-rental" value="{{ old('carModel') }}">
                </div>
            </div>
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Plate No.</label>
                    <input type="text" name="plateNo" id="plateNo" class="form-control inp-rental" value="{{ old('plateNo') }}">
                </div>
            </div>
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Car Type</label>
                    <input type="text" name="carType" id="carType" class="form-control inp-rental" value="{{ old('carType') }}">
                </div>
            </div>
        </div>
    </div>
</div>
