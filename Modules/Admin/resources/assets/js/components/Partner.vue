<template>
    <div class="container my-4 position-relative">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm p-2">
                    <div class="card-body">
                        <h4 class="fw-bold">{{ data.restaurant.name }}</h4>
                        <p class="text-muted">{{ address }}</p>
                        <p class="text-muted">
                            {{ data.restaurant.description }}
                        </p>
                        <hr class="m-0" />
                        <p class="text-muted mt-1">
                            Logged in user:
                            <span class="fw-bold text-dark">
                                {{ data.name }}</span
                            >
                        </p>
                        <a href="/me/logout">Logout</a>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm p-3 mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="voucherCode" class="form-label fw-bold"
                                >Voucher Code</label
                            >
                            <div class="d-flex justify-content-center">
                                <InputText
                                    type="text"
                                    class="form-control w-75 me-2"
                                    id="voucherCode"
                                    v-model="voucherCode"
                                    placeholder="Enter voucher code"
                                />
                                <Button
                                    class="btn"
                                    @click="applyVoucherCode"
                                    :disabled="
                                        showScanner || applyVoucherIsLoading
                                    "
                                >
                                    <span>APPLY CODE</span>
                                </Button>
                            </div>
                        </div>

                        <div class="mt-3 d-flex flex-column align-items-center">
                            <button
                                class="btn btn-primary btn-lg"
                                @click="toggleScanner"
                                :disabled="
                                    showScanner ||
                                    applyVoucherIsLoading ||
                                    redeemVoucherIsLoading
                                "
                            >
                                <span
                                    v-if="showScanner"
                                    class="d-flex align-items-center"
                                >
                                    Scanning QR...
                                    <span
                                        class="spinner-border spinner-border-sm ms-2"
                                        role="status"
                                        aria-hidden="true"
                                    ></span>
                                </span>
                                <span v-else> Scan Voucher QR </span>
                            </button>
                            <div
                                class="notification-container mt-2 d-flex align-items-center justify-content-center text-center"
                            >
                                <div v-if="qrError" class="text-danger">
                                    {{ qrError }}
                                </div>
                                <div v-if="qrSuccess" class="text-success">
                                    {{ qrSuccess }}
                                </div>
                            </div>
                        </div>

                        <div v-if="showScanner" class="mt-2 text-center">
                            <div class="scanner-container">
                                <qrcode-stream
                                    @decode="onDecode"
                                    @init="onInit"
                                    @error="onError"
                                ></qrcode-stream>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm p-3 mb-4" v-if="currentVoucher">
                    <div class="card-body">
                        <p class="fw-bold text-left">Voucher Preview</p>
                        <div
                            class="d-flex flex-row justify-content-between mb-1"
                        >
                            <div>
                                <small class="text-muted">Voucher Code</small>
                                <p class="fs-4 fw-bold text-dark">
                                    {{ currentVoucher.code }}
                                </p>
                            </div>
                            <div>
                                <small class="text-muted">Discount</small>
                                <p class="fs-4 fw-bold">
                                    <span class="badge bg-primary rounded-pill">
                                        {{
                                            currentVoucher.type === "fixed"
                                                ? `${currentVoucher.currency}${currentVoucher.value}`
                                                : `${currentVoucher.value}%`
                                        }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <hr />
                        <div
                            class="d-flex flex-row justify-content-between mb-1"
                        >
                            <small class="text-muted"
                                >Expiry Date:
                                {{
                                    formatDate(currentVoucher.expiry_date)
                                }}</small
                            >
                        </div>
                        <div class="text-center mt-3">
                            <button
                                class="btn btn-success btn-lg"
                                @click="redeemVoucher"
                                :disabled="redeemVoucherIsLoading"
                            >
                                <span>REDEEM</span>
                            </button>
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

// const props = defineProps({
//   data: Object
// });
const props = defineProps({
    data: {
        type: Object,
        default: () => ({ restaurant: {} }),
    },
});
console.log(props.data);
const voucherCode = ref("");
const qrError = ref("");
const qrSuccess = ref("");
const showScanner = ref(false);
const applyVoucherIsLoading = ref(false);
const redeemVoucherIsLoading = ref(false);
const currentVoucher = ref(null);
const address =
    props.data?.restaurant?.street_address && props.data?.restaurant?.city
        ? `${props.data.restaurant.street_address}, ${props.data.restaurant.city}`
        : "(not set)";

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

const onDecode = (decodedString) => {
    if (decodedString.trim()) {
        voucherCode.value = decodedString.trim();
        showScanner.value = false;
        qrError.value = "";
        applyVoucherCode();
    } else {
        qrError.value = "QR scan failed. Please try again.";
        qrSuccess.value = "";
    }
};

const onInit = (promise) => {
    promise.catch((error) => {
        qrError.value = error.message;
    });
};

const onError = (error) => {
    qrError.value = error.message;
};

const applyVoucherCode = async () => {
    if (!voucherCode.value) {
        qrError.value = "Please enter a valid voucher code.";
        currentVoucher.value = null;
        return;
    }

    applyVoucherIsLoading.value = true;
    try {
        const response = await axios.get(
            `/api/v1/dining/partner/voucher/${voucherCode.value}`
        );
        const data = response.data;

        if (data.status === "error") {
            qrError.value = data.message;
            qrSuccess.value = "";
            currentVoucher.value = null;
            return;
        }

        const voucher = data.voucher;
        currentVoucher.value = {
            id: voucher.id,
            code: voucher.unique_identifier,
            type: voucher.voucher_restaurant.discount_type,
            value: voucher.voucher_restaurant.discount_value,
            currency: "₱",
            expiry_date: voucher.voucher_restaurant.validity_to,
        };
        qrSuccess.value = `Code ${voucher.unique_identifier} applied successfully.`;
        qrError.value = "";
    } catch (error) {
        qrError.value =
            error.response.data.message ||
            "An error occurred while applying the voucher code.";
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
        const response = await axios.post(
            `/api/v1/dining/partner/voucher/${currentVoucher.value.id}`
        );
        const data = response.data;

        if (data.status === "error") {
            qrError.value = data.message;
            qrSuccess.value = "";
            return;
        }

        qrSuccess.value = "Voucher successfully redeemed.";
        qrError.value = "";
        currentVoucher.value = null;
        voucherCode.value = "";
    } catch (error) {
        qrError.value =
            error.response.data.message ||
            "An error occurred while redeeming the voucher.";
        qrSuccess.value = "";
    } finally {
        redeemVoucherIsLoading.value = false;
    }
};

const formatDate = (dateString) => moment(dateString).format("MMM DD, YYYY");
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
