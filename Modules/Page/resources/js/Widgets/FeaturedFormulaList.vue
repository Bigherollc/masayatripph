<script setup>

import BarnetList from "../Component/Common/BarnetList.vue";
import BarnetButton from "../Component/Common/Form/BarnetButton.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";
const props = defineProps({
    items: Object,
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue.class]" class="p-6 bg-white shadow-lg font-300  text-barnet-description">
        <section class="space-y-2 mt-10">
            <div class="px-6 pt-10">
                <BarnetList :items="items"/>
            </div>
        </section>
    </div>
<!--    <div class="mt-16 text-center">-->
<!--        <BarnetButton class="font-300">-->
<!--            See All Actives-->
<!--        </BarnetButton>-->
<!--    </div>-->
</template>

<style scoped>

</style>
