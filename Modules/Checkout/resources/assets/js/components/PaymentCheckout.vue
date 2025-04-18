<script setup>
import {ref, onMounted, watch, nextTick, computed} from 'vue';
import { useConfirm } from "primevue/useconfirm";
import { useToast } from "primevue/usetoast";
import StripeCheckout from "./StripeCheckout.vue";

import axios from 'axios';
import {init, createElement} from '@airwallex/components-sdk';



const confirm = useConfirm();
const toast = useToast();
const loading = ref(false);

// Props
const props = defineProps({
    merchantOrderId: {required: true, type: String},
    transactionId: {required: true, type: String},
    orderId: {required: true, type: String},
    user: {default: {}, required: true, type: Object},
    currency: {default: 'PHP', required: true, type: String},
    amount: {default: 0, required: true, type: String},
    masayaAmount: {default: 0, required: true, type: String},
    successUrl: {default: 0, required: true, type: String},
    masayaPointBalance: {default: 0, required: true, type: String},
    userCoupons: {default: {}, required: true, type: Object},
    paymentMethods: { required: true, type: Array}
});


const coupon = ref();
const discount = ref(0);
const intentData = ref(null);
const coupons = ref([]);

const selectedCities = ref();
const cities = ref([
    { name: 'New York', code: 'NY' },
    { name: 'Rome', code: 'RM' },
    { name: 'London', code: 'LDN' },
    { name: 'Istanbul', code: 'IST' },
    { name: 'Paris', code: 'PRS' }
]);

const paymentOption = ref('masaya_point');

// Payment options list
const paymentGatewayOptions = ref();

const activePaymentGateways = () => {
    let activePaymentMethods = props.paymentMethods.split(",");

   paymentGatewayOptions.value = activePaymentMethods.map((item) => {
        if (item === 'Wallet - Masaya Points') {
            return {label: 'Masaya Point', value: 'masaya_point'};
        }
        return {
            label: item,
            value: item.toLowerCase().replace(/\s+/g, '_')
        };
    })

}

// Event handlers for Airwallex Drop-in
const onReady = (event) => {
    console.log('Drop-in ready:', event.detail);
};

const onSuccess = (event) => {
    console.log(event.detail)
    window.location.href = event.detail.intent.return_url
};

const onError = (event) => {
    console.error('Payment error:', event.detail);
    // alert(`Error: ${event.detail.message || 'Something went wrong'}`);
};

// Function to create a payment intent
const makePaymentIntent = async () => {
    try {
        const response = await axios.post('/api/v1/checkout/create-intent', {
            amount: parseFloat(props.amount.toString()) - parseFloat(discount.value),
            currency: props.currency,
            orderId: props.orderId,
            merchantOrderId: props.merchantOrderId,
            returnUrl: '/airwallex/checkout/'
                + props.transactionId

        });

        intentData.value = response.data;
        await attachIntentIdToTransaction(props.transactionId,intentData.value.id)


        await loadDropInElement({
            intent_id: intentData.value.id,
            client_secret: intentData.value.client_secret,
            currency: intentData.value.base_currency,
        });

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};
const updatePaymentIntent = async (val) => {
    try {
        const updateResponse = await axios.put('/api/v1/checkout/update-intent/' + intentData.value.id, {
            id: intentData.value.id,
            amount: parseFloat(props.amount.toString()) - parseFloat(discount.value),
            orderId: props.orderId,
            metadata: {
              coupon: coupon.value.id
            },
            merchantOrderId: props.merchantOrderId,
            returnUrl: '/airwallex/checkout/' + props.transactionId

         });


        intentData.value = updateResponse.data;

        attachIntentIdToTransaction(props.transactionId,intentData.value.id)

        await loadDropInElement({
            intent_id: intentData.value.id,
            client_secret: intentData.value.client_secret,
            currency: intentData.value.base_currency,
        });

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};
const getUserCoupons = async () => {
    try {
        const response = await axios.get('/api/v1/user/coupons');
        coupons.value = response.data

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};
const attachIntentIdToTransaction = async (trans_id,intent_id) => {
    try {
        await axios.get('/api/v1/intent/transaction/'+trans_id+'/'+intent_id);

    } catch (error) {
        console.error('Error creating payment intent:', error.response?.data || error.message);
    }
};

const payWithMasaya =  () =>{
   loading.value = true;
    confirm.require({
        message: 'Are you sure you want to pay this using masaya points?',
        header: 'Confirmation',
        icon: 'pi pi-exclamation-triangle',
        rejectProps: {
            label: 'No',
            severity: 'secondary',
            outlined: true
        },
        acceptProps: {
            label: 'Yes'
        },
        accept: () => {
            axios.post(`/api/v1/pay/${props.transactionId}/masaya-point`, {
                amount: props.masayaAmount
            }).then(res => {
                toast.add({
                    severity: 'success',
                    summary: 'Confirmed',
                    detail: 'You have been confirmed',
                    life: 3000
                });
                setTimeout(function (){
                    if(props.successUrl){
                        window.location.href = props.successUrl;
                    }else{
                        window.location.href = `/pay/${props.transactionId}/masaya-point-success`;
                    }

                },2000)

            }).catch(err => {
                toast.add({
                    severity: 'error',
                    summary: 'Oops',
                    detail: 'Something went wrong. Please check if you have enough points.',
                    life: 3000
                });
            }).finally(()=>{
                loading.value = false
            });


        },
        reject: () => {
            loading.value = false
        }

    });

}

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

        dropInInstance.mount('drop-in');
        dropInInstance.on('ready', onReady);
        dropInInstance.on('success', onSuccess);
        dropInInstance.on('error', onError);


    } catch (error) {
        console.error('Error loading drop-in:', error);
    }
};

watch(coupon, async (coupons) => {
    console.log('Selected coupons:', coupons);

    if (!coupons || !coupons.length) {
        discount.value = 0;
        return;
    }

    const originalAmount = parseFloat(props.amount);
    let totalPercent = 0;
    let totalFixed = 0;

    for (const c of coupons) {
        const value = parseFloat(c.value);
        if (c.type === 'percentage') {
            totalPercent += value;
        } else if (c.type === 'fixed') {
            totalFixed += value;
        }
    }

    // Cap total percent to 100 just in case
    totalPercent = Math.min(totalPercent, 100);

    const percentageDiscount = (totalPercent / 100) * originalAmount;
    const totalDiscountValue = percentageDiscount + totalFixed;

    discount.value = totalDiscountValue;
    // totalVoucher.value = coupon.value.length
    // totalDiscount.value = totalDiscountValue


    await updatePaymentIntent(coupons);
}, { deep: true });


onMounted(async () => {
    activePaymentGateways();
    await makePaymentIntent()
    await getUserCoupons();
});
const accounting = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: props.currency ?? 'USD'
    }).format(amount);
}

