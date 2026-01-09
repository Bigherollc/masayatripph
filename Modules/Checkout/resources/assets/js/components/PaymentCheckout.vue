<script setup>
import { ref, onMounted, watch, nextTick, computed } from "vue";
import { useConfirm } from "primevue/useconfirm";
import { useToast } from "primevue/usetoast";
import StripeCheckout from "./StripeCheckout.vue";

import axios from "axios";
import { loadAirwallexSDK } from "../utils/airwallexUnifiedLoader";

const confirm = useConfirm();
const toast = useToast();
const loading = ref(false);

// Props
const props = defineProps({
  merchantOrderId: { required: true, type: String },
  transactionId: { required: true, type: String },
  orderId: { required: true, type: String },
  user: { default: {}, required: true, type: Object },
  currency: { default: "PHP", required: true, type: String },
  amount: { default: 0, required: true, type: String },
  masayaAmount: { default: 0, required: true, type: String },
  successUrl: { default: 0, required: true, type: String },
  masayaPointBalance: { default: 0, required: true, type: String },
  userCoupons: { default: {}, required: true, type: Object },
  paymentMethods: { required: true, type: Array },
  masayaPurchaseRatio: { required: true, default: 1.35 },
  membershipDiscount: { default: 0 },
  bookingType: { default: 'hotel', type: String }, // 'hotel', 'tour', 'dining', or 'all'
  translations: { default: () => ({}), type: Object },
});

const coupon = ref();
const discount = ref(0);
const intentData = ref(null);
const coupons = ref([]);
const paymentOption = ref("masaya_point");

// Payment options list
const paymentGatewayOptions = ref();

const activePaymentGateways = () => {
  let activePaymentMethods = props.paymentMethods;
  if (typeof activePaymentMethods === 'string') {
    activePaymentMethods = activePaymentMethods.split(",");
  }

  paymentGatewayOptions.value = activePaymentMethods.map((item) => {
    if (item === "Wallet - Masaya Points") {
      return { label: "Masaya Point", value: "masaya_point" };
    }
    if (item === "E-Payment" || item === "Airwallex") {
      return { label: "E-Payment", value: "airwallex" };
    }
    return {
      label: item,
      value: item.toLowerCase().replace(/\s+/g, "_"),
    };
  });
};

// Event handlers for Airwallex Drop-in
const onReady = (event) => {
  console.log("Drop-in ready:", event.detail);
};

const onSuccess = (event) => {
  console.log(event.detail);
  window.location.href = event.detail.intent.return_url;
};

const onError = (event) => {
  console.error("Payment error:", event.detail);
  // alert(`Error: ${event.detail.message || 'Something went wrong'}`);
};

