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
                            <option value="{{ $propertyType['id'] }}"
                                @if ($propertyType['id'] == $hotel['propertyTypeId']) {{ 'selected' }} @endif>
                                {{ $propertyType['propertyType'] }}</option>
                        @endforeach
                    </select>
                    @error('propertyTypeId')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="hotelName" class="form-label required">Hotel Name</label>
                    <input type="text" name="hotelName" class="form-control required-field" id="hotelName"
                        value="{{ $hotel['hotelName'] }}" required>
                    @error('hotelName')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" id="slug"
                        value="{{ $hotel['slug'] }}">
                    @error('slug')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="hotelContactNumber" class="form-label required">Contact Number</label>
                    <input type="text" name="hotelContactNumber" class="form-control required-field"
                        id="hotelContactNumber" value="{{ $hotel['contactNumber'] }}" required>
                    @error('contactNumber')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="hotelEmail" class="form-label required">Email</label>
                    <input type="email" name="hotelEmail" class="form-control required-field" id="hotelEmail"
                        value="{{ $hotel['email'] }}" required>
                    @error('email')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label required">Description</label>
                    <textarea name="description" id="description" cols="30" rows="10" class="form-control required-field">{{ $hotel['description'] }}</textarea>
                    @error('description')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="minimumRate" class="form-label required">Minimum Rate</label>
                    <input type="number" name="minimumRate" class="form-control required-field" id="minimumRate"
                        value="{{ $hotel['minimumRate'] }}" required>
                    @error('minimumRate')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                {{-- <div class="mb-3" id="imagesSaved">
                    <table class="table table-bordered" width="50%">
                        <tr>
                            <th width="10%" class="text-center">Primary</th>
                            <th width="50%" class="text-center">Image</td>
                        </tr>
                        <tr>
                            <td colspan="2">Tick radio button if you want to set an image as primary image.</td>
                        </tr>
                        @for ($i = 0; $i < count($hotel['hotel_image']); $i++)
                        <tr class="form-input col-md-4">
                            <td class="text-center"><input type="radio" name="primaryImage" class="required-field" id="primaryImage" value="{{ $i }}" @if ($hotel['hotel_image'][$i]['isPrimary'] == 1) {{ "checked" }} @endif></td>
                            <td class="preview">
                                <img src="{{ Storage::url($hotel['hotel_image'][$i]['imagePath']) }}" style="width: 25%; height: 25%">
                                <input type="hidden" name="imagePath[]" value="{{ $hotel['hotel_image'][$i]['imagePath'] }}">
                            </td>
                        </tr>
                        @endfor
                    </table>
                    @error('primaryImageIndex') <small style="color:red">{{ $message }}</small> @enderror
                </div> --}}

                <div class="mb-3" id="newImages">
                    <table class="table table-bordered" id="tablePreviews" width="50%">
                        <tr>
                            <th width="10%">Primary</th>
                            <th width="50%">Image</th>
                            <th width="10%">Action</th>
                        </tr>
                        {{-- <tr>
                            <td colspan="2" id="note">Preview Images will load here</td>
                        </tr> --}}
                        @for ($i = 0; $i < count($hotel['hotel_image']); $i++)
                            <tr class="form-input col-md-4" id="row{{ $i }}">
                                <td class="text-center"><input type="radio" name="primaryImage"
                                        class="primary-image required-field" id="primaryImage"
                                        value="{{ $i }}"
                                        @if ($hotel['hotel_image'][$i]['isPrimary'] == 1) {{ 'checked' }} @endif></td>
                                <td class="preview">
                                    <img src="{{ Storage::url($hotel['hotel_image'][$i]['imagePath']) }}"
                                        style="width: 25%; height: 25%">
                                    <input type="hidden" name="imagePath[]" id="imagePath{{ $i }}"
                                        value="{{ $hotel['hotel_image'][$i]['imagePath'] }}">
                                </td>
                                <td class="action">
                                    <a href="#newImages" class="btn btn-danger" id="deleteImage{{ $i }}"
                                        onclick="deleteNewRow({{ $i }})"><i class="fa fa-trash"></i>
                                        Delete</a>
                                    {{-- <a href="#newImages" class="btn btn-danger" id="deleteImage{{$i}}" onclick="deleteRow({{$i}}, {{$hotel['hotel_image'][$i]['id']}})"><i class="fa fa-trash"></i> Delete</a> --}}
                                </td>
                            </tr>
                            <input type="hidden" name="toDelete[]" id="toDelete{{ $i }}" value="0">
                        @endfor
                    </table>

                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Upload Image (1280px by 720px)</label>
                    <input type="file" name="image[]" id="image" class="form-control" multiple
                        accept="image/*" onchange="showPreview(event)">
                    @error('image.*')
                        <small style="color:red">{{ $message }}</small><br>
                    @enderror
                    @error('primaryImageIndex')
                        <small style="color:red">{{ $message }}</small><br>
                    @enderror
                    @if (session('response') !== null && session('response')['message'] == 'Error')
                        <small style="color: red">Did you upload new images? Due to the errors encountered. We cannot
                            save your recent upload. Please re-upload hotel images. </small>
                    @endif
                </div>
                <div class="mb-3 form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status"
                        @if ($hotel['status'] == 1) checked="" @endif>
                    <label class="form-check-label" for="isEnabled">Enabled?</label>
                </div>
            </div>
            <div class="card-footer">
                @if (Auth::user()->isSuperAdmin())
                    <div class="mb-0 float-left">
                        <a href="/hotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span>
                                Back</span></a>
                    </div>
                @else
                    <div class="mb-0 float-left">
                        <a href="/myHotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span>
                                Back</span></a>
                    </div>
                @endif
                <div class="mb-0 float-right">
                    <a href="#" id="generalNext" class="btn btn-success m-1"><span>Next </span><i
                            class="fa fa-arrow-right"></i></a>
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
