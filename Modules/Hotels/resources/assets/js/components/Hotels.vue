<template>
  <div>
    
    <form id="searchForm">
      <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg">
        <div class="container w-12 md:w-7 position-absolute top-50 start-50 translate-middle">
          <div class="search-container px-2 pt-4 shadow rounded" >
            <div class="row px-0 md:px-2 g-2 g-md-3 customSearch position-relative">
              <div class="col-lg-12">
                <div
                  class="w-100 position-relative"
                  ref="hotelsRef"
                  tabindex="-1"
                  @blur="handleTypeAheadBlur"
                >
                  <InputText
                      @focus="handleInputTextFocus"
                      v-model="destination"
                      placeholder="Where to?"
                      size="large"
                      @blur="handleTypeAheadBlur"
                  />
                  <div v-if="showTypeAhead" class="popper-destination">
                      <div class="row">
                        <div class="col-md-12 d-flex flex-column gap-2">
                            <label>Destinations in the Philippines</label>
                            <div
                              v-if="loading"
                              class="d-flex justify-content-center"
                            >
                              <i class="fa-solid fa-spinner spinner"></i>
                            </div>
                            <div class="d-flex gap-2 flex-wrap" v-else>
                              <div
                                  class="d-flex gap-2 align-items-center"
                                  v-for="hotel in featuredHotels"
                                  :key="hotel.id"
                                  :style="
                                    getItemStyles(
                                        mouseOveredDestination.id === hotel.id
                                    )
                                  "
                                  @mouseover="handleDestinationMouseover(hotel)"
                                  @mouseleave="handleDestinationMouseleave"
                                  @click="handleDestinationClick(hotel)"
                              >
                                  <img
                                    :src="hotel.image"
                                    alt=""
                                    class="custom-image"
                                  />
                                  <div class="d-flex flex-column gap-1 text-left">
                                    <p class="m-0 fw-semibold fs-6">
                                        {{ hotel.name }}
                                    </p>
                                  </div>
                              </div>
                            </div>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6" v-click-away="hideDatePicker">

                <button type="button" id="dates" class="btn custom-btn w-100 h-100 d-flex justify-content-around align-content-center flex-wrap" @click="toggleDatePicker">

                  <div class="flex align-content-center flex-wrap gap-2">
                    <div class="flex align-items-center justify-content-center">
                      <i class="pi pi-calendar"></i>
                    </div>
                    <div class="flex align-items-center justify-content-center">
                      {{ formatDateString(dates[0]) }}
                    </div>
                  </div>
                  <Divider layout="vertical" class="hidden md:flex"></Divider>
                  <div class="flex align-content-center flex-wrap gap-2">
                    <div class="flex align-items-center justify-content-center">
                      <i class="pi pi-calendar"></i>
                    </div>
                    <div class="flex align-items-center justify-content-center">
                      {{ formatDateString(dates[1]) }}
                    </div>
                  </div>
                </button>

                <DatePicker
                  v-if="showDatePicker"
                  inline
                  v-model="dates"
                  :minDate="minDate"
                  :numberOfMonths="2"
                  selectionMode="range"
                  dateFormat="dd M yy"
                  @date-select="onDateSelect"
                  :manualInput="false"
                  style="position: absolute!important; z-index: 9999!important;"
                />
                  

              </div>
              <div class="col-lg-6 col-sm-12">
                <button
                 @click="handleClickShowOccupancy"
                  type="button"
                  class="btn custom-btn w-100 h-100"
                >
                  <span id="adults-value">{{ adults }} adults</span> .
                  <span id="children-value">{{ childrens }}</span> children .
                  <span id="rooms-value">{{ rooms }}</span> room
                </button>

                <div
                    v-if="showOccupancy"
                    style="min-width: 350px; z-index: 999999"
                    class="position-absolute rounded bg-white shadow border animate__animated p-4 mt-1"
                    tabindex="-1"
                    @blur="handleOccupancyBlur"
                    ref="occupancyRef"
                >
                    <div class="d-flex flex-column gap-3">
                      <!-- Rooms Input -->
                      <div
                          class="d-flex justify-content-between align-items-center"
                          style="height: 40px"
                      >
                          <div class="text-black m-0 fw-medium">Room</div>
                          <div
                            class="d-flex gap-3 justify-content-center align-items-center"
                          >
                            <Button
                                @click="handleRoomButtonClick('decrement')"
                                icon="fa-solid fa-minus"
                                :disabled="rooms === 1"
                                class="occupancy-button"
                                size="large"
                                raised
                            />
                            <p class="occupancy-text">
                                {{ rooms }}
                            </p>
                            <Button
                                @click="handleRoomButtonClick('increment')"
                                icon="fa-solid fa-plus"
                                class="occupancy-button"
                                size="large"
                                raised
                            />
                          </div>
                      </div>
                      <!-- Adults Input -->
                      <div
                          class="d-flex justify-content-between align-items-center gap-2"
                      >
                          <div style="margin-right: 12px">
                            <p class="text-black m-0 fw-medium">Adults</p>
                            <p style="font-size: 12px">Ages 18 or above</p>
                          </div>
                          <div
                            class="d-flex gap-3 justify-content-center align-items-center"
                          >
                            <Button
                                @click="handleAdultButtonClick('decrement')"
                                icon="fa-solid fa-minus"
                                :disabled="adults === 1"
                                class="occupancy-button"
                                size="large"
                                raised
                            />
                            <p class="occupancy-text">
                                {{ adults }}
                            </p>
                            <Button
                                @click="handleAdultButtonClick('increment')"
                                icon="fa-solid fa-plus"
                                class="occupancy-button"
                                size="large"
                                raised
                            />
                          </div>
                      </div>
                      <!-- Children Input -->
                      <div
                          class="d-flex justify-content-between align-items-center"
                      >
                          <div class="me-2">
                            <p class="text-black m-0 fw-medium">Children</p>
                            <p style="font-size: 12px">Ages 0-17</p>
                          </div>
                          <div>
                            <div
                                class="d-flex gap-3 justify-content-center align-items-center"
                            >
                                <Button
                                  @click="
                                      handleChildrenButtonClick('decrement')
                                  "
                                  icon="fa-solid fa-minus"
                                  :disabled="childrens === 0"
                                  class="occupancy-button"
                                  size="large"
                                  raised
                                />
                                <p class="occupancy-text">
                                  {{ childrens }}
                                </p>
                                <Button
                                  @click="
                                      handleChildrenButtonClick('increment')
                                  "
                                  icon="fa-solid fa-plus"
                                  class="occupancy-button"
                                  size="large"
                                  raised
                                />
                            </div>
                          </div>
                      </div>

                      <!-- Exclusive Group Rates Checkbox -->
                      <div
                          v-if="rooms > 9"
                          class="d-flex gap-2 justify-content-center"
                      >
                          <Checkbox
                            v-model="groupRates"
                            binary
                            @change="toggleGroupRates"
                          />
                          <div>Exclusive Group Rates</div>
                          <GroupRatesDialog
                            ref="groupRatesRef"
                            :destination="destination"
                            :dates="formattedDateRange"
                            :adults="adults"
                            :childrens="childrens"
                            :rooms="rooms"
                            @close="groupRates = false"
                          />
                      </div>
                    </div>
                </div>

              </div>
            </div>
            <Button
                @click="searchHotels(true)"
                label="Search"
                icon="pi pi-search"
                :loading="loading"
                :disabled="loading || rooms > 9"
                class="search-btn w-6"
                size="large"
                raised
            />
          </div>
        </div>
      </div>
    </form>
    <div class="row container mx-auto py-4" style="z-index: 1">
      <div
        class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3"
      >
        <div class="w-100 bg-white border rounded" style="z-index: 1">
          <div class="w-100 p-3 border-b">
            <div class="custom-font-h1 text-start">Filter by:</div>
          </div>

          <div class="w-100 p-3 border-b">
            <div class="custom-font-h2 text-start">Property Type</div>
            <div class="mt-2">
              <div class="d-flex flex-column gap-2">
                <div
                  v-for="property in propertyTypes"
                  :key="property.id"
                  class="d-flex align-items-center gap-2"
                >
                  <Checkbox
                    v-model="selectedPropertyTypes"
                    :value="property.id"
                    :disabled="loading"
                    @change="searchHotels(true)"
                  />
                  <small>{{ property.name }}</small>
                  <span class="ms-auto">{{ property.count }}</span>
                </div>
              </div>
            </div>
          </div>
          <div class="w-100 p-3 border-b">
            <div class="custom-font-h2 text-start">Your Budget (per night)</div>
            <div class="mt-2 pb-3">
              <div class="wrapper">
                <div class="values">
                  <span>From </span>
                  <span id="range1">{{ priceRange[0] }}</span>
                  <span> to </span>
                  <span id="range2"> {{ priceRange[1] }}</span>
                </div>
                <div class="p-3">
                  <Slider
                    v-model="priceRange"
                    range
                    class="w-100"
                    :max="20000"
                    @slideend="searchHotels(true)"
                  />
                </div>
              </div>
            </div>
          </div>
          <div class="w-100 p-3 border-b">
            <div class="custom-font-h2 text-start">Star Rating</div>
            <div class="mt-2">
              <div v-for="i in 5" :key="i" class="d-flex gap-2 mb-1">
                <!-- PrimeVue Checkbox component for each rating -->
                <Checkbox
                  v-model="selectedRatings"
                  :value="i"
                  :disabled="loading"
                  @change="searchHotels(true)"
                  class="mr-1"
                />

                <!-- Loop through 5 stars for each rating and display checked class based on rating -->
                <div>
                  <span
                    v-for="j in 5"
                    :key="j"
                    class="fa fa-star"
                    :class="{'checked': i >= j}"
                  ></span>
                </div>
              </div>
            </div>
          </div>
          <div class="w-100 p-3 border-b">
            <div class="custom-font-h2 text-start">Hotel Amenity</div>
            <div class="mt-2 filter_section">
              <div class="d-flex flex-column gap-2">
                <div v-for="category in facilities" :key="category.id">
                  <div class="d-flex align-items-start gap-2">
                    <!-- Parent checkbox -->

                    <Checkbox
                      v-model="selectCategories"
                      :inputId="category.id"
                      :value="category.id"
                      :disabled="loading"
                      @change="toggleFacilityGroup(category.id)"
                      class="mr-1"
                    />

                    <strong>
                      <small>{{ category.category }}</small>
                    </strong>
                  </div>

                  <!-- Child facility group (hidden by default, toggled based on state) -->
                  <div
                    :id="`facility-group-${category.id}`"
                    class="facility-group pl-4"
                    :style="{ paddingLeft: '20px', display: selectCategories.includes(category.id) ? 'block' : 'none' }"
                  >
                    <div
                      v-for="facility in category.facility"
                      :key="facility.id"
                      class="d-flex align-items-start gap-2"
                    >
                      <Checkbox
                        v-model="selectedFacilities"
                        :inputId="facility.id"
                        :value="facility.id"
                        :disabled="loading"
                        style="margin-top: 3px"
                        @change="searchHotels(true)"
                      />
                      <small>{{ facility.facility }}</small>
                    </div>
                  </div>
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
              Searching hotels, please wait ....
            </div>
          </div>
        </div>
      </div>
     
      <div class="col-sm-12 col-lg-9 p-2" v-else>
        <div class="row">
          <div class="col-12 mb-3" v-show="has_filters">
            <div class="float-end">
                <Button  @click="clearFilters()" label="Clear Filter" icon="pi pi-filter-slash"  variant="text"/>
            </div>
          </div>
          <div class="col-lg-12 p-2" v-if="hotels.total == 0">
            <div class="w-100 h-100 d-flex justify-content-center mt-5">
              <div class="d-flex flex-column text-center align-items-center">
                <div>
                  <i class="fas fa-times-circle fa-3x text-danger"></i>
                </div>
                <div class="fs-5 lh-1 theme my-3">
                  No available rooms found!
                </div>
              </div>
            </div>
          </div>
          <div v-else
            class="col-md-4 col-xl-4 p-1"
            v-for="(hotel, index) in hotels.data"
          >
            <div class="trend-item rounded border overflow-hidden box-shadow">
              <a
                :href="`/hotels/${hotel.id}?destination=${encodeURIComponent(destination)}&startDate=${formattedDateRange.length > 1 ? formattedDateRange[0] : ''}&endDate=${formattedDateRange.length == 2 ? formattedDateRange[1] : ''}&adults=${adults}&children=${childrens}&rooms=${rooms}`"
              >
                <div class="trend-image position-relative">
                  <div
                    class="card-bg-img"
                    :style="{ backgroundImage: 'url(' + hotel.image + ')' }"
                  ></div>
                  <div class="color-overlay"></div>
                </div>
              </a>
              <div class="trend-content p-3 position-relative">
                <div class="d-flex flex-column">
                  <small class="theme text-truncate">
                    {{ hotel.city }} , {{ hotel.country }}</small
                  >
                  <a
                    :href="`/hotels/${hotel.id}?destination=${encodeURIComponent(destination)}&startDate=${formattedDateRange.length > 1 ? formattedDateRange[0] : ''}&endDate=${formattedDateRange.length == 2 ? formattedDateRange[1] : ''}&adults=${adults}&children=${childrens}&rooms=${rooms}`"
                    class="text-truncate w-100 fs-5"
                    style="font-weight: 550"
                    href=""
                    >{{ hotel.name }}
                  </a>
                </div>
                <div class="tooltip-main d-flex align-items-center mb-1">
                  <div class="rating">
                    <!-- Loop through the stars and apply "checked" class conditionally -->
                    <span
                      v-for="star in 5"
                      :key="star"
                      class="fa fa-star"
                      :class="{'checked': star <= hotel.starRating}"
                    ></span>
                  </div>
                  <div class="tooltip-content-auto border">
                    {{ hotel.starRating }}-star property.
                  </div>
                </div>
                <div class="d-flex flex-column gap-1">
                  <small class="mt-3" style="font-size: 12px">From</small>
                  <div class="tooltip-main d-flex flex-column gap-1">
                    <div class="fs-6 lh-1 fw-bold theme">
                      {{ hotel.room_price }}
                      /
                      {{ hotel.room_point }}pts
                    </div>
                  </div>
                  <small class="" style="font-size: 12px">Per Night</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div
          class="d-flex align-items-center justify-content-center mt-2"
          v-if="hotels.total > 12"
        >
          <nav aria-label="Page navigation">
            <ul class="pagination pagination-lg">
              <li
                class="page-item"
                :class="{'disabled': !hotels.prev_page_url}"
              >
                <button
                  class="page-link"
                  @click="changePage(hotels.current_page - 1)"
                  :disabled="!hotels.prev_page_url"
                >
                  Previous
                </button>
              </li>

              <li
                class="page-item"
                :class="{'disabled': !hotels.next_page_url}"
              >
                <button
                  class="page-link"
                  @click="changePage(hotels.current_page + 1)"
                  :disabled="!hotels.next_page_url"
                >
                  Next
                </button>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, computed, onMounted, onBeforeUnmount, nextTick } from 'vue';
