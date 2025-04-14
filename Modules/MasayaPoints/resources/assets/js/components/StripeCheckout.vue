<template>
    <form
        v-if="stripeLoaded && clientSecret"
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
const intentData = ref()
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
        transactionId: props.transactionId ?? null,
        currency: props.currency.toLowerCase(),
        amount: props.amount,
        userCoupons: props.userCoupons,
        success_url: 'masaya-points/stripe/purchase'
    }).then(res =>{
        intentData.value = res.data
        clientSecret.value = res.data.client_secret;
        successUrl.value = res.data.url;
        console.log('stripe secret',clientSecret.value)
    }).catch(err=>{
        console.log('ERROR GET SESSION', err)
    })
}
const updateIntent = async () => {
    try {
        const updateIntent = await axios.put('/api/v1/stripe/update-intent/' + intentData.value.id, {
            intent_id: intentData.value.id,
            amount: props.amount,
            currency: props.currency.toLowerCase(),
            userCoupons: props.userCoupons,
        })

        intentData.value = updateIntent.data;
        console.log('updates stripe intent', intentData.value);
    } catch (e)
    {
        console.log('stripe error')
    }
}
const getStripeDetails = async () =>{
    await axios.get('/api/v1/stripe/get-key').then(res =>{
        let credentials = res.data;
        if(credentials){
            stripeKey.value = credentials;

        }


    })
}

onBeforeMount(async ()=>{
    await getStripeDetails()
    await getSession()
    // window.Stripe(stripeKey.value)
    loadStripe(stripeKey.value).then(() => {
        stripeLoaded.value = true;

    }).catch((e) => {
    });
})

onMounted(() => {
    console.log("stripe mounted")
})

watch(() => props.amount, () => {
    if(intentData.value){
        updateIntent()
    }
})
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
