<template>
    <div style="margin-top: 24px">
        <p class="text-dark font-weight-bold">Destination</p>
        <div class="d-flex flex-column gap-4">
            <select v-model="selectedDestination" class="custom-select">
                <option value="" disabled selected>
                    Destination to search...
                </option>
                <option
                    v-for="destination in destinations"
                    :value="destination.country"
                >
                    {{ destination.country }}
                </option>
            </select>
            <Button
                @click="search"
                label="Search"
                icon="pi pi-search"
                :loading="loading"
                :disabled="loading || rooms > 9"
                class="w-50 align-self-center"
                size="large"
                raised
            ></Button>
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { onMounted, ref } from "vue";

const selectedDestination = ref("");
const destinations = ref([]);

onMounted(() => {
    getDestinations();
});

const getDestinations = async () => {
    const response = await axios.get(`/api/public/destinations/all`);
    destinations.value = response.data;
};

const search = () => {
    window.location.href = `/listDestination?destination=${encodeURIComponent(
        selectedDestination.value
    )}`;
};
</script>
