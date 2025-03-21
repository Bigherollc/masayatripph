<template>
    <Toast />
    <div>
        <div class="custom-font-h2 theme1 text-center">What we offer</div>
        <div class="border-b custom-font-h1 text-center">{{ hotel.hotelName }} Rooms</div>
        <!--            <form action="" id="sortRoom">-->
        <!--                <div class="row mt-4">-->
        <!--                    <div class="col-md-8 col-lg-9 mb-md-0 p-3">-->
        <!--                        <div class="list-results-sort">-->
        <!--                            <p class="m-0">Showing {{ rooms.length }} resutls</p>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-md-4 col-lg-3 p-3">-->
        <!--                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">-->
        <!--                            <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">-->
        <!--                                <select class="niceSelect" v-model="sortOrder" name="sortBy" id="sortBy">-->
        <!--                                    <option value="" hidden disabled>Sort By</option>-->
        <!--                                    <option value="asc">Price: low to high</option>-->
        <!--                                    <option value="desc">Price: high to low</option>-->
        <!--                                </select>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                        <input type="hidden" name="dates" value="">-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </form>-->

        <div class="row mt-6">
            <div class="col">
                <h4>Choose your room</h4>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6 position-relative" v-click-away="hideDatePicker">
                <button type="button" id="dates" class="btn custom-btn w-100 h-100 d-flex justify-content-around align-content-center flex-wrap" @click="toggleDatePicker" :disabled="loadingSearchHotels">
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
                    class="w-100"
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
            <div class="col-lg-5 col-sm-12">
                <button
                    @click="handleClickShowOccupancy"
                    type="button"
                    class="btn custom-btn w-100 h-100"
                    :disabled="loadingSearchHotels"
                >
                    <span id="adults-value">{{ adults }} adults</span> ,
                    <span id="children-value">{{ childrens }}</span> children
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
                            <div style="margin-right: 12px">
                                <p class="text-black m-0 fw-medium">Rooms</p>
                            </div>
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
            <div class="col-lg-1 col-sm-12">
                <Button label="Search" @click="search"/>
            </div>
            <div class="col-12 mt-2">
                <span 
                    class="bed-option" 
                    :class="!selectedRoomType ? 'selected' : ''"
                    @click="toggleSelectedRoomType(null)"
                >All rooms</span>
                <span 
                    v-for="(type, key) in roomTypes" 
                    :key="key" 
                    class="bed-option" 
                    :class="selectedRoomType == type.value ? 'selected' : ''"
                    @click="toggleSelectedRoomType(type.value)"
                >{{ type.value }}</span>
            </div>
        </div>

        <div class="row px-2">
            <div class="col-sm-12 col-lg-9 p-2" v-if="loadingSearchHotels">
                <div class="w-100 h-100 d-flex justify-content-center mt-5">
                <div class="d-flex flex-column text-center align-items-center">
                    <div class="spinner-border theme" role="status" style="width: 3rem; height: 3rem">
                    <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="fs-5 lh-1 theme my-3">Searching rooms, please wait ....</div>
                </div>
                </div>
            </div>

            <div v-else v-for="room in sortedRooms" class="col-md-6 col-lg-4 p-1">
                <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                    <a :href="'/hotels/room/'+room.encrypted_id+'?startDate='+start_date+'&endDate='+end_date+'&adults='+total_adults+'&children='+total_children+'&rooms='+total_rooms"
                       aria-label="{{ hotel.hotelName }} Room image">
                        <div class="trend-image position-relative">
                            <div class="card-bg-img" :style="{ 'background-image': 'url(' + room.image + ')' }">
                            </div>

                            <div class="color-overlay"></div>
                        </div>
                    </a>
                    <div class="trend-content p-3 position-relative">
                        <div class=" d-flex flex-column">
                            <small class="theme text-truncate"> {{ hotel.city }}, {{ hotel.country }} </small>
                            <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                               :href="'/hotels/room/'+room.encrypted_id+'?startDate='+start_date+'&endDate='+end_date">
                                {{ hotel.hotelName }}
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="">{{ room.room_type.type }}</div>
                            <div class="">|</div>
                            <div class="tooltip-main d-flex align-items-center">
                                <div class="rating">
                                        <span
                                            v-for="index in 5"
                                            :key="index"
                                            class="fa fa-star"
                                            :class="{ checked: room.userRating >= index + 1 }">
                                        </span>
                                </div>
                                <div class="tooltip-content-auto border">
                                    {{
                                        room.userRating > 0 ? 'Received ' + room.userRating + ' ratings from guests.' : 'No reviews yet.'
                                    }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-user fa-fw text-dark"></i>
                                <small class="me-2">{{ room.room_type.adultMax }} adults, {{ room.room_type.childMax }}
                                    child/children</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-bed fa-fw text-dark"></i>
                                <small>{{ room.room_type.bedConfiguration }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle fa-fw text-success"></i>
                                <small> {{ room.availability }} rooms available</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div v-for="(inclusion, index) in room.rate_plan.inclusion" :key="index">
                                    <i :class="inclusion.amenity.icon + ' text-dark'" style="height: 1.2rem"
                                       v-tooltip.top="inclusion.amenity.amenity"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 d-flex flex-column gap-1">
                        <small style="font-size:12px">From</small>
                        <div class="tooltip-main">
                            <div class="fs-6 lh-1 fw-bold theme"> {{ room.converted_price }} / {{ parseFloat(room.masayaPoints).toFixed() }}
                                pts
                            </div>
                            <div class="tooltip-content border">
                                Use <b> {{ room.masayaPoints }}</b> Masaya points to book this hotel!

                                <a v-if="authenticated" href="/masayaPoints" class="fw-bold theme">Buy masaya points
                                    here</a>
                                <a v-else href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                   class="fw-bold theme">Log in to purchase Masaya points!</a>
                                .

                            </div>
                        </div>
                        <small class="" style="font-size:12px">Per Night</small>
                    </div>

                    <Button v-if="authenticated" @click="bookNow(room)" :label="translations.booknow" :loading="processing" :disabled="processing" class="w-100" size="large" raised />
                    <Button v-else :label="translations.booknow" data-bs-toggle="modal" data-bs-target="#loginModal" class="w-100" size="large" raised />
                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import {ref, computed, onMounted, onBeforeUnmount, watch, nextTick} from "vue"
import GroupRatesDialog from "./dialogs/GroupRatesDialog";
import axios from "axios"
import {debounce, isEmpty} from "lodash"
import { useToast } from 'primevue/usetoast';

const toast = useToast();
const props = defineProps({
    hotel: {
        type: Object,
        required: true,
    },
    rooms: {
        type: Object,
        required: true,
    },
    authenticated: {
        type: Boolean,
        required: true,
    },
    start_date: {
        type: Date,
        required: false,
    },
    end_date: {
        type: Date,
        required: false,
    },
    total_adults: {
        type: Number,
        required: false,
    },
    total_children: {
        type: Number,
        required: false,
    },
    total_rooms: {
        type: Number,
        required: false,
    },
    hotelId: {
        type: String,
    },
    translations: {
        type: Object,
        required: true,
    },
    currency: {
        required: true,
    },
});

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
const sortOrder = ref('asc')
const selectedRoomType = ref(null);
const hotelRooms = ref([...props.rooms]);
const processing = ref(false);

const sortedRooms = computed(() => {
    return [...hotelRooms.value]
        .filter(room => !selectedRoomType.value || room.room_type.bedConfiguration === selectedRoomType.value)
        .sort((a, b) => sortOrder.value === 'asc' ? a.price - b.price : b.price - a.price);
});

const roomTypes = computed(() => {
    const uniqueRoomTypes = new Map();

    props.rooms.forEach(room => {
        if (room?.room_type) {
            uniqueRoomTypes.set(room.room_type.bedConfiguration, {
                id: room.room_type.id,
                value: room.room_type.bedConfiguration,
            });
        }
    });

    return Array.from(uniqueRoomTypes.values());
});

const toggleSelectedRoomType = (type) => {
    selectedRoomType.value = type
}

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

const fetchRooms = async () =>{
    try {
        const response = await axios.get('/api/hotels/'+props.hotel.id+'/rooms');
        console.log( response.data)
    } catch (error) {
        console.error('Error fetching hotels:', error);
    }
}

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
    return newDate.toLocaleDateString('en-CA', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}


const formatDate = (date) => {
    if (!date) return null
    const newDate = new Date(date)
    newDate.setHours(0, 0, 0, 0) // Set time to 00:00:00 (midnight)
    return newDate.toLocaleDateString("en-CA", {timeZone: "Asia/Manila"}) // Format as yyyy-mm-dd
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

const onDateSelect = async () => {
  if (dates.value[1] != null) {
    await nextTick();
    hideDatePicker();
  }
};

const hideDatePicker = () => {
    showDatePicker.value = false;
}

const search = async () => {
  if (!dates.value[0] || !dates.value[1]) return;

  loadingSearchHotels.value = true;

  try {
    const response = await axios.get(`/api/hotels/details/${props.hotelId}`, {
      params: {
        destination: destination.value,
        startDate: formatDate(dates.value[0]),
        endDate: formatDate(dates.value[1]),
        adults: adults.value,
        children: childrens.value,
        rooms: rooms.value,
      },
    });

    hotelRooms.value = response.data.rooms;
  } catch (error) {
    console.error("Error fetching hotels:", error);
  } finally {
    loadingSearchHotels.value = false;
  }
};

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

const bookNow = async (room) => {
    processing.value = true;

    try {
        const response = await axios.get('/api/hotels/room/available', {
            params: {
                startDate: formatDate(dates.value[0]),  
                endDate: formatDate(dates.value[1]) ?? null,  
                ratePlanId: room.ratePlanId,
                roomTypeId: room.roomTypeId,
                currency: props.currency,
                total_rooms: rooms.value
            }
        });

        await axios.post('/api/hotels/book', 
            {
                dates: [formatDate(dates.value[0]),formatDate(dates.value[1]) ?? null],  
                adults: adults.value,
                children: childrens.value,
                total_rooms: rooms.value,
                total_nights: response.data.nights,
                rooms: response.data.details.map(room => room.id),
                original_sub_total: response.data.originalPrice
            }
        ).then(response => {
            const { data } = response;
            window.location.href = data.checkout_url;
        })
    } catch (error) {
        toast.add({ severity: 'error', summary: 'Error', detail: error.response.data.message, life: 3000 });
    } finally {
        processing.value = false;
    }
};
</script>

<style scoped>
    .custom-btn {
        font-size: 15px;
        height: 48.5px !important;
        font-weight: 300;
        background-color: #fff;
        border: 1px solid #f1f1f1;
        border-radius: 10px;
        padding: 12px 20px;
        color: #777;
    }

    .bed-option {
        align-items: center;
        border: 2px solid;
        border-radius: 50px;
        display: inline-flex;
        flex: 0 0 auto;
        gap: 10px;
        justify-content: center;
        padding: 10px 16px;
        position: relative;
        margin: 5px 5px 0 0;
        cursor: pointer;
    }

    .bed-option:hover, .selected {
        border-color: #f614cd;
        color: #f614cd;
    }
</style>
