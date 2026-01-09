<template>
    <div>
        <form id="searchForm" @submit.prevent>
            <div style="z-index: 8" class="container-fluid px-2 headerBg">
                <div class="container w-12 md:w-7 position-absolute top-50 start-50 translate-middle">
                    <div class="search-container px-2 pt-4  shadow rounded">
                        <div class="row px-0 md:px-2 g-2 g-md-3 customSearch position-relative">
                            <div class="col-lg-12">
                                <div class="w-100 position-relative" ref="destinationRef" tabindex="-1"
                                    @blur="handleTypeAheadBlur">
                                    <InputText @focus="handleInputTextFocus" v-model="destination"
                                        :placeholder="props.translations.where_to || 'Where to?'" size="large"
                                        @blur="handleTypeAheadBlur" @keyup.enter="searchTours(true)" />
                                    <div v-if="showTypeAhead" class="popper-destination">
                                        <div class="row">
                                            <div class="col-md-12">

                                                <div v-if="loading" class="d-flex justify-content-center">
                                                    <i class="fa-solid fa-spinner spinner"></i>
                                                </div>
                                                <div class="d-flex flex-column gap-2 w-100" v-else>
                                                    <div class="d-flex gap-2 align-items-center"
                                                        v-for="location in locations" :key="location.country" :style="getItemStyles(
                                                            mouseOveredDestination.country === location.country
                                                        )
                                                            " @mouseover="handleDestinationMouseover(location)"
                                                        @mouseleave="handleDestinationMouseleave"
                                                        @click="handleDestinationClick(location)">
                                                        <div>
                                                            <i class="fas fa-map-location"></i>
                                                        </div>
                                                        <div class="d-flex flex-column gap-1 text-left">
                                                            <p class="m-0 fw-semibold fs-6">
                                                                {{ location.country }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <DatePicker v-model="desired_date" :minDate="minDate" dateFormat="dd M yy" class="w-100"
                                    :placeholder="props.translations.travel_date || 'Travel Date'" />
                            </div>
                            <div class="col-lg-6">
                                <InputNumber v-model="pax" :step="1" :min="1" showButtons fluid
                                    :placeholder="props.translations.number_of_travellers || 'Number of Travellers'" />
                            </div>
                        </div>
                        <Button @click="searchTours(true)" :label="props.translations.search || 'Search'"
                            icon="pi pi-search" :loading="loading" :disabled="loading" class="search-btn w-6"
                            size="large" raised />
                    </div>
                </div>

            </div>
        </form>
        <div class="row container mx-auto py-4" style="z-index: 1">
            <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3">
                <div class="w-100 bg-white border rounded" style="z-index: 1">
                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h1 text-start">{{ props.translations.filter_by || 'Filter by:' }}</div>
                    </div>

                    <!-- <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">{{ props.translations.tours_type || 'Type' }}</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div v-for="type in tourTypes" :key="type.value"
                                    class="d-flex align-items-center gap-2">
                                    <Checkbox v-model="selectedTourType" :value="type.value" :disabled="loading"
                                        @change="searchTours(true)" />
                                    <small>{{ translateTourTypeLabel(type.label) }}</small>
                                </div>

                                <div v-for="filter in filters" :key="filter.value"
                                    class="d-flex align-items-center gap-2">
                                    <Checkbox v-model="selectedFilter" :value="filter.value" :disabled="loading"
                                        @change="searchTours(true)" />
                                    <small>{{ translateTourTypeLabel(filter.label) }}</small>
                                </div>

                                <div v-for="tag in tags" :key="tag.value" class="d-flex align-items-center gap-2">
                                    <Checkbox v-model="selectedTag" :value="tag.value" :disabled="loading"
                                        @change="searchTours(true)" />
                                    <small>{{ translateTourTypeLabel(tag.label) }}</small>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div class="w-100 p-3 border-b" v-if="countries.length">
                        <div class="custom-font-h2 text-start">{{ props.translations.country || 'Country' }}</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div v-for="country in countries" :key="country"
                                    class="d-flex align-items-center gap-2">
                                    <Checkbox
                                        v-model="selectedCountries"
                                        :value="country"
                                        :disabled="loading"
                                        @change="onCountryChange"
                                    />

                                    <small>{{ getLocalizedCountry(country) }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-100 p-3 border-b" v-if="cities.length">
                        <div class="custom-font-h2 text-start">{{ props.translations.city || 'City' }}</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div v-for="city in cities" :key="city" class="d-flex align-items-center gap-2">
                                    <Checkbox
                                        v-model="selectedCities"
                                        :value="city"
                                        :disabled="loading"
                                        @change="onCityChange"
                                    />

                                    <small>{{ getLocalizedCity(city) }}</small>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Tour Types</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div v-for="type in filterTourType" :key="type.value"
                                    class="d-flex align-items-center gap-2">
                                    <Checkbox v-model="selectedFilterTourType" :value="type.value" :disabled="loading"
                                        @change="searchTours(true)" />
                                    <small>{{ type.label }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-100 p-3 border-b">
                        <div class="custom-font-h2 text-start">Tour Categories</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div v-for="category in filterTourCategory" :key="category.value"
                                    class="d-flex align-items-center gap-2">
                                    <Checkbox v-model="selectedFilterTourCategory" :value="category.value"
                                        :disabled="loading" @change="searchTours(true)" />
                                    <small>{{ category.label }}</small>
                                </div>
                            </div>
                        </div>
                    </div>




                    <div class="w-100 p-3 border-b" v-if="inclusions.length">
                        <div class="custom-font-h2 text-start">{{ props.translations.inclusions || 'Inclusions' }}</div>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-2">
                                <div v-for="inclusion in inclusions" :key="inclusion.id"
                                    class="d-flex align-items-center gap-2">
                                    <Checkbox v-model="selectedInclusion" :value="inclusion.id" :disabled="loading"
                                        @change="searchTours(true)" />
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
                        <div class="spinner-border theme" role="status" style="width: 3rem; height: 3rem">
                            <span class="visually-hidden">{{ props.translations.loading || 'Loading...' }}</span>
                        </div>
                        <div class="fs-5 lh-1 theme my-3">
                            {{ props.translations.searching_tours_please_wait || 'Searching tours, please wait ....' }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-9 p-2" v-else">
                <div class="row">
                    <div class="col-12" v-show="has_filters && !loading">
                        <div class="float-end">
                            <Button @click="clearFilters()" :label="props.translations.clear_filter || 'Clear Filter'"
                                icon="pi pi-filter-slash" variant="text" />
                        </div>
                    </div>
                    <div class="col-12 py-3"
                        v-if="!loading && has_filters && selectedDestination != null && selectedDestination.cities != null">
                        <div class="row">
                            <div v-for="(city, key) in selectedDestination.cities" :key="key" class="col-md-3 ">
                                <div :class="['btn shadow-sm w-100 mb-1', { 'nir-btn': selectedCity === city, 'nir-btn-black': selectedCity !== city }]"
                                    @click="changeCity(city)" :aria-checked="selectedCity === city ? 'true' : 'false'"
                                    v-tooltip.top="city">
                                    <div class="text-center">
                                        <input type="radio" :value="city" v-model="selectedCity" :id="key"
                                            class="d-none" />
                                        <h5 class="text-white mt-1 mb-0">{{ city.length > 15 ? city.substring(0, 15) +
                                            '...' : city }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 p-2" v-if="tours.total == 0">
                        <div class="w-100 h-100 d-flex justify-content-center mt-5">
                            <div class="d-flex flex-column text-center align-items-center">
                                <div>
                                    <i class="fas fa-times-circle fa-3x text-danger"></i>
                                </div>
                                <div class="fs-5 lh-1 theme my-3">
                                    {{ props.translations.no_tours_found || 'No tours found!' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="col-md-12 col-xl-6 p-1 md:p-3  mt-1 md:mt-2" v-for="(tour, index) in tours.data">

                        <div class="image-container">
                            <a :href="`/tours/${tour.id}?destination=${encodeURIComponent(destination)}`">
                                <img :src="getPrimaryImage(tour.images)" :alt="tour.name" class="img-fluid  shadow-sm">
                            </a>
                            <div class="overlay-text-top">
                                <small class="text-truncate">{{ props.translations.valid_until || 'Valid until' }} {{
                                    tour.valid_until }} </small>
                            </div>
                            <div class="overlay-text-bottom">
                                <small class="fs-6 text-truncate"> {{ getLocalizedCity(tour.city) }} , {{
                                    getLocalizedCountry(tour.country) }} </small>
                            </div>
                        </div>

                        <div class="flex-column md:flex-row justify-content-between align-items-center my-3">
                            <div>
                                <a :href="`/tours/${tour.id}?destination=${encodeURIComponent(destination)}`"
                                    class="text-truncate w-100 fs-6" style="font-weight: 550; white-space: normal;"
                                    href="">{{ tour.name }}
                                </a>
                            </div>
                            <div class="d-flex flex-column">
                                <div class="fs-6 lh-1 fw-bold theme">
                                   {{ tour.currency }} {{ tour.price }} ({{ tour.masaya_points }} points)
                                </div>
                                <div class="fs-6 lh-1 fw-bold theme mt-0">
                                    <span v-if="tour.pax == 1">{{ props.translations.per_person || '/ Person' }}</span>
                                    <span v-else>{{ getPersonText(tour.pax) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center mt-2" v-if="tours.total > 12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-lg">
                                <li class="page-item" :class="{ 'disabled': !tours.prev_page_url }">
                                    <button class="page-link" @click="changePage(tours.current_page - 1)"
                                        :disabled="!tours.prev_page_url">
                                        {{ props.translations.previous || 'Previous' }}
                                    </button>
                                </li>

                                <li class="page-item" :class="{ 'disabled': !tours.next_page_url }">
                                    <button class="page-link" @click="changePage(tours.current_page + 1)"
                                        :disabled="!tours.next_page_url">
                                        {{ props.translations.next || 'Next' }}
                                    </button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue';
import axios from 'axios';

const props = defineProps({
    translations: {
        type: Object,
        default: () => ({})
    }
});

const loading = ref(false);
const has_filters = ref(false);
const minDate = ref(new Date());
const selectedCity = ref(null);
const locations = ref([]);
const destination = ref(null);
const desired_date = ref(null);
const pax = ref(null);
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
const mouseOveredDestination = ref({})
const selectedDestination = ref({})
const destinationRef = ref(null)
const showTypeAhead = ref(false)

const filterTourType = ref([]);
const filterTourCategory = ref([]);
const selectedFilterTourType = ref([]);
const selectedFilterTourCategory = ref([]);

const countries = ref([]);
const cities = ref([]);

const selectedCountries = ref([]);
const selectedCities = ref([]);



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
  `



onMounted(() => {
    let hasFilter = false;
    const currentUrl = window.location.href;
    const urlParams = new URLSearchParams(new URL(currentUrl).search);
    destination.value = urlParams.get('destination') || null;
    pax.value = urlParams.get('pax') || null;
    const desiredDate = urlParams.get('desired_date');
    if (desiredDate != null && desiredDate != '') {
        hasFilter = true;
        desired_date.value = new Date(desiredDate);
    }

    if (destination.value != null || pax.value != null) {
        hasFilter = true;
    }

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

    filterTourCategory.value.push(
        { label: 'Adventure and Nature', value: 'Adventure and Nature' },
        { label: 'Wellness and Spa', value: 'Wellness and Spa' },
        { label: 'Day Tours', value: 'Day Tours' },
        { label: 'Scenic Spot', value: 'Scenic Spot' },
        { label: 'Water Sports & Activities', value: 'Water Sports & Activities' }
    );

    filterTourType.value.push(
        { label: 'Group Tour', value: 'Group Tour' },
        { label: 'Day Tour', value: 'Day Tour' },
        { label: 'Activities', value: 'Activities' },
    );

    fetchLocations();
    fetchInclusions();
    searchTours(hasFilter);
});


const fetchLocations = async () => {
    try {
        const response = await axios.get('/api/tours/locations');
        locations.value = response.data.locations;

        if (destination.value != null) {
            selectedDestination.value = locations.value.find(location => location.country === destination.value);
        }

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

const searchTours = async (has_filter = false, page = 1) => {
    loading.value = true;
    tours.value = {
        data: [],
        current_page: 1,
        last_page: 1,
        next_page_url: null,
        prev_page_url: null,
    };
    has_filters.value = has_filter;
    if (page > 1) window.scrollTo({ top: 0, behavior: 'smooth' });
    try {
        const response = await axios.get('/api/tours/search', {
            params: {
                page,
                destination: destination.value,
                desired_date: desired_date.value ? formatDate(desired_date.value) : null,
                pax: pax.value,
                cities: selectedCities.value,
                countries: selectedCountries.value,
                inclusions: selectedInclusion.value,
                tour_types: selectedTourType.value,
                filters: selectedFilter.value,
                filter_tour_type: selectedFilterTourType.value,
                tour_category: selectedFilterTourCategory.value,
            },
        });

        tours.value = response.data.tours;
        // Populate countries and cities lists from response filters
        countries.value = response.data.filters?.countries || [];
        cities.value = response.data.filters?.cities || [];

        // If selectedCountry was cleared or no longer in list, reset selectedCity
        if (!countries.value.includes(selectedCountry.value)) {
            selectedCountry.value = null;
            cities.value = [];
            selectedCity.value = null;
        }
        // If selectedCity no longer in cities list, clear it
        if (!cities.value.includes(selectedCity.value)) {
            selectedCity.value = null;
        }
    } catch (error) {
        console.error('Error fetching tours:', error);
    } finally {
        loading.value = false;
    }
};

const onCountryChange = () => {
    selectedCity.value = null; // Reset city when country changes
    searchTours(true);
};

const onCityChange = () => {
    searchTours(true);
};

const changePage = (page) => {
    if (page >= 1 && page <= tours.value.last_page) {
        searchTours(false, page);
    }
};

const handleInputTextFocus = () => {
    showTypeAhead.value = true
}

const handleTypeAheadBlur = (event) => {
    if (!destinationRef.value.contains(event.relatedTarget)) {
        showTypeAhead.value = false
    }
}


const handleDestinationMouseover = (destination) => {
    mouseOveredDestination.value = destination
}

const handleDestinationMouseleave = () => {
    mouseOveredDestination.value = {}
}

const handleDestinationClick = (location) => {
    selectedDestination.value = location
    showTypeAhead.value = false
    destination.value = location.country;
}

const changeCountry = async () => {
    selectedCity.value = null;
    searchTours();
};

const clearFilters = async () => {
    destination.value = null;
    selectedDestination.value = null;
    selectedCity.value = null;
    desired_date.value = null;
    pax.value = null;
    selectedTourType.value = [];
    selectedInclusion.value = [];
    searchTours();
};

const changeCity = async (city) => {
    selectedCity.value = city;
    searchTours(true);
};

const formattedDateRange = computed(() => {
    if (dates.value.length === 2) {
        return [formatDate(dates.value[0]), formatDate(dates.value[1])];
    }
    return [];
});

const getPrimaryImage = (images) => {
    const primary = images.find(image => image.primary === 1);
    return primary ? primary.url : images[0].url;
};

const getPersonText = (count) => {
    const template = props.translations.for_person || 'For :count Person';
    return template.replace(':count', count);
};

// Helper function for localized country names
const getLocalizedCountry = (country) => {
    if (!country || !props.translations) return country;

    const countryKey = country.toLowerCase().replace(/\s+/g, '_');
    return props.translations[countryKey] || country;
};

// Helper function for localized city names
const getLocalizedCity = (city) => {
    if (!city || !props.translations) return city;

    const cityKey = city.toLowerCase().replace(/\s+/g, '_');
    return props.translations[cityKey] || city;
};

const formatDate = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
    return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};

// Helper function for tour type labels
const translateTourTypeLabel = (label) => {
    if (!label || !props.translations) return label;

    // Specific mappings for tour type labels
    const specificMappings = {
        'Group Inclusive Tour (GIT)': 'group_inclusive_tour_git',
        'Free Independent Tourist (FIT)': 'free_independent_tourist_fit',
        'With Accommodation': 'with_accommodation',
        'With Transportation': 'with_transportation'
    };

    // Check for specific mapping first
    if (specificMappings[label]) {
        const mappedKey = specificMappings[label];
        return props.translations[mappedKey] || label;
    }

    // Convert label to translation key as fallback
    const key = label.toLowerCase()
        .replace(/\s+/g, '_')
        .replace(/[()]/g, '')
        .replace(/,/g, '')
        .replace(/-/g, '_')
        .replace(/\./g, '')
        .replace(/'/g, '')
        .replace(/_+/g, '_')
        .replace(/^_|_$/g, '');

    return props.translations[key] || label;
};

</script>
