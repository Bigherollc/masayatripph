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
                                    id="street_address" value="<?php echo e(old('street_address')); ?>" required>

                                <input type="hidden" id="latitude" name="latitude">
                                <input type="hidden" id="longitude" name="longitude">
                                <?php $__errorArgs = ['street_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color:red"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="city" class="form-label required">City</label>
                                <input type="text" name="city" class="form-control required-field" id="city"
                                    value="<?php echo e(old('city')); ?>" required>
                                <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color:red"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-6">
                                <label for="country" class="form-label required">Country</label>
                                <select name="country_id" class="form-control required-field" id="country" required>
                                    <option value="">Select Country</option>
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->id); ?>" <?php echo e(old('country')==$country->name ? 'selected' :
                                        ''); ?>><?php echo e($country->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color:red"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>
<script 
  src="https://maps.googleapis.com/maps/api/js?key=<?php echo e(config('app.google_maps_api_key')); ?>&libraries=places&callback=initAutocomplete"
  async defer
></script>
<script>
window.initAutocomplete = function () {
    const input = document.getElementById("street_address");
    if (!input) return;

    const autocomplete = new google.maps.places.Autocomplete(input);

    autocomplete.addListener("place_changed", () => {
        const place = autocomplete.getPlace();

        if (!place.geometry) {
            console.warn("No details available for input:", place.name);
            return;
        }

        const lat = place.geometry.location.lat();
        const lng = place.geometry.location.lng();

        const addressComponents = place.address_components;
        let city = "";
        let country = "";

        if (addressComponents) {
            for (const component of addressComponents) {
                if (component.types.includes("locality")) {
                    city = component.long_name;                    
                }

                if (component.types.includes("country")) {
                    country = component.long_name;
                }

            }
        }

        console.log("Address:", place.formatted_address);
        console.log("City:", city);
        console.log("country:", country);
        console.log("Lat:", lat, "Lng:", lng);

        const latField = document.getElementById("latitude");
        const lngField = document.getElementById("longitude");
        if (latField && lngField) {
            latField.value = lat;
            lngField.value = lng;
        }

        const cityField = document.getElementById("city");
        if (cityField) {
            cityField.value = city;
        }

        const countrySelect = document.getElementById("country");
            if (countrySelect) {
            for (const option of countrySelect.options) {
                if (option.text.trim().toLowerCase() === country.trim().toLowerCase()) {
                    option.selected = true;
                    break;
                }
            }
        }

    });

};
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/restaurant/create/demographic.blade.php ENDPATH**/ ?>