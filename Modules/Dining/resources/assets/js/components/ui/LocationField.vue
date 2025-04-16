<template>
    <div class="position-relative">
        <!-- Input Field with Icon -->
        <div class="input-with-icon">
            <i class="pi pi-map-marker input-icon"></i>
            <InputText
                v-model="location"
                @focus="handleInputFocus"
                @input="filterLocations"
                @blur="handleInputBlur"
                class="form-control"
            />
        </div>

        <!-- Dropdown Suggestions -->
        <div v-if="showDropdown && filteredLocations.length" class="dropdown-options">
            <div
                v-for="locationItem in filteredLocations"
                :key="locationItem"
                class="dropdown-option"
                @click="selectLocation(locationItem)"
            >
                <span>{{ locationItem }}</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, onMounted } from "vue";
import InputText from "primevue/inputtext";

// Props and Emits
const props = defineProps({
    initialLocation: String, // Initial location passed from parent
});
const emit = defineEmits(["citySelected"]);

// Hardcoded list of cities
const cities = ref([
    "Singapore",
    "Hong Kong",
    "Kuala Lumpur",
    "Bangkok",
    "Manila",
    "Cebu",
    "Davao",
    "Baguio",
    "Pattaya",
]);

// Reactive variables
const location = ref(""); // Input field value
const showDropdown = ref(false);
const filteredLocations = ref([]);

// Watch for changes to the initial location and update the input field
watch(
    () => props.initialLocation,
    (newLocation) => {
        if (newLocation) {
            location.value = newLocation; // Set the input field value
            if (!cities.value.includes(newLocation)) {
                cities.value.unshift(newLocation); // Add the geocoded location to the dropdown list
            }
        }
    },
    { immediate: true }
);

// // Set default location to "Manila" if no location is selected
// onMounted(() => {
//     if (!props.initialLocation) {
//         location.value = "Manila"; // Default to Manila
//         if (!cities.value.includes("Manila")) {
//             cities.value.unshift("Manila"); // Ensure Manila is in the dropdown list
//         }
//     }
// });

// Show dropdown when input is focused
const handleInputFocus = () => {
    showDropdown.value = true;
    filteredLocations.value = cities.value; // Show all cities initially
};

// Hide dropdown when input loses focus
const handleInputBlur = () => {
    setTimeout(() => {
        showDropdown.value = false;
    }, 200);
};

// Filter locations based on user input
const filterLocations = () => {
    if (!location.value) {
        filteredLocations.value = cities.value; // Show all cities if input is empty
    } else {
        filteredLocations.value = cities.value.filter((city) =>
            city.toLowerCase().includes(location.value.toLowerCase())
        );
    }
};

// Select a location from the dropdown
const selectLocation = (locationItem) => {
    location.value = locationItem; // Set the selected location
    showDropdown.value = false; // Hide the dropdown
    emit("citySelected", locationItem); // Emit the selected city
};
</script>

<style scoped>
.position-relative {
    position: relative;
    width: 100%;
}

.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 10px;
    color: #f614cd;
    font-size: 18px;
    z-index: 1;
}

.input-with-icon .form-control {
    padding-left: 35px; /* Add padding to avoid overlapping with the icon */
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
</style>