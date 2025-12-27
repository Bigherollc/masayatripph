<template>
  <div class="sidebar-sticky">
    <div
      class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4"
    >
      <h4>Your Transportation Details</h4>
      <div class="trend-full border-b pb-2 mb-2">
        <div class="row">
          <div class="col-lg-5 col-md-4">
            <div
              id="transportationCarousel"
              class="carousel slide carousel-fade"
              data-bs-ride="carousel"
            >
              <div class="carousel-inner">
                <div
                  v-for="(image, index) in transaction.transportation.details.images"
                  :class="['carousel-item', { active: index == 0 }]"
                  :key="index"
                >
                  <div
                    class="cover-image-main"
                    v-bind:style="{
                      backgroundImage: 'url(' + encodeURI(image.url) + ')',
                      height: '10rem',
                    }"
                  ></div>
                </div>
              </div>
              <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#transportationCarousel"
                data-bs-slide="prev"
              >
                <span
                  class="carousel-control-prev-icon"
                  aria-hidden="true"
                ></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#transportationCarousel"
                data-bs-slide="next"
              >
                <span
                  class="carousel-control-next-icon"
                  aria-hidden="true"
                ></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
          <div class="col-lg-7 col-md-8 ps-0">
            <div class="trend-content position-relative">
              <h5 class="mb-0">
                <a href="/transportation/">{{ transaction.transportation.details.name }}</a>
              </h5>

              <div class="d-flex gap-2 text-dark">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  height="25"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"
                  />
                </svg>
                <small
                  >{{ transaction.transportation.details.city }},
                  {{ transaction.transportation.details.country }}</small
                >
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
    <div
      class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4"
    >
      <h4>{{ translations.non_cancelation }}</h4>

      <div class="mb-1 text-dark custom-font-h2 pb-3">
        {{ translations.non_cancelation_policy }}
      </div>
    </div>

    <!-- Payment Options Component -->
    <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
      <h4>Payment Options</h4>
      <slot name="payment-options"></slot>
    </div>

    <div
      class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4"
    >
      <h4>Your Price Summary</h4>
<!--
      <div class="mb-1 text-dark custom-font-h2 pb-3">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          height="22"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46"
          ></path>
        </svg>
        You can book this using
        <b class="theme">{{ discountedMasayaAmount }} Masaya Points</b>.
      </div> -->

      <table>
        <tbody>
          <tr>
            <td>No. Of Vouchers</td>
            <td class="theme2">{{ totalVoucher }} Voucher</td>
          </tr>
          <tr>
            <td>Unit Price</td>
            <td class="theme2">
              {{ currency }}
              {{ new Intl.NumberFormat().format(transaction.unit_price) }}
            </td>
          </tr>
          <tr>
            <td>Subtotal</td>
            <td class="theme2">
              {{ currency }}
              {{ new Intl.NumberFormat().format(transaction.total_price) }}
            </td>
          </tr>
        </tbody>
        <tfoot class="bg-title">
          <tr>
            <th class="font-weight-bold white">Total</th>
            <th class="font-weight-bold white">
              {{ currency }}
              {{
                new Intl.NumberFormat().format(
                  transaction.total_price - totalDiscount
                )
              }}
            </th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</template>
<script setup>
import { ref, reactive, onMounted, defineProps, watch } from "vue";
import { useToast } from "primevue/usetoast";
import { loadStripe } from "@stripe/stripe-js";
import axios from "axios";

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
  },
  masayaPrice: {
    required: true,
  },
});

const transaction = ref(null);
const masaya_points = ref({
  total_points: 0,
  available_points: 0,
  used_points: 0,
});
const paymentCheckout = ref();
const activeStep = ref(1);
const payment_mode_options = ref([]);
const payment_mode = ref(null);
const special_request = ref(null);
const agree = ref(false);
const guestInfo = ref([]);
const validationErrors = reactive({});
const processing = ref(false);
let stripePromise = null;

const totalVoucher = ref(0);
const totalDiscount = ref(0);

const discountedMasayaAmount = ref(props.masayaPrice);

const onStorageChange = (event) => {
  console.log(event, "event");
  if (
    event.detail.key === "totalDiscount" ||
    event.detail.key === "totalVoucher" ||
    event.detail.key === "discountedMasaya"
  ) {
    updateStateFromLocalStorage();
  }
};

const updateStateFromLocalStorage = () => {
  if (localStorage.getItem("totalDiscount")) {
    totalDiscount.value =
      parseFloat(localStorage.getItem("totalDiscount")) ?? 0;
  }
  if (localStorage.getItem("totalVoucher")) {
    totalVoucher.value = parseFloat(localStorage.getItem("totalVoucher")) ?? 0;
  }
  if (localStorage.getItem("discountedMasaya")) {
    discountedMasayaAmount.value =
      parseInt(localStorage.getItem("discountedMasaya")) ?? 0;
  }
};

onMounted(() => {
  localStorage.removeItem("discountedMasaya");
  localStorage.removeItem("totalDiscount");
  localStorage.removeItem("totalVoucher");

  updateStateFromLocalStorage();
  // Add event listener for storage changes
  window.addEventListener("checkoutUpdated", onStorageChange);
  console.log("Details mounted");
  fetchMasayaPoints();
  fetchTransactionDetails();
  fetchPaymentGateways();
});

const fetchMasayaPoints = async () => {
  try {
    const response = await axios.get("/api/masaya-points");
    masaya_points.value = response.data;
  } catch (error) {
    console.error("Error fetching transaction details:", error);
  }
};

const fetchTransactionDetails = async () => {
  try {
    const response = await axios.get("/api/transportation/transaction/" + props.id);
    transaction.value = response.data.transaction;

    const total_pax =
      transaction.value.transportation.details.quantity *
      transaction.value.transportation.details.pax;
    for (let r = 0; r < transaction.value.total_pax; r++) {
      guestInfo.value.push({
        full_name: null,
        email: null,
      });
    }
  } catch (error) {
    console.error("Error fetching transaction details:", error);
  }
};

const fetchPaymentGateways = async () => {
  try {
    const response = await axios.get("/api/payment-gateways");
    response.data.payment_gateways.forEach((payment_gateway) => {
      if (payment_gateway.gateway == "stripe" && payment_gateway.active) {
        stripePromise = loadStripe(payment_gateway.key);
      }

      payment_mode_options.value.push({
        label: payment_gateway.label,
        icon: payment_gateway.logo,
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
  } catch (error) {
    console.error("Error fetching transaction details:", error);
  }
};

const isObject = (value) =>
  value !== null && typeof value === "object" && !Array.isArray(value);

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
  return validationErrors[guestIndex]?.[field] || null;
}

const selectPaymentMode = (value) => {
  payment_mode.value = value;
};
</script>
