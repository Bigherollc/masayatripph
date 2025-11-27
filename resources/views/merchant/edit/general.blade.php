<div class="row">
    <div class="col-sm-12 ">
        <div class="card p-2">
            <div class="card-body-main">
                <div class="row py-3">
                    <div class="col-md-6">
                        <div class="form-group mb-6">
                            <label for="merchantName">Merchant Name</label>
                            <input type="text" name="merchantName" id="merchantName" class="form-control" value="{{ $merchant['merchantName'] }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="" class="form-label">Merchant Type</label>
                        <select class="form-control" aria-label="Default select example" name="merchantTypeId" required>
                        @foreach ($merchantTypes as $merchantType)
                            <option value="{{ $merchantType['id'] }}" @if ($merchantType['id'] == $merchant['merchantTypeId']) selected @endif>{{ $merchantType['merchantType'] }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-6">
                            <label for="contactNo">Contact Number</label>
                            <input type="number" name="contactNo" id="contactNo" class="form-control" value="{{ $merchant['contactNo'] }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-6">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ $merchant['email'] }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