// Function to create a payment intent
const makePaymentIntent = async () => {
  try {
    const response = await axios.post("/api/v1/checkout/create-intent", {
      amount:
        parseFloat(props.amount.toString()) -
        (parseFloat(discount.value) +
          parseFloat(membershipDiscountAmount.value)),
      currency: props.currency,
      orderId: props.orderId,
      merchantOrderId: props.merchantOrderId,
      transactionId: props.transactionId,
      returnUrl: "/airwallex/checkout/" + props.transactionId,
    });

    intentData.value = response.data;
    console.log(intentData.value, "intentData");
    await attachIntentIdToTransaction(props.transactionId, intentData.value.id);

    await loadDropInElement({
      intent_id: intentData.value.id,
      client_secret: intentData.value.client_secret,
      currency: intentData.value.base_currency,
      mode: intentData.value.mode,
    });
  } catch (error) {
    console.error(
      "Error creating payment intent:",
      error.response?.data || error.message
    );
    toast.add({
      severity: "error",
      summary: "Oops",
      detail: error.response?.data?.message || "Something went wrong. Please check your internet connection.",
      life: 3000,
    });
  }
};
const updatePaymentIntent = async (val) => {
  console.log("update payment intent", val);
  try {
    const updateResponse = await axios.put(
      "/api/v1/checkout/update-intent/" + intentData.value.id,
      {
        id: intentData.value.id,
        amount:
          parseFloat(props.amount.toString()) - parseFloat(discount.value),
        orderId: props.orderId,
        metadata: {
          coupon: JSON.stringify(coupon.value),
        },
        merchantOrderId: props.merchantOrderId,
        returnUrl: "/airwallex/checkout/" + props.transactionId,
      }
    );

    intentData.value = updateResponse.data;

    attachIntentIdToTransaction(props.transactionId, intentData.value.id);

    await loadDropInElement({
      intent_id: intentData.value.id,
      client_secret: intentData.value.client_secret,
      currency: intentData.value.base_currency,
    });
  } catch (error) {
    console.error(
      "Error creating payment intent:",
      error.response?.data || error.message
    );
  }
};
const getUserCoupons = async () => {
  try {
    const params = {};
    if (props.bookingType) {
      params.booking_type = props.bookingType;
    }
    const response = await axios.get("/api/v1/user/coupons", { params });
    coupons.value = response.data;
  } catch (error) {
    console.error(
      "Error fetching user coupons:",
      error.response?.data || error.message
    );
  }
};
const attachIntentIdToTransaction = async (trans_id, intent_id) => {
  try {
    await axios.get("/api/v1/intent/transaction/" + trans_id + "/" + intent_id);
  } catch (error) {
    console.error(
      "Error creating payment intent:",
      error.response?.data || error.message
    );
  }
};

const payWithMasaya = () => {
  loading.value = true;
  confirm.require({
    message: props.translations.are_you_sure_pay_masaya || "Are you sure you want to pay this using masaya points?",
    header: props.translations.confirmation || "Confirmation",
    icon: "pi pi-exclamation-triangle",
    rejectProps: {
      label: props.translations.no || "No",
      severity: "secondary",
      outlined: true,
    },
    acceptProps: {
      label: props.translations.yes || "Yes",
    },
    accept: () => {
      axios
        .post(`/api/v1/pay/${props.transactionId}/masaya-point`, {
          amount: discountedMasayaAmount.value,
        })
        .then((res) => {
          toast.add({
            severity: "success",
            summary: props.translations.confirmed || "Confirmed",
            detail: props.translations.you_have_been_confirmed || "You have been confirmed",
            life: 3000,
          });
          setTimeout(function () {
            window.location.href = `/pay/${props.transactionId}/masaya-point-success`;
            // if (props.successUrl) {
            //   window.location.href = props.successUrl;
            // } else {
            //   window.location.href = `/pay/${props.transactionId}/masaya-point-success`;
            // }
          }, 2000);
        })
        .catch((err) => {
          toast.add({
            severity: "error",
            summary: props.translations.oops || "Oops",
            detail: err.response?.data?.message || (props.translations.something_went_wrong || "Something went wrong. Please check if you have enough points."),
            life: 3000,
          });
        })
        .finally(() => {
          loading.value = false;
        });
    },
    reject: () => {
      loading.value = false;
    },
  });
};

const loadDropInElement = async (data) => {
  try {
    console.log('[PaymentCheckout] Loading Airwallex drop-in with mode:', data.mode);
    const airwallex = await loadAirwallexSDK(data.mode ?? "demo");

    if (!airwallex) {
      throw new Error('Airwallex SDK failed to load');
    }

    console.log('[PaymentCheckout] SDK loaded, creating drop-in element');
    const dropInInstance = await airwallex.createElement("dropIn", {
      intent_id: data.intent_id,
      client_secret: data.client_secret,
      currency: data.currency,
      theme: {
        palette: { primary: "#f614cd" },
      },
    });

    await nextTick();

    console.log('[PaymentCheckout] Mounting drop-in');
    dropInInstance.mount("drop-in");
    dropInInstance.on("ready", onReady);
    dropInInstance.on("success", onSuccess);
    dropInInstance.on("error", onError);
    console.log('[PaymentCheckout] Drop-in mounted successfully');
  } catch (error) {
    console.error("[PaymentCheckout] Error loading drop-in:", error.message);
  }
};

