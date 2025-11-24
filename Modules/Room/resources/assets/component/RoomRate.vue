<script setup>
import {computed, onMounted, ref, watch} from "vue";
import axios from "axios";
import dayjs from "dayjs";
import {useConfirm, useToast} from "primevue";
import utc from "dayjs/plugin/utc";
import timezone from "dayjs/plugin/timezone";

dayjs.extend(utc);
dayjs.extend(timezone);

const props = defineProps({
    hotel: {required: true, type: Object},
});

const rateConfirm = useConfirm();
const toast = useToast();

const weekDays = [
    {value: "Sunday", label: "Sunday"},
    {value: "Monday", label: "Monday"},
    {value: "Tuesday", label: "Tuesday"},
    {value: "Wednesday", label: "Wednesday"},
    {value: "Thursday", label: "Thursday"},
    {value: "Friday", label: "Friday"},
    {value: "Saturday", label: "Saturday"}
];

const editable = ref(false)
const cellUpdates = ref([])
const ratePlans = ref([])
const selectedRatePlan = ref(null)
const roomTypes = ref([])
const dates = ref([]);
const selectedDate = ref([]);
const selectedRoomType = ref([]);
const dateRange = ref([]);
const currencies = ref([]);
const selectedDays = ref([]);
const form = ref({
    contractPrice: null,
    sellingPrice: null,
    masayaPoints: null,
    markupPercentage: null,
    roomType: null,
    currency: null,
    startDate: null,
    endDate: null,
    hotelId: props.hotel?.id,
});
const roomTypeForms = ref([])
const isLoading = ref(false);

const handleDateSelect = () => {
    form.value.startDate = selectedDate.value[0]
    form.value.endDate = selectedDate.value[1]
    getRoomTypes({startDate: selectedDate.value[0], endDate: selectedDate.value[1], ratePlan: selectedRatePlan.value})
}

const getRoomTypes = async (data) => {
    isLoading.value = true;
    try {
        await axios.post(`/api/v1/hotel/${props.hotel?.id}/room/room-types`, data).then(res => {
            roomTypes.value = res.data.roomTypes
            dates.value = res.data.dates
            selectedDate.value = [
                dayjs(res.data.selectedDate[0]).toDate(),
                dayjs(res.data.selectedDate[1]).toDate(),
            ]
            currencies.value = res.data.currencies
            filRoomTypeForm();
        })

    } catch (error) {
        console.error('Error getting room types:', error.response?.data || error.message);
    } finally {
        isLoading.value = false;
    }
};

const getRatePlan = async (data) => {
    try {
        await axios.get(`/api/v1/hotel/${props.hotel?.id}/room/rate-plan`).then(res => {
            ratePlans.value = res.data
        })

    } catch (error) {
        console.error('Error getting room types:', error.response?.data || error.message);
    }
};


const updateCellData = async (data, id, roomId, date, hotelId,type) => {
    cellUpdates.value.push({data, id, roomId, date, hotelId,type})
}
const saveUpdates = () => {
    if (cellUpdates.value.length > 0) {
        rateConfirm.require({
            message: 'Are you sure you want to apply changes',
            header: 'Confirmation',
            icon: 'pi pi-exclamation-triangle',
            rejectProps: {
                label: 'No',
                severity: 'secondary',
                outlined: true
            },
            acceptProps: {
                label: 'Yes'
            },
            accept: async () => {
                const response = await axios.post(`/api/v1/room/room-types/bulk-update`, {
                    data: cellUpdates.value,
                    ratePlan: selectedRatePlan.value
                }).then(res => {
                    toast.add({
                        severity: 'success',
                        summary: 'Success',
                        detail: 'Changes successfully applied!',
                        life: 3000
                    });
                    editable.value = false;
                    cellUpdates.value = []
                }).catch(err => {
                    toast.add({
                        severity: 'error',
                        summary: 'Oops',
                        detail: 'Something went wrong!',
                        life: 3000
                    });
                });
                editable.value = false;
            },

        });

    }

}
const updateRoomDate = async () => {
    const selectedForms = roomTypeForms.value.filter(form => selectedRoomType.value.includes(form.id));
    try {
        const response = await axios.post(`/api/v1/room/room-types/update`,
            {
                roomTypes: selectedForms,
                startDate: selectedDate.value[0],
                endDate: selectedDate.value[1],
                selectedDay: selectedDays.value,
                ratePlan: selectedRatePlan.value,
            })
            .then(response => {
                getRoomTypes({startDate: selectedDate.value[0], endDate: selectedDate.value[1], ratePlan: selectedRatePlan.value})
                filRoomTypeForm()
                selectedRoomType.value = [];
                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: 'Changes successfully applied!',
                    life: 3000
                });
            }).catch(err => {
                toast.add({
                    severity: 'error',
                    summary: 'Oops',
                    detail: 'Something went wrong!',
                    life: 3000
                });
            });


    } catch (error) {
        console.error('Error getting room types:', error.response?.data || error.message);
    }
};

