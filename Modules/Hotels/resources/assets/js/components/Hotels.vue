<template>
  <div>
    <Toast />
    <form id="searchForm">
      <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg">
        <div
          class="container w-100 position-absolute top-50 start-50 translate-middle p-2"
        >
          <div class="search-container p-3 shadow rounded">
            <div class="row px-0 md:px-2 g-2 g-md-5 customSearch">
              <div class="col-lg-3 col-sm-12">
                <AutoComplete
                  v-model="destination"
                  optionLabel="name"
                  :showEmptyMessage="false"
                  :suggestions="filteredDestination"
                  @complete="searchDestination"
                  placeholder="Destination"
                  class="w-100"
                >
                  <template #option="slotProps">
                    <div
                      class="d-flex align-items-center justify-content-between gap-2"
                    >
                      <div
                        class="d-flex justify-content-center align-items-center"
                        style="width: 20%"
                      >
                        <img
                          :alt="slotProps.option.name"
                          :src="slotProps.option.image"
                          class="w-100 img-fluid"
                          style="height: 50px"
                        />
                      </div>
                      <div class="flex flex-column flex-fill items-center">
                        <div>{{ slotProps.option.name }}</div>
                        <div>
                          <small class="theme text-truncate">
                            {{ slotProps.option.city }} ,
                            {{ slotProps.option.country }}</small
                          >
                        </div>
                      </div>
                    </div>
                  </template>
                </AutoComplete>
              </div>
              <div class="col-lg-3 col-sm-12">
                <DatePicker
                  v-model="dates"
                  :minDate="minDate"
                  selectionMode="range"
                  dateFormat="MM d yy"
                  :manualInput="false"
                  class="w-100"
                  placeholder="Select Dates"
                />
              </div>
              <div class="col-lg-3 col-sm-12">
                <button
                  type="button"
                  id="occupancy"
                  class="btn occupancy-btn w-100 h-100"
                >
                  <span id="adults-value">{{ adults }} adults</span> .
                  <span id="children-value">{{ childrens }}</span> children .
                  <span id="rooms-value">{{ rooms }}</span> room
                </button>

                <div
                  style="min-width: 350px; z-index: 999999;"
                  id="occupancy-popup"
                  class="position-absolute rounded bg-white shadow border d-none animate__animated p-4 mt-1"
                >
                  <div class="d-flex flex-column gap-3">
                    <div
                      class="d-flex justify-content-between align-items-center gap-2"
                    >
                      <div>Adults</div>
                      <div>
                        <InputNumber
                          v-model="adults"
                          inputId="adults"
                          mode="decimal"
                          showButtons
                          :min="1"
                          :max="18"
                          fluid
                        />
                      </div>
                    </div>
                    <div
                      class="d-flex justify-content-between align-items-center"
                    >
                      <div>Children</div>
                      <div>
                        <InputNumber
                          v-model="childrens"
                          inputId="childrens"
                          mode="decimal"
                          showButtons
                          :min="0"
                          :max="18"
                          fluid
                        />
                      </div>
                    </div>
                    <div
                      class="d-flex justify-content-between align-items-center"
                    >
                      <div>Rooms</div>
                      <div>
                        <InputNumber
                          v-model="rooms"
                          inputId="rooms"
                          mode="decimal"
                          showButtons
                          :min="1"
                          :max="20"
                          fluid
                        />
                      </div>
                    </div>
                    <div
                      v-if="rooms > 9"
                      class="d-flex gap-2 justify-content-center"
                    >
                      <Checkbox v-model="groupRates" binary />
                      <div>Exclusive Group Rates</div>
                      <Dialog
                        v-model:visible="groupRates"
                        modal
                        header="Exclusive Group Rates"
                        :style="{ width: '30vw' }"
                        :breakpoints="{ '1199px': '30vw', '575px': '90vw' }"
                      >
                        <span
                          class="text-surface-500 dark:text-surface-400 block mb-2"
                          >Enter your name and email to unlock exclusive group
                          rates</span
                        >

                        <div class="d-flex flex-column gap-3 w-full">
                          <div class="d-flex flex-column">
                            <InputText
                              v-model="groupRatesForm.group"
                              name="name"
                              type="text"
                              placeholder="Event Group Name"
                              fluid
                              :class="{ 'p-invalid': errors.group }"
                            />
                            <small
                              v-if="errors.group"
                              class="text-danger"
                              >{{ errors.group }}</small
                            >
                          </div>
                          <div class="d-flex flex-column">
                            <InputText
                              v-model="groupRatesForm.name"
                              name="name"
                              type="text"
                              placeholder="Contact Persons Full Name"
                              fluid
                              :class="{ 'p-invalid': errors.name }"
                            />
                            <small
                              v-if="errors.name"
                              class="text-danger"
                              >{{ errors.name }}</small
                            >
                          </div>
                          <div class="d-flex flex-column">
                            <InputText
                              v-model="groupRatesForm.email"
                              name="email"
                              type="email"
                              placeholder="Email Address"
                              fluid
                              :class="{ 'p-invalid': errors.email }"
                            />
                            <small
                              v-if="errors.email"
                              class="text-danger"
                              >{{ errors.email }}</small
                            >
                          </div>
                          <div class="d-flex flex-column">
                            <!-- <vue-tel-input 
                              v-model="groupRatesForm.phone" 
                              :auto-format="true"
                              :input-options="{ showDialCode: true, autocolplete: 'on', name: 'phone' }"
                              :mode="'international'"
                              :valid-characters-only="true"
                             
                              :class="{ 'p-invalid': errors.phone }"></vue-tel-input> -->
                              <InputText
                              v-model="groupRatesForm.phone"
                              name="name"
                              type="text"
                              placeholder="Phone Number"
                              fluid
                              :class="{ 'p-invalid': errors.phone }"
                            />
                            <small
                              v-if="errors.phone"
                              class="text-danger"
                              >{{ errors.phone }}</small
                            >
                          </div>
                          <Button
                            @click="onGroupRatesSubmit"
                            :loading="sending"
                            :disabled="sending"
                            label="Submit"
                          />
                        </div>
                      </Dialog>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-sm-12">
                <Button
                  @click="searchHotels"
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
                    @change="searchHotels"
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
                    @slideend="searchHotels"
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
                  @change="searchHotels"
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
                        @change="searchHotels"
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
      <div class="col-sm-12 col-lg-9 p-2" v-else-if="hotels.total > 0">
        <div class="row">
          <div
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
      <div class="col-sm-12 col-lg-9 p-2" v-else>
        <div class="w-100 h-100 d-flex justify-content-center mt-5">
          <div class="d-flex flex-column text-center align-items-center">
            <div>
              <i class="fas fa-times-circle fa-3x text-danger"></i>
            </div>
            <div class="fs-5 lh-1 theme my-3">
              No hotels found, please change your search criteria.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const toast = useToast();
