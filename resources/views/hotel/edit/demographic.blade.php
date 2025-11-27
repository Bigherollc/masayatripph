<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Demographic Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="address" class="form-label required">Address</label>
                    <textarea name="address" class="form-control required-field" id="address" cols="30" rows="3" required>{{ $hotel['address'] }}</textarea>
                    @error('address') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="city" class="form-label required">City</label>
                    <input type="text" name="city" class="form-control required-field" id="city" value="{{ $hotel['city'] }}" required>
                    @error('city') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="country" class="form-label required">Country</label>
                    {{-- <input type="text" name="country" class="form-control" id="country" value="{{ $hotel['country'] }}" required> --}}
                    <select name="country" id="country" class="form-control required-field" required>
                        @foreach ($countries['countries'] as $country)
                            <option value="{{ $country['name'] }}" @if($country['name']==$hotel['country']) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                        @endforeach
                    </select>
                    @error('country') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="latitude" class="form-label required">Pin Hotel Location</label>
                    <div id="map" style="height: 500px; width: 100%;"></div>
                    <input type="hidden" name="latitude" id="latitude" value="{{ $hotel['latitude'] }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ $hotel['longitude'] }}">
                    @error('latitude') <small style="color:red">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="demographicBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="demographicNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
<script>
    let map;
    let marker;
    let hotelLat = parseFloat("<?php echo $hotel['latitude'] ?>");
    let hotelLong = parseFloat("<?php echo $hotel['longitude'] ?>");
    function initMap() {
        
        // geocodeCity();
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: hotelLat, lng: hotelLong },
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

        document.getElementById('country').addEventListener('change', function(e) {
            e.preventDefault();
            geocodeCity();
        });

        google.maps.event.addListener(marker, 'dragend', function(event) {
            document.getElementById('latitude').value = event.latLng.lat();
            document.getElementById('longitude').value = event.latLng.lng();
        });
    }

    function geocodeCity() {
        const hotel = document.getElementById('hotelName').value;
        const city = document.getElementById('city').value;
        var address = hotel+' '+city;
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