import GroupRatesDialog from './dialogs/GroupRatesDialog';
import { debounce, isEmpty } from "lodash"
import axios from 'axios';

const loading = ref(false);
const destination = ref(null);
const dates = ref([]);
const minDate = ref(new Date());
const priceRange = ref([0,15000]);
const selectedPropertyTypes = ref([]);
const selectedRatings = ref([]);
const selectCategories = ref([]);
const selectedFacilities = ref([]);
const adults = ref(2);
const childrens = ref(0);
const rooms = ref(1);
const has_filters = ref(false);
const hotelsRef = ref(null)
const featuredHotels = ref([]);
const hotels = ref({
  data: [],
  current_page: 1,
  last_page: 1,
  next_page_url: null,
  prev_page_url: null,
});
const propertyTypes = ref({});
const facilities = ref({});
const filteredDestination = ref();
const groupRates = ref(false);
const groupRatesRef = ref(null);
const mouseOveredDestination = ref({})
const showTypeAhead = ref(false)
const selectedDestination = ref({})
const showDatePicker = ref(false);
const showOccupancy = ref(false)
const occupancyRef = ref(null)

const handleEscapeKey = (event) => {
  if (event.key === 'Escape' && showDatePicker.value == true) {
    hideDatePicker()
  }
};

const handleInputTextFocus = () => {
  showTypeAhead.value = true
}

