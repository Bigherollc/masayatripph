<template>
    <form
        v-show="stripeLoaded"
        @submit.prevent="handleSubmit"
    >
    <div id="payment-element" style="min-height: 300px;"></div>

        <Button class="w-100 mt-3" type="submit">Pay with Stripe</Button>
    </form>
</template>

<script setup lang="ts">
import {onBeforeMount, onMounted, ref, watch} from "vue"
import { loadStripe } from "@stripe/stripe-js"
import { StripeElements, StripeElement } from "vue-stripe-js"
import {useToast} from 'primevue/usetoast';

const toast = useToast();

import type {
    StripeElementsOptionsMode,
    StripePaymentElementOptions,
} from "@stripe/stripe-js"
import axios from "axios";

const props = defineProps({
    transactionId: {required: true, type: String},
    currency: {default: 'PHP', required: true, type: String},
    amount: {default: 0, required: true, type: String},
    paymentMethod: {default: 0, type: String},
    userCoupons: {default: {}, required: true, type: Object},
});

const successUrl = ref("")

const stripeKey = ref('pk_test_518MxceHsh9y4DIA4WQdBDPwqdaQgW3cryuXBmICVEtbCFVzw4YL2BGPFmZyymeUnLWXk491lQAAZaNukqQKFqFih00R3Bu0anh')
const stripeOptions = ref({

})
const elementsOptions = ref<StripeElementsOptionsMode>({

    mode: "payment",
    amount: parseFloat(props.amount),
    currency: "usd",
    appearance: {
        theme: "flat",
    },
})
const paymentElementOptions = ref<StripePaymentElementOptions>({
    // https://docs.stripe.com/js/elements_object/create_payment_element#payment_element_create-options
})
const stripeLoaded = ref(false)
const clientSecret = ref("")

// Define component refs
const elementsComponent = ref()
const paymentComponent = ref()

const getSession = async () =>{

    elementsOptions.value = {
        mode: "payment",
        amount: parseFloat(props.amount),
        currency: props.currency.toLowerCase(),
        appearance: {
            theme: "flat",
        },
    }

    await axios.post('/api/v1/stripe/create-intent',{
        transactionId: props.transactionId,
        currency: props.currency.toLowerCase(),
        amount: props.amount,
        userCoupons: props.userCoupons,
    }).then(res =>{
        console.table(res.data)
        clientSecret.value = res.data.client_secret;
        successUrl.value = res.data.url;
    }).catch(err=>{
        console.log('ERROR GET SESSION', err)
    })
}
const getStripeDetails = async () =>{
    await axios.get('/api/v1/stripe/get-key').then(res =>{
        let credentials = res.data;
        if(credentials){
            stripeKey.value = credentials;

        }


    })
}

const stripeInstance = ref();
const elementsInstance = ref();

onMounted(async ()=>{
    await getSession()
   await getStripeDetails()

   stripeInstance.value = await loadStripe(stripeKey.value);
    elementsInstance.value = stripeInstance.value.elements({ clientSecret: clientSecret.value });
    const paymentElement = elementsInstance.value.create('payment');
    stripeLoaded.value = true;
    paymentElement.mount('#payment-element');

})
const handleSubmit = async () => {

    await elementsInstance.value.submit();


        const { error } = await stripeInstance.value.confirmPayment({
            elements: elementsInstance.value,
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

};

watch(()=>props.paymentMethod,()=>{
    if(props.paymentMethod === "stripe"){
        getSession()
    }
})

</script>
