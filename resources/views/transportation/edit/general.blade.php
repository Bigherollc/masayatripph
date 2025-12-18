<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-6 pb-3">
                <label for="" class="form-label required">Voucher Name</label>
                <input type="text" class="form-control" id="voucherName" name="voucherName"
                    value="{{ $transportation['voucher']['voucherName'] }}" required>
            </div>
            <div class="col-md-6 pb-3">
                <label for="merchantId" class="form-label required">Merchant</label>
                <select class="form-control" id="merchantId" name="merchantId" required>
                    <option hidden>Open this select menu</option>
                    @foreach ($merchants as $merchant)
                        <option value="{{ $merchant['id'] }}"
                            @if ($transportation['merchantId'] == $merchant['id']) {{ 'selected' }} @endif>{{ $merchant['merchantName'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required required">Description</label>
                @trix(\App\Models\Voucher::class, 'description')
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validFrom">Valid From</label>
                    <input type="date" name="validFrom" id="validFrom" class="form-control"
                        value="{{ $transportation['voucher']['validFrom'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="validUntil">Valid Until</label>
                    <input type="date" name="validUntil" id="validUntil" class="form-control"
                        value="{{ $transportation['voucher']['validUntil'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="noOfPax">No. of Pax / Capacity</label>
                    <input type="number" name="noOfPax" id="noOfPax" class="form-control"
                        value="{{ $transportation['voucher']['noOfPax'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control"
                        value="{{ $transportation['voucher']['quantity'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price">Price</label>
                    <input type="number" name="price" id="price" class="form-control"
                        value="{{ $transportation['voucher']['price'] }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="price">Masaya Points (Price)</label>
                    <input type="number" name="masayaPoints" id="masayaPoints" class="form-control"
                        value="{{ $transportation['voucher']['masayaPoints'] }}" required>
                    {{-- <small style="color:red">error</small> --}}
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group mb-6">
                    <label for="image">Images</label>
                    <input type="file" name="image[]" id="image" class="form-control"
                        value="{{ old('image') }}" onchange="showPreview(event)" multiple accept="image/*">
                </div>
            </div>
            <div class="col-md-12 pb-3">
                <div class="col-md-12 pb-3">
                    <table class="table table-bordered" id="tablePreviews" width="50%">
                        <tr>
                            <th width="10%">Primary Image</th>
                            <th width="50%">Image</th>
                            <th width="10%">Action</th>
                        </tr>
                        @php $i = 0; @endphp
                        @foreach ($transportation->voucher->voucherImage as $image)
                            <tr id="row{{ $i }}">
                                <td class="text-center"><input type="radio" name="primaryImage"
                                        class="primary-image required-field" id="primaryImage"
                                        value="{{ $i }}"
                                        @if ($image->isPrimary == 1) {{ 'checked' }} @endif></td>
                                <td>
                                    <div class="form-input col-md-4">
                                        <div class="preview">
                                            <img style="display: block;" src="{{ Storage::url($image->imagePath) }}">
                                        </div>
                                    </div>
                                </td>
                                <td class="action">
                                    <a href="#newImages" class="btn btn-danger" id="deleteImage{{ $i }}"
                                        onclick="deleteRow({{ $i }})"><i class="fa fa-trash"></i>
                                        Delete</a>
                                </td>
                            </tr>
                            <input type="hidden" name="toDelete[]" id="toDelete{{ $i }}"
                                value="0">
                            <input type="hidden" name="imagePath[]" value="{{ $image->imagePath }}">
                            @php $i++; @endphp
                        @endforeach
                    </table>
                </div>
            </div>
            <div class="col-md-12 pb-3">
                <label for="" class="form-label required">Transportation Category</label>
                <select class="form-control" id="transportationCategoryId" name="transportationCategoryId" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category['id'] }}"
                            @if ($transportation['transportationCategoryId'] == $category['id']) {{ 'selected' }} @endif>
                            {{ $category['transportationCategory'] }}</option>
                    @endforeach
                </select>
            </div>

            {{-- If Car Rental Add This --}}
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="">Car Model</label>
                    <input type="text" name="carModel" id="carModel" class="form-control inp-rental"
                        value="@if (!empty($transportation['car_rental'])) {{ $transportation['car_rental']['carModel'] }} @endif ">
                </div>
            </div>
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="">Plate No.</label>
                    <input type="text" name="plateNo" id="plateNo" class="form-control inp-rental"
                        value="@if (!empty($transportation['car_rental'])) {{ $transportation['car_rental']['plateNo'] }} @endif">
                </div>
            </div>
            <div class="col-md-6 car-rental">
                <div class="form-group mb-6">
                    <label for="">Car Type</label>
                    <input type="text" name="carType" id="carType" class="form-control inp-rental"
                        value="@if (!empty($transportation['car_rental'])) {{ $transportation['car_rental']['carType'] }} @endif">
                </div>
            </div>
        </div>
    </div>
</div>