</script>

<template>
   <div>
    <Toast />
    <ConfirmDialog></ConfirmDialog>
    <div>
        <Card>

            <template #title>
                <p>Payment Options</p>
            </template>
            <template #content>
                <template v-for="option in paymentGatewayOptions" >
                    <div class="flex items-center gap-2 py-2" :key="option.value">
                        <RadioButton v-model="paymentOption" name="option" :value="option.value"/>
                        <label>{{ option.label }}</label>
                    </div>
                </template>
            </template>
        </Card>
        <Card v-show="paymentOption !== 'masaya_points'" class="mt-4">
            <template #title>
                <p>Apply Coupon</p>
            </template>
            <template #content>
                <multi-select placeholder="Select coupon" :options="coupons" v-model="coupon" class="w-full z-5"
                        option-label="name">
                    <template #option="slotProps">
                        <div class="flex items-center">
                            <img style="width: 150px; height: 80px; object-fit: cover"
                                 :src="`/storage/${slotProps.option.image}`">
                            <div class="ml-2">
                                <p>{{ slotProps.option.name }}</p>
                                <p style="font-size: 11pt; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px;">
                                    {{ slotProps.option.description }}
                                </p>
                            </div>

                        </div>
                    </template>
                </multi-select>
            </template>
        </Card>
        <Card class="mt-4">
            <template #content>
                <div>
                    <div class="flex justify-content-between">
                        <p>Total</p>
                        <p>{{ accounting(parseFloat(amount).toFixed(2)) }}</p>
                    </div>
                    <div class="flex justify-content-between">
                        <p>Discount
                            {{ coupon?.type === 'percentage' ? '(' + parseFloat(coupon?.value).toFixed() + '%)' : '' }}</p>
                        <p>{{ accounting(parseFloat(discount).toFixed(2)) }}</p>
                    </div>
                    <hr>
                    <div class="flex justify-content-between">
                        <p class="font-bold text-lg">Grand Total</p>
                        <p class="font-bold text-lg">
                            {{ accounting(parseFloat(amount).toFixed(2) - parseFloat(discount).toFixed(2)) }}</p>
                    </div>
                </div>
            </template>
        </Card>
        <!-- Secure Payment Section -->
        <div v-show="paymentOption === 'airwallex'">
            <Card class="mt-4">
                <template #content>
                    <div id="drop-in"></div>
                </template>
                <template #footer>
                    <div class="space-y-4 pt-5">
                        <!--                        <div class="d-flex">-->
                        <!--                            <Checkbox class="mr-3" />-->
                        <!--                            I agree to receive updates and promotions about Masaya and its affiliates via various channels, including WhatsApp. Opt out anytime. Read more in the Privacy Policy.-->
                        <!--                        </div>-->
                        <div class="mt-4">
                            <p>By proceeding with this booking, I agree to Masaya’s <a href=""
                                                                                       class="tw-text-primary-500">Terms
                                of Use</a> and <a href="" class="tw-text-primary-500">Privacy Policy</a>.</p>
                        </div>
                    </div>
                </template>
            </Card>
        </div>

        <!-- Masaya Point Payment Section -->
        <div v-if="paymentOption === 'masaya_point' || paymentOption === 'masaya_points'">
            <Card class="mt-4">
                <template #content>
                    <Button :disabled="loading" class="w-full" :label="`Pay ${masayaAmount} Masaya Points`" @click="payWithMasaya"/>
                </template>
            </Card>
        </div>
        <div v-if="paymentOption === 'stripe'">
            <Card class="mt-4">
                <template #content>
                    <StripeCheckout
                        :payment-method="paymentOption"
                        :transaction-id="transactionId"
                        :amount="amount"
                        :currency="currency"
                        :user-coupons="userCoupons"
                    />
                </template>
            </Card>
        </div>
    </div>
   </div>
</template>

<style scoped>
</style>
