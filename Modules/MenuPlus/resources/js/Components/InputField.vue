<template>
    <div class="input-field">
        <label class="block text-sm font-medium">{{ label }}</label>
        <slot></slot>
    </div>
</template>

<script setup>
defineProps({
    label: String
});
</script>

<style scoped>
.input-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
</style>
