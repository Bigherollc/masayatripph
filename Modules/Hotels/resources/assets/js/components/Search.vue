<template>
    <form id="searchForm">
        <div class="row px-0 md:px-2 g-2 g-md-5 customSearch">
            <!-- Destination AutoComplete -->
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
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div style="width: 20%">
                    <img
                        :alt="slotProps.option.name"
                        :src="slotProps.option.image"
                        class="w-100 img-fluid"
                        style="height: 50px"
                    />
                    </div>
                    <div class="flex flex-column flex-fill items-center">
                    <div>{{ slotProps.option.name }}</div>
                    <div><small class="theme text-truncate">{{ slotProps.option.city }}, {{ slotProps.option.country }}</small></div>
                    </div>
                </div>
                </template>
            </AutoComplete>
            </div>
            
            <!-- Date Picker -->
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
            
            <!-- Occupancy Button -->
            <div class="col-lg-3 col-sm-12">
            <button type="button" id="occupancy" class="btn occupancy-btn w-100 h-100">
                <span id="adults-value">{{ adults }} adults</span> .
                <span id="children-value">{{ childrens }}</span> children .
                <span id="rooms-value">{{ rooms }}</span> room
            </button>
            <!-- Occupancy Popup -->
            <div id="occupancy-popup"  style="min-width: 350px; z-index: 999999;" class="position-absolute rounded bg-white shadow border d-none animate__animated p-4 mt-1">
                <div class="d-flex flex-column gap-3">
                <!-- Adults Input -->
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div>Adults</div>
                    <div>
                    <InputNumber
                        v-model="adults"
                        mode="decimal"
                        showButtons
                        :min="1"
                        :max="18"
                        fluid
                    />
                    </div>
                </div>
                <!-- Children Input -->
                <div class="d-flex justify-content-between align-items-center">
                    <div>Children</div>
                    <div>
                    <InputNumber
                        v-model="childrens"
                        mode="decimal"
                        showButtons
                        :min="0"
                        :max="18"
                        fluid
                    />
                    </div>
                </div>
                <!-- Rooms Input -->
                <div class="d-flex justify-content-between align-items-center">
                    <div>Rooms</div>
                    <div>
                    <InputNumber
                        v-model="rooms"
                        mode="decimal"
                        showButtons
                        :min="1"
                        :max="20"
                        fluid
                    />
                    </div>
                </div>
                <!-- Exclusive Group Rates Checkbox -->
                <div v-if="rooms > 9" class="d-flex gap-2 justify-content-center">
                    <Checkbox v-model="groupRates" binary />
                    <div>Exclusive Group Rates</div>
                    <Dialog
                    v-model:visible="groupRates"
                    modal
                    header="Exclusive Group Rates"
                    :style="{ width: '30vw' }"
                    >
                    <span class="text-surface-500 dark:text-surface-400 block mb-2">
                        Enter your name and email to unlock exclusive group rates
                    </span>
                    <div class="d-flex flex-column gap-3 w-full">
                        <div>
                        <InputText v-model="groupRatesForm.name" placeholder="Name" fluid :class="{ 'p-invalid': errors.name }" />
                        <small v-if="errors.name" class="text-danger">{{ errors.name }}</small>
                        </div>
                        <div>
                        <InputText v-model="groupRatesForm.email" placeholder="Email Address" fluid :class="{ 'p-invalid': errors.email }" />
                        <small v-if="errors.email" class="text-danger">{{ errors.email }}</small>
                        </div>
                        <Button @click="onGroupRatesSubmit" :loading="sending" :disabled="sending" label="Submit" />
                    </div>
                    </Dialog>
                </div>
                </div>
            </div>
            </div>
            
            <!-- Search Button -->
            <div class="col-lg-3 col-sm-12">
            <Button
                @click="search"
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
    </form>
  </template>
  
<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import axios from 'axios';
const destination = ref('');
const dates = ref([]);
const minDate = ref(new Date());
const adults = ref(2);
const childrens = ref(0);
const hotels = ref({});
const rooms = ref(1);
const groupRates = ref(false);
const groupRatesForm = reactive({ name: '', email: '' });
const errors = reactive({ name: '', email: '' });
const sending = ref(false);
const loading = ref(false);


onMounted(() => {
    fetchHotels();
});

const fetchHotels = async () => {
  try {
    const response = await axios.get('/api/hotels/all');
    hotels.value = response.data.hotels;
  } catch (error) {
    console.error('Error fetching hotels:', error);
  } finally {
    loading.value = false;
  }
};
  
  // Example of the filtered destination (replace with actual data fetching)
const filteredDestination = ref([]);
const searchDestination = (event) => {
    setTimeout(() => {
        if (!event.query.trim().length) {
            filteredDestination.value = [...hotels.value];
        } else {
            filteredDestination.value = hotels.value.filter((hotel) => {
                return hotel.name.toLowerCase().startsWith(event.query.toLowerCase()) || hotel.country.toLowerCase().startsWith(event.query.toLowerCase()) || hotel.city.toLowerCase().startsWith(event.query.toLowerCase());
            });
        }
    }, 250);
}
  

const formatDate = (date) => {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
  return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};

const formattedDateRange = computed(() => {
  if (dates.value.length === 2) {
    return [formatDate(dates.value[0]),  formatDate(dates.value[1])];
  }
  return [];
});

const search = () => {

    //console.log(dates.value, dates.value[0] ? formatDate(dates.value[0]) : '');
    window.location.href = `/hotels?destination=${encodeURIComponent(destination.value)}&startDate=${dates.value[0] ? formatDate(dates.value[0]) : ''}&endDate=${dates.value[1] ? formatDate(dates.value[1]) : ''}&adults=${adults.value}&children=${childrens.value}&rooms=${rooms.value}`;
};
  </script>
  