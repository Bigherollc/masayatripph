<template>
    <form @submit.prevent="handleSubmit" v-show="stripeReady">
        <div id="payment-element" style="min-height: 300px;"></div>
    </form>
</template>

<script setup lang="ts">
import { ref, onMounted, nextTick } from "vue";
import { loadStripe } from "@stripe/stripe-js";
import axios from "axios";

const stripeKey = ref('');
const clientSecret = ref('');
const stripeInstance = ref();
const elementsInstance = ref();
const stripeReady = ref(false);

const props = defineProps({
    transactionId: {required: true, type: String},
    currency: {default: 'PHP', required: true, type: String},
    amount: {default: 0, required: true, type: String},
    paymentMethod: {default: 0, type: String},
    userCoupons: {default: {}, required: true, type: Object},
});

const initData = ref()

onMounted(async () => {
    stripeKey.value = (await axios.get('/api/v1/stripe/get-key')).data;
    const sessionRes = await axios.post('/api/v1/stripe/create-intent', {
        transactionId: null,
        currency: props.currency.toLowerCase(),
        amount: props.amount,
        success_url: 'masaya-points/stripe/purchase',
        userCoupons: {},
    });

    clientSecret.value = sessionRes.data.client_secret;
    initData.value = sessionRes.data;

    console.log(initData.value);

    stripeInstance.value = await loadStripe(stripeKey.value);
    elementsInstance.value = stripeInstance.value.elements({ clientSecret: clientSecret.value });

    const paymentElement = elementsInstance.value.create('payment');
    paymentElement.mount('#payment-element');

    stripeReady.value = true;
});


const handleSubmit = async () => {
    const stripeInstance = elementsComponent.value?.instance;
    const elements = elementsComponent.value?.elements;
    if (stripeInstance && elements) {
        // Submit the elements before confirming payment
        await elements.submit();

        const { error } = await stripeInstance.confirmPayment({
            elements,
            clientSecret: clientSecret.value,
            confirmParams: {
                return_url: successUrl.value,
            },
        });

        if (error) {
            console.error(error)
            toast.add({severity: 'error', summary: 'Oops', detail: "Something went wrong", life: 3000});
        } else {
            toast.add({severity: 'success', summary: 'Success', detail: "Payment successful!", life: 3000});
        }
    }

};
</script>
