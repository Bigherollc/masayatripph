<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>General Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="propertyTypeId" class="form-label required">Property Type </label>
                    <select name="propertyTypeId" id="propertyTypeId" class="form-control required-field" required>
                        @foreach ($propertyTypes['propertyTypes'] as $propertyType)
                        <option value="{{ $propertyType['id'] }}">{{ $propertyType['propertyType'] }}</option>
                      @endforeach
                    </select>
                    @error('propertyTypeId') <small style="color:red">{{ $message }}</small> @enderror
                </div>
                <div class="mb-3">
                    <label for="hotelName" class="form-label required">Hotel Name </label>
                    <input type="text" name="hotelName" class="form-control required-field" id="hotelName" value="{{ old('hotelName') }}" required>
                    @error('hotelName') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="hotelContactNumber" class="form-label required">Hotel Contact Number </label>
                    <input type="text" name="hotelContactNumber" class="form-control required-field" id="hotelContactNumber" value="{{ old('hotelContactNumber') }}" required>
                    @error('contactNumber') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="hotelEmail" class="form-label required">Hotel Email</label>
                    <input type="email" name="hotelEmail" class="form-control required-field" id="hotelEmail" value="{{ old('hotelEmail') }}" required>
                    @error('email') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label required">Description</label>
                    <textarea name="description" id="description" cols="30" rows="10" class="form-control required-field" required>{{old('description')}}</textarea>
                    @error('description') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="minimumRate" class="form-label required">Minimum Rate</label>
                    <input type="number" name="minimumRate" class="form-control required-field" id="minimumRate" value="{{ old('minimumRate') }}" required>
                    @error('minimumRate') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <table class="table table-bordered" id="tablePreviews" width="50%">
                        <tr>
                            <th width="10%">Primary</th>
                            <th width="50%">Image</td>
                        </tr>
                        <tr>
                            <td colspan="2" id="note">Preview Images will load here</td>
                        </tr>
                    </table>
                </div>

                <div class="mb-3 d-flex">
                    <x-form.file-picker label="Featured Image" name="featured_image"/>
                </div>
                <div class="mb-3 d-flex">
                    <x-form.file-picker label="Additional Images" name="image" :multiple="true"/>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label required">Upload Image (1280px by 720px)</label>
                    <input type="file" name="image[]" id="image" class="form-control required-field" multiple accept="image/*" onchange="showPreview(event)" required>
                    @error('image.*') <small style="color:red">{{ $message }}</small><br> @enderror
                    @error('primaryImageIndex') <small style="color:red">{{ $message }}</small><br> @enderror
                    @if (session('response')!== NULL && session('response')['message'] == 'Error')
                        <small style="color: red">Due to the errors encountered. We cannot save your recent upload. Please re-upload hotel images.</small>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                {{-- <div class="mb-0 float-left">
                    <a href="#" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div> --}}
                <div class="mb-0 float-right">
                    <a href="#" id="generalNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('hotelName').addEventListener('change', function(e) {
        e.preventDefault();
        geocodeCity();
    });
</script>
