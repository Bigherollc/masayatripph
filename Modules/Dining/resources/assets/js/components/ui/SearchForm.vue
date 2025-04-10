<template>
    <div id="searchForm">
        <div style="z-index: 8" class="container-fluid px-2 headerBg">
            <div
                class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
            >
                <div class="search-container p-3 shadow rounded">
                    <div class="row px-0 px-md-2 g-2 g-md-5 customSearch">
                        <div class="col-lg-2">
                            <LocationField />
                        </div>
                        <div class="col-md-7 col-sm-12">
                            <InputText
                                id="autocomplete"
                                type="text"
                                class="form-control w-100"
                                v-model="location.name"
                                :placeholder="`Search restaurants at ${location.name || 'your location'}`"
                            />
                        </div>

                        <div class="col-md-3 col-sm-12">
                            <Button
                                @click="handleSearch"
                                label="Search"
                                icon="pi pi-search"
                                :loading="loading"
                                :disabled="loading || !location"
                                class="w-100"
                                size="large"
                                raised
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import LocationField from './LocationField.vue';
import { onBeforeMount, onMounted, ref, nextTick } from "vue";
import InputText from "primevue/inputtext";
import axios from "axios";

const emit = defineEmits(["onSearch"]);
const location = ref({
    name: "",
    lat: null,
    long: null,
    city: "",
    country: "",
});

const handleSearch = () => {
    const { name, ...filteredValues } = location.value;
    emit("onSearch", filteredValues);
};

const initAutocomplete = () => {
    nextTick(() => {
        const input = document.getElementById("autocomplete");
        if (!input) return;

        const autocomplete = new google.maps.places.Autocomplete(input, {
            componentRestrictions: { country: "PH" }, // Restrict to the Philippines
        });

        autocomplete.addListener("place_changed", () => {
            const place = autocomplete.getPlace();
            if (!place.geometry) return;

            let country = "";
            let city = "";

            // Extract country and city from address components
            place.address_components.forEach((component) => {
                if (component.types.includes("country")) {
                    country = component.long_name;
                }
                if (component.types.includes("locality")) {
                    city = component.long_name;
                }
            });

            // Update location with full address after user selection
            location.value = {
                name: place.formatted_address, // Full address
                lat: place.geometry.location.lat(),
                lng: place.geometry.location.lng(),
                city,
                country,
            };
        });
    });
};

const getLocation = () => {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                reverseGeocode(latitude, longitude);
            },
            (error) => {
                handleLocationError(error);
            }
        );
    } else {
        console.error("Geolocation is not supported by this browser.");
    }
};

const reverseGeocode = async (latitude, longitude) => {
    try {
        const response = await axios.get(
            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`
        );

        const { data } = response;

        if (data.address) {
            // Extract country from address response
            const country = data.address.country;

            // Update location object with only the country on initial load
            location.value = {
                name: country, // Only country name
                lat: latitude,
                lng: longitude,
                city: "",
                country,
            };

            handleSearch();
        }
    } catch (error) {
        console.error("Failed to get address.");
    }
};

// Handle Location Errors
const handleLocationError = (error) => {
    switch (error.code) {
        case error.PERMISSION_DENIED:
            console.error("User denied the request for Geolocation.");
            break;
        case error.POSITION_UNAVAILABLE:
            console.error("Location information is unavailable.");
            break;
        case error.TIMEOUT:
            console.error("The request to get user location timed out.");
            break;
        default:
            console.error("An unknown error occurred.");
    }
};

onBeforeMount(() => {
    getLocation();
});

onMounted(() => {
    initAutocomplete();
});
</script>
