<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label for="address" class="form-label required">Address</label>
            <input wire:input="changeAddress($event.target.value)" name="address" id="address" type="text"
                placeholder="Enter address" class="form-control mb-3" value="{{ $address }}">
            @error('address')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3" id="city-container" hidden>
            <label for="city" class="form-label required">City <span class="text-danger">*</span></label>
            <input type="text" id="city" name="city" class="form-control required-field" wire:model="city"
                required>
            @error('city')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3" id="country-container" hidden>
            <label for="country" class="form-label required">Country <span class="text-danger">*</span></label>
            <input type="text" id="country" name="country" class="form-control required-field" wire:model="country"
                required>
            @error('country')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="latitude" class="form-label required">Pin Tour Location</label>
            <input type="hidden" name="latitude" id="latitude" wire:model="latitude">
            <input type="hidden" name="longitude" id="longitude" wire:model="longitude">

            <div wire:ignore id="demographicMap" style="height: 500px; width: 100%; border-radius: 8px;"></div>

            @error('latitude')
                <small style="color:red">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="card-footer">
        <div class="mb-0 float-left">
            <button wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1">
                <i class="fa fa-arrow-left mr-2"></i><span>Back</span>
            </button>
        </div>
        <div class="mb-0 float-right">
            <button wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1">
                <span>Next</span><i class="fa fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>
</div>

<script>
    (g => {
        var h, a, k, p = "The Google Maps JavaScript API",
            c = "google",
            l = "importLibrary",
            q = "__ib__",
            m = document,
            b = window;
        b = b[c] || (b[c] = {});
        var d = b.maps || (b.maps = {}),
            r = new Set,
            e = new URLSearchParams,
            u = () => h || (h = new Promise(async (f, n) => {
                await (a = m.createElement("script"));
                e.set("libraries", "places");
                for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                e.set("callback", "initMap");
                a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                d[q] = f;
                a.onerror = () => h = n(Error(p + " could not load."));
                a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                m.head.append(a);
            }));
        d[l] ? console.warn(p + " only loads once.") : d[l] = (f, ...n) => r.add(f) && u().then(() => d[l](f, ...n))
    })({
        key: "AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI", // Replace with your actual key
        v: "weekly",
    });
</script>

<script>
    let map;
    let marker;

    document.addEventListener("DOMContentLoaded", function() {
        initMap();
        // Re-initialize map after Livewire updates (e.g., validation or step changes)
        Livewire.hook('message.processed', (message, component) => {
            initMap();
        });
    });

    async function initMap() {
        const {
            Map
        } = await google.maps.importLibrary("maps");

        let lat = parseFloat(document.getElementById("latitude").value) || 14.5995;
        let lng = parseFloat(document.getElementById("longitude").value) || 120.9842;

        map = new Map(document.getElementById("demographicMap"), {
            center: {
                lat,
                lng
            },
            zoom: 15,
            mapTypeControl: false
        });

        marker = new google.maps.Marker({
            map: map,
            position: {
                lat,
                lng
            },
            draggable: true,
            animation: google.maps.Animation.DROP
        });

        // 🔁 UPDATE: Dragging the pin now also triggers reverse geocoding
        google.maps.event.addListener(marker, 'dragend', function(event) {
            let newLat = event.latLng.lat();
            let newLng = event.latLng.lng();

            document.getElementById('latitude').value = newLat;
            document.getElementById('longitude').value = newLng;

            // Sync with Livewire
            document.getElementById('latitude').dispatchEvent(new Event('input', {
                bubbles: true
            }));
            document.getElementById('longitude').dispatchEvent(new Event('input', {
                bubbles: true
            }));

            reverseGeocode(newLat, newLng);
        });

        // Initial Geocode if coordinates exist
        if (lat !== 14.5995 || lng !== 120.9842) {
            reverseGeocode(lat, lng);
        }

        initAutocomplete();
    }

    function initAutocomplete() {
        let inputAddress = document.getElementById('address');
        let autocomplete = new google.maps.places.Autocomplete(inputAddress);

        autocomplete.addListener('place_changed', function() {
            let place = autocomplete.getPlace();
            if (!place.geometry) return;

            let lat = place.geometry.location.lat();
            let lng = place.geometry.location.lng();

            // Update inputs
            inputAddress.value = place.formatted_address;
            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;

            // Trigger Livewire sync
            inputAddress.dispatchEvent(new Event('input', {
                bubbles: true
            }));
            document.getElementById("latitude").dispatchEvent(new Event('input', {
                bubbles: true
            }));
            document.getElementById("longitude").dispatchEvent(new Event('input', {
                bubbles: true
            }));

            parseAddressComponents(place);
            updateMap(lat, lng);
        });
    }

    function reverseGeocode(lat, lng) {
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({
            location: {
                lat,
                lng
            }
        }, function(results, status) {
            if (status === 'OK' && results[0]) {
                const place = results[0];
                document.getElementById('address').value = place.formatted_address;
                document.getElementById('address').dispatchEvent(new Event('input', {
                    bubbles: true
                }));

                parseAddressComponents(place);
            }
        });
    }

    // Helper to extract city/country and show hidden fields
    function parseAddressComponents(place) {
        const cityInput = document.getElementById("city");
        const countryInput = document.getElementById("country");

        place.address_components.forEach((component) => {
            // Check for City (Locality or Administrative Area L2)
            if (component.types.includes("locality") || component.types.includes(
                "administrative_area_level_2")) {
                cityInput.value = component.long_name;
                cityInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                document.getElementById('city-container').hidden = false;
            }
            // Check for Country
            if (component.types.includes("country")) {
                countryInput.value = component.long_name;
                countryInput.dispatchEvent(new Event('input', {
                    bubbles: true
                }));
                document.getElementById('country-container').hidden = false;
            }
        });
    }

    function updateMap(lat, lng) {
        let location = new google.maps.LatLng(lat, lng);
        map.setCenter(location);
        marker.setPosition(location);
    }
</script>