const handleTypeAheadBlur = (event) => {
  if (!hotelsRef.value.contains(event.relatedTarget)) {
      showTypeAhead.value = false
  }
}

const handleDestinationMouseover = (destination) => {
  mouseOveredDestination.value = destination
}

const handleDestinationMouseleave = () => {
  mouseOveredDestination.value = {}
}

const handleDestinationClick = (hotel) => {
  selectedDestination.value = hotel
  showTypeAhead.value = false
  destination.value = hotel.name
}

const handleClickShowOccupancy = () => {
  showOccupancy.value = !showOccupancy.value
}

const handleOccupancyBlur = (event) => {
  if (!occupancyRef.value.contains(event.relatedTarget)) {
      showOccupancy.value = false
  }
}

const handleRoomButtonClick = (type) => {
  if (type === "increment") {
      rooms.value += 1
  } else {
      rooms.value = rooms.value > 1 ? rooms.value - 1 : 1
  }
  occupancyRef.value?.focus()
}

const handleAdultButtonClick = (type) => {
  if (type === "increment") {
      adults.value += 1
  } else {
      adults.value = adults.value > 1 ? adults.value - 1 : 1
  }
  occupancyRef.value?.focus()
}

const handleChildrenButtonClick = (type) => {
  if (type === "increment") {
      childrens.value += 1
  } else {
      childrens.value = childrens.value > 0 ? childrens.value - 1 : 0
  }
  occupancyRef.value?.focus()
}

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

  window.addEventListener('keydown', handleEscapeKey);

  const currentUrl = window.location.href;
  const urlParams = new URLSearchParams(new URL(currentUrl).search);
  const startDate = urlParams.get('startDate');
  const endDate = urlParams.get('endDate');
  if(startDate != null && startDate != ''){
    dates.value.push(new Date(startDate));
  }
  if(endDate != null && endDate != ''){
    dates.value.push(new Date(endDate));
  }

  if(dates.value.length == 0){
    let today = new Date();
    let tomorrow = new Date(today); 
    tomorrow.setDate(today.getDate() + 1);
    dates.value = [today, tomorrow]; 
  }
  destination.value =  urlParams.get('destination') || null;
  adults.value =  urlParams.get('adults') || 2;
  childrens.value =  urlParams.get('childrens') || 0;
  rooms.value =  urlParams.get('room') || 1;
  getFeaturedHotels();
  searchHotels();
  
});

