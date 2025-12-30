<template>
    <Toast/>
    <Stepper v-model:value="activeStep">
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
                                                <form
                                                    v-if="stripeLoaded"
                                                    @submit.prevent="handleSubmit"
                                                >
                                                    <StripeElements
                                                        :stripe-key="stripeKey"
                                                        :instance-options="stripeOptions"
                                                        :elements-options="elementsOptions"
                                                        ref="elementsComponent"
                                                    >
                                                        <StripeElement
                                                            type="payment"
                                                            :options="paymentElementOptions"
                                                            ref="paymentComponent"
                                                        />
                                                    </StripeElements>
                                                    <Button class="w-100 mt-3" type="submit">Pay with Stripe</Button>
                                                </form>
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
<script setup lang="ts">
import {ref, reactive, defineProps, onMounted, nextTick,onBeforeMount, watch} from 'vue';
import {useToast} from 'primevue/usetoast';
import axios from 'axios';
import { loadAirwallexSDK } from '../../../../../resources/js/utils/airwallexUnifiedLoader';
import { StripeElements, StripeElement } from "vue-stripe-js"


const toast = useToast();
const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    currency: {
        type: String,
        required: true,
        default: "PHP"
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
const successURL = ref('masaya-points/stripe/purchase')
const cancelURL = 'your-cancel-url'

const submit = () => {
    checkoutRef.value.redirectToCheckout();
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


const loadDropInElement = async (data) => {
    try {
        console.log('[Purchase.2] Loading Airwallex drop-in');
        const airwallex = await loadAirwallexSDK('demo');
        
        if (!airwallex) {
            throw new Error('Airwallex SDK failed to load');
        }

        console.log('[Purchase.2] Creating drop-in element');
        const dropInInstance = await airwallex.createElement('dropIn', {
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
            console.error('[Purchase.2] DropIn mount failed: Element is null');
        }

    } catch (error) {
        console.error('[Purchase.2] Error loading drop-in:', error);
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

const buyPoints = () => {
    //console.log('Buy points')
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


// ##################STRIPE#########################
import {
    loadStripe,
    StripeElementsOptionsMode,
    StripePaymentElementOptions,
} from "@stripe/stripe-js"



const stripeKey = ref('pk_test_518MxceHsh9y4DIA4WQdBDPwqdaQgW3cryuXBmICVEtbCFVzw4YL2BGPFmZyymeUnLWXk491lQAAZaNukqQKFqFih00R3Bu0anh')
const stripeOptions = ref({})
const elementsOptions = ref<StripeElementsOptionsMode>({

    mode: "payment",
    amount: 1000,
    currency: "php",
    appearance: {
        theme: "flat",
    },
})
const paymentElementOptions = ref<StripePaymentElementOptions>({
    // https://docs.stripe.com/js/elements_object/create_payment_element#payment_element_create-options
})
const stripeLoaded = ref(false)
const clientSecret = ref("")

const intentId = ref("");
const stripeIntentId = ref("");

// Define component refs
const elementsComponent = ref()
const paymentComponent = ref()

const getSession = async () => {

    if(extractFloat(form.value.point_price?.price ?? 0) > 0){
        elementsOptions.value = {
            mode: "payment",
            amount: extractFloat(form.value.point_price?.price ?? 0),
            currency: props.currency.toLowerCase(),
            appearance: {
                theme: "flat",
            },
        }
    }


    await axios.post('/api/v1/stripe/create-intent', {
        transactionId: props.transactionId,
        currency: props.currency.toLowerCase(),
        amount: extractFloat(form.value.point_price?.price ) ?? 1000,
        userCoupons: props.userCoupons,
    }).then(res => {
        clientSecret.value = res.data.client_secret;
        stripeIntentId.value = res.data.id;
        intentId.value = res.data.intentId;
    }).catch(err => {
        console.log('ERROR GET SESSION', err)
    })
}

const updateSession = async () => {

    if(extractFloat(form.value.point_price?.price ?? 0) > 0){
        elementsOptions.value = {
            mode: "payment",
            amount: extractFloat(form.value.point_price?.price ?? 0),
            currency: props.currency.toLowerCase(),
            intent_id: intentId.value,
            appearance: {
                theme: "flat",
            },
        }
    }


    await axios.put('/api/v1/stripe/update-intent/'+stripeIntentId.value, {
        transactionId: props.transactionId,
        currency: props.currency.toLowerCase(),
        amount: extractFloat(form.value.point_price?.price ) ?? 1000,
        intent_id: intentId.value,
        userCoupons: props.userCoupons,
    }).then(res => {
        clientSecret.value = res.data.client_secret;
        intentId.value = res.data.intentId;
    }).catch(err => {
        console.log('ERROR GET SESSION', err)
    })
}
const getStripeDetails = async () => {
    await axios.get('/api/v1/stripe/get-key').then(res => {
        let credentials = res.data?.credentials;
        if (credentials) {
            let stripe_cred = JSON.parse(credentials)
            stripeKey.value = stripe_cred?.publishable_key;
        }


    })
}

onBeforeMount(() => {
    loadStripe(stripeKey.value).then(() => {
        stripeLoaded.value = true
    })
    getSession()
    getStripeDetails()
})

watch(() => form.value.point_price, () => {
    updatePaymentIntent()
    if(intentId.value){
        updateSession()
    }else{
        getSession();
    }

})



const handleSubmit = async () => {
    const stripeInstance = elementsComponent.value?.instance;
    const elements = elementsComponent.value?.elements;

    if (stripeInstance && elements) {
        // Submit the elements before confirming payment
        await elements.submit();

        const {error} = await stripeInstance.confirmPayment({
            elements,
            clientSecret: clientSecret.value,
            confirmParams: {
                return_url: window.location.origin+"/masaya-points/stripe/purchase/"+intentId.value,
            },
        });

        if (error) {
            console.log(error);
        } else {
            console.log("Payment successful!");
        }
    }
};

//################################################



</script>

<style scoped>
#Field-countryInput {
    height: 50px !important;
}
</style>
