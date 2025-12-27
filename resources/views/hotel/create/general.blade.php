<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>General Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="propertyTypeId" class="form-label required">Property Type <span
                            class="text-danger">*</span></label>
                    <select name="propertyTypeId" id="propertyTypeId" class="form-control required-field" required>
                        @foreach ($propertyTypes['propertyTypes'] as $propertyType)
                            <option value="{{ $propertyType['id'] }}">{{ $propertyType['propertyType'] }}</option>
                        @endforeach
                    </select>
                    @error('propertyTypeId')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="hotelName" class="form-label required">Hotel Name <span
                            class="text-danger">*</span></label>
                    <input type="text" name="hotelName" class="form-control required-field" id="hotelName"
                        value="{{ old('hotelName') }}" required>
                    @error('hotelName')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug (Optional - Auto-generated if empty)</label>
                    <input type="text" name="slug" class="form-control" id="slug"
                        value="{{ old('slug') }}">
                    @error('slug')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="contactNumber" class="form-label required">Hotel Contact Number <span
                            class="text-danger">*</span></label>
                    <input type="text" name="contactNumber" class="form-control required-field" id="contactNumber"
                        value="{{ old('contactNumber') }}" required>
                    @error('contactNumber')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="hotelEmail" class="form-label required">Hotel Email <span
                            class="text-danger">*</span></label>
                    <input type="email" name="hotelEmail" class="form-control required-field" id="hotelEmail"
                        value="{{ old('hotelEmail') }}" required>
                    @error('email')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label required">Description <span
                            class="text-danger">*</span></label>
                    <textarea name="description" id="description" cols="30" rows="10" class="form-control required-field"
                        required>{{ old('description') }}</textarea>
                    @error('description')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="minimumRate" class="form-label required">Minimum Rate <span
                            class="text-danger">*</span></label>
                    <input type="number" name="minimumRate" class="form-control required-field" id="minimumRate"
                        value="{{ old('minimumRate') }}" required>
                    @error('minimumRate')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>


                <div class="mb-3 d-flex">
                    <x-form.file-picker label="Featured Image" name="featured_image" required />
                </div>
                <div class="mb-3 d-flex">
                    <x-form.file-picker label="Additional Images" name="image" :multiple="true" required />
                </div>

            </div>
            <div class="card-footer">
                {{-- <div class="mb-0 float-left">
                    <a href="#" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div> --}}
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const requiredFields = document.querySelectorAll(".required-field");
        const nextButton = document.getElementById("generalNext");

        function checkFields() {
            let allFilled = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    allFilled = false;
                }
            });

            nextButton.disabled = !allFilled;
        }

        requiredFields.forEach(field => {
            field.addEventListener("input", checkFields);
        });


        checkFields();
    });
</script>
