<template>
    <div>
        <Toast />
        <Stepper v-model:value="activeStep" class="my-4">
            <StepList>
                <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="1">
                    <div class="flex flex-row flex-auto gap-2" v-bind="a11yAttrs.root">
                        <button class="bg-transparent border-0 inline-flex flex-col gap-2" @click="activateCallback"
                            v-bind="a11yAttrs.header">
                            <span :class="[
                                'rounded-circle border-2 p-2 border-2 w-12 h-12 inline-flex items-center justify-center',
                                { 'bg-primary text-primary-contrast border-primary': value <= activeStep, 'border-surface-200 dark:border-surface-700': value > activeStep }
                            ]">
                                <i class="pi pi-user" />
                            </span>
                        </button>
                        <Divider />
                    </div>
                </Step>
                <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="2">
                    <div class="flex flex-row flex-auto gap-2 pl-2" v-bind="a11yAttrs.root">
                        <button class="bg-transparent border-0 inline-flex flex-col gap-2" @click="activateCallback"
                            v-bind="a11yAttrs.header">
                            <span :class="[
                                'rounded-circle border-2 p-2 w-12 h-12 inline-flex items-center justify-center',
                                { 'bg-primary text-primary-contrast border-primary': value <= activeStep, 'border-surface-200 dark:border-surface-700': value > activeStep }
                            ]">
                                <i class="pi pi-money-bill" />
                            </span>
                        </button>
                        <Divider />
                    </div>
                </Step>
            </StepList>
            <StepPanels>
                <StepPanel v-slot="{ activateCallback }" :value="1" class="bg-transparent">
                    <div class="mt-4">
                        <Card>
                            <template #content>
                                <div class="custom-font-h2 mb-1 theme  text-lg text-center">{{
                                    translations.guest_information || 'Guest Information' }}</div> <p class="custom-font-h6 text-center">{{ translations.guest_names_match_id || 'Guest names must match the valid ID which will be used at check-in.' }}</p>

                                <div v-for="(guest, guestIndex) in guestInfo" :key="guestIndex" class="mb-1">
                                    <h6 class="mb-1">{{ translations.guest || 'Guest' }} {{ guestIndex + 1 }}</h6> <div class="my-2 flex gap-2">
                                        <div class="w-100">
                                            <InputText v-model="guest.full_name" :id="'full_name' + guestIndex"
                                                :placeholder="translations.full_name || 'Full Name'"
                                                :class="{ 'p-invalid': getValidationError(guestIndex, 'full_name') }"
                                                @blur="validateField(guestIndex, 'full_name')" />
                                            <Message v-if="getValidationError(guestIndex, 'full_name')" size="small"
                                                severity="error" variant="simple"> {{ getValidationError(guestIndex,
                                                    'full_name') }}</Message>
                                        </div>
                                        <div class="w-100">
                                            <InputText v-model="guest.email" :id="'email' + guestIndex"
                                                :placeholder="translations.email || 'Email'"
                                                :class="{ 'p-invalid': getValidationError(guestIndex, 'email') }"
                                                @blur="validateField(guestIndex, 'email')" />
                                            <Message v-if="getValidationError(guestIndex, 'email')" size="small"
                                                severity="error" variant="simple"> {{ getValidationError(guestIndex,
                                                    'email') }}</Message>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </Card>
                    </div>
                    <div class="flex justify-content-end flex-wrap mt-3">
                        <Button :label="translations.next || 'Next'" icon="pi pi-arrow-right" iconPos="right"
                            @click="saveCustomerInformation" />
                    </div>

                </StepPanel>
                <StepPanel v-slot="{ activateCallback }" :value="2" class="bg-transparent">
                    <div class="mt-4">
                        <slot name="payment-option"></slot>
                        <div class="flex justify-content-between flex-wrap mt-3">
                            <Button :label="translations.back || 'Back'" severity="secondary" icon="pi pi-arrow-left"
                                @click="activateCallback(1)" />
                        </div>
                    </div>
                </StepPanel>
            </StepPanels>
        </Stepper>
    </div>
</template>
<script setup>
import { ref, reactive, onMounted, defineProps } from 'vue';
import { useToast } from 'primevue/usetoast';
import { loadStripe } from '@stripe/stripe-js';
import axios from 'axios';

const toast = useToast();
const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    authenticated: {
        type: Boolean,
        required: true,
    },
    translations: {
        type: String,
        required: true,
    },
    transactionId: {
        type: String,
        required: true,
    },
    currency: {
        type: Object,
        required: true,
    },
    user: {
        required: true,
    }
});

const transaction = ref(null);
const masaya_points = ref({
    total_points: 0,
    available_points: 0,
    used_points: 0,
});
const activeStep = ref(1);
const payment_mode_options = ref([]);
const payment_mode = ref(null);
const special_request = ref(null);
const agree = ref(false);
const guestInfo = ref([]);
const validationErrors = reactive({});
const processing = ref(false);
let stripePromise = null;


