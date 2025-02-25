<style>
    .label.bg-blue {
        background-color: #007bff;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-green {
        background-color: #28a745;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-yellow {
        background-color: #ffc107;
        color: black;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-red {
        background-color: #dc3545;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>General Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="card" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="franchise_id" class="form-label required">Franchise</label>
                                <select name="franchise_id" class="form-control required-field" id="franchise_id"
                                    required>
                                    <option value="">Select Franchise</option>
                                    @foreach($franchises as $franchise)
                                    <option value="{{ $franchise->id }}" {{ $restaurant->franchise_id == $franchise->id
                                        ? 'selected' : '' }}>{{ $franchise->name }}</option>
                                    @endforeach
                                </select>
                                @error('franchise_id')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="name" class="form-label required">Name</label>
                                <input type="text" name="name" class="form-control required-field" id="name"
                                    value="{{ old('name', $restaurant->name) }}" required>
                                @error('name')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="email" class="form-label">Company Email</label>
                                <input type="text" name="email" class="form-control required-field" id="email"
                                    value="{{ old('email', $restaurant->email) }}">
                                @error('email')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="description" class="form-label required">Description</label>
                                <textarea name="description" class="form-control required-field" id="description"
                                    rows="3" required>{{ old('description', $restaurant->description) }}</textarea>
                                @error('description')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="image" class="form-label required">Restaurant Image</label>
                                <input type="file" name="image" class="form-control required-field" id="image"
                                    onchange="previewImage(event)">
                                <img id="image_preview"
                                    src="{{ $restaurant->image ? asset('storage/' . $restaurant->image) : '#' }}"
                                    alt="Image Preview"
                                    style="{{ $restaurant->image ? 'display:block;' : 'display:none;' }} margin-top: 10px; max-width: 1200px; height: 800px;">
                                @error('image')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                                <script>
                                    function previewImage(event) {
                                                var reader = new FileReader();
                                                reader.onload = function(){
                                                    var output = document.getElementById('image_preview');
                                                    output.src = reader.result;
                                                    output.style.display = 'block';
                                                };
                                                reader.readAsDataURL(event.target.files[0]);
                                            }
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-right">
                    <a href="#" id="contactNext" class="btn btn-success m-1">
                        <span>Next</span>
                        <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>