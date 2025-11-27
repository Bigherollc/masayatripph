<div class="row">
    <div class="col-12">
        <div class="card" wire:ignore>
            <div class="card-header">
                <h5>Demographic Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="address" class="form-label required">Address<span class="text-danger">*</span></label>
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

                <div class="mb-3">
                    <label for="city" class="form-label required">City <span class="text-danger">*</span></label>
                    <input wire:model.defer="city" type="text" id="city" name="city"
                        class="form-control required-field" required>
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

                <div class="mb-3">
                    <label for="province" class="form-label required">Province <span class="text-danger">*</span></label>
                    <input wire:input="changeProvice($event.target.value)" type="text" id="province" name="city"
                        class="form-control required-field" id="city" value="<?php echo e($province); ?>" required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['province'];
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
                    <label for="postal" class="form-label required">Postal code <span class="text-danger">*</span></label>
                    <input wire:input="changePostal($event.target.value)" type="text" id="postal" name="postal"
                        class="form-control required-field" id="city" value="<?php echo e($postal); ?>" required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['postal'];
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
                    <label for="country" class="form-label required">Country <span class="text-danger">*</span></label>
                    <input wire:input="changeCountry($event.target.value)" type="text" id="country" name="country"
                        class="form-control required-field" id="country" value="<?php echo e($country); ?>" required>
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
                    <label for="latitude" class="form-label required">Pin Hotel Location</label>
                    <input wire:input="changeLat($event.target.value)" type="hidden" name="latitude" id="latitude"
                        value="<?php echo e($latitude); ?>" class="required-field" >
                    <input wire:input="changeLong($event.target.value)" type="hidden" name="longitude" id="longitude"
                        value="<?php echo e($longitude); ?>" class="required-field">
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
                    <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i class="fa fa-arrow-left"></i><span>
                            Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                            class="fa fa-arrow-right"></i></button>
                </div>
            </div>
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
    let map;
    let marker;

    document.addEventListener("DOMContentLoaded", function() {
        initMap();

        Livewire.hook('message.processed', (message, component) => {
            initMap();
        });
    });

    async function initMap() {
        const { Map } = await google.maps.importLibrary("maps");
        const { Geocoder } = await google.maps.importLibrary("geocoding");

        let lat = parseFloat(document.getElementById("latitude").value) || 14.5995;
        let lng = parseFloat(document.getElementById("longitude").value) || 120.9842;


        map = new Map(document.getElementById("demographicMap"), {
            center: { lat, lng },
            zoom: 12,
            zoomControl: true,
        });

        marker = new google.maps.Marker({
            map: map,
            position: map.getCenter(),
            draggable: true,
        });

        google.maps.event.addListener(marker, 'dragend', function(event) {
            document.getElementById('latitude').value = event.latLng.lat();
            document.getElementById('longitude').value = event.latLng.lng();
        });

        initAutocomplete();

        // If address has value on load, geocode and update map
        const addressInput = document.getElementById("address");
        if (addressInput.value.trim() !== "") {
            const geocoder = new Geocoder();
            geocoder.geocode({ address: addressInput.value }, function(results, status) {
                if (status === "OK" && results[0]) {
                    const location = results[0].geometry.location;

                    updateMap(location.lat(), location.lng());

                    document.getElementById("latitude").value = location.lat();
                    document.getElementById("longitude").value = location.lng();
                }
            });
        }
        console.log('LAT',lat)
        console.log('LANG',lng)
    }

    function initAutocomplete() {
        const inputAddress = document.getElementById('address');
        const autocomplete = new google.maps.places.Autocomplete(inputAddress);

        autocomplete.addListener('place_changed', function () {
            const place = autocomplete.getPlace();
            if (!place.geometry) return;

            const lat = place.geometry.location.lat(); // Latitude from place
            const lng = place.geometry.location.lng(); // Longitude from place

            // ✅ Set address value
            document.getElementById("address").value = place.formatted_address ?? place.name;
            document.getElementById("address").dispatchEvent(new Event('input', { bubbles: true }));

            // ✅ Set latitude and longitude fields directly
            document.getElementById("latitude").value = lat;
            document.getElementById("latitude").dispatchEvent(new Event('input', { bubbles: true }));

            document.getElementById("longitude").value = lng;
            document.getElementById("longitude").dispatchEvent(new Event('input', { bubbles: true }));

            // ✅ Set city and country directly from address components
            place.address_components.forEach((component) => {
                console.log(component)
                if (component.types.includes("locality")) {
                    document.getElementById("city").value = component.long_name;
                    document.getElementById("city").dispatchEvent(new Event('input', { bubbles: true }));
                }
                if (component.types.includes("country")) {
                    document.getElementById("country").value = component.long_name;
                    document.getElementById("country").dispatchEvent(new Event('input', { bubbles: true }));
                }

                if (component.types.includes("postal_code")) {
                    document.getElementById("postal").value = component.long_name;
                    document.getElementById("postal").dispatchEvent(new Event('input', { bubbles: true }));
                }

                if (component.types.includes("administrative_area_level_1")) {
                    document.getElementById("province").value = component.long_name;
                    document.getElementById("province").dispatchEvent(new Event('input', { bubbles: true }));
                }
            });

            // ✅ Blur and close autocomplete
            google.maps.event.trigger(document.getElementById("address"), 'blur');
            setTimeout(() => autocomplete.close(), 100);

            // ✅ Update map and marker
            updateMap(lat, lng);
        });
    }


    function updateMap(lat, lng) {
        let location = new google.maps.LatLng(lat, lng);
        map.setCenter(location);
        marker.setPosition(location);
    }
</script>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/components/demographic.blade.php ENDPATH**/ ?>