onBeforeUnmount(() => {
  // Remove event listener when component is about to be unmounted
  window.removeEventListener('keydown', handleEscapeKey);
});

const getFeaturedHotels = async () => {
  try {
    const response = await axios.get('/api/hotels/all?featured=1');
    featuredHotels.value = response.data.hotels;
  } catch (error) {
    console.error('Error fetching hotels:', error);
  } 
};

const searchHotels = async (has_filter = false, page = 1) => {
  hotels.value = {
    data: [],
    current_page: 1,
    last_page: 1,
    next_page_url: null,
    prev_page_url: null,
  };
  loading.value = true;
  has_filters.value = has_filter;
  if(page > 1) {
    window.scrollTo({
      top: 0,
      behavior: 'smooth', // Smooth scrolling
    });
  }
  try {
    const response = await axios.get('/api/hotels/search', {
      params: {
        page: page,
        destination: destination.value,
        minPrice: priceRange.value[0],
        maxPrice: priceRange.value[1],
        dates: formattedDateRange.value,
        adults: adults.value,
        childrens: childrens.value,
        rooms: rooms.value,
        propertyType: selectedPropertyTypes.value,
        ratings: selectedRatings.value,
        facilities: selectedFacilities.value
      },
    });

    hotels.value = response.data.hotels;
    propertyTypes.value = response.data.propertyTypes;



    facilities.value =  response.data.facilities.map(category => ({
        ...category,
        checked: false,
        facility: category.facility.map(facility => ({
          ...facility,
        }))
      }));

  } catch (error) {
    console.error('Error fetching hotels:', error);
  } finally {
    loading.value = false;
  }
};

