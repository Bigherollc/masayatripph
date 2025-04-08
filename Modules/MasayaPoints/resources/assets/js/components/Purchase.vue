<template>
    <Toast/>
    <div>
        <Stepper v-model:value="activeStep">
            <StripeCheckout
                ref="checkoutRef"
                mode="payment"
                :pk="publishableKey"
                :session-id="session_id"
            />
            <StepPanels>
                <StepPanel v-slot="{ activateCallback }" :value="1">
                    <div class="row">
                        <div class="col-md-8">
                            <Card>
                                <template #title>
                                    <div>
                                        <h4>Hi {{ user.firstName }} {{ user.lastName }}, how many points would you like to
                                            buy?</h4>
                                    </div>
                                </template>
                                <template #content>
                                    <label>Select the amount to buy</label>
                                    <Select v-model="form.point_price" optionLabel="points" :options="point_prices"
                                            placeholder="Points Selection" class="w-100">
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
                                            <h6 class="mb-0">Current Points Balance: <span
                                                class="theme">{{ user_points.available_points }} Points</span></h6>
                                        </div>
                                        <div v-if="form.point_price != null">
                                            <h6 class="mb-0">Points Balance After Purchase: <span class="theme">{{
                                                    user_points.available_points + (form.point_price.points + form.point_price?.additional_points)
                                                }} Points</span></h6>
                                        </div>
                                    </div>
                                    <div v-show="form.point_price != null" class="float-end">
                                        <Button label="Buy Points" iconPos="right" @click="buyPoints"/>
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
                                        <h4>Hi {{ user.firstName }} {{ user.lastName }}, how many points would you like to
                                            buy?</h4>
                                    </div>
                                </template>
                                <template #content>
                                    <label>Select the amount to buy</label>
                                    <Select v-model="form.point_price" @change="loading = true" optionLabel="points"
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
                                            <h6 class="mb-0">Current Points Balance: <span
                                                class="theme">{{ user_points.available_points }} Points</span></h6>
                                        </div>
                                        <div v-if="form.point_price != null">
                                            <h6 class="mb-0">Points Balance After Purchase: <span class="theme">{{
                                                    user_points.available_points + (form.point_price.points + form.point_price?.additional_points)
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
                                                                      calcMode="spline" dur="2" values="360;0"
                                                                      keyTimes="0;1" keySplines="0 0 1 1"
                                                                      repeatCount="indefinite"></animateTransform>
                                                </circle>
                                                <circle transform-origin="center" fill="none" opacity=".2" stroke="#FF3ED2"
                                                        stroke-width="15" stroke-linecap="round" cx="100" cy="100"
                                                        r="70"></circle>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>

                                    </div>
                                    <div v-show="!loading">
                                        <Accordion value="0">
                                            <AccordionPanel value="0">
                                                <AccordionHeader>Stripe</AccordionHeader>
                                                <AccordionContent>
                                                    <Button class="w-100" @click="submit">Pay with Stripe
                                                        ({{ form.point_price.price }})
                                                    </Button>
                                                </AccordionContent>
                                            </AccordionPanel>
                                            <AccordionPanel value="1">
                                                <AccordionHeader>Airwallex</AccordionHeader>
                                                <AccordionContent>
                                                    <div id="drop-in"></div>
                                                </AccordionContent>
                                            </AccordionPanel>
                                        </Accordion>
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
           <EpicPoint/>
        </div>
    </div>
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
import {ref, reactive, defineProps, onMounted, nextTick, watch} from 'vue';
import {useToast} from 'primevue/usetoast';
import axios from 'axios';
import {init, createElement} from '@airwallex/components-sdk';
import {StripeCheckout} from '@vue-stripe/vue-stripe';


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

const submit = () => {
    checkoutRef.value.redirectToCheckout();
}
const getSession = async () => {
    await axios.post('/api/v1/stripe/get-session', {
        transactionId: props.transactionId ?? null,
        currency: props.currency ?? 'PHP',
        success_url: successURL,
        masaya_points: form.value.point_price?.points ?? 0,
        amount: extractFloat(form.value.point_price?.price ?? 0),
        userCoupons: null,
    }).then(res => {
        console.log(res.data.id)
        session_id.value = res.data.id;
    })
}
const getStripeDetails = async () => {
    await axios.get('/api/v1/stripe/get-key').then(res => {
        let credentials = res.data?.credentials;
        if (credentials) {
            let stripe_cred = JSON.parse(credentials)
            publishableKey.value = stripe_cred?.publishable_key;
        }


    })
}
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

        console.log('intent', intentData.value)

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
    getSession();
    getStripeDetails();

});

function extractFloat(currency) {
    return parseFloat(currency.replace(/[^\d.]/g, ''));
}

const buyPoints = () => {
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

            toast.add({severity: 'success', summary: 'Success', detail: response.data.message, life: 3000});

            location.reload();

        } catch (error) {
            console.error('Error during checkout:', error.message);
        } finally {
            processing.value = false;
        }
    }
};

watch(() => form.value.point_price, () => {
    updatePaymentIntent()
    getSession()
})


</script>