onMounted(() => {
    fetchMasayaPoints();
    fetchTransactionDetails();
    fetchPaymentGateways();
});

const fetchMasayaPoints = async () => {
    try {
        const response = await axios.get('/api/masaya-points');
        masaya_points.value = response.data;
    } catch (error) {
        console.error('Error fetching transaction details:', error);
    }
};

const fetchTransactionDetails = async () => {
    try {
        const response = await axios.get('/api/tours/transaction/' + props.id);
        transaction.value = response.data.transaction;

        const total_pax = transaction.value.tour.details.quantity * transaction.value.tour.details.pax;
        for (let r = 0; r < transaction.value.total_pax; r++) {
            guestInfo.value.push({
                full_name: null,
                email: null
            });
        }
        guestInfo.value[0] = {
            full_name: props.user.firstName + ' ' + props.user.lastName,
            email: props.user.email
        }

        console.log(guestInfo.value[0], 'guest info')
    } catch (error) {
        console.error('Error fetching transaction details:', error);
    }
};

const saveCustomerInformation = async () => {
    nextStep(2)
    await axios.post('/api/hotels/customer-information', {
        transaction_id: props.transactionId,
        room_guests: guestInfo.value,
    });

}
const fetchPaymentGateways = async () => {
    try {
        const response = await axios.get('/api/payment-gateways');
        response.data.payment_gateways.forEach(payment_gateway => {

            if (payment_gateway.gateway == 'stripe' && payment_gateway.active) {
                stripePromise = loadStripe(payment_gateway.key);
            }

            payment_mode_options.value.push({
                label: payment_gateway.label,
                icon: payment_gateway.logo,
                value: payment_gateway.gateway,
                active: payment_gateway.active
            });
        });

        payment_mode_options.value.push({
            label: 'Masaya Points',
            icon: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"></path>
                    </svg>`,
            value: 'masaya_points',
            active: true
        });

    } catch (error) {
        console.error('Error fetching transaction details:', error);
    }
};

const processBooking = async () => {

    try {

        if (agree.value == false) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'Please agree to the Terms and Conditions!', life: 3000 });
            return;
        }

        processing.value = true;

        const response = await axios.post('/api/tours/process-booking', {
            transaction_id: props.id,
            guest_info: guestInfo.value,
            payment_mode: payment_mode.value,
            special_request: special_request.value
        });

        if (payment_mode.value == 'masaya_points') {

            toast.add({ severity: 'success', summary: 'Success', detail: 'Book Successfully!', life: 3000 });
            window.location.href = '/membership/my-account#bookings';

        } else if (payment_mode.value == 'stripe') {

            const sessionId = response.data.session_id;

            // Redirect to Stripe Checkout
            const stripe = await stripePromise;
            const result = await stripe.redirectToCheckout({ sessionId });

            if (result.error) {
                console.error(result.error.message);
            }
        }

    } catch (error) {
        console.error('Error during checkout:', error.message);
    } finally {
        processing.value = false;
    }
};

const nextStep = (step) => {

    if (step == 2) {

        let isValid = true;
        guestInfo.value.forEach((guest, guestIndex) => {
            validateField(guestIndex, "full_name");
            validateField(guestIndex, "email");
            if (isObject(validationErrors[guestIndex]) && Object.keys(validationErrors[guestIndex]).length !== 0) {
                isValid = false;
            }
        });

        if (isValid) {
            console.log("Form submitted successfully!", guestInfo.value);
        } else {
            console.log("Validation errors detected!", validationErrors);
            return;
        }
    }

    if (step == 3 && payment_mode.value == null) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'Please select payment method!', life: 3000 });
        return;
    }

    activeStep.value = step;
};

const selectPaymentMode = (value) => {
    payment_mode.value = value;
};


const isObject = (value) => value !== null && typeof value === 'object' && !Array.isArray(value);

function validateField(guestIndex, field) {
    const guest = guestInfo.value[guestIndex];
    if (field === "full_name") {
        if (!guest.full_name || guest.full_name.trim() === "") {
            setValidationError(guestIndex, field, "Full Name is required.");
        } else {
            clearValidationError(guestIndex, field);
        }
    } else if (field === "email") {
        if (!guest.email || !isValidEmail(guest.email)) {
            setValidationError(guestIndex, field, "A valid email is required.");
        } else {
            clearValidationError(guestIndex, field);
        }
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function setValidationError(guestIndex, field, message) {
    if (!validationErrors[guestIndex]) validationErrors[guestIndex] = {};
    validationErrors[guestIndex][field] = message;
}

function clearValidationError(guestIndex, field) {
    if (
        validationErrors &&
        validationErrors[guestIndex] &&
        validationErrors[guestIndex][field]
    ) {
        delete validationErrors[guestIndex][field];
    }
}

function getValidationError(guestIndex, field) {
    return (
        validationErrors[guestIndex]?.[field] || null
    );
}
</script>
