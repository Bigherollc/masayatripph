<template>
    <Toast />
    <div class="border rounded bg-title p-4 py-6">
        <div class="text-center custom-font-h2 fw-bold text-white">{{ translations.makeabooking }}</div>
        <!-- <small class="theme" hidden id="errorMessage">{{ $masaya->translate('Please select a valid date and number of rooms.') }}</small> -->
        <div class="my-3">
            <label for="" class="text-white">{{ translations.dates }}</label>
            <DatePicker v-model="dates" @update:modelValue="onRangeChange" :minDate="minDate" :disabledDates="disabledDates" selectionMode="range" dateFormat="yy-mm-dd"  :manualInput="false" :placeholder="translations.select_date" class="w-100"/>
        </div>
        <div class="my-3">
            <label for="adults" class="text-white">{{ translations.adults }}</label>
            <InputNumber v-model="adults"  showButtons :min="1" :useGrouping="false" fluid />
            <small style="color: red"  v-show="adults > (maximum_adults * total_rooms)">{{ translations.maximum_adults }}</small>
        </div>
        <div class="my-3">
            <label for="noOfRooms" class="text-white">{{ translations.children }}</label>
            <InputNumber v-model="children"  showButtons :min="0" :useGrouping="false" fluid />
            <small style="color: red"  v-show="children > (maximum_children  * total_rooms)">{{ translations.maximum_children }}</small>
        </div>
        <div class="my-3">
            <label for="noOfRooms" class="text-white">{{ translations.no_of_rooms }}</label>
            <InputNumber v-model="total_rooms" @input="onTotalRoomChange"  showButtons :min="1" :max="maximum_rooms" :useGrouping="false" fluid />
            <small style="color: red"  v-show="total_rooms >= maximum_rooms">{{ translations.maximum_rooms }}</small>
        </div>
        <div class="my-3 p-2 bg-white rounded">
            <div class="mb-1 text-dark">{{ translations.price_details }}</div>
            <div class="d-flex justify-content-between px-1">
                <div class="custom-font-h6"><span id="noOfRoomsText">{{ total_rooms }}</span> {{ translations.room }} x <span
                        id="noOfNightsText">{{ total_nights }}</span> {{ translations.night }}
                </div>
                <div class="custom-font-h6">{{ }}</div>
            </div>
            <button id="toggleButton" type="button" class="bg-transparent border-none p-1">
                <small class="custom-font-h7">{{ translations.breakdown }}</small>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <div class="d-none" id="selectedDatesWrapper">
                <div class="d-flex flex-column justify-content-between p-1" id="selectedDatesContainer">

                </div>
            </div>

            <div class="d-flex justify-content-between p-1" style="border-top:1px dashed black;">
                <div class="custom-font-h6">{{ translations.total }}</div>
                <div class="custom-font-h2 fw-bold text-dark"><span id="totalPriceText">{{ currency}} {{new Intl.NumberFormat().format(sub_total) }}</span></div>
            </div>
        </div>

        <Button v-if="authenticated" @click="bookNow" :label="translations.booknow" :loading="processing" :disabled="bookNowDisabled || processing" class="w-100" size="large" raised />
        <Button v-else :label="translations.booknow" data-bs-toggle="modal" data-bs-target="#loginModal" class="w-100" size="large" raised />
    </div>
</template>

