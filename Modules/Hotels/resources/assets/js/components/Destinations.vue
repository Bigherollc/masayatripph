<template>
    <div style="margin-top: 24px">
        <p class="fs-5 fw-bold text-dark">Desination Guide</p>
        <div style="display: flex; gap: 24px">
            <select v-model="selectedDestination">
                <option value="" disabled selected>
                    Destination to search...
                </option>
                <option value="indonesia">Indonesia</option>
                <option value="philippines">Philippines</option>
                <option value="singapore">Singapore</option>
            </select>
            <Button
                @click="search"
                label="Search"
                icon="pi pi-search"
                :loading="loading"
                :disabled="loading || rooms > 9"
                class="w-25 align-self-center"
                size="large"
                raised
            ></Button>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";

const selectedDestination = ref("");

const search = () => {
    window.location.href = `/listDestination?destination=${encodeURIComponent(
        selectedDestination.value
    )}`;
};
</script>
