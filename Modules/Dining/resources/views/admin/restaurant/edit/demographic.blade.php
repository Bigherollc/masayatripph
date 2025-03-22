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
                <h5>Demographic</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="card" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="street_address" class="form-label required">Street Address</label>
                                <input type="text" name="street_address" class="form-control required-field"
                                    id="street_address" value="{{ old('street_address', $restaurant->street_address) }}" required>
                                @error('street_address')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="city" class="form-label required">City</label>
                                <input type="text" name="city" class="form-control required-field" id="city"
                                    value="{{ old('city', $restaurant->city) }}" required>
                                @error('city')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label for="country" class="form-label required">Country</label>
                                <select name="country_id" class="form-control required-field" id="country" required>
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ old('country_id', $restaurant->country_id) == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                    @endforeach
                                </select>
                                @error('country_id')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        {{-- <div class="row mb-3">
                            <div class="col-6">
                                <label for="longitude" class="form-label required">Longitude</label>
                                <input type="text" name="longitude" class="form-control required-field" id="longitude"
                                    value="{{ old('longitude', $restaurant->longitude) }}" required>
                                @error('longitude')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-6">
                                <label for="latitude" class="form-label required">Latitude</label>
                                <input type="text" name="latitude" class="form-control required-field" id="latitude"
                                    value="{{ old('latitude', $restaurant->latitude) }}" required>
                                @error('latitude')
                                <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div> --}}
                    </div>
                    {{-- <div class="mb-3">
                        <label for="latitude" class="form-label required">Restaurant Location</label>
                        <div id="map" style="height: 500px; width: 100%;"></div>
                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $restaurant->latitude) }}" class="required-field">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $restaurant->longitude) }}" class="required-field">
                        @error('latitude') <small style="color:red">{{ $message }}</small> @enderror
                        @error('longitude') <small style="color:red">{{ $message }}</small> @enderror
                    </div> --}}
                </div>
            </div>
            {{-- <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="contactBack" class="btn btn-primary m-1">
                        <i class="fa fa-arrow-left"></i>
                        <span>Back</span>
                    </a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="contactNext" class="btn btn-success m-1">
                        <span>Next</span>
                        <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div> --}}
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
<script>
    let map;
        let marker;
        var latitude = parseFloat("<?php echo!empty(old('latitude')) ? old('latitude') : '14.5995' ?>")
        var longitude = parseFloat("<?php echo!empty(old('longitude')) ? old('longitude') : '120.9842' ?>")
        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: latitude, lng: longitude },
                zoom: 15
            });
            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: true
            });

            document.getElementById('city').addEventListener('change', function(e) {
                e.preventDefault();
                geocodeCity();
            });


            // document.getElementById('country').addEventListener('change', function(e) {
            //     e.preventDefault();
            //     geocodeCity();
            // });

            google.maps.event.addListener(marker, 'dragend', function(event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
        }

        function geocodeCity() {
            const hotel = document.getElementById('hotelName').value;
            const city = document.getElementById('city').value;
            var address = hotel+' '+city;
            console.log(address)
            fetch(`/hotel/geocode-city?city=${address}`)
                .then(response => response.json())
                .then(data => {
                    if (data.lat && data.lng) {
                        const latLng = { lat: parseFloat(data.lat), lng: parseFloat(data.lng) };
                        map.setCenter(latLng);
                        marker.setPosition(latLng);

                        document.getElementById('latitude').value = parseFloat(data.lat);
                        document.getElementById('longitude').value = parseFloat(data.lng);
                    } 
                    // else {
                    //     alert('Property not found. Please pin your location manually on the map.');
                    // }
                });
        }

        window.onload = initMap;
</script>