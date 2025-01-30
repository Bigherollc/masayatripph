<style scoped>
.cursor-ponter {
    cursor: pointer;
}
.category:hover {
    background: #f614cd42;
    color: #f614cd;
    border: 1px solid #ffffff00;
}
.category {
    background: white;
    border-radius: 30px;
    border: 1px solid #7777;
    padding: 5px 18px;
    font-size: 14px;
    transition-duration: 300ms;
}
.active {
    background: #f614cd42;
    color: #f614cd;
    border: 1px solid #f614cd;
}

.container {
    background: white;
    margin-top: -50px;
    width: 115%;
    justify-self: anchor-center;
    filter: drop-shadow(0 3px 3px rgb(0 0 0 / 0.16));
    border-radius: 5px;
    display: flex;
    padding: 0px 32px;
    justify-content: center;
    z-index: 99;
    max-width: 780px;
    overflow: hidden;
}

.navigation {
    margin: 0px 16px;
    padding: 16px 0px 0px 0px;
    display: flex;
    background-color: white;
}

.button-stay-type {
    display: flex;
    gap: 8px;
}

.calendar-icon {
    font-size: 20px;
    align-content: center;
    background: linear-gradient(45deg, #dc3545, #8e3135);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}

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

.remove-flight-paragraph {
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    color: #f614cd;
    padding-left: 16px;
    padding-right: 16px;
    margin-left: 16px;
    margin-right: 16px;
}

.flight-paragraph {
    color: black;
    font-weight: 600;
    align-self: end;
}
.stayType2 {
    display: flex;
    gap: 16px;
    margin-top: 12px;
}
.addFlight {
    display: flex;
    margin-bottom: 1rem;
    margin-top: 18px;
    gap: 8px;
}
.addFlight p {
    font-weight: 600;
    color: black;
}
</style>

<template>
    <div class="container">
        <button
            type="button"
            @click="handleSelectedTab(menu.id)"
            v-for="menu in NAVIGATION"
            class="navigation"
            :key="menu.id"
            :style="{
                color: selectedTab === menu.id ? '#f614cd' : '#777',
                borderBottom:
                    selectedTab === menu.id ? '4px solid #f614cd' : 'none',
            }"
        >
            <i :class="menu.icon" style="margin-right: 4px"></i>
            <p style="white-space: nowrap">{{ menu.label }}</p>
        </button>
    </div>
    <!-- <FlightHotel /> -->
    <Destinations v-if="selectedTab === 3" :loading="loading" />
    <Tours v-if="selectedTab === 2" />
    <form v-if="selectedTab === 1" id="searchForm">
        <div v-if="!addFlight" style="margin-bottom: 1rem; margin-top: 18px">
            <div class="button-stay-type" v-if="selectedTab === 1">
                <button
                    v-for="type in STAY_TYPE"
                    @click="handleClickStayType(type.id)"
                    type="button"
                    class="category"
                    :key="type.id"
                    :class="['category', stayType === type.id ? 'active' : '']"
                >
                    {{ type.label }}
                </button>
            </div>
            <div v-if="stayType === 2" class="stayType2">
                <i class="fa-solid fa-calendar-days calendar-icon"></i>
                <p style="margin: 0px">
                    <span style="color: #c10202">Day Use Stays</span> are
                    inexpensive, 4-12 hour room rentals that are not overnight.
                    Your check-in and check-out will be on the same date.
                </p>
            </div>
        </div>
        <div v-if="addFlight" class="addFlight">
            <p>Hotel</p>
        </div>
        <div class="row gap-2">
            <div class="col-md-12">
                <div class="d-flex flex-column gap-4">
                    <div
                        style="position: relative; width: 100%"
                        tabindex="0"
                        @blur="handleTypeAheadBlur"
                    >
                        <InputText
                            @focus="handleInputTextFocus"
                            v-model="destination"
                            placeholder="Enter a destination"
                        />
                        <div v-if="showTypeAhead" class="popper-destination">
                            <div class="row">
                                <div class="col-md-12 d-flex flex-column gap-2">
                                    <label
                                        >Destinations in the Philippines</label
                                    >
                                    <div class="d-flex gap-2 flex-wrap">
                                        <div
                                            class="d-flex gap-2 align-items-center"
                                            v-for="destination in MOCK_DESTINATIONS"
                                            :key="destination.id"
                                            :style="
                                                getItemStyles(
                                                    mouseOveredDestination.id ===
                                                        destination.id
                                                )
                                            "
                                            @mouseover="
                                                handleDestinationMouseover(
                                                    destination
                                                )
                                            "
                                            @mouseleave="
                                                handleDestinationMouseleave
                                            "
                                            @click="
                                                handleDestinationClick(
                                                    destination
                                                )
                                            "
                                        >
                                            <img
                                                src="https://www.executivecentre.com/_next/image/?url=https%3A%2F%2Fassets.executivecentre.com%2Fassets%2FArticle-GuideToManila-CityTEC.jpeg&w=3840&q=75"
                                                alt=""
                                                style="
                                                    width: 48px;
                                                    height: 48px;
                                                    border-radius: 8px;
                                                "
                                            />
                                            <div
                                                class="d-flex flex-column gap-1 text-left"
                                            >
                                                <p
                                                    class="m-0"
                                                    style="
                                                        font-weight: 600;
                                                        font-size: 14px;
                                                    "
                                                >
                                                    {{ destination.label }}
                                                </p>
                                                <p class="m-0">
                                                    {{ destination.categories }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-4 flex-column">
                        <div v-if="stayType === 1" class="gap-4 d-flex">
                            <DatePicker
                                v-model="dates"
                                :minDate="minDate"
                                selectionMode="range"
                                dateFormat="MM d yy"
                                :manualInput="false"
                                class="w-100 flex-1 d-none"
                            />

                            <!-- Start Date Picker (Uses Only First Date in Range) -->
                            <DatePicker
                                v-model="startDate"
                                :minDate="minDate"
                                dateFormat="MM d yy"
                                :manualInput="false"
                                class="w-100 flex-1"
                                placeholder="Select Start Date"
                                @update:modelValue="updateDateRange"
                            />

                            <!-- End Date Picker (Uses Only Second Date in Range) -->
                            <DatePicker
                                v-model="endDate"
                                :minDate="startDate || minDate"
                                dateFormat="MM d yy"
                                :manualInput="false"
                                class="w-100 flex-1"
                                placeholder="Select End Date"
                                @update:modelValue="updateDateRange"
                            />
                        </div>

                        <DatePicker
                            v-if="stayType === 2"
                            v-model="icondisplay"
                            :minDate="minDate"
                            dateFormat="MM d yy"
                            class="w-100 flex-1"
                            placeholder="Select Date"
                        />

                        <div class="flex-1">
                            <button
                                type="button"
                                id="occupancy"
                                class="btn occupancy-btn w-100 h-100"
                            >
                                <span id="adults-value"
                                    >{{ adults }} adults</span
                                >
                                .
                                <span id="children-value">{{ childrens }}</span>
                                children .
                                <span id="rooms-value">{{ rooms }}</span> room
                            </button>
                            <!-- Occupancy Popup -->
                            <div
                                id="occupancy-popup"
                                style="min-width: 350px; z-index: 999999"
                                class="position-absolute rounded bg-white shadow border d-none animate__animated p-4 mt-1"
                            >
                                <div class="d-flex flex-column gap-3">
                                    <!-- Rooms Input -->
                                    <div
                                        class="d-flex justify-content-between align-items-center"
                                    >
                                        <div
                                            style="
                                                color: black;
                                                margin: 0px;
                                                font-weight: 500;
                                            "
                                        >
                                            Room
                                        </div>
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
                                    <!-- Adults Input -->
                                    <div
                                        class="d-flex justify-content-between align-items-center gap-2"
                                    >
                                        <div style="margin-right: 12px">
                                            <p
                                                style="
                                                    color: black;
                                                    margin: 0px;
                                                    font-weight: 500;
                                                "
                                            >
                                                Adults
                                            </p>
                                            <p style="font-size: 12px">
                                                Ages 18 or above
                                            </p>
                                        </div>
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
                                    <div
                                        class="d-flex justify-content-between align-items-center"
                                    >
                                        <div style="margin-right: 12px">
                                            <p
                                                style="
                                                    color: black;
                                                    margin: 0px;
                                                    font-weight: 500;
                                                "
                                            >
                                                Children
                                            </p>
                                            <p style="font-size: 12px">
                                                Ages 0-17
                                            </p>
                                        </div>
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
                    <div>
                        <div
                            @click="clickAddFlight"
                            class="d-flex cursor-ponter"
                            style="background: white; color: #f614cd"
                            v-if="!addFlight"
                        >
                            <i
                                class="fa-solid fa-plus"
                                style="font-size: 20px; margin-right: 8px"
                            ></i>
                            <p
                                style="
                                    margin: 0px;
                                    font-size: 14px;
                                    font-weight: 600;
                                "
                            >
                                Add a flight
                            </p>
                        </div>
                        <div v-if="addFlight">
                            <div style="display: flex; margin-bottom: 15px">
                                <p class="flight-paragraph">Flight</p>
                                <p
                                    class="remove-flight-paragraph"
                                    @click="clickAddFlight"
                                >
                                    Remove
                                </p>
                            </div>
                            <InputText style="width: 350px"></InputText>
                        </div>
                    </div>
                    <Button
                        @click="search"
                        label="Search"
                        icon="pi pi-search"
                        :loading="loading"
                        :disabled="loading || rooms > 9"
                        class="w-50 align-self-center"
                        size="large"
                        raised
                    ></Button>
                </div>
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import GroupRatesDialog from "./dialogs/GroupRatesDialog";
import axios from "axios";
import Destinations from "./Destinations.vue";
import Tours from "./Tours.vue";

const MOCK_DESTINATIONS = [
    {
        id: 1,
        label: "Davao City",
        categories: "beaches, nature",
    },
    {
        id: 2,
        label: "Cebu City",
        categories: "beaches, nature",
    },
    {
        id: 3,
        label: "Manila City",
        categories: "shopping, restaurants",
    },
    {
        id: 4,
        label: "Palawan City",
        categories: "beaches, nature",
    },
];

const NAVIGATION = [
    {
        id: 1,
        label: "Hotels",
        icon: "fa-solid fa-hotel",
    },
    {
        id: 2,
        label: "Tours",
        icon: "fa-solid fa-house",
    },
    {
        id: 3,
        label: "Destinations",
        icon: "fa-solid fa-map-location",
    },
];

const STAY_TYPE = [
    { id: 1, label: "Overnight Stays" },
    { id: 2, label: "Day Use Stays" },
];

const mouseOveredDestination = ref({});
const destination = ref("");
const dates = ref([]);
const minDate = ref(new Date());
const adults = ref(2);
const childrens = ref(0);
const hotels = ref({});
const rooms = ref(1);
const groupRates = ref(false);
const groupRatesRef = ref(null);
const loading = ref(false);
const addFlight = ref(false);
const stayType = ref(1);

const showTypeAhead = ref(false);
const selectedDestination = ref({});
const selectedTab = ref(1);

const startDate = ref(null);
const endDate = ref(null);

const clickAddFlight = () => {
    addFlight.value = !addFlight.value;
};

const handleInputTextFocus = () => {
    showTypeAhead.value = true;
};

const handleTypeAheadBlur = () => {
    showTypeAhead.value = false;
};

const handleDestinationMouseover = (destination) => {
    mouseOveredDestination.value = destination;
};

const handleDestinationMouseleave = () => {
    mouseOveredDestination.value = {};
};

const handleDestinationClick = (selectedDest) => {
    selectedDestination.value = selectedDest;
    showTypeAhead.value = false;
    destination.value = selectedDest.label;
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
   `;

onMounted(() => {
    fetchHotels();
});

const fetchHotels = async () => {
    try {
        const response = await axios.get("/api/hotels/all");
        hotels.value = response.data.hotels;
    } catch (error) {
        console.error("Error fetching hotels:", error);
    } finally {
        loading.value = false;
    }
};

const formatDate = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
    return newDate.toLocaleDateString("en-CA", { timeZone: "Asia/Manila" }); // Format as yyyy-mm-dd
};

const formattedDateRange = computed(() => {
    if (dates.value.length === 2) {
        return [formatDate(dates.value[0]), formatDate(dates.value[1])];
    }
    return [];
});

const search = () => {
    window.location.href = `/hotels?destination=${encodeURIComponent(
        destination.value
    )}&startDate=${dates.value[0] ? formatDate(dates.value[0]) : ""}&endDate=${
        dates.value[1] ? formatDate(dates.value[1]) : ""
    }&adults=${adults.value}&children=${childrens.value}&rooms=${rooms.value}`;
};

const toggleGroupRates = (event) => {
    groupRatesRef.value.show(event.target.checked);
};

const handleSelectedTab = (tab) => {
    selectedTab.value = tab;
    console.log(selectedTab);
};

const handleClickStayType = (type) => {
    stayType.value = type;
};

const updateDateRange = () => {
    dates.value = [startDate.value, endDate.value];
};

watch(dates, (newDates) => {
    startDate.value = newDates?.[0] || null;
    endDate.value = newDates?.[1] || null;
});
</script>
