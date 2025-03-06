<script setup>
import { ref, onMounted, watch, nextTick } from 'vue';
import axios from 'axios';
import { init, createElement } from '@airwallex/components-sdk';

// Props
const props = defineProps({
    merchantOrderId: { required: true, type: String },
    orderId: { required: true, type: String },
    user: { default: {}, required: true, type: Object },
    currency: { default: 'PHP', required: true, type: String },
    amount: { default: 0, required: true, type: String },
});

// Payment option state
const paymentOption = ref('masaya_point');

// Payment options list
const paymentOptions = [
    { label: 'Masaya Point', value: 'masaya_point' },
    { label: 'Epic Point', value: 'epic_point' },
    { label: 'Secure Payment', value: 'secure_payment' }
];

// Event handlers for Airwallex Drop-in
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

// Function to create a payment intent
const makePaymentIntent = async () => {
    try {
        const response = await axios.post('/api/v1/checkout/create-intent', {
            amount: parseFloat(props.amount.toString()),
            currency: props.currency,
            orderId: props.orderId,
            merchantOrderId: props.merchantOrderId,
        });

        const intent = response.data;
        console.log('Payment Intent Created:', intent);

        // Load the Airwallex drop-in component
        await loadDropInElement({
            intent_id: intent.id,
            client_secret: intent.client_secret,
            currency: intent.base_currency,
        });

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};

// Function to initialize Airwallex Drop-in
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
                palette: { primary: '#f614cd' }
            }
        });

        await nextTick(); // Wait for Vue to render the #drop-in div
        const element = dropInInstance?.mount('#drop-in'); // Ensure correct ID

        if (element) {
            element.on('ready', onReady);
            element.on('success', onSuccess);
            element.on('error', onError);
        } else {
            console.error('DropIn mount failed: Element is null');
        }

    } catch (error) {
        console.error('Error loading drop-in:', error);
    }
};

// Watch for paymentOption changes and initialize Secure Payment when selected
watch(paymentOption, async (newOption) => {
    if (newOption === 'secure_payment') {
        await makePaymentIntent();
    }
});

// Load intent on mount (only if Secure Payment is the default)
onMounted(async () => {
    if (paymentOption.value === 'secure_payment') {
        await makePaymentIntent();
    }
});
</script>

<template>
    <div>
        <!-- Payment Options Card -->
        <Card>
            <template #title>
                <p>Payment Options</p>
            </template>
            <template #content>
                <template v-for="option in paymentOptions" :key="option.value">
                    <div class="flex items-center gap-2 py-2">
                        <RadioButton v-model="paymentOption" name="option" :value="option.value" />
                        <label>{{ option.label }}</label>
                    </div>
                </template>
            </template>
        </Card>

        <!-- Secure Payment Section -->
        <div v-show="paymentOption === 'secure_payment'">
            <Card class="mt-4">
                <template #title>
                    <p>Secure Payment</p>
                </template>
                <template #content>
                    <div id="drop-in"></div>
                </template>
                <template #footer>
                    <div class="space-y-4 pt-5">
                        <div class="d-flex">
                            <Checkbox class="mr-3" />
                            I agree to receive updates and promotions about Masaya and its affiliates via various channels, including WhatsApp. Opt out anytime. Read more in the Privacy Policy.
                        </div>
                        <div class="mt-4">
                            <p>By proceeding with this booking, I agree to Masaya’s <a href="" class="tw-text-primary-500">Terms of Use</a> and <a href="" class="tw-text-primary-500">Privacy Policy</a>.</p>
                        </div>
                    </div>
                </template>
            </Card>
        </div>

        <!-- Masaya Point Payment Section -->
        <div v-show="paymentOption === 'masaya_point'">
            <Card class="mt-4">
                <template #content>
                    <Button class="w-full" label="Pay 2,000 Masaya Points" />
                </template>
            </Card>
        </div>
    </div>
</template>

<style scoped>
</style>
