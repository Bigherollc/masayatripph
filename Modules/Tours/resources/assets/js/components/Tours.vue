<template>
    <div> 
        <form id="searchForm">
            <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg">
                <div
                class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
                >
                <div class="search-container p-3 shadow rounded">
                    <div class="row px-0 md:px-2 g-2 g-md-5 customSearch">
                        
                        <div class="col-lg-8 col-sm-12">
                            <InputText type="text" v-model="destination" class="w-100" placeholder="Destination"/>
                        </div>
                    
                        <div class="col-lg-4 col-sm-12">
                            <Button
                            @click="searchTours()"
                            label="Search"
                            icon="pi pi-search"
                            :loading="loading"
                            :disabled="loading || rooms > 9"
                            class="w-100"
                            size="large"
                            raised
                            />
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </form>
        <div class="row container mx-auto py-4" style="z-index: 1">
            <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3">
                <div class="w-100 bg-white border rounded" style="z-index: 1">
                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h1 text-start">Filter by:</div>
                    </div>

                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Tours Type</div>
                        <div class="mt-2">
                        <div class="d-flex flex-column gap-2">
                            <div
                            v-for="type in tourTypes"
                            :key="type.value"
                            class="d-flex align-items-center gap-2"
                            >
                            <Checkbox
                                v-model="selectedTourType"
                                :value="type.value"
                                :disabled="loading"
                                @change="searchTours()"
                            />
                            <small>{{ type.label }}</small>
                            </div>

                            <div
                            v-for="filter in filters"
                            :key="filter.value"
                            class="d-flex align-items-center gap-2"
                            >
                                <Checkbox
                                    v-model="selectedFilter"
                                    :value="filter.value"
                                    :disabled="loading"
                                    @change="searchTours()"
                                />
                                <small>{{ filter.label }}</small>
                            </div>

                            <div
                            v-for="tag in tags"
                            :key="tag.value"
                            class="d-flex align-items-center gap-2"
                            >
                                <Checkbox
                                    v-model="selectedTag"
                                    :value="tag.value"
                                    :disabled="loading"
                                    @change="searchTours()"
                                />
                                <small>{{ tag.label }}</small>
                            </div>
                        </div>
                        </div>
                    </div>

                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Inclusions</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div
                                v-for="inclusion in inclusions"
                                :key="inclusion.id"
                                class="d-flex align-items-center gap-2"
                                >
                                <Checkbox
                                    v-model="selectedInclusion"
                                    :value="inclusion.id"
                                    :disabled="loading"
                                    @change="searchTours()"
                                />
                                <small> <i :class="`${inclusion.icon} fa-fw`"></i> {{ inclusion.label }}</small>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-9 p-2" v-if="loading">
                <div class="w-100 h-100 d-flex justify-content-center mt-5">
                <div class="d-flex flex-column text-center align-items-center">
                    <div
                    class="spinner-border theme"
                    role="status"
                    style="width: 3rem; height: 3rem"
                    >
                    <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="fs-5 lh-1 theme my-3">
                    Searching tours, please wait ....
                    </div>
                </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-9 p-2" v-else-if="tours.total > 0">
                <div class="row">
                    <div class="col-12 py-3">
                        <div class="float-end">
                            <Select v-model="selectedCountry" showClear optionLabel="country" @change="changeCountry"  :options="locations" placeholder="Select Country"/>
                        </div>
                    </div>
                    <div class="col-12 py-3" v-if="selectedCountry != null && selectedCountry.cities != null">
                        <div class="row">
                            <div v-for="(city, key) in selectedCountry.cities" :key="key"  class="col-md-3 ">
                                <div
                                    :class="['btn shadow-sm w-100 mb-1', { 'nir-btn':  selectedCity === city, 'nir-btn-black': selectedCity !== city }]"
                                    @click="changeCity(city)"
                                    :aria-checked="selectedCity === city ? 'true' : 'false'"
                                    v-tooltip.top="city"
                                >
                                    <div class="text-center">
                                        <input
                                            type="radio"
                                            :value="city"
                                            v-model="selectedCity"
                                            :id="key"
                                            class="d-none"
                                        />
                                        <h5 class="text-white mt-1 mb-0">{{ city.length > 15 ? city.substring(0, 15) + '...' : city  }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-xl-6 p-1 md:p-3  mt-1 md:mt-2" v-for="(tour, index) in tours.data" >

                        <div class="image-container">
                            <a :href="`/tours/${tour.id}?destination=${encodeURIComponent(destination)}`">
                             <img :src="getPrimaryImage(tour.images)" :alt="tour.name" class="img-fluid  shadow-sm">
                            </a>
                            <div class="overlay-text-top">
                                <small class="text-truncate">Valid until {{ tour.valid_until }} </small>
                            </div>
                            <div class="overlay-text-bottom">
                                <small class="fs-6 text-truncate"> {{ tour.city }} , {{ tour.country }} </small>
                            </div>
                        </div>

                        <div class="d-flex flex-column md:flex-row justify-content-between align-items-center my-3">
                            <div>
                                <a
                                    :href="`/tours/${tour.id}?destination=${encodeURIComponent(destination)}`"
                                    class="text-truncate w-100 fs-6"
                                    style="font-weight: 550"
                                    href=""
                                    >{{ tour.name }}
                                </a>
                            </div>
                            <div class="d-flex flex-column">
                                <div class="fs-6 lh-1 fw-bold theme">
                                    {{ tour.price }} ({{ tour.masaya_points }} points)
                                </div> 
                                <div class="fs-6 lh-1 fw-bold theme text-center mt-0 md:mt-2">
                                    <span v-if="tour.pax == 1">/ Person</span>
                                    <span v-else>For {{ tour.pax }} Person</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="d-flex align-items-center justify-content-center mt-2"
                        v-if="tours.total > 12"
                        >
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-lg">
                            <li
                                class="page-item"
                                :class="{'disabled': !tours.prev_page_url}"
                            >
                                <button
                                class="page-link"
                                @click="changePage(tours.current_page - 1)"
                                :disabled="!tours.prev_page_url"
                                >
                                Previous
                                </button>
                            </li>

                            <li
                                class="page-item"
                                :class="{'disabled': !tours.next_page_url}"
                            >
                                <button
                                class="page-link"
                                @click="changePage(tours.current_page + 1)"
                                :disabled="!tours.next_page_url"
                                >
                                Next
                                </button>
                            </li>
                            </ul>
                        </nav>
                        </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-9 p-2" v-else>
                <div class="w-100 h-100 d-flex justify-content-center mt-5">
                <div class="d-flex flex-column text-center align-items-center">
                    <div>
                    <i class="fas fa-times-circle fa-3x text-danger"></i>
                    </div>
                    <div class="fs-5 lh-1 theme my-3">
                    No tours found!
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue';
import axios from 'axios';

const loading = ref(false);
const filteredDestination = ref();
const selectedCountry = ref(null);
const selectedCity = ref(null);
const locations = ref([]);
const destination = ref();
const dates = ref([]);
const tours = ref({
  data: [],
  current_page: 1,
  last_page: 1,
  next_page_url: null,
  prev_page_url: null,
});
const selectedTourType = ref([]);
const tourTypes = ref([]);
const selectedFilter = ref([]);
const filters = ref([]);
const selectedInclusion = ref([]);
const inclusions = ref([]);


onMounted(() => {
    const currentUrl = window.location.href;
    const urlParams = new URLSearchParams(new URL(currentUrl).search);
    destination.value =  urlParams.get('destination') || null;

    tourTypes.value.push(
        { 
            label: 'Group Inclusive Tour (GIT)',
            value: 'git' 
        },
        { 
            label: 'Free Independent Tourist (FIT)',
            value: 'fit' 
        }
    );

    filters.value.push(
        { 
            label: 'With Accommodation',
            value: 'accommodation' 
        },
        { 
            label: 'With Transportation',
            value: 'transportation' 
        }
    );

    fetchLocations();
    fetchInclusions();
    searchTours();
});


const fetchLocations = async () => {
  try {
    const response = await axios.get('/api/tours/locations');
    locations.value = response.data.locations;
  } catch (error) {
    console.error('Error fetching locations:', error);
  } 
};

const fetchInclusions = async () => {
  try {
    const response = await axios.get('/api/tours/inclusions');
    inclusions.value = response.data.inclusions;
  } catch (error) {
    console.error('Error fetching locations:', error);
  } 
};

const searchTours = async (page = 1) => {

  loading.value = true;
  if(page > 1) {
    window.scrollTo({
      top: 0,
      behavior: 'smooth', // Smooth scrolling
    });
  }
  try {
    const response = await axios.get('/api/tours/search', {
      params: {
        page: page,
        destination: destination.value,
        country: selectedCountry.value != null ? selectedCountry.value.country : null,
        city: selectedCity.value,
        inclusions: selectedInclusion.value,
        tour_types: selectedTourType.value,
        filters: selectedFilter.value,
      },
    });

    tours.value = response.data.tours;

  } catch (error) {
    console.error('Error fetching tours:', error);
  } finally {
    loading.value = false;
  }
};

const searchDestination = (event) => {
    setTimeout(() => {
        if (!event.query.trim().length) {
            filteredDestination.value = [...tours.value];
        } else {
          filteredDestination.value = tours.value.filter((tour) => {
                return tour.name.toLowerCase().startsWith(event.query.toLowerCase()) || tour.country.toLowerCase().startsWith(event.query.toLowerCase()) || tour.city.toLowerCase().startsWith(event.query.toLowerCase());
            });
        }
    }, 250);
}

const changePage = (page) => {
  if (page >= 1 && page <= tours.value.last_page) {
    searchTours(page);
  }
};

const changeCountry = async () => {
    selectedCity.value = null;
    searchTours();
};

const changeCity = async (city) => {
    selectedCity.value = city;
    searchTours();
};

const formattedDateRange = computed(() => {
  if (dates.value.length === 2) {
    return [formatDate(dates.value[0]),  formatDate(dates.value[1])];
  }
  return [];
});

const getPrimaryImage = (images) => {
    const primary = images.find(image => image.primary === 1);
    return primary ? primary.url : images[0].url;
};

const formatDate = (date) => {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
  return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};

</script>