const discountedMasayaAmount = computed(() => {
  const discountDecimal = parseFloat(props.membershipDiscount) / 100;
  let discounted = parseFloat(props.masayaAmount);

  // Apply membership discount
  if (discountDecimal > 0) {
    const discountPoints = discountDecimal * discounted;
    discounted = discounted - discountPoints;
  }

  // Apply coupon discount
  if (coupon.value) {
    let val = coupon.value;
    if (val.type === "percentage") {
      let discountPercentage = (parseFloat(val.value) / 100) * discounted;
      discounted = discounted - discountPercentage;
    } else if (val.type === "fixed") {
      discounted = discounted - parseFloat(val.value);
    }
  }

  return discounted > 0 ? parseFloat(discounted).toFixed() : parseFloat(props.masayaAmount).toFixed();
});

const membershipDiscountAmount = ref(0);
const updateLocalStorage = (key, value) => {
  console.log(key, value);
  localStorage.setItem(key, value);
  const event = new CustomEvent("checkoutUpdated", {
    detail: { key, value },
  });
  window.dispatchEvent(event);
};
watch(coupon, async (val) => {
  let baseAmount = parseFloat(props.amount); // Original amount
  let membershipDiscount = parseFloat(props.membershipDiscount || 0);
  let membershipDiscountValue = (membershipDiscount / 100) * baseAmount;
  let amountAfterMembership = baseAmount - membershipDiscountValue;
  let couponDiscountValue = 0;

  if (val) {
    if (val.type === "percentage") {
      let couponPercentage = parseFloat(val.value || 0);
      couponDiscountValue = (couponPercentage / 100) * baseAmount;
    } else if (val.type === "fixed") {
      couponDiscountValue = parseFloat(val.value || 0);
    }
  }

  // Update the discount value
  discount.value = couponDiscountValue;

  // Update localStorage values
  updateLocalStorage("totalDiscount", discount.value + membershipDiscountValue);
  updateLocalStorage("totalVoucher", val ? 1 : 0);
  updateLocalStorage("discountedMasaya", discountedMasayaAmount.value);

  // Log the values for debugging
  console.log({
    baseAmount,
    membershipDiscount,
    membershipDiscountValue,
    amountAfterMembership,
    couponDiscountValue,
    totalDiscount: discount.value,
    discountedMasaya: discountedMasayaAmount.value,
  });

  // Update payment intent with new values
  await updatePaymentIntent(val);
});

onMounted(async () => {

  membershipDiscountAmount.value =
    parseFloat(props.membershipDiscount / 100) * parseFloat(props.amount);
  console.log(
    membershipDiscountAmount.value,
    "membership.value",
    parseFloat(props.amount).toFixed(2)
  );
  activePaymentGateways();
  await makePaymentIntent();
  await getUserCoupons();
});



console.log("paymentGatewayOptions", paymentGatewayOptions);
const accounting = (amount) => {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: props.currency ?? "USD",
  }).format(amount);
};
</script>

