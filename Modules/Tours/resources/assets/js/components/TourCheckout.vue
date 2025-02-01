<template>
    <Toast />
    <div class="container" v-if="transaction != null">
        <nav aria-label="breadcrumb" class="d-block mt-4">
          <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="/tours/">Tours</a></li>
              <li class="breadcrumb-item"><a :href="`/tours/${ transaction.tour.id}`">{{  transaction.tour.details.name }}</a></li>
              <li class="breadcrumb-item active text-muted" aria-current="page"> {{ translations.checkout }}</li>
          </ul>
        </nav>

        <div class="row">
            <div class="col-lg-7 mb-4">
                <Stepper v-model:value="activeStep" class="my-4">
                    <StepList>
                        <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="1">
                            <div class="flex flex-row flex-auto gap-2" v-bind="a11yAttrs.root">
                                <button class="bg-transparent border-0 inline-flex flex-col gap-2" @click="activateCallback" v-bind="a11yAttrs.header">
                                    <span
                                        :class="[
                                            'rounded-circle border-2 p-2 border-2 w-12 h-12 inline-flex items-center justify-center',
                                            { 'bg-primary text-primary-contrast border-primary': value <= activeStep, 'border-surface-200 dark:border-surface-700': value > activeStep }
                                        ]"
                                    >
                                        <i class="pi pi-user" />
                                    </span>
                                </button>
                                <Divider />
                            </div>
                        </Step>
                        <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="2">
                            <div class="flex flex-row flex-auto gap-2 pl-2" v-bind="a11yAttrs.root">
                                <button class="bg-transparent border-0 inline-flex flex-col gap-2" @click="activateCallback" v-bind="a11yAttrs.header">
                                    <span
                                        :class="[
                                            'rounded-circle border-2 p-2 w-12 h-12 inline-flex items-center justify-center',
                                            { 'bg-primary text-primary-contrast border-primary': value <= activeStep, 'border-surface-200 dark:border-surface-700': value > activeStep }
                                        ]"
                                    >
                                        <i class="pi pi-money-bill" />
                                    </span>
                                </button>
                                <Divider />
                            </div>
                        </Step>
                        <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="3">
                            <div class="flex flex-row pl-2" v-bind="a11yAttrs.root">
                                <button class="bg-transparent border-0 inline-flex flex-col gap-2" @click="activateCallback" v-bind="a11yAttrs.header">
                                    <span
                                        :class="[
                                            'rounded-circle border-2 p-2 w-12 h-12 inline-flex items-center justify-center',
                                            { 'bg-primary text-primary-contrast border-primary': value <= activeStep, 'border-surface-200 dark:border-surface-700': value > activeStep }
                                        ]"
                                    >
                                        <i class="pi pi-check-circle" />
                                    </span>
                                </button>
                            </div>
                        </Step>
                    </StepList>
                    <StepPanels>
                        <StepPanel v-slot="{ activateCallback }" :value="1">
                            <div class="mt-4">
                                <div class="custom-font-h2 mb-1 theme  text-lg text-center">Guest Information</div>
                                <p class="custom-font-h6 text-center">Guest names must match the valid ID which will be used at check-in.</p>

                                <div v-for="(guest, guestIndex) in guestInfo" :key="guestIndex" class="mb-1">
                                    <h6 class="mb-1">Guest {{ guestIndex + 1 }}</h6>
                                    <div class="my-2 flex gap-2">
                                        <div class="w-100">
                                            <InputText v-model="guest.full_name" 
                                                :id="'full_name' + guestIndex" 
                                                placeholder="Full Name" 
                                                :class="{ 'p-invalid': getValidationError(guestIndex, 'full_name') }"
                                                @blur="validateField(guestIndex, 'full_name')"
                                            />
                                            <Message  v-if="getValidationError(guestIndex, 'full_name')" size="small" severity="error" variant="simple"> {{ getValidationError(guestIndex, 'full_name') }}</Message>    
                                        </div>
                                        <div class="w-100">
                                            <InputText 
                                                v-model="guest.email" 
                                                :id="'email' + guestIndex" 
                                                placeholder="Email"
                                                 :class="{ 'p-invalid': getValidationError(guestIndex, 'email') }"
                                                @blur="validateField(guestIndex, 'email')"
                                            />
                                            <Message  v-if="getValidationError(guestIndex, 'email')" size="small" severity="error" variant="simple"> {{ getValidationError(guestIndex, 'email') }}</Message>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-content-end flex-wrap mt-3">
                                <Button label="Next" icon="pi pi-arrow-right" iconPos="right" @click="nextStep(2)" />
                            </div>

                        </StepPanel>
                        <StepPanel v-slot="{ activateCallback }" :value="2">
                            <div class="mt-4">
                                <div class="custom-font-h2 mb-1 theme  text-lg text-center">Payment Method</div>
                                <p class="custom-font-h6 text-center">How do you want to pay?</p>

                                <div class="row mt-5">
                                    <!-- Loop through options and display them as card-like radio buttons -->
                                    <div v-for="option in payment_mode_options" :key="option.value"  v-show="option.active"  class="col-md-6 mb-3">
                                        <div
                                            :class="['card shadow-sm w-100', { 'nir-btn':  payment_mode === option.value, 'nir-btn-black': payment_mode !== option.value }]"
                                            @click="selectPaymentMode(option.value)"
                                            :aria-checked="payment_mode === option.value ? 'true' : 'false'"
                                            role="radio"
                                            tabindex="0"
                                        >
                                        <div class="card-body text-center">
                                            <input
                                                type="radio"
                                                :value="option.value"
                                                v-model="payment_mode"
                                                :id="option.value"
                                                class="d-none"
                                            />
                                            <span  v-html="option.icon"></span>
                                            <h5 class="card-title text-white mt-1 mb-0">{{ option.label }}</h5>
                                        </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-content-between flex-wrap mt-3">
                                    <Button label="Back" severity="secondary" icon="pi pi-arrow-left" @click="activateCallback(1)" />
                                    <Button label="Next" icon="pi pi-arrow-right" iconPos="right" @click="nextStep(3)" />
                                </div>
                            </div>
                        </StepPanel>
                        <StepPanel v-slot="{ activateCallback }" :value="3">
                            <div class="mt-4">
                                <div class="custom-font-h2 mb-1 theme  text-lg text-center">Finish Booking</div>
                                <p class="custom-font-h6 text-center">Please check all the following details</p>


                                <div class="mb-4">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(guest, guestIndex) in guestInfo" :key="guestIndex">
                                            <td>{{ guest.full_name }}</td>
                                            <td>{{ guest.email }}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="flex justify-content-between align-items-center border-t py-2">
                                    <h4 class="mb-0">Payment Method</h4>
                                    <h5 class="theme text-uppercase mb-0"><span v-show="payment_mode == 'masaya_points'"> {{ (transaction.tour.details.masaya_points * transaction.total_voucher) }}</span> {{  payment_mode != null ? payment_mode.replace(/_/g, ' ') : null }}</h5>
                                </div>

                                <div class="d-flex flex-column  border-t py-2">
                                    <div class="d-flex gap-1 align-items-center mb-1">
                                        <div class="custom-font-h2 theme">Special Request</div> <small class="text-muted">(Optional)</small>
                                    </div>

                                    <div class="mt-2">
                                        <Textarea id="over_label" class="w-100" v-model="special_request" rows="5" cols="30" style="resize: none" />
                                    </div>
                                </div>

                                <div class="flex items-center mt-2">
                                    <Checkbox v-model="agree"  binary/>
                                    <label class="ml-2"> By continuing, you agree to the <a class="theme fw-bold" href="/terms-and-conditions" target="_blank">Terms and
                                        Conditions.</a></label>
                                </div>

                                <div class="flex justify-content-between flex-wrap mt-3">
                                    <Button label="Back" severity="secondary" icon="pi pi-arrow-left" @click="activateCallback(2)" />
                                    <Button v-if="payment_mode == 'masaya_points' && masaya_points.available_points <  (transaction.tour.details.masaya_points * transaction.total_voucher)"  label="Process Booking" icon="pi pi-arrow-right" data-bs-toggle="modal" data-bs-target="#masayaPointsConfirmation" />
                                    <Button v-else label="Process Booking" icon="pi pi-arrow-right" :disabled="processing" :loading="processing" iconPos="right" @click="processBooking()" />
                                </div>
                            </div>
                            </StepPanel>
                    </StepPanels>
                </Stepper>
            </div>
            <div class="col-lg-5 mb-4 ps-ld-4">
                <div class="sidebar-sticky">
                  <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                      <h4>Your Tour Details</h4>
                      <div class="trend-full border-b pb-2 mb-2">
                          <div class="row">
                              <div class="col-lg-5 col-md-4">
                                <div id="hotelroomCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        
                                        <div  v-for="(image, index) in transaction.tour.details.images"  :class="['carousel-item', { active: index == 0 }]">
                                            <div class="cover-image-main " v-bind:style="{ backgroundImage: 'url(' + image.url + ')', height: '10rem' }">
                                            </div>
                                        </div>
                                           
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                              </div>
                              <div class="col-lg-7 col-md-8 ps-0">
                                  <div class="trend-content position-relative">
                                      <h5 class="mb-0"><a href="/tours/">{{ transaction.tour.details.name }}</a></h5>
                                    
                                      <div class="d-flex gap-2 text-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="25">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <small>{{ transaction.tour.details.city }}, {{ transaction.tour.details.country }}</small>
                                    </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="trend-check border-b pb-1">
                            <div class="row">
                                <div class="col">
                                    <div class="trend-check-item bg-grey rounded p-3 mb-2 text-center">
                                        <p class="mb-0">Desired Date</p>
                                        <h6 class="mb-0">{{ transaction.desired_date }}</h6>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="trend-check-item bg-grey rounded p-3 mb-2 text-center">
                                        <p class="mb-0">Total Pax</p>
                                        <h6 class="mb-0">{{ transaction.total_pax }}</h6>
                                    </div>
                                </div>
                            </div>
                      </div>
                    </div>  
                    <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                        <h4>{{ translations.non_cancelation }}</h4>

                        <div class="mb-1 text-dark custom-font-h2 pb-3">
                            {{ translations.non_cancelation_policy }}
                        </div>
                    </div>

                    <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                        <h4>Your Price Summary</h4>

                        <div class="mb-1 text-dark custom-font-h2 pb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46"></path>
                            </svg>
                            You can book this using <b class="theme">{{ transaction.tour.details.masaya_points * transaction.total_voucher }} Masaya Points</b>.
                        
                        </div>

                      <table>
                          <tbody>
                              <tr>
                                  <td>No. Of Vouchers</td>
                                  <td class="theme2">{{ transaction.total_voucher }} Voucher</td>
                              </tr>
                              <tr>
                                <td>Unit Price</td>
                                <td class="theme2">{{ currency }} {{new Intl.NumberFormat().format(transaction.unit_price) }} </td>
                            </tr>
                          </tbody>
                          <tfoot class="bg-title">
                              <tr>
                                  <th class="font-weight-bold white">Total</th>
                                  <th class="font-weight-bold white">{{ currency }} {{new Intl.NumberFormat().format(transaction.total_price) }}</th>
                              </tr>
                          </tfoot>
                      </table>
                  </div>
              </div>
            </div>
        </div>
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
        currency: {
            type: Object,   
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
            const response = await axios.get('/api/tours/transaction/'+props.id);
            transaction.value = response.data.transaction;

            const total_pax = transaction.value.tour.details.quantity * transaction.value.tour.details.pax;
            for (let r = 0; r < transaction.value.total_pax; r++) {
                guestInfo.value.push({
                    full_name: null,
                    email: null
                });
            }
        } catch (error) {
            console.error('Error fetching transaction details:', error);
        } 
    };

    const fetchPaymentGateways = async () => {
        try {
            const response = await axios.get('/api/payment-gateways');
            response.data.payment_gateways.forEach(payment_gateway => {

                if(payment_gateway.gateway == 'stripe' && payment_gateway.active){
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

            if(agree.value == false){
                toast.add({ severity: 'error', summary: 'Error', detail: 'Please agree to the Terms and Conditions!', life: 3000 });
                return;
            }

            processing.value = true;
            
            const response = await axios.post('/api/tours/process-booking', {
                transaction_id: props.id,
                guest_info:  guestInfo.value,
                payment_mode : payment_mode.value,
                special_request: special_request.value
            });

            if(payment_mode.value == 'masaya_points'){

                toast.add({ severity: 'success', summary: 'Success', detail: 'Book Successfully!', life: 3000 });
                window.location.href = '/membership/my-account#bookings';

            } else if(payment_mode.value == 'stripe'){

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

        if(step ==2){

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

        if(step == 3 && payment_mode.value == null){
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