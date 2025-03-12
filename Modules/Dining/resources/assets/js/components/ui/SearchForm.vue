<template>
  <div id="searchForm">
    <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg">
      <div
        class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
      >
        <div class="search-container p-3 shadow rounded">
          <div class="row px-0 px-md-2 g-2 g-md-5 customSearch">
            <div class="col-md-9 col-sm-12">
              <InputText
                id="autocomplete"
                type="text"
                class="form-control w-100"
                v-model="location.name"
                placeholder="Where To?"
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
  import { onBeforeMount, onMounted, ref, nextTick } from "vue";
  import InputText from 'primevue/inputtext';
  import axios from 'axios';

  const emit = defineEmits(['onSearch']);
  const location = ref({
    name: "",
    lat: null,
    long: null,
    city: "",
  });  

  const handleSearch = () => {
    const { name, ...filteredValues } = location.value;
    emit('onSearch', filteredValues);
  }

  // Initialize Google Places Autocomplete
  const initAutocomplete = () => {
    nextTick(() => {
      const input = document.getElementById("autocomplete");
      if (!input) return;

      const autocomplete = new google.maps.places.Autocomplete(input, {
        componentRestrictions: { country: "PH" },
      });

      autocomplete.addListener("place_changed", () => {
        const place = autocomplete.getPlace();
        if (!place.geometry) return;

        let city = "";
        place.address_components.forEach((component) => {
          if (component.types.includes("locality")) {
            city = component.long_name;
          } else if (component.types.includes("administrative_area_level_1") && !city) {
            city = component.long_name;
          }
        });

        location.value = {
          name: place.formatted_address,
          lat: place.geometry.location.lat(),
          lng: place.geometry.location.lng(),
          city,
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

  // Reverse Geocode to Get Human-Readable Address
  const reverseGeocode = async (latitude, longitude) => {
    try {
      const response = await axios.get(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`);

      const { data } = response;

      if (data.address) {
        // Extract city from address response
        let city = data.address.city || data.address.town || data.address.village || "";

        // Update location object
        location.value = {
          name: data.display_name,
          lat: latitude,
          lng: longitude,
          city,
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
  