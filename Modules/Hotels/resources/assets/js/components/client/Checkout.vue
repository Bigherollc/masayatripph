<template>
  <div class="my-4">
    <Toast />
    <Stepper v-model:value="activeStep" class="basis-[40rem]">
      <StepList>
        <Step
          v-slot="{ activateCallback, value, a11yAttrs }"
          asChild
          :value="1"
        >
          <div class="flex flex-row flex-auto gap-2" v-bind="a11yAttrs.root">
            <button
              class="bg-transparent border-0 inline-flex flex-col gap-2"
              v-bind="a11yAttrs.header"
            >
              <span
                :class="[
                  'rounded-circle border-2 p-2 border-2 w-12 h-12 inline-flex items-center justify-center',
                  {
                    'bg-primary text-primary-contrast border-primary':
                      value <= activeStep,
                    'border-surface-200 dark:border-surface-700':
                      value > activeStep,
                  },
                ]"
              >
                <i class="pi pi-user" />
              </span>
            </button>
            <Divider />
          </div>
        </Step>
        <Step
          v-slot="{ activateCallback, value, a11yAttrs }"
          asChild
          :value="2"
        >
          <div class="flex flex-row pl-2" v-bind="a11yAttrs.root">
            <button
              class="bg-transparent border-0 inline-flex flex-col gap-2"
              v-bind="a11yAttrs.header"
            >
              <span
                :class="[
                  'rounded-circle border-2 p-2 w-12 h-12 inline-flex items-center justify-center',
                  {
                    'bg-primary text-primary-contrast border-primary':
                      value <= activeStep,
                    'border-surface-200 dark:border-surface-700':
                      value > activeStep,
                  },
                ]"
              >
                <i class="pi pi-check-circle" />
              </span>
            </button>
          </div>
        </Step>
      </StepList>
      <StepPanels>
        <StepPanel
          v-slot="{ activateCallback }"
          :value="1"
          class="bg-transparent"
        >
          <Card class="mb-4">
            <template #content>
              <div class="mt-4">
                <div class="custom-font-h2 mb-1 theme text-lg text-center">
                  Guest Information
                </div>
                <p class="custom-font-h6 text-center">
                  Guest names must match the valid ID which will be used at
                  check-in.
                </p>

                <Accordion :value="[0]" multiple>
                  <AccordionPanel
                    v-for="(room_guest, roomIndex) in guestRooms"
                    :value="roomIndex"
                    :key="roomIndex"
                  >
                    <AccordionHeader
                      >{{ room_type.type }} Room
                      {{ roomIndex + 1 }}</AccordionHeader
                    >
                    <AccordionContent>
                      <div
                        v-for="(guest, guestIndex) in room_guest"
                        :key="guestIndex"
                        class="mb-1"
                      >
                        <template v-if="guestIndex === 0">
                          <h6 class="mb-1">Primary Guest</h6>
                          <div class="my-2 flex gap-2">
                            <div class="w-100">
                              <InputText
                                v-model="guest_name"
                                :id="'full_name' + guestIndex"
                                @change="guest.full_name = guest_name"
                                placeholder="Full Name"
                                @blur="
                                  validateField(
                                    roomIndex,
                                    guestIndex,
                                    'full_name'
                                  )
                                "
                              ></InputText>
                              <Message
                                v-if="
                                  getValidationError(
                                    roomIndex,
                                    guestIndex,
                                    'full_name'
                                  )
                                "
                                size="small"
                                severity="error"
                                variant="simple"
                              >
                                {{
                                  getValidationError(
                                    roomIndex,
                                    guestIndex,
                                    "full_name"
                                  )
                                }}
                              </Message>
                            </div>
                            <div class="w-100">
                              <InputText
                                v-model="guest_email"
                                :id="'email' + guest_index"
                                @change="guest.email = guest_email"
                                placeholder="Email"
                                @blur="
                                  validateField(roomIndex, guestIndex, 'email')
                                "
                              />
                              <Message
                                v-if="
                                  getValidationError(
                                    roomIndex,
                                    guestIndex,
                                    'email'
                                  )
                                "
                                size="small"
                                severity="error"
                                variant="simple"
                              >
                                {{
                                  getValidationError(
                                    roomIndex,
                                    guestIndex,
                                    "email"
                                  )
                                }}
                              </Message>
                            </div>
                          </div>
                        </template>
                      </div>
                    </AccordionContent>
                  </AccordionPanel>
                </Accordion>
              </div>
            </template>
          </Card>
          <Card>
            <template #content>
              <div>
                <Accordion>
                  <AccordionPanel>
                    <AccordionHeader>Special Request </AccordionHeader>
                    <AccordionContent>
                      <div class="trend-check-item bg-grey rounded p-3">
                        <div>
                          <p class="font-semibold">
                            Which type of room would you prefer?
                          </p>
                          <div class="row mb-3">
                            <div class="col-md-6">
                              <input
                                v-model="special_request_option.smoking"
                                value="not allowed"
                                name="smoking"
                                type="radio"
                              />
                              <label>None Smoking</label>
                            </div>
                            <div class="col-md-6">
                              <input
                                v-model="special_request_option.smoking"
                                value="allowed"
                                type="radio"
                              />
                              <label>Smoking</label>
                            </div>
                          </div>
                        </div>
                        <div>
                          <p class="font-semibold">
                            Which bed setup would you prefer?
                          </p>
                          <div class="row">
                            <div class="col-md-6">
                              <input
                                v-model="special_request_option.bed"
                                value="large"
                                name="bed"
                                type="radio"
                              />
                              <label>I'd like a large bed</label>
                            </div>
                            <div class="col-md-6">
                              <input
                                v-model="special_request_option.bed"
                                value="twin"
                                name="bed"
                                type="radio"
                              />
                              <label>I'd like twin beds</label>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="mt-4">
                        <Textarea
                          id="over_label"
                          class="w-100"
                          v-model="special_request"
                          rows="5"
                          cols="30"
                          style="resize: none"
                        />
                      </div>
                    </AccordionContent>
                  </AccordionPanel>
                </Accordion>
              </div>
            </template>
          </Card>
          <div class="flex justify-content-end flex-wrap mt-3">
            <Button
              label="Next"
              icon="pi pi-arrow-right"
              iconPos="right"
              @click="saveCustomerInformation()"
            />
          </div>
        </StepPanel>
        <StepPanel
          v-slot="{ activateCallback }"
          :value="2"
          class="bg-transparent"
        >
          <div class="p-4">
            <slot name="payment-option"></slot>
            <div class="flex justify-content-between flex-wrap mt-3">
              <Button
                label="Back"
                severity="secondary"
                icon="pi pi-arrow-left"
                @click="activateCallback(1)"
              />
              <!--                            <Button label="Next" icon="pi pi-arrow-right" iconPos="right" @click="nextStep(2)"/>-->
            </div>
          </div>
        </StepPanel>
      </StepPanels>
    </Stepper>
  </div>
