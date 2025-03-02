<template>
    <div class="container my-4 position-relative">
      <div class="row">
        <!-- Left: Restaurant Info -->
        <div class="col-md-3 mb-4">
          <div class="card shadow-sm p-3">
            <img src="https://via.placeholder.com/300" class="card-img-top rounded" alt="Restaurant Image" />
            <div class="card-body">
              <!-- Restaurant Name -->
              <h4 class="fw-bold">Restaurant Name</h4>
              <p class="text-muted">123 Main St, City</p>
              <p class="text-muted">This is a dummy restaurant description.</p>
              <h5 class="fw-bold mt-3">Logged in User: John Doe</h5>
            </div>
          </div>
        </div>
  
        <!-- Right: Voucher Section -->
        <div class="col-md-9">
          <div class="card shadow-sm p-3 mb-4">
            <div class="card-body">
              <!-- Voucher Code Input and Claim Button -->
              <div class="mb-3">
                <label for="voucherCode" class="form-label">Voucher Code</label>
                <div class="d-flex">
                  <InputText type="text" class="form-control me-2" id="voucherCode" v-model="voucherCode" placeholder="Enter voucher code" />
                  <Button class="btn" @click="claimVoucher" :disabled="showScanner">Claim</Button>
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
                <div v-if="qrError" class="text-danger mt-2">{{ qrError }}</div>
                <div v-if="qrSuccess" class="text-success mt-2">{{ qrSuccess }}</div>
              </div>
  
              <!-- QR Code Scanner -->
              <div v-if="showScanner" class="mt-2 text-center">
                <div class="scanner-container">
                  <qrcode-stream @decode="onDecode" @init="onInit" @error="onError"></qrcode-stream>
                </div>
              </div>
            </div>
          </div>
  
          <!-- Claimed Vouchers Section -->
          <div class="card shadow-sm p-3 mb-4">
            <div class="card-body">
              <!-- Summary -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <div class="card text-center shadow-sm stat-card">
                    <div class="card-body">
                      <p class="stat-value">{{ totalVouchers }}</p>
                      <h5 class="stat-label">Total Vouchers Claimed</h5>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="card text-center shadow-sm stat-card">
                    <div class="card-body">
                      <p class="stat-value">{{ totalAmount }}</p>
                      <h5 class="stat-label">Total Discount</h5>
                    </div>
                  </div>
                </div>
              </div>
  
              <!-- Claimed Vouchers -->
              <h5 class="fw-bold mt-3">Claimed Vouchers</h5>
              <ul class="list-group">
                <li v-for="voucher in claimedVouchers" :key="voucher.code" class="list-group-item d-flex justify-content-between align-items-center shadow-sm">
                  <div>
                    <p class="mb-0">{{ voucher.code }}</p>
                    <small class="text-muted">Claimed {{ formatDate(voucher.date) }} {{ formatTime(voucher.date) }}</small>
                  </div>
                  <div class="text-end">
                    <span class="badge bg-primary rounded-pill">{{ voucher.type === 'fixed' ? 'fixed' : `${voucher.value}%` }}</span>
                    <div class="text-muted">{{ voucher.discountedAmount }}</div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

    </div>
  </template>
  
  <script setup>
import { ref, computed, onMounted } from "vue";
import { QrcodeStream } from "vue3-qrcode-reader";
import { InputText, Button } from "primevue";

const voucherCode = ref("");
const qrError = ref("");
const qrSuccess = ref("");
const showScanner = ref(false);
const showModal = ref(false);
const totalBill = ref(0);
const currentVoucher = ref(null);

const claimedVouchers = ref([
  { code: "ABC123", value: "₱100", type: "fixed", discountedAmount: "100", date: new Date().toLocaleString() },
  { code: "XYZ789", value: "20", type: "percentage", discountedAmount: "2000", date: new Date().toLocaleString() },
]);

const validVouchers = [
  { code: "ABC123", value: "100", type: "fixed" },
  { code: "XYZ789", value: "20", type: "percentage" },
  { code: "ROME12B", value: "15", type: "percentage" },
  { code: "STAR24A", value: "50", type: "fixed" },
];

