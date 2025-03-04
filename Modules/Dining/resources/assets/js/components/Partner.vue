<template>
  <div class="container my-4 position-relative">
    <div class="row">
      <!-- Left: Restaurant Info -->
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-2">
          <div class="card-body">
            <!-- Restaurant Name -->
            <h4 class="fw-bold">{{ data.restaurant.name }}</h4>
            <p class="text-muted">{{ address }}</p>
            <p class="text-muted">{{ data.restaurant.description }}</p>
            <hr class="m-0">
            <p class="text-muted mt-1">Logged in user: <span class="fw-bold text-dark"> {{ data.name }}</span></p>
            <a href='/me/logout'>Logout</a>
          </div>
        </div>
      </div>

      <!-- Right: Voucher Section -->
      <div class="col-md-8">
        <div class="card shadow-sm p-3 mb-4">
          <div class="card-body">
            <!-- Voucher Code Input and Apply Button -->
            <div class="mb-3">
              <label for="voucherCode" class="form-label fw-bold">Voucher Code</label>
              <div class="d-flex justify-content-center">
                <InputText type="text" class="form-control w-75 me-2" id="voucherCode" v-model="voucherCode" placeholder="Enter voucher code" />
                <Button class="btn" @click="applyVoucherCode" :disabled="showScanner">APPLY CODE</Button>
              </div>
            </div>

            <!-- Scan Voucher QR Button and Error Message -->
            <div class="mt-3 d-flex flex-column align-items-center">
              <button class="btn btn-primary btn-lg" @click="toggleScanner" :disabled="showScanner">
                <span v-if="showScanner" class="d-flex align-items-center">
                  Scanning QR...
                  <span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>
                </span>
                <span v-else>
                  Scan Voucher QR
                </span>
              </button>
              <div class="notification-container mt-2 d-flex align-items-center justify-content-center">
                <div v-if="qrError" class="text-danger">{{ qrError }}</div>
                <div v-if="qrSuccess" class="text-success">{{ qrSuccess }}</div>

              </div>
            </div>

            <!-- QR Code Scanner -->
            <div v-if="showScanner" class="mt-2 text-center">
              <div class="scanner-container">
                <qrcode-stream @decode="onDecode" @init="onInit" @error="onError"></qrcode-stream>
              </div>
            </div>
          </div>
        </div>

        <!-- Voucher Preview Section -->
        <div class="card shadow-sm p-3 mb-4" v-if="currentVoucher">
          <div class="card-body">
            <p class="fw-bold text-left">Voucher Preview</p>
            <div class="d-flex flex-row justify-content-between mb-1">
              <div>
                <small class="text-muted">Voucher Code</small>
                <p class="fs-4 fw-bold text-dark">{{ currentVoucher.code }}</p>
              </div>
              <div>
                <small class="text-muted">Discount</small>
                <p class="fs-4 fw-bold">
                  <span class="badge bg-primary rounded-pill">
                    {{ currentVoucher.type === 'fixed' ? `${currentVoucher.currency}${currentVoucher.value}` : `${currentVoucher.value}%` }}
                  </span>
                </p>
              </div>
            </div>
            <hr>
            <div class="d-flex flex-row justify-content-between mb-1">
              <small class="text-muted">Expiry Date: {{ formatDate(currentVoucher.expiry_date) }}</small>
            </div>
            <div class="text-center mt-3">
              <button class="btn btn-success btn-lg" @click="redeemVoucher">REDEEM</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { QrcodeStream } from "vue3-qrcode-reader";
import moment from "moment";

const props = defineProps({
  data: Object
});

const voucherCode = ref("");
const qrError = ref("");
const qrSuccess = ref("");
const showScanner = ref(false);
const currentVoucher = ref(null);
const claimedVouchers = ref([]);
const validVouchers = [
  { code: "ABC123", value: "100", currency: "$", type: "fixed", expiry_date: "2025-06-31" },
  { code: "XYZ789", value: "20", currency: null, type: "percentage", expiry_date: "2025-12-31" },
  { code: "ROME12B", value: "15", currency: null, type: "percentage", expiry_date: "2025-12-31" },
  { code: "STAR24A", value: "50", type: "$", expiry_date: "2025-12-31" },
  { code: "VIKek24sDx", value: "3000", currency: "₱", type: "fixed", expiry_date: "2025-06-15" },
  { code: "BIS72sfYx", value: "50", currency: null, type: "percentage", expiry_date: "2025-08-21" },
];

const address = props.data.restaurant.street_address && props.data.restaurant.city 
  ? `${props.data.restaurant.street_address}, ${props.data.restaurant.city}` 
  : '(not set)';

const toggleScanner = () => {
  showScanner.value = !showScanner.value;
  qrError.value = ""; // Clear the error message when toggling the scanner
  qrSuccess.value = ""; // Clear the success message when toggling the scanner
  currentVoucher.value = null; // Clear the voucher preview when toggling the scanner
  voucherCode.value = ""; // Clear the voucher code input when toggling the scanner
  if (showScanner.value) {
    setTimeout(() => {
      if (showScanner.value) {
        qrError.value = "QR Scan took too long.";
        showScanner.value = false;
      }
    }, 20000); // 30 seconds timeout (3 times the current duration)
  }
};

const onDecode = (decodedString) => {
  voucherCode.value = decodedString;
  qrSuccess.value = "QR scan successful";
  showScanner.value = false;
  qrError.value = "";
  applyVoucherCode(); // Automatically apply the voucher code
};

const onInit = (promise) => {
  promise.catch((error) => {
    qrError.value = error.message;
  });
};

const onError = (error) => {
  qrError.value = error.message;
};

const applyVoucherCode = () => {
  const voucher = validVouchers.find(v => v.code === voucherCode.value.trim());
  if (!voucher) {
    qrError.value = "Voucher is invalid.";
    qrSuccess.value = "";
    return;
  }
  if (claimedVouchers.value.some(v => v.code === voucherCode.value)) {
    qrError.value = "Voucher has already been redeemed.";
    qrSuccess.value = "";
    return;
  }
  currentVoucher.value = voucher;
  qrSuccess.value = `Code ${voucher.code} applied successfully.`;
  qrError.value = "";
};

const redeemVoucher = () => {
  if (currentVoucher.value) {
    claimedVouchers.value.push({ ...currentVoucher.value, date: new Date().toLocaleString() });
    qrSuccess.value = "Voucher successfully redeemed.";
    qrError.value = "";
    voucherCode.value = "";
    currentVoucher.value = null;
  }
};

const formatDate = (dateString) => moment(dateString).format('MMM DD, YYYY');

</script>

<style scoped>
.scanner-container {
  display: inline-block;
  border: 5px dashed #007bff;
  border-radius: 20px;
  padding: 10px;
  width: 275px;
  height: 275px;
}

.notification-container {
  height: 1rem;
}
</style>