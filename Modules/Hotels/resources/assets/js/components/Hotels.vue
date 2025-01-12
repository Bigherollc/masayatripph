<template>

</template>

<script setup>
import { ref, computed, onMounted, defineProps } from 'vue';
import axios from 'axios';

const loading = ref(false);
const destination = ref(null);
const dates = ref([]);
const hotels = ref({});

onMounted(() => {
    fetchHotels();
});

const fetchHotels = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/api/hotels', {
      params: {
        destination: destination.value,
        dates: dates.value,
      },
    });
    hotels.value = response.data.hotels;
  } catch (error) {
    console.error('Error fetching hotels:', error);
  } finally {
    loading.value = false;
  }
};

</script>