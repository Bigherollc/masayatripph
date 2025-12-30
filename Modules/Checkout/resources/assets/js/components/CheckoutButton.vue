<script setup>
import { onMounted } from 'vue';
import { loadAirwallexSDK } from "../../../../../resources/js/utils/airwallexUnifiedLoader";

onMounted(async () => {
  try {
    console.log('[CheckoutButton] Initializing Airwallex');
    await loadAirwallexSDK('prod');
    console.log('[CheckoutButton] Airwallex ready');
  } catch (error) {
    console.error('[CheckoutButton] Failed to initialize Airwallex:', error.message);
  }
});
</script>

<template>
    <div>
        <button id="hpp">Checkout</button>
    </div>
</template>

<style scoped>

</style>
