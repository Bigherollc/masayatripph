<template>

    <div id="searchForm">
        <div style="z-index: 8" class="container-fluid px-2 headerBg">
            <div
                class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
            >
                <!-- Location Field -->
                <!-- <div class="col-lg-2 p-1 shadow rounded mb-3">
                    <LocationField
                        @citySelected="updateLocation"
                        :initialLocation="location.name"
                        :translations="props.translations"
                    />
                </div> -->
                <div class="search-container p-3 shadow rounded">
                    <div class="row px-0 px-md-2 g-2 g-md-5 customSearch">

                        <!-- Restaurant Search Field -->
                        <div class="col-md-9 col-sm-12 position-relative">
                            <InputText
                                id="restaurantSearch"
                                type="text"
                                class="form-control w-100"
                                v-model="searchQuery"
                                @focus="toggleDropdown"
                                @input="filterRestaurantsByKeyword"
                                @blur="closeDropdown"
                                @keyup.enter="handleSearch"
                                :placeholder="searchPlaceholder"
                            />
                            <!-- Updated Dropdown Suggestions -->
                            <div v-if="showDropdown" class="popper-destination">
                                <div class="row">
                                    <div class="col-md-12 d-flex flex-column gap-2">
                                        <label>{{ props.translations?.popular_restaurants_near_you || 'Popular Restaurants near you' }}</label>
                                        <div v-if="loading" class="d-flex justify-content-center">
                                            <i class="fa-solid fa-spinner spinner"></i>
                                        </div>
                                        <div v-else>
                                            <div v-if="filteredRestaurants.length" class="d-flex gap-2 flex-wrap">
                                                <div
                                                    class="d-flex gap-2 align-items-center"
                                                    v-for="restaurant in filteredRestaurants"
                                                    :key="restaurant.id"
                                                    :style="getItemStyles(mouseOveredRestaurant.id === restaurant.id)"
                                                    @mouseover="handleRestaurantMouseover(restaurant)"
                                                    @mouseleave="handleRestaurantMouseleave"
                                                    @click="selectRestaurant(restaurant)"
                                                >
                                                    <img :src="restaurant?.restaurant_image || 'https://picsum.photos/id/42/300/200'" alt="" class="custom-image" />
                                                    <div class="d-flex flex-column gap-1 text-left">
                                                        <p class="m-0 fw-semibold fs-6">{{ restaurant.name }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-else class="text-center text-muted">
                                                {{ props.translations?.no_restaurants_match || 'No restaurants match.' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Search Button -->
                        <div class="col-md-3 col-sm-12">
                            <Button
                                @click="handleSearch"
                                :label="props.translations?.search || 'Search'"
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
import { ref, onMounted, watch, computed } from "vue";
import InputText from "primevue/inputtext";
import Button from "primevue/button";
import axios from "axios";

const props = defineProps({
    translations: {
        type: Object,
        default: () => ({})
    }
});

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
const allRestaurants = ref([]); // Preloaded list of all restaurants
const cityRestaurants = ref([]); // Restaurants fetched for the selected city
const filteredRestaurants = ref([]); // Dropdown restaurant suggestions
const showDropdown = ref(false); // Dropdown visibility
const loading = ref(false);
const mouseOveredRestaurant = ref({});

// Update location when a city is selected
const updateLocation = (city) => {
    location.value.name = city; // Update only the location name
};

// Helper function to translate city names
const translateCityName = (cityName) => {
    if (!cityName || !props.translations) return cityName;
    
    // Convert city name to translation key
    const cityKey = cityName.toLowerCase().replace(/\s+/g, '_');
    return props.translations[cityKey] || cityName;
};

// Helper function to get the translated search placeholder
const searchPlaceholder = computed(() => {
    const translatedLocation = location.value.name ? 
        translateCityName(location.value.name) : 
        (props.translations?.your_location || 'your location');
    
    const searchTemplate = props.translations?.search_restaurants_at || 'Search restaurants at :location';
    const result = searchTemplate.replace(':location', translatedLocation);
    
    // Debug logging
    console.log('SearchPlaceholder computed:', {
        locationName: location.value.name,
        translatedLocation,
        searchTemplate,
        result,
        translations: props.translations
    });
    
    return result;
});

// Fetch restaurants for the dropdown
const fetchRestaurants = async () => {
    if (!location.value.name) {
        cityRestaurants.value = [];
        filteredRestaurants.value = [];
        return;
    }

    try {
        const { data } = await axios.get("/api/v1/dining/restaurants/all", {
            params: {
                query: searchQuery.value,
                city:  location.value.name, // Hardcoded city for testing
                limit: 6, // Limit the number of suggestions
            },
        });

        cityRestaurants.value = data; // Store fetched restaurants in cityRestaurants
        filteredRestaurants.value = cityRestaurants.value; // Initially populate filteredRestaurants
    } catch (error) {
        console.error("Error fetching restaurants:", error);
    }
};

// Fetch all restaurants on mount
const preloadAllRestaurants = async () => {
    try {
        loading.value = true;
        const { data } = await axios.get("/api/v1/dining/restaurants/all"); // Endpoint to fetch all restaurants
        allRestaurants.value = data; // Assuming API returns a list of restaurants
    } catch (error) {
        console.error("Error preloading restaurants:", error);
    } finally {
        loading.value = false;
    }
};

// Filter restaurants dynamically based on the search query
const filterRestaurantsByKeyword = () => {
    if (!searchQuery.value) {
        filteredRestaurants.value = cityRestaurants.value;
        return;
    }

    filteredRestaurants.value = allRestaurants.value.filter((restaurant) =>
        restaurant.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
};

// Handle dropdown visibility
const toggleDropdown = () => {
    showDropdown.value = true;
};

const closeDropdown = () => {
    setTimeout(() => {
        showDropdown.value = false;
    }, 200); // Delay to allow click events to register
};

// Select a restaurant from the dropdown
const selectRestaurant = (restaurant) => {
    searchQuery.value = restaurant.name; // Set the selected restaurant name
    showDropdown.value = false; // Hide the dropdown
};

// Handle search button click
const handleSearch = () => {
    const searchParams = {
        query: searchQuery.value, // Restaurant name
        // city: location.value.name, // Selected location
    };
    emit("onSearch", searchParams); // Emit search parameters to parent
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

const handleRestaurantMouseover = (restaurant) => {
    mouseOveredRestaurant.value = restaurant;
};

const handleRestaurantMouseleave = () => {
    mouseOveredRestaurant.value = {};
};

const getItemStyles = (isHover) => `
    background-color: ${isHover ? "#F614CD" : "white"};
    flex: 0 0 calc(50% - 4px); /* Each item takes up 50% of the row */
    box-sizing: border-box;
    padding: 10px;
    text-align: center;
    color: ${isHover ? "white" : "#777777"};
    border-radius: 8px;
    cursor: pointer;
    transition: 300ms;
`;

// Watch for changes to location.name
watch(
    () => location.value.name,
    (newName) => {
        if (newName && newName !== "your location") {
            fetchRestaurants(); // Fetch restaurants when location.name changes
        }
    }
);

// Initialize geolocation on component mount
onMounted(() => {
    location.value.name = "Manila"; // Default location
    preloadAllRestaurants(); // Preload all restaurants
    getLocation();
});
</script>

<style scoped>
.position-relative {
    position: relative;
}

.dropdown-options {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-top: 5px;
    z-index: 10;
    list-style: none;
    padding: 0;
    max-height: 200px;
    overflow-y: auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.dropdown-option {
    display: flex;
    align-items: center;
    padding: 10px;
    cursor: pointer;
    font-size: 16px;
    color: #333;
    transition: background-color 0.2s;
}

.dropdown-option:hover {
    background-color: #f0f0f0;
}

.popper-destination {
    position: absolute;
    background-color: white;
    width: 100%;
    padding: 16px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
    z-index: 999;
    top: 55px;
    max-height: 300px; /* Set a maximum height for the dropdown */
    overflow-y: auto; /* Make the dropdown scrollable */
  }
  .custom-image {
    width: 48px;
    height: 48px;
    border-radius: 8px;
  }
  .spinner {
      animation: spin 1s linear infinite;
      font-size: 36px;
      width: 36px;
      height: 36px;
  }

  @keyframes spin {
      from {
        transform: rotate(0deg);
      }
      to {
        transform: rotate(360deg);
      }
  }
</style>