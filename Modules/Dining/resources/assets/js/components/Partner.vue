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
            <!-- Manual Code Entry Toggle Button -->
            <div class="mb-3 text-center" v-if="!showManualEntry">
              <Button variant="outlined" class="btn btn-outline-secondary" severity="secondary" @click="toggleManualEntry" :disabled="showScanner || applyVoucherIsLoading || redeemVoucherIsLoading">
                <i class="fas fa-keyboard me-2"></i>
                Enter Code Manually
              </Button>
            </div>

            <!-- Voucher Code Input and Apply Button (Hidden by default) -->
            <div class="mb-3" v-if="showManualEntry">
              <div class="text-center mb-3">
                <label for="voucherCode" class="form-label fw-bold">Voucher Code</label>
              </div>
              <div class="d-flex justify-content-center mb-3">
                <InputText type="text" class="form-control w-75" id="voucherCode" v-model="voucherCode" placeholder="Enter voucher code" />
              </div>
              <div class="d-flex justify-content-center gap-4">
                <Button variant="outlined" class="btn btn-sm btn-outline-secondary mr-lg-2" severity="secondary" @click="toggleManualEntry">
                  <i class="fas fa-times me-1"></i>
                  Cancel
                </Button>
                <Button class="btn btn-sm btn-primary" severity="primary" @click="applyVoucherCode" :disabled="showScanner || applyVoucherIsLoading">
                  <span>APPLY CODE</span>
                </Button>
              </div>
            </div>

            <!-- Scan Voucher QR Button and Error Message (Hidden when manual entry is active) -->
            <div class="mt-3 d-flex flex-column align-items-center" v-if="!showManualEntry">
              <Button class="btn btn-primary btn-lg" severity="primary" @click="toggleScanner" :disabled="showScanner || applyVoucherIsLoading || redeemVoucherIsLoading">
                <span v-if="showScanner" class="d-flex align-items-center">
                  Scanning QR...
                  <span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>
                </span>
                <span v-else>
                  <i class="fas fa-qrcode me-2"></i>
                  Scan Voucher QR
                </span>
              </Button>
            </div>

            <!-- Notification Messages (Always visible) -->
            <div class="notification-container mt-2 d-flex align-items-center justify-content-center text-center">
              <div v-if="qrError" class="text-danger">{{ qrError }}</div>
              <div v-if="qrSuccess" class="text-success">{{ qrSuccess }}</div>
            </div>

            <!-- QR Code Scanner (Centered) -->
            <div v-if="showScanner" class="mt-3 d-flex justify-content-center">
              <div class="scanner-container d-flex align-items-center justify-content-center">
                <qrcode-stream 
                  @decode="onDecode" 
                  @init="onInit" 
                  @error="onError"
                  :constraints="cameraConstraints"
                >
                  <div class="text-muted text-center">
                    <i class="fas fa-camera fa-2x mb-2"></i>
                    <p>Initializing camera...</p>
                  </div>
                </qrcode-stream>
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
              <Button variant="outlined" class="btn btn-success btn-lg" @click="redeemVoucher" :disabled="redeemVoucherIsLoading">
                <span>REDEEM</span>
              </Button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";
import { QrcodeStream } from "vue3-qrcode-reader";
import moment from "moment";

const props = defineProps({
  data: Object
});

const voucherCode = ref("");
const qrError = ref("");
const qrSuccess = ref("");
const showScanner = ref(false);
const showManualEntry = ref(false);
const applyVoucherIsLoading = ref(false);
const redeemVoucherIsLoading = ref(false);
const currentVoucher = ref(null);
const address = props.data.restaurant.street_address && props.data.restaurant.city 
  ? `${props.data.restaurant.street_address}, ${props.data.restaurant.city}` 
  : '(not set)';
const cameraConstraints = ref({
  video: {
    facingMode: 'environment',
    focusMode: 'continuous',
    width: { ideal: 1280 },
    height: { ideal: 720 },
    advanced: [
      { focusMode: 'continuous' },
      { focusMode: 'single-shot' },
      { focusDistance: { min: 0.1, max: Infinity } },
      { torch: false }
    ]
  }
});

const toggleManualEntry = () => {
  showManualEntry.value = !showManualEntry.value;
  if (!showManualEntry.value) {
    // Clear form when hiding manual entry
    voucherCode.value = "";
    qrError.value = "";
    qrSuccess.value = "";
    currentVoucher.value = null;
  }
};

const toggleScanner = () => {
  showScanner.value = !showScanner.value;
  qrError.value = "";
  qrSuccess.value = "";
  currentVoucher.value = null;
  voucherCode.value = "";
  if (showScanner.value) {
    setTimeout(() => {
      if (showScanner.value) {
        qrError.value = "QR Scan took too long.";
        showScanner.value = false;
      }
    }, 20000);
  }
};

const onDecode = async (decodedString) => {
  if (decodedString.trim()) {
    voucherCode.value = decodedString.trim();
    showScanner.value = false;
    qrError.value = "";
    
    // Automatically redeem after successful scan
    await applyAndRedeemVoucherCode();
  } else {
    qrError.value = "QR scan failed. Please try again.";
    qrSuccess.value = "";
  }
};

const onInit = async (promise) => {
  try {
    await promise;
    qrError.value = ""; // Clear any previous errors
  } catch (error) {
    console.error('QR Scanner initialization error:', error);
    
    if (error.name === 'NotAllowedError') {
      qrError.value = "Camera access denied. Please allow camera access and try again.";
    } else if (error.name === 'NotFoundError') {
      qrError.value = "No camera found. Please ensure your device has a camera.";
    } else if (error.name === 'NotSupportedError') {
      qrError.value = "Camera not supported in this browser.";
    } else if (error.name === 'NotReadableError') {
      qrError.value = "Camera is already in use by another application.";
    } else if (error.name === 'OverconstrainedError') {
      qrError.value = "Camera constraints not supported.";
    } else {
      qrError.value = `Camera error: ${error.message}`;
    }
    
    showScanner.value = false;
  }
};

