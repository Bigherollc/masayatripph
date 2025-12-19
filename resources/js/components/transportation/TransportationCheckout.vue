<template>
  <div>
    <Toast />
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
          </StepList>
          <StepPanels>
              <StepPanel v-slot="{ activateCallback }" :value="1" class="bg-transparent">
                  <div class="mt-4">
                      <Card>
                          <template #content>
                              <div class="custom-font-h2 mb-1 theme  text-lg text-center">Guest Information </div>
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
                          </template>
                      </Card>
                  </div>
                  <div class="flex justify-content-end flex-wrap mt-3">
                      <Button label="Next" icon="pi pi-arrow-right" iconPos="right" @click="saveCustomerInformation" :loading="processing" />
                  </div>

              </StepPanel>
              <StepPanel v-slot="{ activateCallback }" :value="2" class="bg-transparent">
                  <div class="mt-4">
                      <slot name="payment-option"></slot>
                  </div>
                  <div class="flex justify-content-between flex-wrap mt-3">
                      <Button label="Back" severity="secondary" icon="pi pi-arrow-left" @click="activateCallback(1)" />
                  </div>
              </StepPanel>
          </StepPanels>
      </Stepper>
  </div>
</template>
<script setup>
import { ref, reactive, onMounted, defineProps } from 'vue';
import { useToast } from 'primevue/usetoast';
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
const special_request = ref(null);
const guestInfo = ref([]);
const validationErrors = reactive({});
const processing = ref(false);

onMounted(() => {
    fetchMasayaPoints();
    fetchTransactionDetails();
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
        const response = await axios.get('/api/transportation/transaction/'+props.id);
        transaction.value = response.data.transaction;

        // Total pax is already provided in the resource
        // Handle potential wrapping (transaction.total_pax or transaction.data.total_pax)
        let totalPax = transaction.value.total_pax;
        if (!totalPax && transaction.value.data) {
             totalPax = transaction.value.data.total_pax;
        }
        // Fallback for tours-like logic just in case
        if (!totalPax && transaction.value.transportation && transaction.value.transportation.count) {
             totalPax = transaction.value.transportation.count;
        }

        console.log('Total Pax:', totalPax);

        for (let r = 0; r < totalPax; r++) {
            guestInfo.value.push({
                full_name: null,
                email: null
            });
        }
        
        // Pre-fill the first guest with the logged-in user's info
        if (guestInfo.value.length > 0 && props.user) {
            guestInfo.value[0] = {
                full_name: props.user.firstName + ' ' + props.user.lastName,
                email: props.user.email
            };
        }

        console.log(guestInfo.value[0], 'guest info')
    } catch (error) {
        console.error('Error fetching transaction details:', error);
        toast.add({ severity: 'error', summary: 'Error', detail: 'Error loading transaction details.', life: 3000 });
    }
};

const saveCustomerInformation = async () => {
    // Validate guest information before proceeding
    let isValid = true;
    guestInfo.value.forEach((guest, guestIndex) => {
        validateField(guestIndex, "full_name");
        validateField(guestIndex, "email");
        if (isObject(validationErrors[guestIndex]) && Object.keys(validationErrors[guestIndex]).length !== 0) {
            isValid = false;
        }
    });

    if (!isValid) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'Please fill in all required fields correctly!', life: 3000 });
        return;
    }

    processing.value = true;
    try {
        await axios.post('/api/transportation/customer-information', {
            transaction_id: props.transactionId,
            room_guests: guestInfo.value,
            special_request: special_request.value
        });
        
        // Move to payment step
        activeStep.value = 2;
    } catch (error) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to save customer information!', life: 3000 });
        console.error('Error saving customer information:', error);
    } finally {
        processing.value = false;
    }
}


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