<template>
  <div>
    <Toast />
    <ConfirmDialog></ConfirmDialog>
    <div>
      <Card>
        <template #title>
          <p>{{ translations.payment_options || 'Payment Options' }}</p>
        </template>
        <template #content>
          <template v-for="option in paymentGatewayOptions" :key="option.value">
            <div class="flex items-center gap-2 py-2">
              <RadioButton v-model="paymentOption" name="option" :value="option.value" />
              <label>{{ option.label }}</label>
            </div>
          </template>
        </template>
      </Card>
      <Card v-show="paymentOption !== 'masaya_point'" class="mt-4">
        <template #title>
          <p>{{ translations.apply_coupon || 'Apply Coupon' }}</p>
        </template>
        <template #content>
          <Select :placeholder="translations.select_coupon || 'Select coupon'" :options="coupons" v-model="coupon"
            class="w-full z-5" option-label="name">
            <template #option="slotProps">
              <div class="flex items-center">
                <img style="width: 150px; height: 80px; object-fit: cover" :src="slotProps.option.remote_image_url"
                  alt="coupon" />
                <div class="ml-2">
                  <p>{{ slotProps.option.name }}</p>
                  <p style="
                      font-size: 11pt;
                      white-space: nowrap;
                      overflow: hidden;
                      text-overflow: ellipsis;
                      max-width: 200px;
                    ">
                    {{ slotProps.option.description }}
                  </p>
                </div>
              </div>
            </template>
          </Select>
        </template>
      </Card>
      <Card class="mt-4">
        <template #content>
          <div>
            <div class="flex justify-content-between">
              <p>{{ translations.total || 'Total' }}</p>
              <p>{{ accounting(parseFloat(amount).toFixed(2)) }}</p>
            </div>
            <div class="flex justify-content-between">
              <p>
                {{ translations.discount || 'Discount' }}
                {{
                  coupon?.type === "percentage"
                    ? "(" + parseFloat(coupon?.value).toFixed() + "%)"
                    : ""
                }}
              </p>
              <p>
                {{ accounting(parseFloat(discount).toFixed(2)) }}
              </p>
            </div>
            <div class="flex justify-content-between" v-if="paymentOption !== 'masaya_point'">
              <p>
                {{ translations.membership_discount || 'Membership Discount' }}
                {{ `(${props.membershipDiscount}%)` }}
              </p>
              <p>
                {{ accounting(parseFloat(membershipDiscountAmount).toFixed(2)) }}
              </p>
            </div>
            <hr />
            <div class="flex justify-content-between">
              <p class="font-bold text-lg">{{ translations.grand_total || 'Grand Total' }}</p>
              <p class="font-bold text-lg" v-if="paymentOption !== 'masaya_point'">
                {{
                  accounting(
                    Number(parseFloat(amount).toFixed(2)) -
                    (Number(parseFloat(discount).toFixed(2)) +
                      Number(parseFloat(membershipDiscountAmount).toFixed(2)))
                  )
                }}
              </p>
              <p class="font-bold text-lg" v-if="paymentOption === 'masaya_point'">
                {{
                  accounting(
                    Number(parseFloat(amount).toFixed(2))
                  )
                }}
              </p>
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
                <p>
                  {{ translations.by_proceeding_agreement || "By proceeding with this booking, I agree to Masaya's" }}
                  <a href="" class="tw-text-primary-500">{{ translations.terms_of_use || 'Terms of Use' }}</a> {{
                    translations.and || 'and' }}
                  <a href="" class="tw-text-primary-500">{{ translations.privacy_policy || 'Privacy Policy' }}</a>.
                </p>
              </div>
            </div>
          </template>
        </Card>
      </div>

      <!-- Masaya Point Payment Section -->
      <div v-if="
        paymentOption === 'masaya_point' || paymentOption === 'masaya_points'
      ">
        <Card class="mt-4">
          <template #content>
            <Button :disabled="loading" class="w-full"
              :label="(translations.pay || 'Pay') + ` ${discountedMasayaAmount} ` + (translations.masaya_points || 'Masaya Points')"
              @click="payWithMasaya" />
          </template>
        </Card>
      </div>
      <div v-if="paymentOption === 'stripe'">
        <Card class="mt-4">
          <template #content>
            <StripeCheckout :payment-method="paymentOption" :transaction-id="transactionId" :amount="amount - discount"
              :currency="currency" :user-coupons="userCoupons" />
          </template>
        </Card>
      </div>
    </div>
  </div>
</template>

<style scoped></style>
