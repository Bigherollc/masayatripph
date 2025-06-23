<script setup>
defineProps({
    dark: Boolean
})
</script>

<template>
    <button v-if="!dark" v-bind="$attrs" class="border text-barnet-sm text-white border-white p-2 rounded min-w-[8rem] uppercase italic">
        <slot/>
    </button>
    <button v-else v-bind="$attrs" class="border text-barnet-sm  border-barnet-accent-8 p-2 rounded min-w-[8rem] uppercase italic">
        <slot/>
    </button>
</template>

<style scoped>

</style>
