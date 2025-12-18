<div class="card p-2">
    <div class="card-body-main">
        <h5 class="mb-3">Trip Schedules & Routes</h5>
        <div id="tripsContainer">
            @forelse($transportation->references as $tIndex => $trip)
                <div class="trip-block border rounded p-3 mb-3 bg-light" id="tripRow{{ $tIndex }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-primary">Trip Option #{{ $tIndex + 1 }}</h6>
                        @if ($tIndex == 0)
                            <button type="button" class="btn btn-sm btn-success add-trip"><i class="fa fa-plus"></i> Add
                                Trip</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-trip"><i class="fa fa-trash"></i>
                                Remove Trip</button>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Starting Point</label>
                                <input type="text" name="trips[{{ $tIndex }}][startingPoint]"
                                    class="form-control required-field" value="{{ $trip->starting_point }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">End Point</label>
                                <input type="text" name="trips[{{ $tIndex }}][endPoint]"
                                    class="form-control required-field" value="{{ $trip->end_point }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">City</label>
                                <input type="text" name="trips[{{ $tIndex }}][city]"
                                    class="form-control required-field" value="{{ $trip->city }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Country</label>
                                <input type="text" list="ccountries" name="trips[{{ $tIndex }}][country]"
                                    class="form-control required-field" value="{{ $trip->country }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Start Time</label>
                                <input type="time" name="trips[{{ $tIndex }}][startTime]"
                                    class="form-control required-field" value="{{ $trip->start_time }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">End Time</label>
                                <input type="time" name="trips[{{ $tIndex }}][endTime]"
                                    class="form-control required-field" value="{{ $trip->end_time }}" required>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                {{-- Fallback if no references exist yet (migration) use parent data --}}
                <div class="trip-block border rounded p-3 mb-3 bg-light" id="tripRow0">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-primary">Trip Option #1</h6>
                        <button type="button" class="btn btn-sm btn-success add-trip"><i class="fa fa-plus"></i> Add
                            Trip</button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Starting Point</label>
                                <input type="text" name="trips[0][startingPoint]" class="form-control required-field"
                                    value="{{ $transportation['startingPoint'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">End Point</label>
                                <input type="text" name="trips[0][endPoint]" class="form-control required-field"
                                    value="{{ $transportation['endPoint'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">City</label>
                                <input type="text" name="trips[0][city]" class="form-control required-field"
                                    value="{{ $transportation['voucher']['city'] ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Country</label>
                                <input type="text" list="ccountries" name="trips[0][country]"
                                    class="form-control required-field"
                                    value="{{ $transportation['voucher']['country'] ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Start Time</label>
                                <input type="time" name="trips[0][startTime]" class="form-control required-field"
                                    value="{{ $transportation['startTime'] }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">End Time</label>
                                <input type="time" name="trips[0][endTime]" class="form-control required-field"
                                    value="{{ $transportation['endTime'] }}" required>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<datalist id="ccountries">
    @foreach ($countries as $country)
        <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
    @endforeach
</datalist>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate max index to avoid ID collision
        let existingTrips = document.querySelectorAll('.trip-block').length;
        let tripIndex = existingTrips > 0 ? existingTrips - 1 : 0;

        document.querySelector('#tripsContainer').addEventListener('click', function(e) {
            // Add Trip
            if (e.target.closest('.add-trip')) {
                tripIndex++;
                const newTripHTML = `
                <div class="trip-block border rounded p-3 mb-3 bg-light" id="tripRow${tripIndex}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-primary">Trip Option #${tripIndex + 1}</h6>
                         <button type="button" class="btn btn-sm btn-danger remove-trip"><i class="fa fa-trash"></i> Remove Trip</button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Starting Point</label>
                                <input type="text" name="trips[${tripIndex}][startingPoint]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">End Point</label>
                                <input type="text" name="trips[${tripIndex}][endPoint]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">City</label>
                                <input type="text" name="trips[${tripIndex}][city]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Country</label>
                                <input type="text" list="ccountries" name="trips[${tripIndex}][country]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">Start Time</label>
                                <input type="time" name="trips[${tripIndex}][startTime]" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label required">End Time</label>
                                <input type="time" name="trips[${tripIndex}][endTime]" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>`;
                document.querySelector('#tripsContainer').insertAdjacentHTML('beforeend', newTripHTML);
            }

            // Remove Trip
            if (e.target.closest('.remove-trip')) {
                if (confirm('Are you sure you want to remove this trip option?')) {
                    e.target.closest('.trip-block').remove();
                }
            }
        });
    });
</script>


{{-- <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
<script>
    let map;
    let marker;
    var latitude = parseFloat("<?php echo !empty(old('latitude')) ? old('latitude') : '14.5995'; ?>")
    var longitude = parseFloat("<?php echo !empty(old('longitude')) ? old('longitude') : '120.9842'; ?>")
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
</script> --}}
