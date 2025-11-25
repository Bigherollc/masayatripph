<template>
  <div class="sidebar-sticky">
    <div
      class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4"
    >
      <h4>Your Purchase Details</h4>
      <div class="trend-full border-b pb-2 mb-2">
        <div class="row">
          <div class="col-lg-5 col-md-4">
            <div
              id="hotelroomCarousel"
              class="carousel slide carousel-fade"
              data-bs-ride="carousel"
            >
              <div class="carousel-inner">
                <div
                  v-for="(image, index) in restaurant_images"
                  :key="index"
                  :class="['carousel-item', { active: index == 0 }]"
                >
                  <div
                    class="cover-image-main"
                    v-bind:style="{
                      backgroundImage: 'url(' + encodeURI(image.path) + ')',
                      height: '10rem',
                    }"
                  ></div>
                </div>
              </div>
              <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#hotelroomCarousel"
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
                data-bs-target="#hotelroomCarousel"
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
                <a href="/dining/">{{
                  user_voucher.voucher_restaurant.restaurant.name
                }}</a>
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
                  >{{
                    user_voucher.voucher_restaurant.restaurant.street_address
                  }},
                  {{ user_voucher.voucher_restaurant.restaurant.city }}</small
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="trend-check border-b pb-1">
        <div class="row">
          <div class="col">
            <div class="voucher-item">
              <span>{{ user_voucher.voucher_restaurant.name }}</span>
              <span class="discount">
                <strong>{{
                  user_voucher.voucher_restaurant.discount_type === "percentage"
                    ? `${user_voucher.voucher_restaurant.discount_value}% OFF`
                    : `₱${user_voucher.voucher_restaurant.discount_value} OFF`
                }}</strong>
              </span>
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

    <div
      class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4"
    >
      <h4>Your Price Summary</h4>
      <!-- <div class="mb-1 text-dark custom-font-h2 pb-3">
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
          />
        </svg>
        You can buy this using
        <b class="theme">{{ discountedMasayaAmount }} Masaya Points</b>.
      </div> -->

      <table>
        <tbody>
          <tr>
            <td>No. Of Vouchers</td>
            <td class="theme2">
              {{ transaction.user_vouchers.length }} Voucher
            </td>
          </tr>
          <tr>
            <td>Unit Price</td>
            <td class="theme2">
              {{ currency }}
              {{ new Intl.NumberFormat().format(transaction.unitPrice) }}
            </td>
          </tr>
          <!-- <tr>
            <td>Discount</td>
            <td class="theme2">
              {{ currency }}
              {{ formatDiscount(transaction.unitPrice, membershipDiscount) }}
            </td>
          </tr> -->
        </tbody>
        <tfoot class="bg-title">
          <tr>
            <th class="font-weight-bold white">Total</th>
            <th class="font-weight-bold white">
              {{ currency }}
              {{ formatTotal(transaction.unitPrice, 0) }}
            </th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</template>
<script setup>
import {
  ref,
  reactive,
  onMounted,
  defineProps,
  computed,
  onUnmounted,
} from "vue";
import { useToast } from "primevue/usetoast";
import { loadStripe } from "@stripe/stripe-js";
import axios from "axios";

const props = defineProps({
  membershipDiscount: {
    type: String,
    required: true,
  },
  transaction: {
    type: Object,
    required: true,
  },
  user_voucher: {
    type: Object,
    required: true,
  },
  masaya_points: {
    type: Object,
    required: true,
  },
  translations: {
    type: String,
    required: true,
  },
  currency: {
    type: String,
    required: true,
  },
  restaurant: {
    type: Object,
    required: true,
  },
  restaurant_images: {
    type: Object,
    required: true,
  },
});
console.log(props.user_voucher);
  console.log('props-checkoutdetail', props);

const discountedMasayaAmount = computed(() => {
  const discountDecimal = parseFloat(props.membershipDiscount) / 100;
  let discounted = 0;
  if (discountDecimal > 0) {
    const discountPoints = discountDecimal * parseFloat(props.masaya_points);
    discounted = parseFloat(props.masaya_points - discountPoints).toFixed();
  }
//   if (coupon.value) {
//     let val = coupon.value;
//     if (val.type === "percentage") {
//       let discountPercentage =
//         parseInt(val.value) * parseFloat(props.masaya_points);
//       discounted = parseFloat(
//         props.masaya_points - discountPercentage
//       ).toFixed();
//     } else if (val.type === "fixed") {
//       discounted = parseFloat(discounted - val.value).toFixed();
//     }
//   }

  return discounted > 0 ? discounted : parseFloat(props.masaya_points).toFixed();
});

const totalPrice = computed(() => {
  return props.transaction.totalPrice;
});

const totalVoucher = ref(0);
const totalDiscount = ref(0);

const formatDiscount = (unitPrice, membershipDiscount) => {
  if (membershipDiscount == "0") {
    return "0.00";
  }
  const discountValue = unitPrice / Number(membershipDiscount);
  return new Intl.NumberFormat().format(discountValue);
};

const formatTotal = (unitPrice, membershipDiscount) => {
  if (membershipDiscount == "0") {
    return new Intl.NumberFormat().format(unitPrice);
  }
  const totalValue = unitPrice - (unitPrice / Number(membershipDiscount));
  return new Intl.NumberFormat().format(totalValue);
};

const updateStateFromLocalStorage = () => {
  console.log(
    "Updating state from localStorage",
    localStorage.getItem("discountedMasaya")
  );
  if (localStorage.getItem("totalDiscount")) {
    totalDiscount.value =
      parseFloat(localStorage.getItem("totalDiscount")) ?? 0;
  }
  if (localStorage.getItem("totalVoucher")) {
    totalVoucher.value = parseFloat(localStorage.getItem("totalVoucher")) ?? 0;
  }
  if (localStorage.getItem("discountedMasaya")) {
    const discountedMasayaValue = localStorage.getItem("discountedMasaya");
    console.log(
      "Found discountedMasaya in localStorage:",
      discountedMasayaValue
    );
    discountedMasayaAmount.value = parseInt(discountedMasayaValue) ?? 0;
  }
};

const onStorageChange = (event) => {
  console.log("Updating state for key:", event.detail.key);
  updateStateFromLocalStorage();
};

onMounted(() => {
  // Clear any existing values first
  localStorage.removeItem("discountedMasaya");
  localStorage.removeItem("totalDiscount");
  localStorage.removeItem("totalVoucher");

  // Add event listener for when new values are set
  window.addEventListener("checkoutUpdated", onStorageChange);

  // Initial check in case values were set before the event listener
  updateStateFromLocalStorage();

  console.log(
    "Details mounted, current discountedMasayaAmount:",
    discountedMasayaAmount.value
  );
});

// Clean up event listener when component is unmounted
onUnmounted(() => {
  window.removeEventListener("checkoutUpdated", onStorageChange);
});

const processing = ref(false);
</script>

<style scoped>
.voucher-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 15px;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-bottom: 5px;
  background-color: #f0f3f9;
}
</style>