const clearFilters = async () => {

    let today = new Date();
    let tomorrow = new Date(today); 
    tomorrow.setDate(today.getDate() + 1);
    dates.value = [today, tomorrow]; 

    destination.value = null;
    priceRange.value = [];
    adults.value = 2;
    rooms.value = 1;
    childrens.value = 0;
    selectedFacilities.value = [null];
    selectedPropertyTypes.value = [];
    selectedRatings.value = [];
    searchHotels();
};

const toggleFacilityGroup = (categoryId) => {
  const category = facilities.value.find(cat => cat.id === categoryId);
  if (category) {
    category.checked = !category.checked;
  }
};

const toggleGroupRates = (event) => {
  groupRatesRef.value.show(event.target.checked);
};

const changePage = (page) => {
  if (page >= 1 && page <= hotels.value.last_page) {
    searchHotels(false,page);
  }
};

const formattedDateRange = computed(() => {
  if (dates.value.length === 2) {
    return [formatDate(dates.value[0]),  formatDate(dates.value[1])];
  }
  return [];
});

const toggleDatePicker = () => {
  showDatePicker.value = !showDatePicker.value;
};

const onDateSelect = () => {
 if(dates.value[1] != null){
  hideDatePicker();
 }
}

const hideDatePicker = () => {
  showDatePicker.value = false;
}

