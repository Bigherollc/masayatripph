<template>
    <div>
        <StripeCheckout
            ref="checkoutRef"
            mode="payment"
            :pk="publishableKey"
            :session-id="session_id"
        />

      <div>
          <StripeElementCard
              ref="elementRef"
              :pk="publishableKey"
              @token="tokenCreated"
          />
      </div>

        <Button class="w-100" @click="submit">Pay with Stripe</Button>
    </div>
</template>

<script setup>
import { StripeCheckout, StripeElementCard } from '@vue-stripe/vue-stripe';
import {onMounted, ref} from "vue";
import axios from "axios";

const props = defineProps({
  transactionId: {required: true, type: String},
  currency: {default: 'PHP', required: true, type: String},
  amount: {default: 0, required: true, type: String},
  userCoupons: {default: {}, required: true, type: Object},
});

const publishableKey = ref('pk_test_518MxceHsh9y4DIA4WQdBDPwqdaQgW3cryuXBmICVEtbCFVzw4YL2BGPFmZyymeUnLWXk491lQAAZaNukqQKFqFih00R3Bu0anh');
const checkoutRef = ref(null)
const session_id = ref(null)


const loading = ref(false);
const lineItems =  [
    {
        price: 150,
        quantity: 1,
    },
]
const  successURL = 'your-success-url'
const  cancelURL = 'your-cancel-url'

const submit  = () => {
    checkoutRef.value.redirectToCheckout();
}

const getSession = async () =>{
  await axios.post('/api/v1/stripe/get-session',{
    transactionId: props.transactionId,
    currency: props.currency,
    amount: props.amount,
    userCoupons: props.userCoupons,
  }).then(res =>{
    console.log(res.data.id)
    session_id.value = res.data.id;
  })
}
const getStripeDetails = async () =>{
  await axios.get('/api/v1/stripe/get-key').then(res =>{
     let credentials = res.data?.credentials;
     if(credentials){
         let stripe_cred = JSON.parse(credentials)
         publishableKey.value = stripe_cred?.publishable_key;
     }


  })
}

const tokenCreated = (token) =>{
    console.log(token);
}


onMounted(()=>{
  getSession();
  getStripeDetails();
})
</script>
