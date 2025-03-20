<script setup>
import {computed, onMounted, ref, watch} from "vue";
import dayjs from "dayjs";
import {useConfirm, useToast} from "primevue";

const props = defineProps({
    hotel: {required: true, type: Object},
});

const confirm = useConfirm();
const toast = useToast();

const editable = ref(false)
const cellUpdates = ref([])
const roomTypes = ref([])
const dates = ref([]);
const selectedDate = ref([]);
const currencies = ref([]);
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



const handleDateSelect = () => {
    form.value.startDate = selectedDate.value[0]
    form.value.endDate = selectedDate.value[1]
    getRoomTypes({startDate : form.value.startDate,endDate : form.value.endDate})
}

const getRoomTypes = async (data) => {
    try {
       await axios.post(`/api/v1/hotel/${props.hotel?.id}/room/room-types`,data).then(res => {

            roomTypes.value = res.data.roomTypes
            dates.value = res.data.dates
            currencies.value = res.data.currencies

        })


    } catch (error) {
        console.error('Error getting room types:', error.response?.data || error.message);
    }
};

const isFormValid = computed(() => Object.values(form.value).every(value => value));

const updateCellData = async (data,id) =>{
    cellUpdates.value.push({data,id})
}
const saveUpdates = () =>{
    if(cellUpdates.value.length > 0){
        confirm.require({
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
            accept: async  () => {
                const response = await axios.post(`/api/v1/room/room-types/bulk-update`,{data: cellUpdates.value}).then(res =>{
                    toast.add({
                        severity: 'success',
                        summary: 'Success',
                        detail: 'Changes successfully applied!',
                        life: 3000
                    });
                    editable.value = false;
                    cellUpdates.value = []
                }).catch(err =>{
                    toast.add({
                        severity: 'error',
                        summary: 'Oops',
                        detail: 'Something went wrong!',
                        life: 3000
                    });
                });


            },


        });
        return
    }
    editable.value = false;
}
const updateRoomDate = async () => {
    try {
        const response = await axios.post(`/api/v1/room/room-types/update`,form.value).then(response => {
            getRoomTypes({startDate : form.value.startDate,endDate : form.value.endDate})
            form.value.contractPrice = null;
            form.value.sellingPrice = null;
            form.value.masayaPoints = null;
            form.value.markupPercentage = null;
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: 'Changes successfully applied!',
                life: 3000
            });
        }).catch(err =>{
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

const updateSellingPrice = () => {
    const contractPrice = parseFloat(form.value.contractPrice) || 0;
    const markupPercentage = parseFloat(form.value.markupPercentage) || 0;

    if (markupPercentage > 0) {
        form.value.sellingPrice = parseFloat(contractPrice * (1 + markupPercentage / 100)).toFixed(2);
        form.value.masayaPoints =  Math.round(form.value.sellingPrice/1.2);
    } else {
        form.value.sellingPrice = contractPrice;
    }
};
// Watch contractPrice and markupPercentage
watch(() => form.value.contractPrice, updateSellingPrice);
watch(() => form.value.markupPercentage, updateSellingPrice);

onMounted(() => {
    getRoomTypes();
    //generateDateRange();
})
</script>

<template>
    <Toast />
    <ConfirmDialog></ConfirmDialog>
    <div>
        <Card class="mb-4">
            <template #content>
                <div class="row mb-3">
                    <div class="col gap-3">
                        <label>Date</label>
                      <div class="d-flex">
                          <DatePicker
                              v-model="selectedDate"
                              placeholder="Select Date"
                              class="w-100 mr-2"
                              :numberOfMonths="2"
                              selectionMode="range"
                              dateFormat="dd MM yy"
                              :manualInput="false"
                          />
                          <Button :disabled="selectedDate.length < 2" label="Apply" @click="handleDateSelect"/>
                      </div>
                    </div>
                    <div class="col"></div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>Room Type</label>
                        <Select :disabled="!(form.startDate && form.endDate)" class="w-100"
                                v-model="form.roomType"
                                :options="roomTypes"
                                option-label="type"
                                option-value="id"
                        />
                    </div>
                    <div class="col">
                        <label>Currency</label>
                        <Select :disabled="!(form.startDate && form.endDate)" :options="currencies" v-model="form.currency" option-value="code" option-label="code" class="w-100"/>
                    </div>
                    <div class="col">
                        <label>Contract Price</label>
                        <InputText :disabled="!(form.startDate && form.endDate)" v-model="form.contractPrice" type="number" class="w-100"/>
                    </div>
                    <div class="col">
                        <label>Markup Percentage</label>
                        <InputText :disabled="!(form.startDate && form.endDate)" v-model="form.markupPercentage" type="number" class="w-100"/>
                    </div>
                    <div class="col">
                        <label>Selling Price</label>
                        <InputText :disabled="!(form.startDate && form.endDate)" v-model="form.sellingPrice" type="number" class="w-100"/>
                    </div>
                    <div class="col">
                        <label>Masaya Points</label>
                        <InputText disabled v-model="form.masayaPoints" type="number" class="w-100"/>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <Button :disabled="!isFormValid" @click="updateRoomDate" label="Update"/>
                    </div>
                </div>
            </template>
        </Card>
        <Card>
            <template #content>
                <div style="overflow: auto">
                    <div class="row mb-3">
                        <div class="col text-right">
                            <Button v-if="editable"   :label="cellUpdates.length > 0 ? 'Apply Changes' : 'Done Editing'" @click="saveUpdates"/>
                            <Button v-else label="Edit" @click="editable =! editable"/>
                        </div>
                    </div>
                    <table class="table table-striped table-bordered">
                        <thead>
                        <th style="width: 15rem;min-width: 15rem" class="text-center"></th>
                        <template v-for="date in dates">
                            <th style="min-width: 5rem">
                                <div class="text-center">
                                    <small
                                        class="tw-text-gray-400">{{ dayjs(date).format('ddd') }}</small>
                                    <p>{{ dayjs(date).format('MMM D') }}</p>
                                </div>
                            </th>
                        </template>
                        </thead>
                        <template v-for="room in roomTypes">
                            <tr @click="()=> form.roomType = room.id"  :style="{backgroundColor : form.roomType === room.id ? '#f0f7ff' : ''}" class="cursor-pointer">
                                <td>
                                    <p>{{ room.type }}</p>
                                    (<small>{{ room.bedConfiguration }}</small>)
                                </td>
                                <template v-for="rate in room.dates">
                                    <td class="text-center">
                                        <p v-if="!editable">{{ rate.sellingPrice }}</p>
                                        <input v-else type="text" style="border: solid 1px grey;padding: 4px; border-radius: 4px" @blur="updateCellData(rate.sellingPrice,rate.id)"  class="w-100 bg-transparent" v-model="rate.sellingPrice">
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