const toggleScanner = () => {
  showScanner.value = !showScanner.value;
  qrError.value = ""; // Clear the error message when toggling the scanner
  qrSuccess.value = ""; // Clear the success message when toggling the scanner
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
};

const onInit = (promise) => {
  promise.catch((error) => {
    qrError.value = error.message;
  });
};

const onError = (error) => {
  qrError.value = error.message;
};

const claimVoucher = () => {
  const voucher = validVouchers.find(v => v.code === voucherCode.value);
  if (!voucher) {
    qrError.value = "Voucher is invalid.";
    qrSuccess.value = "";
    return;
  }
  if (claimedVouchers.value.some(v => v.code === voucherCode.value)) {
    qrError.value = "Voucher has already been claimed.";
    qrSuccess.value = "";
    return;
  }
  if (voucher.type === "percentage") {
    currentVoucher.value = voucher;
    showModal.value = true;
    const modal = new bootstrap.Modal(document.getElementById('voucherModal'));
    document.getElementById('voucherCodeValue').textContent = voucher.code;
    document.getElementById('voucherValuePercentage').textContent = `${voucher.value}%`;
    modal._element.addEventListener('shown.bs.modal', () => { document.getElementById('totalBill').focus() });
    modal.show();
  } else {
    claimedVouchers.value.push({ ...voucher, discountedAmount: voucher.value, date: new Date().toLocaleString() });
    qrSuccess.value = "Voucher successfully claimed.";
    qrError.value = "";
    voucherCode.value = "";
  }
};

const redeemVoucher = () => {
  if (currentVoucher.value) {
    const totalBillValue = document.getElementById('totalBill').value;
    const discountedAmount = (totalBillValue * currentVoucher.value.value / 100);
    claimedVouchers.value.push({ ...currentVoucher.value, discountedAmount: `${discountedAmount}`, date: new Date().toLocaleString() });
    qrSuccess.value = "Voucher successfully claimed.";
    qrError.value = "";
    voucherCode.value = "";
    showModal.value = false;
    totalBill.value = 0;
    currentVoucher.value = null;
    const modal = bootstrap.Modal.getInstance(document.getElementById('voucherModal'));
    modal.hide();
  }
};

onMounted(() => {
  document.getElementById('redeemVoucherButton').addEventListener('click', redeemVoucher);
  document.getElementById('totalBill').addEventListener('input', () => {
    const totalBillValue = parseFloat(document.getElementById('totalBill').value);
    const voucherValue = parseFloat(document.getElementById('voucherValuePercentage').textContent);
    if (!isNaN(totalBillValue) && !isNaN(voucherValue)) {
      const discountedAmount = (totalBillValue * (voucherValue / 100));
      const finalAmount = (totalBillValue - discountedAmount);
      document.getElementById('finalBill').textContent = `${finalAmount}`;
      document.getElementById('discountAmount').textContent = `${discountedAmount}`;
      document.getElementById('bill').textContent = `${totalBillValue}`;
    } else {
      document.getElementById('finalBill').textContent = '';
      document.getElementById('discountAmount').textContent = '';
      document.getElementById('bill').textContent = '';
    }
  });
});

const totalVouchers = computed(() => claimedVouchers.value.length);
const totalAmount = computed(() => {
  return claimedVouchers.value.reduce((total, voucher) => {
    return total + parseFloat(voucher.discountedAmount.replace(/,/g, ""));
  }, 0).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
});

const formatDate = (dateString) => {
  const options = { year: 'numeric', month: 'short', day: 'numeric' };
  return new Date(dateString).toLocaleDateString(undefined, options);
};

const formatTime = (dateString) => {
  const options = { hour: '2-digit', minute: '2-digit' };
  return new Date(dateString).toLocaleTimeString(undefined, options);
};
</script>
  
  <style scoped>
  .scanner-container {
    display: inline-block;
    border: 5px dashed #007bff;
    border-radius: 20px;
    padding: 10px;
    width: 300px;
    height: 300px;
  }
  
  .stat-card {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }
  
  .stat-value {
    font-size: 2.5rem;
    font-weight: bold;
  }
  
  .stat-label {
    font-size: 0.875rem;
    color: #6c757d;
  }

  .list-group-item {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }
  </style>