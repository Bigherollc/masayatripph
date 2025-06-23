<script setup>

import {computed, defineProps, ref} from "vue";
import InputLabel from "@/Components/InputLabel.vue";

const props = defineProps({
  modelValue: String,
  id: {
    type: String,
    default: 'name',
  },
  customClass: String,
  removable: Boolean,
  label: String,
  placeholder: String,
  error: String,
  hint: String,
  hidden: Boolean,
  required: Boolean,
  disabled: Boolean,
  autofocus: Boolean,
  type: {
    type: String,
    default: 'text',
  },
});

const emit = defineEmits(['update:modelValue', 'remove']);

const input = ref(null);

const internalValue = computed({
  set: (val) => {
    emit('update:modelValue', val);
  },
  get: () => props.modelValue,
});

</script>

<template>
  <div>
    <InputLabel  :class="[customClass,'mb-1']" v-if="label" for="email" :value="label" :required="required"/>
    <input
        v-model="internalValue"
        :type="type"
        :hidden="hidden"
        :placeholder="placeholder"
        :disabled="disabled"
        :class="['sign-in-input placeholder:text-white/60',{'!border-red-500' : error}]"
    >
    <small v-if="error" class="text-red-500">{{ error }}</small>
    <div v-if="hint">
      <small class="text-barnet-accent-5">{{hint}}</small>
    </div>
  </div>
</template>

<style scoped>
.sign-in-input{
  @apply border-barnet-accent-9 bg-transparent p-3 w-full rounded focus:ring-0 focus:outline-none
}
</style>
