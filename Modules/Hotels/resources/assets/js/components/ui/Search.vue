<template>
  <div id="searchForm">
    <div style="z-index: 8" class="container-fluid px-2 headerBg">
      <div class="container w-12 md:w-7 position-absolute top-50 start-50 translate-middle">
        <div class="search-container px-2 pt-4 shadow rounded">
          <div class="row px-0 md:px-2 g-2 g-md-3 customSearch position-relative">
            <div class="col-lg-12">
              <div
                class="w-100 position-relative"
                ref="hotelsRef"
                tabindex="-1"
              >
                <InputText
                  v-model="destination"
                  placeholder="Where to?"
                  size="large"
                  @focus="toggleTypeAhead"
                  @blur="handleTypeAheadBlur"
                  @keydown.enter="searchHotels(true)"
                />

                <div v-if="showTypeAhead" class="popper-destination">
                  <div class="row">
                    <div class="col-md-12 d-flex flex-column gap-2">
                      <label>Destinations in the Philippines</label>
                      <div v-if="loading" class="d-flex justify-content-center">
                        <i class="fa-solid fa-spinner spinner"></i>
                      </div>
                      <div class="d-flex gap-2 flex-wrap" v-else>
                        <div
                          class="d-flex gap-2 align-items-center"
                          v-for="hotel in featuredHotels"
                          :key="hotel.id"
                          :style="getItemStyles(mouseOveredDestination.id === hotel.id)"
                          @mouseover="handleDestinationMouseover(hotel)"
                          @mouseleave="handleDestinationMouseleave"
                          @click="handleDestinationClick(hotel)"
                        >
                          <img :src="hotel.image" alt="" class="custom-image" />
                          <div class="d-flex flex-column gap-1 text-left">
                            <p class="m-0 fw-semibold fs-6">{{ hotel.name }}</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Date Picker -->
            <div class="col-lg-6">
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
                v-click-away="toggleDatePicker"
              />
            </div>

            <!-- Occupancy -->
            <div class="col-lg-6 col-sm-12" v-click-away="toggleOccupancy">
              <button @click="toggleOccupancy" type="button" class="btn custom-btn w-100 h-100">
                <span>{{ adults }} adults</span> . <span>{{ childrens }}</span> children . <span>{{ rooms }}</span> room
              </button>

              <div
                v-if="showOccupancy"
                style="min-width: 350px; z-index: 999999"
                class="position-absolute rounded bg-white shadow border animate__animated p-4 mt-1"
                tabindex="-1"
                ref="occupancyRef"
              >
                <div class="d-flex flex-column gap-3">
                  <!-- Room Count -->
                  <div class="d-flex justify-content-between align-items-center" style="height: 40px">
                    <span class="fw-medium">Room</span>
                    <div class="d-flex gap-3 justify-content-center align-items-center">
                      <Button @click="updateRoomCount(-1)" icon="fa-solid fa-minus" :disabled="rooms === 1" class="occupancy-button" size="large" raised />
                      <span class="occupancy-text">{{ rooms }}</span>
                      <Button @click="updateRoomCount(1)" icon="fa-solid fa-plus" class="occupancy-button" size="large" raised />
                    </div>
                  </div>

                  <!-- Adults Count -->
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-medium">Adults</span>
                    <div class="d-flex gap-3 justify-content-center align-items-center">
                      <Button @click="updateAdultsCount(-1)" icon="fa-solid fa-minus" :disabled="adults === 1" class="occupancy-button" size="large" raised />
                      <span class="occupancy-text">{{ adults }}</span>
                      <Button @click="updateAdultsCount(1)" icon="fa-solid fa-plus" class="occupancy-button" size="large" raised />
                    </div>
                  </div>

                  <!-- Children Count -->
                  <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-medium">Children</span>
                    <div class="d-flex gap-3">
                      <Button @click="updateChildrenCount(-1)" icon="fa-solid fa-minus" :disabled="childrens === 0" class="occupancy-button" size="large" raised />
                      <span class="occupancy-text">{{ childrens }}</span>
                      <Button @click="updateChildrenCount(1)" icon="fa-solid fa-plus" class="occupancy-button" size="large" raised />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Search Button -->
          <Button
            @click="searchHotels(true)"
            label="Search"
            icon="pi pi-search"
            :loading="loading"
            class="search-btn w-6"
            size="large"
            raised
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, watch, nextTick, computed, onMounted, onBeforeUnmount } from 'vue';
  import { useStore } from 'vuex';

  const store = useStore();
  const hotelsRef = ref(null);
  const occupancyRef = ref(null);
  const showDatePicker = ref(false);
  const showTypeAhead = ref(false);
  const showOccupancy = ref(false);

  // Computed state from Vuex
  const loading = computed(() => store.state.loading);
  const adults = computed(() => store.state.adults);
  const childrens = computed(() => store.state.childrens);
  const rooms = computed(() => store.state.rooms);
  // const showTypeAhead = computed(() => store.state.showTypeAhead);
  // const showDatePicker = computed(() => store.state.showDatePicker);
  // const showOccupancy = computed(() => store.state.showOccupancy);
  const featuredHotels = computed(() => store.state.featuredHotels);
  const mouseOveredDestination = computed(() => store.state.mouseOveredDestination);

  // Vuex Actions
  const searchHotels = (hasFilters = false, page = 1) => store.dispatch('fetchHotels', { page, hasFilters });
  const getFeaturedHotels = () => store.dispatch('fetchFeaturedHotels');
  // const toggleDatePicker = () => store.dispatch('toggleDatePicker');
  // const hideDatePicker = () => store.dispatch('hideDatePicker');
  // const toggleOccupancy = () => store.dispatch('toggleOccupancy');
  // const toggleTypeAhead = () => store.dispatch('toggleTypeAhead');
  const handleDestinationMouseleave = () => store.dispatch('handleDestinationMouseleave');
  const handleDestinationMouseover = (destination) => store.dispatch('handleDestinationMouseover', destination);
  const handleDestinationClick = (hotel) => store.dispatch('handleDestinationClick', hotel);
  const updateRoomCount = (amount) => store.dispatch('updateOccupancyCount', { rooms: rooms.value + amount });
  const updateAdultsCount = (amount) => store.dispatch('updateOccupancyCount', { adults: adults.value + amount });
  const updateChildrenCount = (amount) => store.dispatch('updateOccupancyCount', { childrens: childrens.value + amount });

  const destination = computed({
    get: () => store.state.destination,
    set: (value) => store.dispatch('setDestination', value)
  });

  const dates = computed({
    get: () => store.state.dates,
    set: (value) => store.dispatch('setDates', value)
  });

  const toggleDatePicker = () => showDatePicker.value = !showDatePicker.value;
  const toggleOccupancy = () => showOccupancy.value = !showOccupancy.value;
  const toggleTypeAhead = () => showTypeAhead.value = !showTypeAhead.value;

  const handleTypeAheadBlur = (event) => {
    if (!hotelsRef.value.contains(event.relatedTarget)) {
      toggleTypeAhead();
    }
  }

  const onDateSelect = () => {
    if (dates.value[1] != null) {
      toggleDatePicker();
    }
  };

  const formatDateString = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0);
    return newDate.toLocaleDateString('en-CA', { 
      timeZone: 'Asia/Manila', 
      year: 'numeric', 
      month: 'short', 
      day: 'numeric' 
    });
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
  `

  const handleEscapeKey = (event) => {
    if (event.key === 'Escape' && showDatePicker.value == true) {
      toggleDatePicker()
    }
  };

  onMounted(() => {
    store.dispatch('setDates', [new Date(), new Date(new Date().setDate(new Date().getDate() + 1))]);
    window.addEventListener('keydown', handleEscapeKey);
    getFeaturedHotels();
    searchHotels();
  });

  onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleEscapeKey);
  });

  watch(showOccupancy, async (newValue) => {
    if (newValue) {
      await nextTick()
      occupancyRef.value?.focus()
    }
  })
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
