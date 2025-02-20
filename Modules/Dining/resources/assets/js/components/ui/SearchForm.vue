<template>
  <div id="searchForm">
    <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg">
      <div
        class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
      >
        <div class="search-container p-3 shadow rounded">
          <div class="row px-0 px-md-2 g-2 g-md-5 customSearch">
            <div class="col-md-9 col-sm-12">
              <InputText v-model="location" placeholder="Where To?" class="w-100" />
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
  import { onBeforeMount, onMounted, ref } from "vue";
  import InputText from 'primevue/inputtext';
  import axios from 'axios';

  const location = ref("");
  const philippineCities = ref([]);
  const filteredCities = ref([]);

  onBeforeMount(() => {
    getLocation();
  });

  const emit = defineEmits(['onSearch']);

  const handleSearch = () => {
    emit('onSearch', location.value);
  }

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
      const response = await axios.get(
        `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`
      );
      const { data } = response;
      if (data.display_name) {
        location.value = data.display_name;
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

  const fetchCities = async () => {
    try {
      const response = await axios.get('https://psgc.cloud/api/cities');
      if (Array.isArray(response.data)) {
        // Remove "City of" prefix and store city names
        philippineCities.value = response.data.map((city) =>({
          name: city.name.replace(/^City of\s+/i, "").trim()
        }));
      }
    } catch (error) {
      console.error('Error fetching cities:', error);
    }
  }

  // Filter Cities for AutoComplete
  const filterCity = (event) => {
    setTimeout(() => {
      if (!event.query.trim().length) {
        filteredCities.value = [...philippineCities.value];
      } else {
        filteredCities.value = philippineCities.value.filter((city) =>
          city.name.toLowerCase().startsWith(event.query.toLowerCase())
        );
      }
    }, 250);
  };

  // Fetch cities when the component is mounted
  onMounted(fetchCities);
</script>
  