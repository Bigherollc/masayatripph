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
                                    <Button label="Buy Points"  iconPos="right" @click="buyPoints" />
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

                            </template>
                        </Card>
                    </div>
                    <div class="col-md-4">
                        <Card>
                            <template #title>
                                <div>
                                    <h4>Payment Information</h4>
                                </div>
                            </template>
                            <template #content>
                                <div id="drop-in"></div>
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
import {ref, reactive, defineProps, onMounted, nextTick} from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';
import {init, createElement} from '@airwallex/components-sdk';

const toast = useToast();
const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    currency: {
        type: String,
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
const intentData = ref(null);

const onReady = (event) => {
    console.log('Drop-in ready:', event.detail);
};

const onSuccess = (event) => {
    console.log('Payment successful:', event.detail);
    alert('Payment Successful!');
};

const onError = (event) => {
    console.error('Payment error:', event.detail);
    alert(`Error: ${event.detail.message || 'Something went wrong'}`);
};
const makePaymentIntent = async () => {
    try {
        const response = await axios.post('/api/v1/checkout/create-intent', {
            amount: 1000,
            currency: props.currency ?? 'PHP',
            orderId: Date.now(),
            merchantOrderId: Date.now(),
            metadata: {
                masaya_points: form.value.point_price?.points
            },
            returnUrl: 'masaya-points/purchase'

        });

        intentData.value = response.data;
        console.log('intent', intentData.value)

        await loadDropInElement({
            intent_id: intentData.value.id,
            client_secret: intentData.value.client_secret,
            currency: intentData.value.base_currency,
        });

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};

const updatePaymentIntent = async () => {
    try {php
        const updateResponse = await axios.put('/api/v1/checkout/update-intent/' + intentData.value.id, {
            id: intentData.value.id,
            amount: extractFloat(form.value.point_price?.price ?? 0),
            currency: props.currency ?? 'PHP',
            orderId: Date.now(),
            merchantOrderId: Date.now(),
            metadata: {
                masaya_points: form.value.point_price?.points
            },
            returnUrl: '/masaya-points/purchase/'+intentData.value.id
        });

        intentData.value = updateResponse.data;

        console.log('intent', intentData.value)

        await loadDropInElement({
            intent_id: intentData.value.id,
            client_secret: intentData.value.client_secret,
            currency: intentData.value.base_currency,
        });

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};

const loadDropInElement = async (data) => {
    try {
        await init({
            env: 'demo',
            enabledElements: ['payments'],
        });

        const dropInInstance = await createElement('dropIn', {
            intent_id: data.intent_id,
            client_secret: data.client_secret,
            currency: data.currency,
            theme: {
                palette: {primary: '#f614cd'}
            }
        });

        await nextTick();
        const element = await dropInInstance?.mount('drop-in');



        if (element) {
            element.addEventListener('ready', onReady);
            element.addEventListener('success', onSuccess);
            element.addEventListener('error', onError);
        } else {
            console.error('DropIn mount failed: Element is null');
        }

    } catch (error) {
        console.error('Error loading drop-in:', error);
    }
};

onMounted(() => {
    fetchPoints();
    fetchPointsPrices();
    makePaymentIntent();

});

function extractFloat(currency) {
    return parseFloat(currency.replace(/[^\d.]/g, ''));
}
const buyPoints = () =>{
    //console.log('Buy points')
    updatePaymentIntent()
    console.log(form.value.point_price?.points)
    activeStep.value = 2
}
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
