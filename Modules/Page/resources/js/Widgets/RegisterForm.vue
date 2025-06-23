<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props =  defineProps({
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
<div v-if="visible" :class="[fieldValue.class]">Register Form</div>
</template>

<style scoped>

</style>
