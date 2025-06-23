<script setup>
defineProps({
    title: String,
    description: String
})
</script>

<template>
<section class="space-y-6 text-white font-100">
    <h2 class="text-barnet-header leading-6 uppercase font-300"> {{title}}</h2>
    <p class="text-barnet-description leading-5 font-200 tracking-tight italic" v-html="description"></p>
</section>
</template>

<style scoped>

</style>
