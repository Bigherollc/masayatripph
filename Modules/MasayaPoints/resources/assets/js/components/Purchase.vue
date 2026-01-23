<template>
    <Toast />
    <div>
        <Stepper v-model:value="activeStep">

            <StepPanels>
                <StepPanel v-slot="{ activateCallback }" :value="1">
                    <div class="row">
                        <div class="col-md-8">
                            <Card>
                                <template #title>
                                    <div>
                                        <h4>Hi {{ user.firstName }} {{ user.lastName }}, how many points would you like
                                            to
                                            buy?</h4>
                                    </div>
                                </template>
                                <template #content>
                                    <label>Select the amount to buy</label>
                                    <Select v-model="form.point_price" optionLabel="points" @change="buyPoints"
                                        :options="point_prices" placeholder="Points Selection" class="w-100">
                                        <template #value="slotProps">
                                            <div v-if="slotProps.value" class="flex items-center">
                                                {{ slotProps.value.points }} points for {{ slotProps.value.price }}
                                                <span v-if="slotProps.value.extra_points_granted_percentage > 0"
                                                    class="text-success ml-2">
                                                    ( + {{ slotProps.value?.additional_points }} Extra Points )
                                                </span>
                                            </div>
                                            <span v-else>
                                                {{ slotProps.placeholder }}
                                            </span>
                                        </template>
                                        <template #option="slotProps">
                                            <div class="flex items-center">
                                                {{ slotProps.option.points }} points for {{ slotProps.option.price }}
                                                <span v-if="slotProps.option.extra_points_granted_percentage > 0"
                                                    class="text-success ml-2">
                                                    ( + {{ slotProps.option?.additional_points }} Extra Points )
                                                </span>
                                            </div>
                                        </template>
                                    </Select>
                                    <div class="d-flex flex-column md:flex-row  justify-content-between my-3">
                                        <div>
                                            <h6 class="mb-0">Current Points Balance: <span class="theme">{{
                                                user_points.available_points }} Points</span>
                                            </h6>
                                        </div>
                                        <div v-if="form.point_price != null">
                                            <h6 class="mb-0">Points Balance After Purchase: <span class="theme">{{
                                                user_points.available_points + (form.point_price.points +
                                                    form.point_price?.additional_points)
                                                    }} Points</span></h6>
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
                                        <p>Please choose how many points you'd like to buy from the dropdown under Step
                                            1.</p>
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
                                        <h4>Hi {{ user.firstName }} {{ user.lastName }}, how many points would you like
                                            to
                                            buy?</h4>
                                    </div>
                                </template>
                                <template #content>
                                    <label>Select the amount to buy</label>
                                    <Select v-model="form.point_price" @change="buyPoints" optionLabel="points"
                                        :options="point_prices" placeholder="Points Selection" class="w-100">
                                        <template #value="slotProps">
                                            <div v-if="slotProps.value" class="flex items-center">
                                                {{ slotProps.value.points }} points for {{ slotProps.value.price }}
                                                <span v-if="slotProps.value.extra_points_granted_percentage > 0"
                                                    class="text-success ml-2">
                                                    ( + {{ slotProps.value?.additional_points }} Extra Points )
                                                </span>
                                            </div>
                                            <span v-else>
                                                {{ slotProps.placeholder }}
                                            </span>
                                        </template>
                                        <template #option="slotProps">
                                            <div class="flex items-center">
                                                {{ slotProps.option.points }} points for {{ slotProps.option.price }}
                                                <span v-if="slotProps.option.extra_points_granted_percentage > 0"
                                                    class="text-success ml-2">
                                                    ( + {{ slotProps.option?.additional_points }} Extra Points )
                                                </span>
                                            </div>
                                        </template>
                                    </Select>
                                    <div class="d-flex flex-column md:flex-row  justify-content-between my-3">
                                        <div>
                                            <h6 class="mb-0">Current Points Balance: <span class="theme">{{
                                                user_points.available_points }}
                                                    Points</span></h6>
                                        </div>
                                        <div v-if="form.point_price != null">
                                            <h6 class="mb-0">Points Balance After Purchase: <span class="theme">{{
                                                user_points.available_points + (form.point_price.points +
                                                    form.point_price?.additional_points)
                                                    }} Points</span></h6>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mb-3" v-for="(activeGateway) in activeGateways">
                                            <Card style="height: 80px" class="cursor-pointer"
                                                @click="triggerStepper(activeGateway.method)" :key="activeGateway.id">
                                                <template #content>
                                                    <div
                                                        class="d-flex align-items-center justify-content-start h-100 ps-3 gap-2">

                                                        <i class="pi pi-circle-fill" style="color: black !important"
                                                            v-if="paymentSelected === activeGateway.method"></i>
                                                        <i class="pi pi-circle" v-else></i>

                                                        <Image :src="activeGateway.payment_method_logo" alt="Image"
                                                            width="80" />
                                                    </div>
                                                </template>
                                            </Card>
                                        </div>
                                    </div>

                                    <StripeCheckout ref="stripeComponentRef" v-if="paymentSelected === 'Stripe'"
                                        :transaction-id="null" :amount="extractFloat(form.point_price?.price ?? 0)"
                                        :currency="currency" :user-coupons="{}" :count="masayaPoints" />
                                    <div id="drop-in" v-show="paymentSelected === 'Airwallex'"></div>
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
                                    <div v-if="loading" class="d-flex justify-content-center">
                                        <div style="width: 50px">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">
                                                <radialGradient id="a10" cx=".66" fx=".66" cy=".3125" fy=".3125"
                                                    gradientTransform="scale(1.5)">
                                                    <stop offset="0" stop-color="#FF3ED2"></stop>
                                                    <stop offset=".3" stop-color="#FF3ED2" stop-opacity=".9"></stop>
                                                    <stop offset=".6" stop-color="#FF3ED2" stop-opacity=".6"></stop>
                                                    <stop offset=".8" stop-color="#FF3ED2" stop-opacity=".3"></stop>
                                                    <stop offset="1" stop-color="#FF3ED2" stop-opacity="0"></stop>
                                                </radialGradient>
                                                <circle transform-origin="center" fill="none" stroke="url(#a10)"
                                                    stroke-width="15" stroke-linecap="round" stroke-dasharray="200 1000"
                                                    stroke-dashoffset="0" cx="100" cy="100" r="70">
                                                    <animateTransform type="rotate" attributeName="transform"
                                                        calcMode="spline" dur="2" values="360;0" keyTimes="0;1"
                                                        keySplines="0 0 1 1" repeatCount="indefinite">
                                                    </animateTransform>
                                                </circle>
                                                <circle transform-origin="center" fill="none" opacity=".2"
                                                    stroke="#FF3ED2" stroke-width="15" stroke-linecap="round" cx="100"
                                                    cy="100" r="70"></circle>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>

                                    </div>
                                    <div v-show="!loading">
                                        <Panel header="Purchase Information" class="mb-3">
                                            <div class="grid">
                                                <div class="col-6">
                                                    <p class="text-lg">Number of Points</p>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <p class="text-lg font-semibold">{{ form.point_price.points +
                                                        form.point_price?.additional_points }}</p>
                                                </div>

                                                <div class="col-6">
                                                    <p class="text-lg">Cost of Points</p>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <p class="text-lg font-semibold">{{ form.point_price.price }}</p>
                                                </div>

                                                <div class="col-12">
                                                    <Divider />
                                                </div>

                                                <div class="col-6">
                                                    <p class="text-lg font-bold">Total Charge</p>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <p class="text-lg font-bold">{{ form.point_price.price }}</p>
                                                </div>
                                                <!-- 
                                                <div class="col-12 mt-3">
                                                    <div class="field-checkbox">
                                                        <Checkbox v-model="termsAccepted" :binary="true"
                                                            inputId="terms" />
                                                        <label for="terms" class="ml-2">
                                                            I have read the terms and conditions. Transactions are
                                                            non-refundable.
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-4">
                                                    <Button id="submit-payment" label="Pay now"
                                                        class="p-button-primary w-full" :disabled="!termsAccepted"
                                                        @click="submitForm" />
                                                </div> -->
                                            </div>
                                        </Panel>

                                    </div>
                                </template>
                            </Card>
                        </div>
                    </div>
                </StepPanel>
            </StepPanels>
        </Stepper>
    </div>
    <div class="row">
        <div class="col-md-8">
            <EpicPoint />
        </div>
    </div>
