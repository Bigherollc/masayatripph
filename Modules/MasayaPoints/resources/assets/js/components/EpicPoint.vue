<script setup>
import { onMounted, ref } from "vue";
import axios from "axios";
import { useState } from "react";

const form = ref({
    points: null,
    member_id: "",
    pin: "",
    otp: ""
});
const [refId,setRefId] = useState(null);
const epicPointDetail = ref(false);
const point_prices = ref([]);
const otpStatus = ref(false);
const loadingOtp = ref(false);
const errorMessage = ref(""); // <-- for validation errors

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
    errorMessage.value = ""; // clear errors
    try {
        const response = await axios.post("/api/masaya-points/send-otp", {
            cid: form.value.member_id,
            pin: form.value.pin
        });

        if (response.data.success) {
            otpStatus.value = true;
            setRefId(response.data.data.response.refId);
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
    errorMessage.value = ""; // clear errors
    try {
        const response = await axios.post("/api/masaya-points/redeempoint", {
            cid: form.value.member_id,
            otp: form.value.otp,
            points: form.value.points.points,
            refId: refId
        });

        if (response.data.success) {
            console.log("Redeem successful", response);
            epicPointDetail.value = false;
            form.value = { points: null, member_id: "", pin: "", otp: "" };
            otpStatus.value = false;
        } else {
            console.log("Redeem Error", response);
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
                <Button class="w-100" label="Exchange Epic Points for Masaya Points" @click="epicPointDetail = true" />
            </div>
        </template>
    </Card>

    <Dialog v-model:visible="epicPointDetail" :closable="false" modal header="Epic Points" :style="{ width: '25rem' }">
        <span class="text-surface-500 dark:text-surface-400 block mb-3">
            Enter your Member ID and PIN to exchange with Epic Points.
        </span>

        <div v-if="errorMessage" class="mb-4 text-red-500 font-medium">
            {{ errorMessage }}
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
