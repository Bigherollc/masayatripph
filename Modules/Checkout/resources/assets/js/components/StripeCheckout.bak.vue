<template>
    <div>
        <!-- Render only when clientSecret is available -->
        <StripeElementPayment
            id="stripe-payment-element-mount-point"
            :pk="publishableKey"
            ref="paymentref"
            :elements-options="elementsOptions"
            :confirm-params="confirmParams"
        />

        <Button v-if="elementsOptions.clientSecret" class="w-100" @click="submit">Pay Now</Button>

        <!-- Debugging Output -->
        <div v-if="!elementsOptions.clientSecret">Loading payment details...</div>
        <div>Publishable Key: {{ publishableKey }}</div>
        <div>Publishable Key: {{ elementsOptions.clientSecret }}</div>
    </div>
</template>

<script setup>
import { StripeElementPayment } from '@vue-stripe/vue-stripe';
import { onMounted, ref } from "vue";
import axios from "axios";

const props = defineProps({
    transactionId: { required: true, type: String },
    currency: { default: 'PHP', required: true, type: String },
    amount: { default: 0, required: true, type: String },
    userCoupons: { default: {}, required: true, type: Object },
});

const publishableKey = ref('pk_test_51R6A6GBUbmHMhhGxw5rU3HXYZ5KEmfpR4AQqIb8hGOP6PHe9hDcglSeQDX6nRV0iGc6bQCE8MaBEMAWzRUmfHAA600WHseVTj8');
const paymentref = ref(null);
const elementsOptions = ref({
    appearance: {},
    clientSecret: 'pi_3R6XvDBUbmHMhhGx0uLkLKc4_secret_rX4ZmJRQUzcdgdHljBDXhNHIT', // Ensure it's null at start
});
const confirmParams = ref({
    return_url: 'https://docs.vuestripe.com/vue-stripe/stripe-elements/payment',
});

const submit = () => {
    console.log(paymentref.value)
    if (paymentref.value) {
        paymentref.value.submit();
    }
};

const getStripeDetails = async () => {
    try {
        const res = await axios.get('/api/v1/stripe/get-key');
        const credentials = res.data?.credentials;
        if (credentials) {
            const stripeCred = JSON.parse(credentials);
            publishableKey.value = stripeCred?.publishable_key;
        }
    } catch (error) {
        console.error("Error getting Stripe key:", error);
    }
};

const getSession = async () => {
    try {
        const res = await axios.post('/api/v1/stripe/create-intent', {
            transactionId: props.transactionId,
            currency: props.currency,
            amount: props.amount,
            userCoupons: props.userCoupons,
        });

        if (res.data.client_secret) {
            elementsOptions.value.clientSecret = res.data.client_secret;
        }
    } catch (error) {
        console.error("Error getting session:", error);
    }
};

onMounted(async () => {
    let stripeJs = document.createElement('script');
    stripeJs.setAttribute('src', 'https://js.stripe.com/v3/');
    document.head.appendChild(stripeJs);
    await getSession();
    await getStripeDetails();
});
</script>