</template>
<style scoped>
/* Target collapsed state icon (filled) */
.pi.pi-circle-fill {
    color: red !important;
}

/* Optional: Target expanded state icon */
.pi.pi-circle {
    color: gray;
}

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
import { ref, reactive, defineProps, onMounted, nextTick, watch } from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';
import { loadAirwallexSDK } from '../utils/airwallexUnifiedLoader';
import { loadStripe } from "@stripe/stripe-js"


const toast = useToast();
const stripeComponentRef = ref()

const submitForm = () => {
    if (paymentSelected.value === 'Stripe') {
        stripeComponentRef.value.handleSubmit();
    }
}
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
const termsAccepted = ref(false)

const paymentSelected = ref('');
const triggerStepper = (method) => {
    paymentSelected.value = method
}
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
const amount = ref(0);
const agree = ref(false);
const loading = ref(false)
const publishableKey = ref('pk_test_518MxceHsh9y4DIA4WQdBDPwqdaQgW3cryuXBmICVEtbCFVzw4YL2BGPFmZyymeUnLWXk491lQAAZaNukqQKFqFih00R3Bu0anh');
const checkoutRef = ref(null)
const session_id = ref(null)

const errors = ref({});
const intentData = ref(null);

const lineItems = [
    {
        price: 150,
        quantity: 1,
    },
]
const successURL = 'masaya-points/stripe/purchase'
const cancelURL = 'your-cancel-url'
const activeGateways = ref()
const paymentGatewaysLoaded = ref(false)

