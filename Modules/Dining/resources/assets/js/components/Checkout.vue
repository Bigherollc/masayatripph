<template>
  <div class="checkout-container my-4">
    <Toast />
    <Stepper v-model:value="activeStep">
      <StepList>
        <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="1">
          <div class="step-item" v-bind="a11yAttrs.root">
            <button @click="activateCallback" v-bind="a11yAttrs.header">
              <span :class="getStepClass(value, activeStep)">
                <i class="pi pi-user" />
              </span>
              <p>Customer Information</p>
            </button>
          </div>
        </Step>
        <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="2">
          <div class="step-item" v-bind="a11yAttrs.root">
            <button @click="activateCallback" v-bind="a11yAttrs.header">
              <span :class="getStepClass(value, activeStep)">
                <i class="pi pi-money-bill" />
              </span>
              <p>Payment</p>
            </button>
          </div>
        </Step>
        <Step v-slot="{ activateCallback, value, a11yAttrs }" asChild :value="3">
          <div class="step-item" v-bind="a11yAttrs.root">
            <button @click="activateCallback" v-bind="a11yAttrs.header">
              <span :class="getStepClass(value, activeStep)">
                <i class="pi pi-check-circle" />
              </span>
              <p>Confirmation</p>
            </button>
          </div>
        </Step>
      </StepList>

      <StepPanels>
        <!-- Step 1: Customer Information -->
        <StepPanel :value="1">
          <div class="step-content">
            <h2>Who's the lead guest?</h2>
            <div class="form-group">
              <label for="firstName">First Name *</label>
              <InputText id="firstName" v-model="customer.firstName" class="w-100" />
            </div>
            <div class="form-group">
              <label for="lastName">Last Name *</label>
              <InputText id="lastName" v-model="customer.lastName" class="w-100" />
            </div>
            <div class="form-group">
              <label for="email">Email *</label>
              <InputText id="email" v-model="customer.email" class="w-100" />
            </div>
            <div class="form-group">
              <label for="phone">Phone Number (optional)</label>
              <InputText id="phone" v-model="customer.phone" class="w-100" />
            </div>
            <div class="form-group">
              <label>Country/Region of Residence *</label>
              <Dropdown v-model="customer.country" :options="countries" class="w-100" />
            </div>

            <Button label="Next" icon="pi pi-arrow-right" class="mt-3" @click="nextStep(2)" />
          </div>
        </StepPanel>

        <!-- Step 2: Payment Options -->
        <StepPanel :value="2">
          <div class="step-content">
            <h2>Choose Your Payment Option</h2>

            <div class="payment-options">
              <div v-for="option in paymentOptions" :key="option.value" class="payment-card" :class="{ active: paymentMethod === option.value }" @click="selectPaymentMethod(option.value)">
                <div class="card-content">
                  <RadioButton v-model="paymentMethod" :inputId="option.value" :value="option.value" />
                  <label :for="option.value">{{ option.label }}</label>
                </div>
              </div>
            </div>

            <Button label="Back" severity="secondary" icon="pi pi-arrow-left" class="mt-3" @click="activeStep = 1" />
            <Button label="Next" icon="pi pi-arrow-right" class="mt-3" @click="nextStep(3)" />
          </div>
        </StepPanel>

        <!-- Step 3: Confirmation -->
        <StepPanel :value="3">
          <div class="step-content">
            <h2>Review & Confirm</h2>

            <div class="voucher-summary">
              <h3>Selected Voucher</h3>
              <p><strong>{{ selectedVoucher.name }}</strong></p>
              <p>Discount: {{ selectedVoucher.discount }}</p>
              <p>Final Price: <strong>{{ formatPrice(selectedVoucher.price) }}</strong></p>
            </div>

            <div class="terms">
              <Checkbox v-model="agree" binary />
              <label> I agree to the <a href="/terms-and-conditions" target="_blank">Terms and Conditions</a></label>
            </div>

            <Button label="Back" severity="secondary" icon="pi pi-arrow-left" class="mt-3" @click="activeStep = 2" />
            <Button label="Confirm Booking" icon="pi pi-check" class="mt-3" :disabled="!agree" @click="confirmBooking" />
          </div>
        </StepPanel>
      </StepPanels>
    </Stepper>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useToast } from "primevue/usetoast";
import Stepper from "primevue/stepper";
import StepList from "primevue/steplist";
import StepPanels from "primevue/steppanels";
import Step from "primevue/step";
import StepPanel from "primevue/steppanel";
import InputText from "primevue/inputtext";
import Dropdown from "primevue/dropdown";
import RadioButton from "primevue/radiobutton";
import Checkbox from "primevue/checkbox";
import Button from "primevue/button";

const toast = useToast();
const activeStep = ref(1);
const agree = ref(false);

const customer = ref({
  firstName: "",
  lastName: "",
  email: "",
  phone: "",
  country: "United States",
});

const countries = ref(["United States", "Philippines", "Canada", "United Kingdom"]);

const paymentMethod = ref(null);
const paymentOptions = ref([
  { label: "Pay on 10 March 2025", value: "pay_later" },
  { label: "Pay Now", value: "pay_now" },
]);

const selectedVoucher = ref({
  name: "50% OFF - The Mini Suites at Eton Tower Makati",
  discount: "₱500 OFF",
  price: 2500,
});

const nextStep = (step) => {
  if (step === 2 && !customer.value.firstName) {
    toast.add({ severity: "error", summary: "Error", detail: "Please enter your first name", life: 3000 });
    return;
  }
  activeStep.value = step;
};

const selectPaymentMethod = (method) => {
  paymentMethod.value = method;
};

const confirmBooking = () => {
  toast.add({ severity: "success", summary: "Booking Confirmed!", detail: "Your voucher has been booked.", life: 3000 });
};

const formatPrice = (value) => {
  return new Intl.NumberFormat("en-PH", { style: "currency", currency: "PHP" }).format(value);
};

const getStepClass = (value, activeStep) => {
  return [
    "rounded-circle border-2 p-2 w-12 h-12 inline-flex items-center justify-center",
    { "bg-primary text-primary-contrast border-primary": value <= activeStep, "border-surface-200 dark:border-surface-700": value > activeStep },
  ];
};
</script>

<style scoped>
/* Add your styles */
.payment-card { cursor: pointer; padding: 10px; border: 1px solid #ddd; }
.payment-card.active { border-color: #007bff; }
</style>
