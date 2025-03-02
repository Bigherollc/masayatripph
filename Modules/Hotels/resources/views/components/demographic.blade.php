<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Demographic Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="address" class="form-label required">Address <span class="text-danger">*</span></label>
                    <textarea wire:model.live="address" name="address" class="form-control required-field" id="address"
                              cols="30" rows="3"
                              required>{{ old('address') }}</textarea>
                    @error('address') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="city" class="form-label required">City <span class="text-danger">*</span></label>
                    <input wire:model.live="city" type="text" name="city" class="form-control required-field" id="city"
                           value="{{ old('city') }}" required>
                    @error('city') <small style="color:red">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="country" class="form-label required">Country <span class="text-danger">*</span></label>
                    {{-- <input type="text" name="country" class="form-control" id="country" value="{{ old('country') }}" required> --}}
                    <select wire:model.live="country" name="country" id="country" class="form-control required-field"
                            required>
                        <option style="display: none" value="">Select country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country['name'] }}" @if($country['name']== old('country'))
                                {{ "selected" }}
                                @endif>{{ $country['name'] }}</option>
                        @endforeach
                        @error('country') <small style="color:red">{{ $message }}</small> @enderror
                    </select>
                </div>
                <div class="mb-3">
                    <label for="latitude" class="form-label required">Pin Hotel Location</label>
                    <div id="map" style="height: 500px; width: 100%;"></div>
                    <input wire:model.live="latitude" type="hidden" name="latitude" id="latitude"
                           value="{{ !empty(old('latitude')) ? old('latitude') : '14.5995' }}" class="required-field">
                    <input wire:model.live="longitude" type="hidden" name="longitude" id="longitude"
                           value="{{ !empty(old('longitude')) ? old('longitude') : '120.9842' }}"
                           class="required-field">
                    @error('latitude') <small style="color:red">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button wire:click="back" class="btn btn-primary m-1"><i
                            class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                            class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
@section('customPageJS')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
    <script>
        let map;
        let marker;
        let latitude = parseFloat(@this.latitude
        )
        ;
        let longitude = parseFloat(@this.longitude
        )
        ;

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: latitude, lng: longitude},
                zoom: 15
            });
            marker = new google.maps.Marker({
                map: map,
                position: map.getCenter(),
                draggable: true
            });

            document.getElementById('city').addEventListener('change', function (e) {
                e.preventDefault();
                geocodeCity();
            });


            document.getElementById('country').addEventListener('change', function(e) {
                e.preventDefault();
                geocodeCity();
            });

            google.maps.event.addListener(marker, 'dragend', function (event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
        }

        function geocodeCity() {
            const hotel = document.getElementById('hotelName').value;
            const city = document.getElementById('city').value;
            var address = hotel + ' ' + city;
            console.log(address)
            fetch(`/hotel/geocode-city?city=${address}`)
                .then(response => response.json())
                .then(data => {
                    if (data.lat && data.lng) {
                        const latLng = {lat: parseFloat(data.lat), lng: parseFloat(data.lng)};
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
@endsection
