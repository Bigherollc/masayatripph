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
                    <input wire:model="latitude" type="hidden" name="latitude" id="latitude"
                           value="{{ !empty(old('latitude')) ? old('latitude') : '14.5995' }}" class="required-field">
                    <input wire:model="longitude" type="hidden"  name="longitude" id="longitude"
                           value="{{ !empty(old('longitude')) ? old('longitude') : '120.9842' }}"
                           class="required-field">
                    <div wire:ignore id="demographicMap" style="height: 500px; width: 100%;"></div>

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

<script>
    (g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})({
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
            center: { lat: lat, lng:  lng },
            zoom: 8,
        });

        marker = new google.maps.Marker({
            map: map,
            position: map.getCenter(),
            draggable: true
        });

        google.maps.event.addListener(marker, 'dragend', function(event) {
            document.getElementById('latitude').value = event.latLng.lat();
            document.getElementById('longitude').value = event.latLng.lng();
        });
    }

    initMap();

</script>
