<template>
    <Toast />
    <Stepper v-model:value="activeStep">
        <StepPanels>
            <StepPanel v-slot="{ activateCallback }" :value="1">
                <div class="row">
                    <div class="col-md-8">
                        <Card>
                            <template #title>
                                <div>
                                    <h4>Hi {{ user.firstName }} {{ user.lastName  }}, how many points would you like to buy?</h4>
                                </div>
                            </template>
                            <template #content>
                                <label>Select the amount to buy</label>
                                <Select v-model="form.point_price" optionLabel="points" :options="point_prices" placeholder="Points Selection" class="w-100">
                                    <template #value="slotProps">
                                        <div v-if="slotProps.value" class="flex items-center">
                                            {{ slotProps.value.points  }} points for {{  slotProps.value.price }}
                                            <span v-if="slotProps.value.extra_points_granted_percentage > 0" class="text-success ml-2">
                                                    ( + {{ slotProps.value?.additional_points }} Extra Points )
                                            </span>
                                        </div>
                                        <span v-else>
                                            {{ slotProps.placeholder }}
                                        </span>
                                    </template>
                                    <template #option="slotProps">
                                        <div class="flex items-center">
                                            {{ slotProps.option.points  }} points for {{  slotProps.option.price }}  
                                            <span v-if="slotProps.option.extra_points_granted_percentage > 0" class="text-success ml-2">
                                                    ( + {{ slotProps.option?.additional_points }} Extra Points )
                                            </span>
                                        </div>
                                    </template>
                                </Select>
                                <div class="d-flex flex-column md:flex-row  justify-content-between my-3">
                                    <div>
                                        <h6 class="mb-0">Current Points Balance: <span class="theme">{{ user_points.available_points }} Points</span></h6>
                                    </div>
                                    <div v-if="form.point_price != null">
                                        <h6 class="mb-0">Points Balance After Purchase: <span class="theme">{{ user_points.available_points + (form.point_price.points + form.point_price?.additional_points) }} Points</span></h6>
                                    </div>
                                </div>
                                <div v-show="form.point_price != null" class="float-end">
                                    <Button label="Buy Points"  iconPos="right" @click="activateCallback(2)" />
                                </div>
                            </template>
                        </Card>         
                    </div>
                    <div class="col-md-4">
                        <Card>
                            <template #title>
                                <div>
                                    <h4>Purchase Information</h4>
                                </div>
                            </template>
                            <template #content>
                                <div>
                                    <p>Please choose how many points you'd like to buy from the dropdown under Step 1.</p>
                                </div>
                            </template>
                        </Card>
                    </div>
                </div>
            </StepPanel>
            <StepPanel v-slot="{ activateCallback }" :value="2">
                <div class="row">
                    <div class="col-md-8">
                        <Card>
                            <template #title>
                                <div>
                                    <h4>Hi {{ user.firstName }} {{ user.lastName  }}, how many points would you like to buy?</h4>
                                </div>
                            </template>
                            <template #content>
                                <label>Select the amount to buy</label>
                                <Select v-model="form.point_price" optionLabel="points" :options="point_prices" placeholder="Points Selection" class="w-100">
                                    <template #value="slotProps">
                                        <div v-if="slotProps.value" class="flex items-center">
                                            {{ slotProps.value.points  }} points for {{  slotProps.value.price }}
                                            <span v-if="slotProps.value.extra_points_granted_percentage > 0" class="text-success ml-2">
                                                    ( + {{ slotProps.value?.additional_points }} Extra Points )
                                            </span>
                                        </div>
                                        <span v-else>
                                            {{ slotProps.placeholder }}
                                        </span>
                                    </template>
                                    <template #option="slotProps">
                                        <div class="flex items-center">
                                            {{ slotProps.option.points  }} points for {{  slotProps.option.price }}  
                                            <span v-if="slotProps.option.extra_points_granted_percentage > 0" class="text-success ml-2">
                                                    ( + {{ slotProps.option?.additional_points }} Extra Points )
                                            </span>
                                        </div>
                                    </template>
                                </Select>
                                <div class="d-flex flex-column md:flex-row  justify-content-between my-3">
                                    <div>
                                        <h6 class="mb-0">Current Points Balance: <span class="theme">{{ user_points.available_points }} Points</span></h6>
                                    </div>
                                    <div v-if="form.point_price != null">
                                        <h6 class="mb-0">Points Balance After Purchase: <span class="theme">{{ user_points.available_points + (form.point_price.points + form.point_price?.additional_points) }} Points</span></h6>
                                    </div>
                                </div>

                                <div class="row mt-5">
                                    <h4>Payment Information</h4>
                                    <div class="col-md-6 mt-2">
                                        <label for="cardholder_name">Cardholder Name</label>
                                        <InputText v-model="form.cardholder_name" id="cardholder_name" :class="{ 'p-invalid': errors.cardholder_name }"/>
                                        <small
                                            v-if="errors.cardholder_name"
                                            class="text-danger"
                                            >{{ errors.cardholder_name }}</small
                                        >
                                    </div>
                                    <div class="col-md-6  mt-2">
                                        <label for="card_number">Card Number</label>
                                        <InputText v-model="form.card_number" id="card_number" v-cardformat:formatCardNumber :class="{ 'p-invalid': errors.card_number }"/>
                                        <small
                                            v-if="errors.card_number"
                                            class="text-danger"
                                            >{{ errors.card_number }}</small
                                        >
                                    </div>
                                    <div class="col-md-6  mt-2">
                                        <label for="expiry_date">Expiry Date (MM/YY)</label>
                                        <InputText v-model="form.expiry_date" id="expiry_date" v-cardformat:formatCardExpiry :class="{ 'p-invalid': errors.expiry_date }"/>
                                        <small
                                            v-if="errors.expiry_date"
                                            class="text-danger"
                                            >{{ errors.expiry_date }}</small
                                        >
                                    </div>
                                    <div class="col-md-6  mt-2">
                                        <label for="cvv">CVV</label>
                                        <InputText v-model="form.cvv" id="cvv" v-cardformat:formatCardCVC :class="{ 'p-invalid': errors.cvv }"/>
                                        <small
                                            v-if="errors.cvv"
                                            class="text-danger"
                                            >{{ errors.cvv }}</small
                                        >
                                    </div>
                                    <div class="col-md-12  mt-2">
                                        <label for="address">Address</label>
                                        <InputText v-model="form.address" id="address" :class="{ 'p-invalid': errors.address }"/>
                                        <small
                                            v-if="errors.address"
                                            class="text-danger"
                                            >{{ errors.address }}</small
                                        >
                                    </div>
                                </div>
                            </template>
                        </Card>         
                    </div>
                    <div class="col-md-4">
                        <Card>
                            <template #title>
                                <div>
                                    <h4>Purchase Information</h4>
                                </div>
                            </template>
                            <template #content>

                                <div>
                                    <div class="trend-check  my-1">
                                        <div class="d-flex justify-content-between py-2">
                                            <h6 class="mb-0">Number of Points</h6>
                                            <div>
                                                {{ form.point_price != null ? form.point_price?.points : 0 }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="trend-check  my-1" v-if="form.point_price?.additional_points > 0">
                                        <div class="d-flex justify-content-between py-2">
                                            <h6 class="mb-0">Extra Points Granted</h6>
                                            <div>
                                                {{ form.point_price != null ? form.point_price?.additional_points : 0 }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="trend-check  my-1">
                                        <div class="d-flex justify-content-between py-2">
                                            <h6  class="mb-0">Cost of Points</h6>
                                            <div>
                                                {{ form.point_price != null ? form.point_price.price : 0 }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="trend-check border-t  my-1">
                                        <div class="d-flex justify-content-between py-2">
                                            <h6  class="mb-0">Total Charge</h6>
                                            <div>
                                                {{ form.point_price != null ? form.point_price.price : 0 }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center my-5">
                                        <Checkbox v-model="agree"  binary/>
                                        <label class="ml-2"> I have read the <a class="theme fw-bold" href="/terms-and-conditions" target="_blank">Terms and Conditions.</a> Transactions are non-refundable.</label>
                                    </div>

                                    <div class="w-100">
                                        <Button label="Pay Now" class="w-100" :loading="processing" :disabled="processing" @click="processPurchase" />
                                    </div>

                                </div>
                            </template>
                        </Card>
                    </div>
                </div>
            </StepPanel>
        </StepPanels>
    </Stepper>
</template>
<style scoped>

    .p-select {
        font-size: 15px !important;
        font-weight: 300;
        background-color: #fff !important;
        border: 1px solid #f1f1f1 !important;
        border-radius: 10px !important;
        padding: 4px 10px !important;
        color: #777 !important;
        margin-bottom: 0 !important;
        box-shadow: none !important;
    }
</style>
<script setup>
import { ref, reactive, defineProps, onMounted } from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const toast = useToast();
const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const activeStep = ref(1);
const user_points = ref({
    total_points: 0,
    available_points: 0,
    used_points: 0
});
const form = ref({
    point_price: null,
    cardholder_name: null,
    card_number: null,
    expiry_date: null,
    cvv: null,
    address: null
})
const point_prices = ref([]);
const processing = ref(false);
const agree = ref(false);

const errors = ref({});

onMounted(() => {
    fetchPoints();
    fetchPointsPrices();
});

const fetchPoints = async () => {
  try {
    const response = await axios.get('/api/masaya-points');
    user_points.value = response.data;
  } catch (error) {
    console.error('Error fetching point_prices:', error);
  } 
};

const fetchPointsPrices = async () => {
  try {
    const response = await axios.get('/api/masaya-points/prices');
    point_prices.value = response.data.point_prices;
  } catch (error) {
    console.error('Error fetching point_prices:', error);
  } 
};

const validateForm = () => {
    
    errors.value = {}; // Reset errors

    if (!form.value.cardholder_name) {
        errors.value.cardholder_name = 'Cardholder Name is required.';
    }
    if (!form.value.card_number) {
        errors.value.card_number = 'Card Number is required.';
    }
    if (!form.value.expiry_date) {
        errors.value.expiry_date = 'Card Expiry Date is required.';
    }
    if (!form.value.cvv) {
        errors.value.cvv = 'CCV is required.';
    }
    if (!form.value.address) {
        errors.value.address = 'Address is required.';
    }

    return Object.keys(errors.value).length === 0;
};


const processPurchase = async () => {
  
    if(validateForm()){

        try {

            if(agree.value == false){
                toast.add({ severity: 'error', summary: 'Error', detail: 'Please agree to the Terms and Conditions!', life: 3000 });
                return;
            }

            processing.value = true;
            
            const response = await axios.post('/api/masaya-points/purchase', {
                points: form.value.point_price.points,
            });
            
            toast.add({ severity: 'success', summary: 'Success', detail: response.data.message, life: 3000 });

            location.reload();

        } catch (error) {
            console.error('Error during checkout:', error.message);
        } finally {
            processing.value = false;
        }
    }
};


</script>