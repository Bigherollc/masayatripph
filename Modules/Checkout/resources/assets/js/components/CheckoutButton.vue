<script setup>
import { init } from '@airwallex/components-sdk';
const options = {
    locale: 'en',
    env: 'prod',
    enabledElements: ['payments'],
};
await init(options);
</script>

<template>
    <div>
        <button id="hpp">Checkout</button>
    </div>
</template>

<style scoped>

</style>