</template>

<script setup>
import {
  ref,
  reactive,
  defineProps,
  onMounted,
  defineAsyncComponent,
} from "vue";
import { useToast } from "primevue/usetoast";
import { loadStripe } from "@stripe/stripe-js";
import axios from "axios";

const toast = useToast();
const props = defineProps({
  hotel: {
    type: Object,
    required: true,
  },
  transaction: {
    type: Object,
    required: true,
  },
  total_rooms: {
    type: Number,
    required: true,
  },
  total_adults: {
    type: Number,
    required: true,
  },
  total_children: {
    type: Number,
    required: true,
  },
  room_type: {
    type: Object,
    required: true,
  },
  user_masaya_points: {
    type: Number,
    required: true,
  },
  masaya_points_payment: {
    type: Number,
    required: true,
  },
  payment_gateways: {
    type: Object,
    required: true,
  },
  auth: { required: true, type: Object },
});

const activeStep = ref(1);
const guest_email = ref(props.auth?.email ?? null);
const guest_name = ref(props.auth?.name ?? null);
const agree = ref(false);
const guestRooms = ref([]);
const payment_mode = ref(null);
const special_request = ref(null);
const special_request_option = ref({
  smoking: null,
  bed: null,
});
const payment_mode_options = ref([]);
const validationErrors = reactive({});
const processing = ref(false);