const submit = () => {
    checkoutRef.value.redirectToCheckout();
}
const onReady = (event) => {
    console.log('Drop-in ready:', event.detail);
};

const onSuccess = (event) => {
    console.log('Payment successful:', event.detail);
    window.location.href = event.detail.intent.return_url
};

const onError = (event) => {
    console.error('Payment error:', event);
};

const getActivePaymentGateways = async () => {
    try {
        await axios.get('/api/payment-gateway').then(async (res) => {
            activeGateways.value = Object.values(res.data);
            paymentGatewaysLoaded.value = true
            await makePaymentIntent();
            console.log(activeGateways.value, 'active gateways')
        })
    } catch (e) {
        console.error("Error fetching active payment gateways", e)
    }


}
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
        console.log('intent data', intentData.value)
        await loadDropInElement({
            intent_id: intentData.value.id,
            client_secret: intentData.value.client_secret,
            currency: intentData.value.base_currency,
        });

        loading.value = false;

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }

};

const updatePaymentIntent = async () => {
    try {
        const updateResponse = await axios.put('/api/v1/checkout/update-intent/' + intentData.value.id, {
            id: intentData.value.id,
            amount: extractFloat(form.value.point_price?.price ?? 0),
            currency: props.currency ?? 'PHP',
            orderId: Date.now(),
            merchantOrderId: Date.now(),
            metadata: {
                masaya_points: form.value.point_price?.points
            },
            returnUrl: '/masaya-points/purchase/' + intentData.value.id
        });

        intentData.value = updateResponse.data;
        console.log('updated intent', intentData.value);

        await loadDropInElement({
            intent_id: intentData.value.id,
            client_secret: intentData.value.client_secret,
            currency: intentData.value.base_currency,
        });
        loading.value = false;

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};

const loadDropInElement = async (data) => {
    try {
        console.log('[Purchase] Loading Airwallex drop-in');
        const airwallex = await loadAirwallexSDK('prod');

        if (!airwallex) {
            throw new Error('Airwallex SDK failed to load');
        }

        console.log('[Purchase] Creating drop-in element');
        const dropInInstance = await airwallex.createElement('dropIn', {
            intent_id: data.intent_id,
            client_secret: data.client_secret,
            currency: data.currency,
            theme: {
                palette: { primary: '#f614cd' }
            }
        });

        await nextTick();

        console.log('[Purchase] Mounting drop-in');
        dropInInstance.mount('drop-in');
        dropInInstance.on('ready', onReady);
        dropInInstance.on('success', onSuccess);
        dropInInstance.on('error', onError);
    } catch (error) {
        console.error('Error loading drop-in:', error);
    }
};

const stripeKey = ref()

onMounted(() => {
    fetchPoints();
    fetchPointsPrices();

});

function extractFloat(currency) {
    return parseFloat(currency.replace(/[^\d.]/g, ''));
}
const masayaPoints = ref(0)
const buyPoints = async () => {
    masayaPoints.value = form.value.point_price?.points
    console.log('masaya points', masayaPoints.value)
    loading.value = true
    //console.log('Buy points')
    console.log('current selected', paymentSelected.value)
    await getActivePaymentGateways()
    await updatePaymentIntent()
    console.log(form.value.point_price?.points)
    activeStep.value = 2
    loading.value = false
    paymentSelected.value = 'Stripe'
    console.log('current selected', paymentSelected.value)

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

    if (validateForm()) {

        try {

            if (agree.value == false) {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Please agree to the Terms and Conditions!',
                    life: 3000
                });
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

watch(() => form.value.point_price, () => {
    if (intentData.value) {
        updatePaymentIntent()
    }
})

watch(() => activeStep.value, () => {
    console.log('active Step', activeStep.value)
})

watch(() => paymentSelected.value, (a, b) => {
    console.log('stepper', a, b)
})

</script>
