<div class="card p-2">
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="startingPoint" class="form-label required">Starting Point</label>
                    <input type="text" name="startingPoint" id="startingPoint" class="form-control required-field" value="{{ old('startingPoint') }}" required>
                    {{-- <small style="color:red">error</small> --}}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="startingPoint">End Point</label>
                    <input type="text" name="endPoint" id="endPoint" class="form-control required-field" value="{{ old('endPoint') }}" required>
                    {{-- <small style="color:red">error</small> --}}
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="city" class="form-label required">City</label>
                    <input type="text" name="city" id="city" class="form-control required-field required-field" value="{{ old('city') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-6">
                    <label for="country" class="form-label required">Country</label>
                    <input type="text" list="ccountries" name="country" id="country" class="form-control required-field required-field" value="{{ old('country') }}" required>
                    <datalist id="ccountries">
                        @foreach ($countries['countries'] as $country)
                            <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                        @endforeach
                    </datalist>
                </div>
            </div>
            {{-- <div class="col-md-12 mb-3">
                <label for="latitude" class="form-label required required">Pin Tour Location</label>
                <div id="map" style="height: 500px; width: 100%;"></div>
                <input type="hidden" name="latitude" id="latitude" value="{{ !empty(old('latitude')) ? old('latitude') : '14.5995' }}" class="required-field">
                <input type="hidden" name="longitude" id="longitude" value="{{ !empty(old('longitude')) ? old('longitude') : '120.9842' }}" class="required-field">
                @error('latitude') <small style="color:red">{{ $message }}</small> @enderror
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

            google.maps.event.addListener(marker, 'dragend', function(event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
        }

        function geocodeCity() {
            // const hotel = document.getElementById('hotelName').value;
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
                });
        }

        window.onload = initMap;
    </script>
