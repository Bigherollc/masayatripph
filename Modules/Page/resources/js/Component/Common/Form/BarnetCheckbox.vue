<script setup>
import {computed} from "vue";

const props = defineProps({
    modelValue:String,
    item:Object,
    value:String,
    dark: Boolean
})




const emit = defineEmits(['update:modelValue']);


const internalValue = computed({
    set: (val) => {
        emit('update:modelValue', val);
    },
    get: () => props.modelValue,
});
</script>

<template>
    <div class="flex items-center mb-3 gap-4">
        <input id="default-checkbox" type="checkbox" v-model="internalValue" :value="item.value"  class="w-4 h-4 text-barnet-primary  border-barnet-neutral-1 rounded focus:ring-transparent focus:ring-offset-0 focus:outline-transparent  dark:focus:ring-blue-600 dark:ring-offset-gray-800  dark:bg-gray-700 dark:border-gray-600">
        <label :class="[{'!text-primary-600': dark}]" for="default-checkbox" class="text-sm font-300 text-white italic dark:text-gray-300">{{item.label}} ({{item.count}})</label>
    </div>
</template>

<style scoped>

</style>