<script setup>
	import { ref, computed, onMounted, defineProps } from 'vue';
    import { useToast } from 'primevue/usetoast';
    import axios from 'axios';

    const toast = useToast();
    const props = defineProps({
        rate_plan_id: {
            type: Number,
            required: true,
        },
        room_type_id: {
            type: Number,
            required: true,
        },
        computation: {
            type: Object,
            required: true,
        },
        translations: {
            type: Object,
            required: true,
        },
        start_date: {
            type: Date,
            required: true,
        },
        end_date: {
            type: Date,
            required: true,
        },
        room_dates: {
            type: Object,
            required: true,
        },
        currency: {
            required: true,
        },
        authenticated: {
            type: Boolean,
            required: true,
        },
        adults: {
            type: Number,
            required: true,
        },
        children: {
            type: Number,
            required: true,
        },
        rooms: {
            type: Number,
            required: true,
        },
    });

    const minDate = ref(null);
    const enabledDates = ref([]);
    const disabledDates = ref([]);
    const dates = ref(null);
    const adults = ref(2);
    const children = ref(0);
    const rooms = ref([]);
    const maximum_adults = ref(0);
    const maximum_children = ref(0);
    const total_rooms = ref(1);
    const maximum_rooms = ref(0);
    const total_nights = ref(0);
    const selectedRooms = ref([]);
    const sub_total = ref(0);
    const original_sub_total = ref(0);
    const masaya_points = ref(0);
    const processing = ref(false);

    onMounted(() => {
        minDate.value = new Date();
        enabledDates.value =  props.room_dates.map(data => new Date(data.date));
        disabledDates.value = generateDisabledDates(enabledDates.value);
        if(props.start_date != '' && props.end_date != ''){
            dates.value = [new Date(props.start_date) , new Date(props.end_date)]
        } else if(props.start_date != '' && props.end_date == ''){
            dates.value = [new Date(props.start_date),new Date(props.start_date).setDate(props.start_date.getDate() + 1)]
        } else {
            dates.value = [enabledDates.value[0],enabledDates.value[1]]
        }
        adults.value = Number(props.adults) > 0 ? Number(props.adults) : 2;
        children.value = Number(props.children);
        total_rooms.value = Number(props.rooms) > 0 ? Number(props.rooms) : 1;
        total_nights.value = props.computation.nights;
        checkAvailability();
    });

    const bookNowDisabled = computed(() => {

        
        if(adults.value > (maximum_adults.value * total_rooms.value)){
            return true;
        }
        if(children.value > (maximum_children.value * total_rooms.value)){
            return true;
        }

        return false;
    });

    const formatDate = (date) => {
      if (!date) return null;
      const newDate = new Date(date);
      newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
      return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
    };

    const checkAvailability = async () => {
        
            const response = await axios.get('/api/hotels/room/available', {
            params: {
                startDate: formatDate(dates.value[0]),  
                endDate: formatDate(dates.value[1]) ?? null,  
                ratePlanId: props.rate_plan_id,
                roomTypeId: props.room_type_id,
                currency: props.currency,
                total_rooms: total_rooms.value
            }
            });

            const data = response.data;
            maximum_rooms.value = data.minimumAvailability;
            maximum_adults.value = data.room.room_type.adultMax;
            maximum_children.value = data.room.room_type.childMax;
            total_nights.value = data.nights;
            selectedRooms.value = data.selectedRooms;
            sub_total.value = data.converted;
            original_sub_total.value = data.originalPrice;
            masaya_points.value = data.masayaPoints;
            rooms.value = data.details.map(room => room.id);            
    };

    const bookNow = async () => {

        processing.value = true;
        await axios.post('/api/hotels/book', 
            {
                dates: [formatDate(dates.value[0]),formatDate(dates.value[1]) ?? null],  
                adults: adults.value,
                children: children.value,
                total_rooms: total_rooms.value,
                total_nights: total_nights.value,
                rooms: rooms.value,
                original_sub_total: original_sub_total.value
            }
        ).then(response => {
            processing.value = false;

            const { data } = response;
            if(data.status == 'success'){
                window.location.href = data.checkout_url;
            } else {
                toast.add({ severity: 'error', summary: 'Error', detail: data.message, life: 3000 });
            }
        }).catch(error => {
            const { response } = error;
            const { status, data } = response;

            if (status == 422) {
                toast.add({ severity: 'warn', summary: 'Warning', detail: 'Some data is missing.', life: 3000 });
            }
            else {
                toast.add({ severity: 'error', summary: 'Error', detail: 'Unknown error occured. Please try again.', life: 3000 });
            }
            
            processing.value = false;
        });
    };

    const onTotalRoomChange = (new_total_rooms) => {
        total_rooms.value = new_total_rooms.value;
        checkAvailability();
    };

    const onRangeChange = (newRange) => {
        checkAvailability();
    };

    // Watch for changes in the selected date range
    // watch(dates, (newValue) => {
    //     console.log('Watched date range:', newValue);
    // });

    // Helper function to generate the disabled dates
    function generateDisabledDates(enabledDates) {
        const allDates = [];
        const today = new Date();
        
        // Example: Disable all dates between today and 30 days in the future
        const maxDate = new Date();
        maxDate.setFullYear(maxDate.getFullYear() + 5);// Allow selection up to 30 days in the future
        
        for (let date = today; date <= maxDate; date.setDate(date.getDate() + 1)) {
            const isEnabled = enabledDates.some(enabledDate => {
            return (
                enabledDate.getDate() === date.getDate() &&
                enabledDate.getMonth() === date.getMonth() &&
                enabledDate.getFullYear() === date.getFullYear()
            );
            });
            
            // If the date is not in the enabledDates array, disable it
            if (!isEnabled) {
                allDates.push(new Date(date)); // Disable this date
            }
        }
        return allDates;
    }
</script>