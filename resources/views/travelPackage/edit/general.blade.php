<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-6">
                <div class="pb-3">
                    <label for="merchantId" class="form-label required">Merchant</label>
                    <select class="form-control required-field" id="merchantId" name="merchantId" required>
                        <option hidden>Open this select menu</option>
                        @foreach ($merchants as $merchant)
                            <option value="{{ $merchant['id'] }}" @if ($travelPackage['merchantId'] == $merchant['id']) selected @endif>
                                {{ $merchant['merchantName'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Package Name</label>
                    <input type="text" name="voucherName" id="voucherName" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['voucherName'] }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" id="slug"
                        value="{{ $travelPackage['slug'] }}">
                    @error('slug')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['quantity'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">No. of Pax</label>
                    <input type="number" name="noOfPax" id="noOfPax" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['noOfPax'] }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Valid From</label>
                    <input type="date" name="validFrom" id="validFrom" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['validFrom'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Valid Until</label>
                    <input type="date" name="validUntil" id="validUntil" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['validUntil'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Price</label>
                    <input type="number" name="price" id="price" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['price'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="" class="form-label required">Masaya Points (Price)</label>
                    <input type="number" name="masayaPoints" id="masayaPoints" class="form-control required-field"
                        value="{{ $travelPackage['voucher']['masayaPoints'] }}" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-6">
                    <label for="image" class="form-label required">Tour Images</label>
                    <input type="file" name="image[]" id="image" class="form-control"
                        value="{{ old('image') }}" onchange="showPreview(event)" multiple accept="image/*">
                </div>
            </div>
            <div class="col-md-12 pb-3">
                <table class="table table-bordered" id="tablePreviews" width="50%">
                    <tr>
                        <th width="10%">Primary Image</th>
                        <th width="50%">Image</th>
                        <th width="10%">Action</th>
                    </tr>
                    @php $i = 0; @endphp
                    @foreach ($travelPackage['voucher']['voucher_image'] as $image)
                        <tr id="row{{ $i }}">
                            <td class="text-center"><input type="radio" name="primaryImage"
                                    class="primary-image required-field" id="primaryImage"
                                    value="{{ $i }}"
                                    @if ($image['isPrimary'] == 1) {{ 'checked' }} @endif></td>
                            <td>
                                <div class="form-input col-md-4">
                                    <div class="preview">
                                        <img style="display: block;" src="{{ Storage::url($image['imagePath']) }}">
                                    </div>
                                </div>
                            </td>
                            <td class="action">
                                <a href="#newImages" class="btn btn-danger" id="deleteImage{{ $i }}"
                                    onclick="deleteRow({{ $i }})"><i class="fa fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                        <input type="hidden" name="toDelete[]" id="toDelete{{ $i }}" value="0">
                        <input type="hidden" name="imagePath[]" value="{{ $image['imagePath'] }}">
                        @php $i++; @endphp
                    @endforeach
                </table>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required">Description</label>
                @trix(\App\Models\Voucher::class, 'description')
            </div>
            <div class="col-md-12 pb-3">
                <label for="itinerary" class="form-label required">Itinerary</label>
                @trix(\App\Models\Voucher::class, 'itinerary')
            </div>
        </div>
    </div>
</div>
