<template>
    <div id="searchForm">
        <div style="z-index: 8" class="container-fluid px-2 headerBg">
            <div
                class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
            >
                <div class="search-container p-3 shadow rounded">
                    <div class="row px-0 px-md-2 g-2 g-md-5 customSearch">
                        <!-- Location Field -->
                        <div class="col-lg-2">
                            <LocationField
                                @citySelected="updateLocation"
                                :initialLocation="location.name"
                            />
                        </div>

                        <!-- Restaurant Search Field -->
                        <div class="col-md-7 col-sm-12">
                            <InputText
                                id="restaurantSearch"
                                type="text"
                                class="form-control w-100"
                                v-model="searchQuery"
                                :placeholder="`Search restaurants at ${location.name || 'your location'}`"
                            />
                        </div>

                        <!-- Search Button -->
                        <div class="col-md-3 col-sm-12">
                            <Button
                                @click="handleSearch"
                                label="Search"
                                icon="pi pi-search"
                                :loading="loading"
                                :disabled="loading || !searchQuery"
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
import { ref, onMounted, nextTick } from "vue";
import InputText from "primevue/inputtext";
import axios from "axios";

const emit = defineEmits(["onSearch"]);

// Reactive variables
const location = ref({
    name: "", // Selected location
    lat: null,
    long: null,
    city: "",
    country: "",
});
const searchQuery = ref(""); // Restaurant search query
const loading = ref(false);

// Update location when a city is selected
const updateLocation = (city) => {
    location.value.name = city; // Update only the location name
};

// Handle search button click
const handleSearch = () => {
    const searchParams = {
        query: searchQuery.value, // Restaurant name
        location: location.value.name, // Selected location
    };
    emit("onSearch", searchParams); // Emit search parameters to parent
};

// Initialize Google Places Autocomplete
const initAutocomplete = () => {
    nextTick(() => {
        const input = document.getElementById("restaurantSearch");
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

// Get user's current location using geolocation
const getLocation = () => {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                reverseGeocode(latitude, longitude);
            },
            (error) => {
                console.error("Geolocation error:", error);
            }
        );
    } else {
        console.error("Geolocation is not supported by this browser.");
    }
};

// Reverse geocode to get the city name from latitude and longitude
const reverseGeocode = async (latitude, longitude) => {
    try {
        const response = await axios.get(
            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`
        );

        const { data } = response;

        if (data.address && data.address.city) {
            location.value.name = data.address.city; // Set the city name
        } else {
            location.value.name = "your location"; // Fallback if city is not found
        }
    } catch (error) {
        console.error("Failed to reverse geocode:", error);
        location.value.name = "your location"; // Fallback in case of error
    }
};

// Initialize geolocation on component mount
onMounted(() => {
    getLocation();
    initAutocomplete();
});
</script>