function formatDateString(date) {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0);
  return newDate.toLocaleDateString('en-CA',{ timeZone: 'Asia/Manila', year: 'numeric', month: 'short', day: 'numeric' });
}

const formatDate = (date) => {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
  return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};


watch(showOccupancy, async (newValue) => {
  if (newValue) {
      await nextTick()
      occupancyRef.value?.focus()
  }
})

// watch(
//   destination,
//   debounce(async (newValue) => {
//       if (newValue.length > 2) {
//         searchHotels()
//       }

//       if (newValue.length === 0) {
//         hotels.value = []
//       }
//   }, 500)
// )

</script>

<style scoped>

.popper-destination {
  position: absolute;
  background-color: white;
  width: 100%;
  padding: 16px;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
  z-index: 999;
  top: 55px;
}

.hotelTabs {
  margin-bottom: 1rem;
  margin-top: 18px;
}
.custom-image {
  width: 48px;
  height: 48px;
  border-radius: 8px;
}

.custom-input {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.5rem 1rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
  background-color: #fff;
  width: 300px;
}

.custom-input:hover {
  border-color: #6366f1;
}

.custom-input i {
  margin-left: 0.5rem;
  color: #6366f1;
}

.occupancy-button {
    width: 28px;
    height: 28px;
    border-radius: 100%;
}

.occupancy-text {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
    width: 40px;
    text-align: center;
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
