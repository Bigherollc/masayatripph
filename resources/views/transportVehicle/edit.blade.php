@extends('layout')

@section('title', 'Edit Transport Vehicle')
@section('customPageCSS')
    <style>
        #map {
            height: 300px;
            width: 100%;
            border-radius: 8px;
        }

        .image-preview {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin: 5px;
            border: 2px solid #ddd;
            position: relative;
        }

        .preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .existing-image {
            position: relative;
            display: inline-block;
        }

        .existing-image img {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            border: 2px solid #ddd;
        }

        .existing-image.primary img {
            border-color: #28a745;
        }

        .delete-image {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
            line-height: 1;
        }

        .set-primary {
            position: absolute;
            bottom: -5px;
            right: -5px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            cursor: pointer;
            line-height: 1;
        }

        /* Remove number input arrows */
        .no-spinner::-webkit-outer-spin-button,
        .no-spinner::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .no-spinner {
            -moz-appearance: textfield;
            /* Firefox */
        }
    </style>
@endsection

@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/transportVehicle">Transport Vehicles</a></li>
                                    <li class="breadcrumb-item active">Edit Vehicle</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Transport Vehicle</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                @if (session('response') !== null && session('response')['message'] == 'Error')
                                    <div class="alert alert-danger mb-3" role="alert">
                                        <strong>Error:</strong>
                                        <ul class="mb-0">
                                            @foreach (session('response')['errors'] as $error)
                                                <li>{{ is_array($error) ? $error[0] : $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="/transportVehicle/update/{{ $vehicle->id }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <h5 class="mb-3"><i class="mdi mdi-car mr-2"></i>Vehicle Information</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Vehicle Name <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" required
                                                    value="{{ old('name', $vehicle->name) }}"
                                                    placeholder="e.g., Toyota Innova Premium">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Vehicle Type <span class="text-danger">*</span></label>
                                                <select name="vehicle_type" class="form-control" required>
                                                    <option value="sedan"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'sedan' ? 'selected' : '' }}>
                                                        Sedan</option>
                                                    <option value="suv"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'suv' ? 'selected' : '' }}>
                                                        SUV</option>
                                                    <option value="van"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'van' ? 'selected' : '' }}>
                                                        Van</option>
                                                    <option value="luxury"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'luxury' ? 'selected' : '' }}>
                                                        Luxury</option>
                                                    <option value="minibus"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'minibus' ? 'selected' : '' }}>
                                                        Minibus</option>
                                                    <option value="APV"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'APV' ? 'selected' : '' }}>
                                                        APV
                                                    </option>
                                                    <option value="BUS"
                                                        {{ old('vehicle_type', $vehicle->vehicle_type) == 'BUS' ? 'selected' : '' }}>
                                                        BUS
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Brand</label>
                                                <input type="text" name="brand" class="form-control"
                                                    value="{{ old('brand', $vehicle->brand) }}" placeholder="e.g., Toyota">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Model</label>
                                                <input type="text" name="model" class="form-control"
                                                    value="{{ old('model', $vehicle->model) }}"
                                                    placeholder="e.g., Innova Crysta">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Plate Number</label>
                                                <input type="text" name="plate_number" class="form-control"
                                                    value="{{ old('plate_number', $vehicle->plate_number) }}"
                                                    placeholder="e.g., ABC 1234">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Drivers Code (Secret)</label>
                                                <input type="text" name="drivers_code" class="form-control"
                                                    value="{{ old('drivers_code', $vehicle->drivers_code) }}"
                                                    placeholder="e.g., SECRET123">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Passenger Capacity <span class="text-danger">*</span></label>
                                                <input type="number" name="passenger_capacity" class="form-control"
                                                    value="{{ old('passenger_capacity', $vehicle->passenger_capacity) }}"
                                                    min="1" max="50" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Luggage Capacity <span class="text-danger">*</span></label>
                                                <input type="number" name="luggage_capacity" class="form-control"
                                                    value="{{ old('luggage_capacity', $vehicle->luggage_capacity) }}"
                                                    min="0" max="20" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Service Radius (km) <span class="text-danger">*</span></label>
                                                <input type="number" name="service_radius_km" class="form-control"
                                                    value="{{ old('service_radius_km', $vehicle->service_radius_km) }}"
                                                    min="1" max="500" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Description</label>
                                                <textarea name="description" class="form-control" rows="3" placeholder="Vehicle features and amenities...">{{ old('description', $vehicle->description) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">
                                    <h5 class="mb-3"><i class="mdi mdi-map-marker mr-2"></i>Parked Location
                                        (Headquarters)</h5>

                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Address <span class="text-danger">*</span></label>
                                                <input type="text" id="addressInput" name="parked_address"
                                                    class="form-control"
                                                    value="{{ old('parked_address', $vehicle->parked_address) }}" required
                                                    placeholder="Search or click on map...">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Latitude</label>
                                                <input type="text" id="latInput" name="parked_latitude"
                                                    class="form-control"
                                                    value="{{ old('parked_latitude', $vehicle->parked_latitude) }}"
                                                    readonly required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Longitude</label>
                                                <input type="text" id="lngInput" name="parked_longitude"
                                                    class="form-control"
                                                    value="{{ old('parked_longitude', $vehicle->parked_longitude) }}"
                                                    readonly required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div id="map"></div>
                                            <small class="text-muted">Click on the map or search for an address to update
                                                the vehicle's parked location.</small>
                                        </div>
                                    </div>

                                    {{-- <hr class="my-4">
                                    <h5 class="mb-3"><i class="mdi mdi-cash mr-2"></i>Pricing</h5>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Base Fare (PHP)</label>
                                                <input type="number" name="base_fare" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('base_fare', $vehicle->pricing->base_fare ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                                <small class="text-muted">Fixed fare added to all pickup/drop trips</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Base Fare (Masaya Points)</label>
                                                <input type="number" name="base_fare_points" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('base_fare_points', $vehicle->pricing->base_fare_points ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Price per Kilometer (PHP)</label>
                                                <input type="number" name="price_per_km" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('price_per_km', $vehicle->pricing->price_per_km ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                                <small class="text-muted">Rate per km for pickup/drop service</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Half Day Rate (PHP)</label>
                                                <input type="number" name="half_day_rate" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('half_day_rate', $vehicle->pricing->half_day_rate ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                                <small class="text-muted">4 hours</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Half Day Rate (Points)</label>
                                                <input type="number" name="half_day_rate_points" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('half_day_rate_points', $vehicle->pricing->half_day_rate_points ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Full Day Rate (PHP)</label>
                                                <input type="number" name="full_day_rate" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('full_day_rate', $vehicle->pricing->full_day_rate ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                                <small class="text-muted">8 hours</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Full Day Rate (Points)</label>
                                                <input type="number" name="full_day_rate_points" class="form-control"
                                                    step="0.01"
                                                    value="{{ old('full_day_rate_points', $vehicle->pricing->full_day_rate_points ?? 0) }}"
                                                    min="0" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div> --}}

                                    <div class="card">
                                        <div class="card-header text-center fw-bold">
                                            Pricing
                                        </div>

                                        <div class="card-body">

                                            <!-- Header -->
                                            <div class="row fw-bold text-center mb-3">
                                                <div class="col-md-4"></div>
                                                <div class="col-md-4">PHP</div>
                                                <div class="col-md-4">Masaya Points</div>
                                            </div>

                                            <!-- Base Fare -->
                                            <div class="row align-items-center mb-3">
                                                <div class="col-md-4">
                                                    <label class="fw-semibold">Base Fare</label>
                                                    <div class="text-muted small">
                                                        Fixed fare added to all pickup/drop trips
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="base_fare" id="base_fare"
                                                        class="form-control no-spinner" step="0.01" min="0"
                                                        value="{{ old('base_fare', $vehicle->pricing->base_fare ?? 0) }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="base_fare_points" id="base_fare_points"
                                                        class="form-control no-spinner" step="0.01" min="0"
                                                        value="{{ old('base_fare_points', $vehicle->pricing->base_fare_points ?? 0) }}">
                                                </div>
                                            </div>

                                            <!-- Price per KM -->
                                            <div class="row align-items-center mb-3">
                                                <div class="col-md-4">
                                                    <label class="fw-semibold">Price per KM</label>
                                                    <div class="text-muted small">
                                                        For pickup and drop
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="price_per_km" id="price_per_km"
                                                        class="form-control no-spinner" step="0.01" min="0"
                                                        value="{{ old('price_per_km', $vehicle->pricing->price_per_km ?? 0) }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="price_per_km_points"
                                                        id="price_per_km_points" class="form-control no-spinner"
                                                        step="0.01" min="0"
                                                        value="{{ old('price_per_km_points', $vehicle->pricing->price_per_km_points ?? 0) }}">
                                                </div>
                                            </div>

                                            <!-- Half Day -->
                                            <div class="row align-items-center mb-3">
                                                <div class="col-md-4">
                                                    <label class="fw-semibold">Half Day Rate</label>
                                                    <div class="text-muted small">
                                                        For car hire (4 hours)
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="half_day_rate" id="half_day_rate"
                                                        class="form-control no-spinner" step="0.01" min="0"
                                                        value="{{ old('half_day_rate', $vehicle->pricing->half_day_rate ?? 0) }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="half_day_rate_points"
                                                        id="half_day_rate_points" class="form-control no-spinner"
                                                        step="0.01" min="0"
                                                        value="{{ old('half_day_rate_points', $vehicle->pricing->half_day_rate_points ?? 0) }}">
                                                </div>
                                            </div>

                                            <!-- Full Day -->
                                            <div class="row align-items-center">
                                                <div class="col-md-4">
                                                    <label class="fw-semibold">Full Day Rate</label>
                                                    <div class="text-muted small">
                                                        For car hire (8 hours)
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="full_day_rate" id="full_day_rate"
                                                        class="form-control no-spinner" step="0.01" min="0"
                                                        value="{{ old('full_day_rate', $vehicle->pricing->full_day_rate ?? 0) }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <input type="number" name="full_day_rate_points"
                                                        id="full_day_rate_points" class="form-control no-spinner"
                                                        step="0.01" min="0"
                                                        value="{{ old('full_day_rate_points', $vehicle->pricing->full_day_rate_points ?? 0) }}">
                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                    <hr class="my-4">
                                    <h5 class="mb-3"><i class="mdi mdi-cog mr-2"></i>Service Availability</h5>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="custom-control custom-switch mb-3">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="availablePickupDrop" name="available_for_pickup_drop"
                                                    value="1"
                                                    {{ old('available_for_pickup_drop', $vehicle->available_for_pickup_drop) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="availablePickupDrop">Available
                                                    for Pickup & Drop</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="custom-control custom-switch mb-3">
                                                <input type="checkbox" class="custom-control-input" id="availableCarHire"
                                                    name="available_for_car_hire" value="1"
                                                    {{ old('available_for_car_hire', $vehicle->available_for_car_hire) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="availableCarHire">Available for
                                                    Car Hire</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="custom-control custom-switch mb-3">
                                                <input type="checkbox" class="custom-control-input" id="isActive"
                                                    name="is_active" value="1"
                                                    {{ old('is_active', $vehicle->is_active) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="isActive">Active</label>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">
                                    <h5 class="mb-3"><i class="mdi mdi-image-multiple mr-2"></i>Vehicle Images</h5>

                                    @if ($vehicle->images->count() > 0)
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <label>Existing Images</label>
                                                <div class="preview-container">
                                                    @foreach ($vehicle->images as $image)
                                                        <div class="existing-image {{ $image->is_primary ? 'primary' : '' }}"
                                                            id="image-{{ $image->id }}">
                                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                                alt="Vehicle Image">
                                                            <button type="button" class="delete-image"
                                                                onclick="markForDeletion({{ $image->id }})"
                                                                title="Delete">×</button>
                                                            @if (!$image->is_primary)
                                                                <button type="button" class="set-primary"
                                                                    onclick="setPrimary({{ $image->id }})"
                                                                    title="Set as Primary">★</button>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <small class="text-muted">Green border indicates primary image.</small>
                                            </div>
                                        </div>
                                    @endif

                                    <div id="deleteImagesContainer"></div>
                                    <input type="hidden" name="primary_image_id" id="primaryImageId" value="">

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Upload New Images</label>
                                                <input type="file" name="images[]" class="form-control"
                                                    accept="image/jpeg,image/jpg,image/png,image/webp" multiple
                                                    id="imageInput">
                                                <small class="text-muted">Max 5MB per image.</small>
                                            </div>
                                            <div class="preview-container" id="imagePreview"></div>
                                        </div>
                                    </div>

                                    <hr class="my-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <a href="/transportVehicle" class="btn btn-secondary px-4">Cancel</a>
                                            <button type="submit" class="btn btn-primary px-4">Update Vehicle</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    <script>
        // Image preview for new uploads
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            [...e.target.files].forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'image-preview';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });

        // Mark image for deletion
        function markForDeletion(imageId) {
            if (confirm('Are you sure you want to delete this image?')) {
                document.getElementById('image-' + imageId).style.display = 'none';
                const container = document.getElementById('deleteImagesContainer');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_images[]';
                input.value = imageId;
                container.appendChild(input);
            }
        }

        // Set primary image
        function setPrimary(imageId) {
            document.getElementById('primaryImageId').value = imageId;
            document.querySelectorAll('.existing-image').forEach(el => {
                el.classList.remove('primary');
                el.querySelector('img').style.borderColor = '#ddd';
            });
            const imgContainer = document.getElementById('image-' + imageId);
            imgContainer.classList.add('primary');
            imgContainer.querySelector('img').style.borderColor = '#28a745';
            alert('Image will be set as primary after saving.');
        }

        $(document).ready(function() {

            const CONVERSION_RATE = 1.2;

            // 🔹 Auto-calculate Masaya Points
            $(document).on('input', 'input[type="number"]', function() {
                const id = $(this).attr('id');

                // Only convert PHP → points fields
                if (!id || !id.endsWith('_rate') && !id.includes('fare') && !id.includes('price_per_km')) {
                    return;
                }

                const phpValue = parseFloat($(this).val()) || 0;
                const pointsValue = (phpValue / CONVERSION_RATE).toFixed(2);

                const target = $('#' + id + '_points');
                if (target.length) {
                    target.val(pointsValue);
                }
            });

            // 🔹 Disable ArrowUp / ArrowDown
            $(document).on('keydown', 'input[type="number"]', function(e) {
                if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
                    e.preventDefault();
                }
            });

            // 🔹 Disable mouse scroll changing values
            $(document).on('wheel', 'input[type="number"]', function() {
                $(this).blur();
            });

        });
    </script>

    @if ($googleMapsApiKey)
        <script>
            let map, marker, autocomplete;

            function initMap() {
                const vehicleLocation = {
                    lat: parseFloat('{{ $vehicle->parked_latitude }}') || 14.5995,
                    lng: parseFloat('{{ $vehicle->parked_longitude }}') || 120.9842
                };

                map = new google.maps.Map(document.getElementById('map'), {
                    center: vehicleLocation,
                    zoom: 14,
                });

                marker = new google.maps.Marker({
                    position: vehicleLocation,
                    map: map,
                    draggable: true,
                });

                // Initialize Places Autocomplete
                autocomplete = new google.maps.places.Autocomplete(
                    document.getElementById('addressInput'), {
                        types: ['geocode']
                    }
                );

                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    if (place.geometry) {
                        map.setCenter(place.geometry.location);
                        marker.setPosition(place.geometry.location);
                        updateCoordinates(place.geometry.location.lat(), place.geometry.location.lng());
                    }
                });

                // Map click handler
                map.addListener('click', function(e) {
                    marker.setPosition(e.latLng);
                    updateCoordinates(e.latLng.lat(), e.latLng.lng());
                    reverseGeocode(e.latLng);
                });

                // Marker drag handler
                marker.addListener('dragend', function(e) {
                    updateCoordinates(e.latLng.lat(), e.latLng.lng());
                    reverseGeocode(e.latLng);
                });
            }

            function updateCoordinates(lat, lng) {
                document.getElementById('latInput').value = lat.toFixed(8);
                document.getElementById('lngInput').value = lng.toFixed(8);
            }

            function reverseGeocode(latLng) {
                const geocoder = new google.maps.Geocoder();
                geocoder.geocode({
                    location: latLng
                }, function(results, status) {
                    if (status === 'OK' && results[0]) {
                        document.getElementById('addressInput').value = results[0].formatted_address;
                    }
                });
            }
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initMap"
            async defer></script>
    @else
        <script>
            document.getElementById('map').innerHTML =
                '<div class="alert alert-warning m-3">Google Maps API Key not configured. Please add it in the vehicle list page settings.</div>';
        </script>
    @endif
@endsection