const loading = ref(false);
const destination = ref();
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
const hotelsList = ref({});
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
const groupRatesForm = ref({
  group: '',
  name: '',
  email: '',
  phone: ''
});
const sending = ref(false);
const errors = ref({});

onMounted(() => {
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
  destination.value =  urlParams.get('destination') || null;
  adults.value =  urlParams.get('adults') || 2;
  childrens.value =  urlParams.get('childrens') || 0;
  rooms.value =  urlParams.get('room') || 1;
  fetchHotels();
  searchHotels();
});

const fetchHotels = async () => {
  try {
    const response = await axios.get('/api/hotels/all');
    hotelsList.value = response.data.hotels;
  } catch (error) {
    console.error('Error fetching hotels:', error);
  } 
};

const searchHotels = async (page = 1) => {
  loading.value = true;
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
        destination: destination.value?.name ? destination.value.name : destination.value,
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

const searchDestination = (event) => {
    setTimeout(() => {
        if (!event.query.trim().length) {
            filteredDestination.value = [...hotelsList.value];
        } else {
          filteredDestination.value = hotelsList.value.filter((hotel) => {
                return hotel.name.toLowerCase().startsWith(event.query.toLowerCase()) || hotel.country.toLowerCase().startsWith(event.query.toLowerCase()) || hotel.city.toLowerCase().startsWith(event.query.toLowerCase());
            });
        }
    }, 250);
}

const toggleFacilityGroup = (categoryId) => {
  const category = facilities.value.find(cat => cat.id === categoryId);
  if (category) {
    category.checked = !category.checked;
  }
};

// const validatePhone = (data) => {
//   console.log(data)
//   if(!data.valid){
//     errors.value.phone = 'Phone Number is format is invalid.';
//   }
// };

const validateForm = () => {
  errors.value = {}; // Reset errors

  console.log(groupRatesForm.value.phone)

  if (!groupRatesForm.value.group) {
    errors.value.group = 'Event Group Name is required.';
  }

  if (!groupRatesForm.value.name) {
    errors.value.name = 'Contact Persons Full Name is required.';
  }

  if (!groupRatesForm.value.email) {
    errors.value.email = 'Email Address is required.';
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(groupRatesForm.value.email)) {
    errors.value.email = 'Invalid email address.';
  }

  if (!groupRatesForm.value.phone) {
    errors.value.phone = 'Phone Number is required.';
  }

  //validatePhone();

  return Object.keys(errors.value).length === 0;
};

const onGroupRatesSubmit = async (event) => {
  event.preventDefault();
  if (validateForm()) {

    sending.value = true;

    try {

      const response = await axios.post('/api/hotels/group-rates',{
        name: groupRatesForm.value.name,
        email: groupRatesForm.value.email,
        group: groupRatesForm.value.group,
        phone: groupRatesForm.value.phone,
        destination:  destination.value?.name ? destination.value.name : destination.value,
        dates: formattedDateRange.value,
        adults: adults.value,
        childrens: childrens.value,
        rooms: rooms.value,
      });

      groupRates.value = false;
      groupRatesForm.value = {
        name: null,
        email: null
      };
      rooms.value = 2;
      toast.add({ severity: 'success', summary: response.data.message, life: 3000 });

    } catch (error) {
        console.error('Error sending exclusive group rates:', error);
    } finally {
      sending.value = false;
    }
  } else {
    console.log('Validation failed:', errors.value);
  }
};

const changePage = (page) => {
  if (page >= 1 && page <= hotels.value.last_page) {
    searchHotels(page);
  }
};

const formattedDateRange = computed(() => {
  if (dates.value.length === 2) {
    return [formatDate(dates.value[0]),  formatDate(dates.value[1])];
  }
  return [];
});

const formatDate = (date) => {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
  return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};

</script>