const filRoomTypeForm = () => {
    roomTypeForms.value = [];
    roomTypes.value.map(room => {
        roomTypeForms.value.push({
            id: room.id,
            hotelId: props.hotel?.id,
            room: {id: room.id, name: room.type, description: room.bedConfiguration},
            currency: 0,
            contractPrice: null,
            markupPercentage: null,
            sellingPrice: null,
            masayaPoints: null,
        })
    })

}
const isFormValid = computed(() => {
    // Get only selected roomTypeForms
    const selectedForms = roomTypeForms.value.filter(form => selectedRoomType.value.includes(form.id));

    // Check if all fields in selected forms are filled
    return selectedForms.every(form =>
        form.currency &&
        form.contractPrice !== null &&
        form.markupPercentage !== null &&
        form.sellingPrice !== null &&
        form.masayaPoints !== null
    );
});

const handleSelectDay = (day) => {
    const index = selectedDays.value.indexOf(day);
    if (index !== -1) {
        selectedDays.value.splice(index, 1);
    } else {
        selectedDays.value.push(day);
    }
};

const updateCalendar = (type, event) => {
    if (event) event.preventDefault();
    const days = 13;
    if (type === "next") {
        selectedDate.value = [
            dayjs(selectedDate.value[0]).add(days, "day").toDate(),
            dayjs(selectedDate.value[1]).add(days, "day").toDate()
        ];
        getRoomTypes({startDate: selectedDate.value[0], endDate: selectedDate.value[1], ratePlan: selectedRatePlan.value})
    } else if (type === "prev") {
        selectedDate.value = [
            dayjs(selectedDate.value[0]).subtract(days, "day").toDate(),
            dayjs(selectedDate.value[1]).subtract(days, "day").toDate()
        ];
        getRoomTypes({startDate: selectedDate.value[0], endDate: selectedDate.value[1], ratePlan: selectedRatePlan.value})
    } else {
        getRoomTypes({ratePlan: selectedRatePlan.value})
    }


};

const filterByRatePlan = () => {
    getRoomTypes({startDate: selectedDate.value[0], endDate: selectedDate.value[1], ratePlan: selectedRatePlan.value})
}

// Watch contractPrice and markupPercentage
const updateSellingPrice = (index) => {

    let data = roomTypeForms.value;

    const contractPrice = parseFloat(data[index].contractPrice) || 0;
    const markupPercentage = parseFloat(data[index].markupPercentage) || 0;

    if (markupPercentage > 0) {
        data[index].sellingPrice = parseFloat(contractPrice * (1 + markupPercentage / 100)).toFixed(2);
        data[index].masayaPoints = Math.round(data[index].sellingPrice / 1.2);
    } else {
        data[index].sellingPrice = contractPrice;
    }
};

const cancelEdit = () =>{
    editable.value = false;
    cellUpdates.value = [];
    getRoomTypes({startDate: selectedDate.value[0], endDate: selectedDate.value[1], ratePlan: selectedRatePlan.value})
}


onMounted(() => {
    getRoomTypes();
    weekDays.map(day => {
        selectedDays.value.push(day.value)
    })
    getRatePlan();
})
</script>

