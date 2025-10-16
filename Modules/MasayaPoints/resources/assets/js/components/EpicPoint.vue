<script setup>
import { onMounted, ref } from "vue";
import axios from "axios";

const form = ref({
    points: null,
    member_id: "",
    pin: "",
    otp: ""
});
const refId = ref("");
const epicPointDetail = ref(false);
const point_prices = ref([]);
const otpStatus = ref(false);
const loadingOtp = ref(false);
const errorMessage = ref(""); // <-- for validation and API errors
const successMessage = ref(""); // <-- for successful actions

const clearMessages = () => {
    errorMessage.value = "";
    successMessage.value = "";
}

const fetchPointsPrices = async () => {
    try {
        const response = await axios.get('/api/masaya-points/prices');
        point_prices.value = response.data.point_prices;
    } catch (error) {
        console.error('Error fetching point_prices:', error);
    }
};

const sendOtp = async () => {
    loadingOtp.value = true;
    clearMessages(); // clear previous messages
    try {
        const response = await axios.post("/api/masaya-points/send-otp", {
            cid: form.value.member_id,
            pin: form.value.pin
        });

        if (response.data.success) {
            otpStatus.value = true;
            refId.value = response.data.data.response.refId;
            successMessage.value = "OTP sent successfully! Please check your registered phone.";
            console.log("OTP sent successfully", response.data);
        } else {
            errorMessage.value = response.data.message || "OTP error";
        }
    } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = "Send OTP request failed";
        }
    } finally {
        loadingOtp.value = false;
    }
};

const redeemPoint = async () => {
    clearMessages(); // clear previous messages
    try {
        const response = await axios.post("/api/masaya-points/redeempoint", {
            cid: form.value.member_id,
            otp: form.value.otp,
            points: form.value.points.points,
            refId: refId.value
        });

        if (response.data.success) {
            successMessage.value = `Successfully redeemed ${form.value.points.points} Epic Points for Masaya Points!`;
            console.log("Redeem successful", response.data.data);
            setTimeout(() => {
                epicPointDetail.value = false;
                form.value = { points: null, member_id: "", pin: "", otp: "" };
                otpStatus.value = false;
                successMessage.value = "";
                refId.value = "";
            }, 3500);

        } else {
            errorMessage.value = response.data.message || "Redeem error";
        }
    } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = "Redeem request failed";
        }
    }
};

onMounted(() => {
    fetchPointsPrices();
});
</script>


<template>
    <Card>
        <template #title>
            <h4>You can exchange Epic points for Masaya points.</h4>
        </template>
        <template #content>
            <label>Select the amount to exchange</label>
            <Select v-model="form.points" optionLabel="points" :options="point_prices" placeholder="Points Selection"
                class="w-100">
                <template #value="slotProps">
                    <div v-if="slotProps.value" class="flex items-center">
                        {{ slotProps.value.points }} points
                        <span v-if="slotProps.value.extra_points_granted_percentage > 0" class="text-success ml-2">
                            (+ {{ slotProps.value?.additional_points }} Extra Points)
                        </span>
                    </div>
                    <span v-else>{{ slotProps.placeholder }}</span>
                </template>
                <template #option="slotProps">
                    <div class="flex items-center">
                        {{ slotProps.option.points }} points
                        <span v-if="slotProps.option.extra_points_granted_percentage > 0" class="text-success ml-2">
                            (+ {{ slotProps.option?.additional_points }} Extra Points)
                        </span>
                    </div>
                </template>
            </Select>

            <div v-if="form.points !== null" class="mt-3 text-right">
                <Button class="w-100" label="Exchange Epic Points for Masaya Points" @click="epicPointDetail = true; clearMessages()" />
            </div>

            <div v-if="successMessage && !epicPointDetail" class="mt-4 p-3 bg-green-100 text-green-700 rounded-md font-medium">
                {{ successMessage }}
            </div>
        </template>
    </Card>

    <Dialog v-model:visible="epicPointDetail" :closable="false" modal header="Epic Points" :style="{ width: '25rem' }">
        <span class="text-surface-500 dark:text-surface-400 block mb-3">
            Enter your Member ID and PIN to exchange with Epic Points.
        </span>

        <div v-if="errorMessage" class="mb-4 p-2 bg-red-100 text-red-700 rounded-md font-medium">
            {{ errorMessage }}
        </div>

        <div v-if="successMessage && otpStatus" class="mb-4 p-2 bg-green-100 text-green-700 rounded-md font-medium">
            {{ successMessage }}
        </div>

        <div class="mb-4">
            <label for="member_id">Member ID</label>
            <InputText id="member_id" v-model="form.member_id" :readonly="otpStatus" autocomplete="off" />
        </div>
        <div class="mb-4">
            <label for="pin">PIN</label>
            <InputText id="pin" v-model="form.pin" :readonly="otpStatus" autocomplete="off" />
        </div>
        <div class="mb-4" v-if="otpStatus">
            <label for="otp">OTP</label>
            <InputText id="otp" v-model="form.otp" autocomplete="off" />
        </div>

        <div>
            <Button v-if="!otpStatus" :loading="loadingOtp" label="Send OTP" class="w-100" @click="sendOtp" />
            <Button v-else label="Redeem" class="w-100" @click="redeemPoint" />
        </div>
    </Dialog>
</template>
