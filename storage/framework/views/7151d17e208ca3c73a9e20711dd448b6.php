<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label for="address" class="form-label required">Address<span class="text-danger"></span></label>
            <input wire:input="changeAddress($event.target.value)" name="address" id="address" type="text"
                   placeholder="Enter address" class="form-control mb-3"
                   value="<?php echo e($address); ?>">
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <small style="color:red"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </div>


        <div class="mb-3" hidden>
            <label for="city" class="form-label required">City <span class="text-danger">*</span></label>
            <input wire:input="changeCity($event.target.value)" type="text" id="city" name="city"
                   class="form-control required-field" id="city" wire:model="city" value="<?php echo e($city); ?>" required>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <small style="color:red"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </div>

        <div class="mb-3" hidden>
            <label for="country" class="form-label required">Country <span class="text-danger">*</span></label>
            <input wire:input="changeCountry($event.target.value)" type="text" id="country" name="country"
                   class="form-control required-field" id="country" wire:model="country" value="<?php echo e($country); ?>" required>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <small style="color:red"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
            
        </div>
        <div class="mb-3">
            <label for="latitude" class="form-label required">Pin Tour Location</label>
            <input wire:input="changeLat($event.target.value)" type="hidden" name="latitude" id="latitude"
                   value="<?php echo e(!empty(old('latitude')) ? old('latitude') : '14.5995'); ?>" wire:model="latitude" class="required-field">
            <input wire:input="changeLong($event.target.value)" type="hidden" name="longitude" wire:model="longitude" id="longitude"
                   value="<?php echo e(!empty(old('longitude')) ? old('longitude') : '120.9842'); ?>" class="required-field">
            <div wire:ignore id="demographicMap" style="height: 500px; width: 100%;"></div>

            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <small style="color:red"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </div>
    <div class="card-footer">
        <div class="mb-0 float-left">
            <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i class="fa fa-arrow-left mr-2"></i><span>
                            Back</span></button>
        </div>
        <div class="mb-0 float-right">
            <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                    class="fa fa-arrow-right ml-2"></i></button>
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
                e.set("libraries", "places"); // Add "places" library for autocomplete
                for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                e.set("callback", "initMap");
                a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                d[q] = f;
                a.onerror = () => h = n(Error(p + " could not load."));
                a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                m.head.append(a);
            }));
        d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
            d[l](f, ...n))
    })({
        key: "AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI",
        v: "weekly",
    });
</script>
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
                e.set("libraries", "places"); // Add "places" library for autocomplete
                for (k in g) e.set(k.replace(/[A-Z]/g, t => "_" + t[0].toLowerCase()), g[k]);
                e.set("callback", "initMap");
                a.src = `https://maps.${c}apis.com/maps/api/js?` + e;
                d[q] = f;
                a.onerror = () => h = n(Error(p + " could not load."));
                a.nonce = m.querySelector("script[nonce]")?.nonce || "";
                m.head.append(a);
            }));
        d[l] ? console.warn(p + " only loads once. Ignoring:", g) : d[l] = (f, ...n) => r.add(f) && u().then(() =>
            d[l](f, ...n))
    })({
        key: "AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI",
        v: "weekly",
    });
</script>

<script>
    let map;
    let marker;

    document.addEventListener("DOMContentLoaded", function () {
        initMap();
        Livewire.hook('message.processed', (message, component) => {
            initMap();
        });
    });

    async function initMap() {
        const { Map } = await google.maps.importLibrary("maps");

        let lat = parseFloat(document.getElementById("latitude").value) || 14.5995;
        let lng = parseFloat(document.getElementById("longitude").value) || 120.9842;

        map = new Map(document.getElementById("demographicMap"), {
            center: { lat, lng },
            zoom: 12,
        });

        marker = new google.maps.Marker({
            map: map,
            position: map.getCenter(),
            draggable: true
        });

        // 🔁 Update hidden lat/lng fields when marker is dragged
        google.maps.event.addListener(marker, 'dragend', function (event) {
            document.getElementById('latitude').value = event.latLng.lat();
            document.getElementById('longitude').value = event.latLng.lng();
        });

        // ✅ NEW: Reverse geocode lat/lng if not default
        if (lat !== 14.5995 || lng !== 120.9842) {
            reverseGeocode(lat, lng);
        }

        initAutocomplete();
    }

    function initAutocomplete() {
        let inputAddress = document.getElementById('address');
        let autocomplete = new google.maps.places.Autocomplete(inputAddress);

        autocomplete.addListener('place_changed', function () {
            let place = autocomplete.getPlace();
            if (!place.geometry) {
                return;
            }

            let lat = place.geometry.location.lat();
            let lng = place.geometry.location.lng();

            inputAddress.value = place.formatted_address;
            inputAddress.dispatchEvent(new Event('input', { bubbles: true }));

            let latInput = document.getElementById("latitude");
            let lngInput = document.getElementById("longitude");

            latInput.value = lat;
            lngInput.value = lng;

            latInput.dispatchEvent(new Event('input', { bubbles: true }));
            lngInput.dispatchEvent(new Event('input', { bubbles: true }));

            place.address_components.forEach((component) => {
                if (component.types.includes("locality")) {
                    document.getElementById("city").value = component.long_name;
                    document.getElementById("city").dispatchEvent(new Event('input', { bubbles: true }));
                }
                if (component.types.includes("country")) {
                    document.getElementById("country").value = component.long_name;
                    document.getElementById("country").dispatchEvent(new Event('input', { bubbles: true }));
                }
            });

            google.maps.event.trigger(inputAddress, 'blur');
            setTimeout(() => autocomplete.close(), 100);

            updateMap(lat, lng);
        });
    }

    function updateMap(lat, lng) {
        let location = new google.maps.LatLng(lat, lng);
        map.setCenter(location);
        marker.setPosition(location);
    }

    // ✅ NEW: Reverse Geocode Function - Converts Lat/Lng to Address, City, Country
    function reverseGeocode(lat, lng) {
        const geocoder = new google.maps.Geocoder();
        const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };

        geocoder.geocode({ location: latlng }, function (results, status) {
            if (status === 'OK' && results[0]) {
                const place = results[0];

                const addressInput = document.getElementById('address');
                const cityInput = document.getElementById('city');
                const countryInput = document.getElementById('country');

                addressInput.value = place.formatted_address;
                addressInput.dispatchEvent(new Event('input', { bubbles: true }));

                // Show hidden fields if needed
                cityInput.closest('.mb-3').hidden = false;
                countryInput.closest('.mb-3').hidden = false;

                place.address_components.forEach(component => {
                    if (component.types.includes("locality")) {
                        cityInput.value = component.long_name;
                        cityInput.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                    if (component.types.includes("country")) {
                        countryInput.value = component.long_name;
                        countryInput.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                });
            }
        });
    }
</script>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/components/demographic.blade.php ENDPATH**/ ?>