const stripePromise = loadStripe(
  "pk_test_518MxceHsh9y4DIA4WQdBDPwqdaQgW3cryuXBmICVEtbCFVzw4YL2BGPFmZyymeUnLWXk491lQAAZaNukqQKFqFih00R3Bu0anh"
);

onMounted(() => {
  console.log("auth", props.auth);
  let remainingAdults = props.total_adults;
  let remainingChildren = props.total_children;
  const tempGuests = [];
  for (let r = 0; r < props.total_rooms; r++) {
    tempGuests[r] = []; // Initialize each room with an empty array
    let addedAdults = 0;

    // Add adults to the current room
    while (remainingAdults > 0 && addedAdults < props.room_type.adultMax) {
      tempGuests[r].push({
        full_name: null,
        email: null,
        type: "adult",
      });
      remainingAdults--;
      addedAdults++;
    }

    // Uncomment this block to add children if needed
    let addedChildren = 0;
    while (remainingChildren > 0 && addedChildren < props.room_type.childMax) {
      tempGuests[r].push({
        full_name: null,
        email: null,
        type: "children",
      });
      remainingChildren--;
      addedChildren++;
    }
  }
  guestRooms.value = tempGuests;

  props.payment_gateways.forEach((payment_gateway) => {
    payment_mode_options.value.push({
      label: payment_gateway.gateway,
      icon:
        payment_gateway.gateway == "stripe"
          ? `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-stripe" viewBox="0 0 16 16">
            <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zm6.226 5.385c-.584 0-.937.164-.937.593 0 .468.607.674 1.36.93 1.228.415 2.844.963 2.851 2.993C11.5 11.868 9.924 13 7.63 13a7.7 7.7 0 0 1-3.009-.626V9.758c.926.506 2.095.88 3.01.88.617 0 1.058-.165 1.058-.671 0-.518-.658-.755-1.453-1.041C6.026 8.49 4.5 7.94 4.5 6.11 4.5 4.165 5.988 3 8.226 3a7.3 7.3 0 0 1 2.734.505v2.583c-.838-.45-1.896-.703-2.734-.703"/>
            </svg>`
          : `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-alipay" viewBox="0 0 16 16">
            <path d="M2.541 0H13.5a2.55 2.55 0 0 1 2.54 2.563v8.297c-.006 0-.531-.046-2.978-.813-.412-.14-.916-.327-1.479-.536q-.456-.17-.957-.353a13 13 0 0 0 1.325-3.373H8.822V4.649h3.831v-.634h-3.83V2.121H7.26c-.274 0-.274.273-.274.273v1.621H3.11v.634h3.875v1.136h-3.2v.634H9.99c-.227.789-.532 1.53-.894 2.202-2.013-.67-4.161-1.212-5.51-.878-.864.214-1.42.597-1.746.998-1.499 1.84-.424 4.633 2.741 4.633 1.872 0 3.675-1.053 5.072-2.787 2.08 1.008 6.37 2.738 6.387 2.745v.105A2.55 2.55 0 0 1 13.5 16H2.541A2.55 2.55 0 0 1 0 13.437V2.563A2.55 2.55 0 0 1 2.541 0"/>
            <path d="M2.309 9.27c-1.22 1.073-.49 3.034 1.978 3.034 1.434 0 2.868-.925 3.994-2.406-1.602-.789-2.959-1.353-4.425-1.207-.397.04-1.14.217-1.547.58Z"/>
            </svg>`,
      value: payment_gateway.gateway,
      active: payment_gateway.active,
    });
  });

  payment_mode_options.value.push({
    label: "Masaya Points",
    icon: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"></path>
            </svg>`,
    value: "masaya_points",
    active: true,
  });

  // payment_mode_options.value.push({
  //     label: 'Epic Points',
  //     icon: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
  //         <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-2.25-1.313M21 7.5v2.25m0-2.25-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3 2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75 2.25-1.313M12 21.75V19.5m0 2.25-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25"></path>
  //     </svg>`,
  //     value: 'epic_points',
  //     active: true
  // });

  console.log(payment_mode_options.value);
});

const isObject = (value) =>
  value !== null && typeof value === "object" && !Array.isArray(value);

const nextStep = (step) => {
  if (step == 2) {
    let isValid = true;
    guestRooms.value.forEach((room, roomIndex) => {
      room.forEach((guest, guestIndex) => {
        if (guestIndex < 1) {
        }
      });
    });

    if (isValid) {
      console.log("Form submitted successfully!", guestRooms.value);
    } else {
      console.log("Validation errors detected!", validationErrors);
      return;
    }
  }
  if (step == 3 && payment_mode.value == null) {
    toast.add({
      severity: "error",
      summary: "Error",
      detail: "Please select payment method!",
      life: 3000,
    });
    return;
  }
  activeStep.value = step;
};

const saveCustomerInformation = async () => {
  try {
    await axios
      .post("/api/hotels/customer-information", {
        transaction_id: props.transaction.id,
        room_guests:  [
            {
                "full_name": props.auth.name,
                "email": props.auth.email,
                "type": "adult"
            },
        ],
        special_request: special_request.value,
        special_request_option: special_request_option.value,
      })
      .then((res) => {
        // Success - show success message and proceed to next step
        toast.add({
          severity: "success",
          summary: "Success",
          detail: "Customer information saved successfully!",
          life: 3000,
        });
        nextStep(2);
      });
  } catch (error) {
    // Handle errors from the API
    if (error.response) {
      const { status, data } = error.response;
      
      if (status === 400) {
        // Handle timezone validation error (check-in time has passed)
        toast.add({
          severity: "error",
          summary: "Booking No Longer Valid",
          detail: data.message || "This booking is no longer valid as the check-in time has passed. Please make a new booking.",
          life: 5000,
        });
        
        // Optionally redirect to booking page or refresh
        setTimeout(() => {
          window.location.href = "/hotels";
        }, 3000);
        
      } else if (status === 404) {
        // Handle transaction not found error
        toast.add({
          severity: "error",
          summary: "Transaction Not Found",
          detail: data.message || "Transaction not found. Please try again.",
          life: 3000,
        });
      } else {
        // Handle other API errors
        toast.add({
          severity: "error",
          summary: "Error",
          detail: data.message || "An error occurred while saving customer information. Please try again.",
          life: 3000,
        });
      }
    } else {
      // Handle network or other errors
      toast.add({
        severity: "error",
        summary: "Network Error",
        detail: "Unable to connect to the server. Please check your internet connection and try again.",
        life: 3000,
      });
    }
  }
};
const processBooking = async () => {
  try {
    if (agree.value == false) {
      toast.add({
        severity: "error",
        summary: "Error",
        detail: "Please agree to the Terms and Conditions!",
        life: 3000,
      });
      return;
    }

    processing.value = true;

    // Request a checkout session from the Laravel backend
    const response = await axios.post("/api/hotels/process-booking", {
      transaction_id: props.transaction.id,
      payment_details: `${props.hotel.hotelName} - ${props.room_type.type}`,
      room_guests: guestRooms.value,
      payment_mode: payment_mode.value,
      special_request: special_request.value,
      special_request_option: special_request_option.value,
      masaya_points_payment: props.masaya_points_payment,
    });

    if (payment_mode.value == "masaya_points") {
      toast.add({
        severity: "success",
        summary: "Success",
        detail: "Book Successfully!",
        life: 3000,
      });
      window.location.href = "/membership/my-account#bookings";
    } else if (payment_mode.value == "stripe") {
      const sessionId = response.data.session_id;

      // Redirect to Stripe Checkout
      const stripe = await stripePromise;
      const result = await stripe.redirectToCheckout({ sessionId });

      if (result.error) {
        console.error(result.error.message);
      }
    }
  } catch (error) {
    console.error("Error during checkout:", error.message);
    
    // Handle API errors
    if (error.response) {
      const { status, data } = error.response;
      
      if (status === 400 && data.message && data.message.includes("check-in time")) {
        // Handle timezone validation error during booking process
        toast.add({
          severity: "error",
          summary: "Booking No Longer Valid",
          detail: data.message || "This booking is no longer valid as the check-in time has passed. Please make a new booking.",
          life: 5000,
        });
        
        // Redirect to hotels page after showing error
        setTimeout(() => {
          window.location.href = "/hotels";
        }, 3000);
        
      } else {
        // Handle other API errors
        toast.add({
          severity: "error",
          summary: "Booking Error",
          detail: data.message || "An error occurred during the booking process. Please try again.",
          life: 3000,
        });
      }
    } else {
      // Handle network or other errors
      toast.add({
        severity: "error",
        summary: "Network Error",
        detail: "Unable to process your booking. Please check your internet connection and try again.",
        life: 3000,
      });
    }
  } finally {
    processing.value = false;
  }
};

// const processBooking = async () => {
//     if(agree.value == false){
//         toast.add({ severity: 'error', summary: 'Error', detail: 'Please agree to the Terms and Conditions!', life: 3000 });
//         return;
//     }

//     axios.post('/api/hotels/process-booking', {
//         transaction_id: props.transaction.id,
//         payment_details: `${props.hotel.hotelName} - ${props.total_rooms}X ${props.room_type.type}`,
//         room_guests:  guestRooms.value,
//         payment_mode : payment_mode.value
//     }).then(response => {

//         const { data } = response;
//         if(payment_mode.value == 'stripe'){
//             console.log(data)

//             const stripe = await stripePromise;
//             const result = await stripe.redirectToCheckout({ stripeSessionId.value });

//             if (result.error) {
//                 console.error(result.error.message);
//             }

//         } else {
//             // e.submitting_paypal = false;
//             // window.location.href = data.redirect_url;
//         }

//     }).catch(error => {
//         const { response } = error;
//         const { status, data } = response;
//         // e.submitting_stripe = false;
//         // e.submitting_paypal = false;

//         // if (status == 403) {
//         //     e.$toast.add({ severity: 'warn', summary: 'Warning', detail: data.message, life: 3000 });
//         // }
//         // else {
//         //     e.$toast.add({ severity: 'error', summary: 'Error', detail: data.message, life: 3000 })
//         // }
//     });

// }

const selectPaymentMode = (value) => {
  payment_mode.value = value;
};

// Validation Functions
function validateField(roomIndex, guestIndex, field) {
  const guest = guestRooms.value[roomIndex][guestIndex];
  if (field === "full_name") {
    if (!guest.full_name || guest.full_name.trim() === "") {
      setValidationError(
        roomIndex,
        guestIndex,
        field,
        "Full Name is required."
      );
    } else {
      clearValidationError(roomIndex, guestIndex, field);
    }
  } else if (field === "email") {
    if (!guest.email || !isValidEmail(guest.email)) {
      setValidationError(
        roomIndex,
        guestIndex,
        field,
        "A valid email is required."
      );
    } else {
      clearValidationError(roomIndex, guestIndex, field);
    }
  }
}

function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

function setValidationError(roomIndex, guestIndex, field, message) {
  if (!validationErrors[roomIndex]) validationErrors[roomIndex] = {};
  if (!validationErrors[roomIndex][guestIndex])
    validationErrors[roomIndex][guestIndex] = {};
  validationErrors[roomIndex][guestIndex][field] = message;
}

function clearValidationError(roomIndex, guestIndex, field) {
  if (
    validationErrors[roomIndex] &&
    validationErrors[roomIndex][guestIndex] &&
    validationErrors[roomIndex][guestIndex][field]
  ) {
    delete validationErrors[roomIndex][guestIndex][field];
  }
}

function getValidationError(roomIndex, guestIndex, field) {
  return validationErrors[roomIndex]?.[guestIndex]?.[field] || null;
}
</script>
