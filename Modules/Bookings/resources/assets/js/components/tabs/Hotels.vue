<template>
    <div class="position-relative">
        <div class="row px-0 md:px-2 g-2 g-md-3 pb-4">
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
                        :placeholder="props.translations.where_to || 'Where to?'"
                        size="large"
                        @blur="handleTypeAheadBlur"
                    />
                    <div v-if="showTypeAhead" class="popper-destination">
                        <div class="row">
                        <div class="col-md-12 d-flex flex-column gap-2">
                            <label>{{ props.translations.destinations_we_serve || 'Destinations we serve' }} "bali, Indonesia", Philippines</label>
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
                                        {{ getLocalizedHotelName(hotel.name) }}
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
                    <span id="adults-value">{{ adults }} {{ props.translations.adults || 'adults' }}</span> .
                    <span id="children-value">{{ childrens }}</span> {{ props.translations.children || 'children' }} .
                    <span id="rooms-value">{{ rooms }}</span> {{ rooms === 1 ? (props.translations.room || 'room') : (props.translations.rooms || 'rooms') }}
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
                            <div class="text-black m-0 fw-medium">{{ props.translations.room || 'Room' }}</div>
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
                            <p class="text-black m-0 fw-medium">{{ props.translations.adults || 'Adults' }}</p>
                            <p style="font-size: 12px">{{ props.translations.ages_18_or_above || 'Ages 18 or above' }}</p>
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
                            <p class="text-black m-0 fw-medium">{{ props.translations.children || 'Children' }}</p>
                            <p style="font-size: 12px">{{ props.translations.ages_0_17 || 'Ages 0-17' }}</p>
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
                            <div>{{ props.translations.exclusive_group_rates || 'Exclusive Group Rates' }}</div>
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
            @click="search()"
            :label="props.translations.search || 'Search'"
            icon="pi pi-search"
            :loading="loading"
            :disabled="loading || rooms > 9"
            class="search-btn w-6"
            size="large"
            raised
        />
    </div>
 </template>

 <script setup>
    import { ref, computed, onMounted, onBeforeUnmount, watch, nextTick } from "vue"
    import GroupRatesDialog from "../dialogs/GroupRatesDialog"
    import axios from "axios"
    import { debounce, isEmpty } from "lodash"

    // Define props to receive translations
    const props = defineProps({
        translations: {
            type: Object,
            default: () => ({})
        }
    })

    // Helper function for localized hotel names
    const getLocalizedHotelName = (hotelName) => {
        if (!hotelName || !props.translations) return hotelName;
        
        const hotelKey = hotelName.toLowerCase()
            .replace(/\s+/g, '_')
            .replace(/[^\w_]/g, '');
        return props.translations[hotelKey] || hotelName;
    };

    const mouseOveredDestination = ref({})
    const destination = ref("")
    const dates = ref([])
    const minDate = ref(new Date())
    const adults = ref(2)
    const childrens = ref(0)
    const defaultHotels = ref([])
    const featuredHotels = ref([])
    const searchHotels = ref("")
    const loadingSearchHotels = ref(false)
    const rooms = ref(1)
    const groupRates = ref(false)
    const groupRatesRef = ref(null)
    const loading = ref(false)
    const showDatePicker = ref(false);

    const showTypeAhead = ref(false)
    const selectedDestination = ref({})
    const showOccupancy = ref(false)

    const startDate = ref(null)
    const endDate = ref(null)
    const occupancyRef = ref(null)
    const hotelsRef = ref(null)

    const handleClickShowOccupancy = () => {
       showOccupancy.value = !showOccupancy.value
    }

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

    const handleOccupancyBlur = (event) => {
       if (!occupancyRef.value.contains(event.relatedTarget)) {
          showOccupancy.value = false
       }
    }

    const handleDestinationClick = (hotel) => {
       selectedDestination.value = hotel
       showTypeAhead.value = false
       destination.value = hotel.name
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

    const handleEscapeKey = (event) => {
        if (event.key === 'Escape' && showDatePicker.value == true) {
            hideDatePicker()
        }
    }

    onMounted(() => {

        window.addEventListener('keydown', handleEscapeKey);

        let today = new Date();
        let tomorrow = new Date(today);
        tomorrow.setDate(today.getDate() + 1);
        dates.value = [today, tomorrow];
        fetchFeaturedHotels()
    })

    onBeforeUnmount(() => {
        window.removeEventListener('keydown', handleEscapeKey);
    });

    const fetchFeaturedHotels = async () => {
        try {
            const response = await axios.get('/api/hotels/all?featured=1');
            featuredHotels.value = response.data.hotels;
        } catch (error) {
            console.error('Error fetching hotels:', error);
        }
    };

    const formatDateString = (date) => {
        if (!date) return null;
        const newDate = new Date(date);
        newDate.setHours(0, 0, 0, 0);
        return newDate.toLocaleDateString('en-CA',{ timeZone: 'Asia/Manila', year: 'numeric', month: 'short', day: 'numeric' });
    }


    const formatDate = (date) => {
       if (!date) return null
       const newDate = new Date(date)
       newDate.setHours(0, 0, 0, 0) // Set time to 00:00:00 (midnight)
       return newDate.toLocaleDateString("en-CA", { timeZone: "Asia/Manila" }) // Format as yyyy-mm-dd
    }

    const formattedDateRange = computed(() => {
       if (dates.value.length === 2) {
          return [formatDate(dates.value[0]), formatDate(dates.value[1])]
       }
       return []
    })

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

    const search = () => {
       window.location.href = `/hotels?destination=${encodeURIComponent(
          destination.value
       )}&startDate=${
          dates.value[0] ? formatDate(dates.value[0]) : ""
       }&endDate=${dates.value[1] ? formatDate(dates.value[1]) : ""}&adults=${
          adults.value
       }&children=${childrens.value}&rooms=${rooms.value}`
    }

    const toggleGroupRates = (event) => {
       groupRatesRef.value.show(event.target.checked)
    }

    const updateDateRange = () => {
       dates.value = [startDate.value, endDate.value]
    }

    watch(dates, (newDates) => {
       startDate.value = newDates?.[0] || null
       endDate.value = newDates?.[1] || null
    })

    watch(showOccupancy, async (newValue) => {
       if (newValue) {
          await nextTick()
          occupancyRef.value?.focus()
       }
    })

    watch(
       searchHotels,
       debounce(async (newValue) => {
          if (newValue.length > 2) {
             fetchHotels(newValue)
          }

          if (newValue.length === 0) {
             hotels.value = []
          }
       }, 500)
    )

    const filteredHotels = computed(() => {
       return !isEmpty(hotels.value) ? hotels.value : defaultHotels.value
    })
 </script>

 <style scoped>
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
    .custom-image {
        width: 48px;
        height: 48px;
        border-radius: 8px;
    }


 </style>