<template>
    <Toast/>
    <ConfirmDialog></ConfirmDialog>
    <div>
        <Card class="mb-4">
            <template #title>
                Bulk Update
            </template>
            <template #subtitle>
                <small>
                    <ul>
                        <li>Updates will be made to selected dates only.</li>
                        <li>Please tick checkbox to edit.</li>
                        <li>Discount Rate Plan will be applied exclusively on the dates included in its validility
                            period.
                        </li>
                        <li>Deactivated Rooms you can change rates/points but this cannot be viewed on the customer side
                        </li>
                        <li class="text-warning">Minimum Rate: ₱ {{
                                parseFloat(props.hotel?.minimumRate).toFixed(2)
                            }}
                        </li>
                    </ul>
                </small>
            </template>
            <template #content>
                <div class="row mt-3">
                    <div class="col gap-3">
                        <div class="d-flex">
                            <DatePicker
                                v-model="selectedDate"
                                placeholder="Select Date"
                                class="w-100 mr-2"
                                :numberOfMonths="2"
                                selectionMode="range"
                                dateFormat="dd MM yy"
                                :manualInput="false"
                                :disabled="isLoading"
                            />
                            <Button :disabled="isLoading || selectedDate.length < 2" label="Apply" @click="handleDateSelect"/>
                        </div>
                    </div>
                    <div class="col">
                        <Select :disabled="isLoading" :options="ratePlans" v-model="selectedRatePlan" @change="filterByRatePlan"
                                placeholder="Select Rate Plan" option-label="planName" option-value="id" class="w-100"/>
                    </div>
                </div>
            </template>
        </Card>
        <Card class="mb-4">
            <template #content>
                <div class="row mb-3">
                    <template v-for="day in weekDays">
                        <div size="small" class="col">
                            <Button :disabled="isLoading" :variant="!selectedDays.includes(day.value) ? 'outlined' : ''"
                                    @click="handleSelectDay(day.value)" :label="day.label" class="w-100"
                                    severity="success"/>
                        </div>
                    </template>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <table class="table table-striped table-bordered">
                            <thead>
                            <th style="width: 20%; min-width: 15rem">
                                Room
                            </th>
                            <th><label>Currency</label></th>
                            <th><label>Contract Price</label></th>
                            <th><label>Markup Percentage</label></th>
                            <th><label>Selling Price</label></th>
                            <th><label>Masaya Points</label></th>
                            </thead>
                            <template v-for="(data,index) in roomTypeForms">
                                <tr class="cursor-pointer">
                                    <td style="width: 20%; min-width: 15rem">
                                        <div>
                                            <div>
                                                <input v-model="selectedRoomType" :value="data.room?.id" type="checkbox"
                                                       class="mr-2">
                                                <span>{{ data.room?.name }}</span>
                                            </div>
                                            <div class="pl-3">
                                                (<small>{{ data.room?.description }}</small>)
                                            </div>
                                        </div>
                                    </td>
                                    <td style="width: 16%" class="col">
                                        <Select :disabled="isLoading || !selectedRoomType.includes(data.id)" :options="currencies"
                                                v-model="data.currency" option-value="code" option-label="code"
                                                class="w-100"/>
                                    </td>
                                    <td style="width: 16%" class="col">
                                        <InputText
                                            :disabled="isLoading || !selectedRoomType.includes(data.id)"
                                            @keyup="updateSellingPrice(index)" v-model="data.contractPrice"
                                            type="number" class="w-100"/>
                                    </td>
                                    <td style="width: 16%" class="col">

                                        <InputText :disabled="isLoading || !selectedRoomType.includes(data.id)"
                                                   @keyup="updateSellingPrice(index)"
                                                   v-model="data.markupPercentage" type="number" class="w-100"/>
                                    </td>
                                    <td style="width: 16%" class="col">

                                        <InputText :disabled="isLoading || !selectedRoomType.includes(data.id)"
                                                   v-model="data.sellingPrice" type="number" class="w-100"/>
                                    </td>
                                    <td style="width: 16%" class="col">
                                        <InputText disabled v-model="data.masayaPoints" type="number" class="w-100"/>
                                    </td>
                                </tr>
                            </template>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col text-right">
                        <Button :disabled="isLoading || !isFormValid" @click="updateRoomDate" :label="selectedRoomType.length > 1 ? 'Bulk Update' : 'Update'"/>
                    </div>
                </div>
            </template>
        </Card>
        <Card>
            <template #title>
                {{ props.hotel?.hotelName }} Room Rates
            </template>
            <template #subtitle>
                <small>
                    <ul>
                        <li>Selling Price should be greater than or equal to the minimum rate.</li>
                        <li>N/A - means price is not yet set.</li>
                        <li class="text-warning">Minimum Rate: ₱ {{
                                parseFloat(props.hotel?.minimumRate).toFixed(2)
                            }}
                        </li>
                    </ul>
                </small>
            </template>
            <template #content>
                <div class="row mb-3 mt-3">
                    <div class="col gap-3">
                        <div class="d-flex">
                            <DatePicker
                                v-model="selectedDate"
                                placeholder="Select Date"
                                class="w-100 mr-2"
                                :numberOfMonths="2"
                                selectionMode="range"
                                dateFormat="dd MM yy"
                                :manualInput="false"
                                :disabled="isLoading"
                            />
                            <Button :disabled="isLoading || selectedDate.length < 2" label="Apply" @click="handleDateSelect"/>
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex">
                            <Select :disabled="isLoading" :options="ratePlans" v-model="selectedRatePlan" @change="filterByRatePlan"
                                    placeholder="Select Rate Plan" option-label="planName" option-value="id"
                                    class="w-100 mr-4"/>
                            <div class="d-dlex" style="width: 15rem">
                                <Button :disabled="isLoading" v-if="editable"
                                        :label="cellUpdates.length > 0 ? 'Apply' : 'Done'"
                                        :severity="cellUpdates.length > 0 ? 'success' : ''"
                                        @click="saveUpdates"/>
                                <Button :disabled="isLoading" class="w-100" v-else label="Edit" @click="editable =! editable"/>
                                <Button  v-if="editable"  class="ml-2"  severity="danger" label="Cancel" @click="cancelEdit"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="overflow: auto">
                    <table class="table table-striped table-bordered">
                        <thead>
                        <th style="width: 15%;min-width: 15rem" class="text-center">
                            <button :disabled="isLoading" type="button" @click="updateCalendar('prev', $event)" class="btn btn-default"
                                    title="Previous">
                                <i class="fa fa-angle-left"></i>
                            </button>
                            <button :disabled="isLoading" type="button" @click="updateCalendar('reset', $event)" class="btn btn-default"
                                    title="Date">
                                <i class="fa fa-calendar"></i>
                            </button>
                            <button :disabled="isLoading" type="button" @click="updateCalendar('next', $event)" class="btn btn-default"
                                    title="Next">
                                <i class="fa fa-angle-right"></i>
                            </button>
                        </th>
                        <template v-for="date in dates">
                            <th style="min-width: 5rem">
                                <div style="cursor: pointer"
                                     @click="handleSelectDay(dayjs(date).format('dddd').toString())"
                                     class="text-center">
                                    <small
                                        :style="{fontWeight : selectedDays.includes(dayjs(date).format('dddd').toString()) ? 'bold' : ''}"
                                        class="tw-text-gray-400">{{ dayjs(date).format('ddd') }}</small>
                                    <p :style="{
                                        fontWeight : selectedDays.includes(dayjs(date).format('dddd').toString()) ? 'bold' : '',

                                    }">{{ dayjs(date).format('MMM D') }}</p>
                                </div>
                            </th>
                        </template>
                        </thead>
                        <template v-for="room in roomTypes">
                            <tr :style="{backgroundColor : form.roomType === room.id ? '#f0f7ff' : ''}"
                                class="cursor-pointer">
                                <td>
                                    <p>{{ room.type }}</p>
                                    (<small>{{ room.bedConfiguration }}</small>)
                                </td>
                                <template v-for="rate in room.dates">
                                    <td class="text-center">
                                        <template v-if="rate.id">
                                            <p v-if="!editable">{{ rate.sellingPrice }}</p>
                                            <input v-else type="number"
                                                   style="border: solid 1px grey;padding: 4px; border-radius: 4px"
                                                   @blur="updateCellData(rate.sellingPrice,rate.id,room.id,room.date,hotel?.id,'sellingPrice')"
                                                   class="w-100 bg-transparent" v-model="rate.sellingPrice">
                                        </template>
                                        <span v-else>N/A</span>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </table>
                </div>
            </template>
        </Card>
    </div>
</template>

<style scoped>

</style>