const onError = (error) => {
  console.error('QR Scanner error:', error);
  qrError.value = `Scanner error: ${error.message}`;
  showScanner.value = false;
};

const applyAndRedeemVoucherCode = async () => {
  if (!voucherCode.value) {
    qrError.value = "Please enter a valid voucher code.";
    currentVoucher.value = null;
    return;
  }

  applyVoucherIsLoading.value = true;
  try {
    // First, get the voucher details
    const response = await axios.get(`/api/v1/dining/partner/voucher/${voucherCode.value}`);
    const data = response.data;

    if (data.status === 'error') {
      qrError.value = data.message;
      qrSuccess.value = "";
      currentVoucher.value = null;
      return;
    }

    const voucher = data.voucher;
    
    // Check if voucher can be used
    if (voucher.is_fully_used) {
      qrError.value = "This voucher has been fully used.";
      qrSuccess.value = "";
      currentVoucher.value = null;
      return;
    }

    // Set current voucher for display
    currentVoucher.value = {
      id: voucher.id,
      code: voucher.unique_identifier,
      type: voucher.voucher_restaurant.discount_type,
      value: voucher.voucher_restaurant.discount_value,
      currency: "₱",
      expiry_date: voucher.voucher_restaurant.validity_to,
      usage_limit: voucher.usage_limit,
      usage_count: voucher.usage_count,
      remaining_usage: voucher.remaining_usage
    };
    
    // Automatically redeem the voucher
    const redeemResponse = await axios.post(`/api/v1/dining/partner/voucher/${voucher.id}`);
    const redeemData = redeemResponse.data;

    if (redeemData.status === 'success') {
      // Update the current voucher data
      currentVoucher.value.usage_count = redeemData.voucher.usage_count;
      currentVoucher.value.remaining_usage = redeemData.voucher.remaining_usage;
      
      if (redeemData.voucher.is_fully_used) {
        qrSuccess.value = "Voucher redeemed successfully! This voucher is now fully used.";
        // Keep voucher visible for a moment, then clear
        setTimeout(() => {
          currentVoucher.value = null;
          voucherCode.value = "";
        }, 3000);
      } else {
        qrSuccess.value = `Voucher redeemed successfully! ${redeemData.voucher.remaining_usage} uses remaining.`;
        // Clear after showing success
        setTimeout(() => {
          currentVoucher.value = null;
          voucherCode.value = "";
          qrSuccess.value = "";
        }, 3000);
      }
    } else {
      qrError.value = redeemData.message;
    }

  } catch (error) {
    qrError.value = error.response?.data?.message || "An error occurred while processing the voucher.";
    qrSuccess.value = "";
    currentVoucher.value = null;
  } finally {
    applyVoucherIsLoading.value = false;
  }
};

// Keep the original applyVoucherCode for manual entry (without auto-redeem)
const applyVoucherCode = async () => {
  if (!voucherCode.value) {
    qrError.value = "Please enter a valid voucher code.";
    currentVoucher.value = null;
    return;
  }

  applyVoucherIsLoading.value = true;
  try {
    const response = await axios.get(`/api/v1/dining/partner/voucher/${voucherCode.value}`);
    const data = response.data;

    if (data.status === 'error') {
      qrError.value = data.message;
      qrSuccess.value = "";
      currentVoucher.value = null;
      return;
    }

    const voucher = data.voucher;
    
    // Check if voucher can be used
    if (voucher.is_fully_used) {
      qrError.value = "This voucher has been fully used.";
      qrSuccess.value = "";
      currentVoucher.value = null;
      return;
    }

    currentVoucher.value = {
      id: voucher.id,
      code: voucher.unique_identifier,
      type: voucher.voucher_restaurant.discount_type,
      value: voucher.voucher_restaurant.discount_value,
      currency: "₱",
      expiry_date: voucher.voucher_restaurant.validity_to,
      usage_limit: voucher.usage_limit,
      usage_count: voucher.usage_count,
      remaining_usage: voucher.remaining_usage
    };
    
    qrSuccess.value = `Code ${voucher.unique_identifier} applied successfully. ${voucher.remaining_usage} uses remaining.`;
    qrError.value = "";
  } catch (error) {
    qrError.value = error.response?.data?.message || "An error occurred while applying the voucher code.";
    qrSuccess.value = "";
    currentVoucher.value = null;
  } finally {
    applyVoucherIsLoading.value = false;
  }
};

const redeemVoucher = async () => {
  if (!currentVoucher.value) return;

  redeemVoucherIsLoading.value = true;
  try {
    const response = await axios.post(`/api/v1/dining/partner/voucher/${currentVoucher.value.id}`);
    const data = response.data;

    if (data.status === 'success') {
      // Update the current voucher data
      currentVoucher.value.usage_count = data.voucher.usage_count;
      currentVoucher.value.remaining_usage = data.voucher.remaining_usage;
      
      if (data.voucher.is_fully_used) {
        qrSuccess.value = "Voucher used successfully! This voucher is now fully used.";
        currentVoucher.value = null;
      } else {
        qrSuccess.value = `Voucher used successfully! ${data.voucher.remaining_usage} uses remaining.`;
      }
    } else {
      qrError.value = data.message;
    }
  } catch (error) {
    qrError.value = error.response.data.message || "An error occurred while redeeming the voucher.";
  } finally {
    redeemVoucherIsLoading.value = false;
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
  margin: 0 auto; /* Center the scanner container */
}

.notification-container {
  height: 1rem;
}
</style>