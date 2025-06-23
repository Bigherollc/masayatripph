<script setup>
import {computed, defineProps, ref} from 'vue';
import InputLabel from "@/Components/InputLabel.vue";
import Multiselect from '@vueform/multiselect'


const props = defineProps({
  modelValue: String | Number,
  id: {
    type: String,
    default: 'name'
  },
  label: String,
  placeholder: String,
  error: String,
  items: Array,
  required: Boolean,
  disabled: Boolean,
  rows: Number,
  mode: String,
  canClear: {
    type: Boolean,
    default: true
  },
  customClass: String,
  autofocus: Boolean,
  closeOnSelect: {
    type: Boolean,
    default: true,
  },
  optionValue: String,
  createOption: Boolean,
  searchable: Boolean,
  type: {
    type: String,
    default: 'text'
  }
});

const labelValue = defineModel('labelValue')
const emit = defineEmits(['update:modelValue']);

const input = ref(null);

const getLabel = (field) =>{
  const itemLabel = props.items.find(item => item.id = internalValue.value)
  return itemLabel ? itemLabel[field] : null;
}

const internalValue = computed({
  set: (val) => {
    if(props.optionValue){
      console.log(getLabel(props.optionValue))
    }
    emit('update:modelValue', val)
  },
  get: () => props.modelValue
});


</script>

<template>
  <div class="pb-4 m-0  w-full" :class="[customClass]">
    <InputLabel :class="[customClass,'mb-1']" v-if="label" for="email" :value="label" :required="required"/>
    <Multiselect
        :placeholder="placeholder"
        :class="{'border-red-500': error}"
        v-model="internalValue"
        :can-clear="canClear"
        :searchable="searchable"
        item-value="label"
        :mode="mode"
        :create-option="createOption"
        :close-on-select="closeOnSelect"
        :options="items"
        :classes="{
                container: 'relative mx-auto w-full flex text-white text-sm items-center justify-end box-border placeholder:text-white/60 cursor-pointer border border-barnet-accent-9 p-1 rounded bg-transparent text-base leading-snug outline-none',
                tag: 'bg-primary-600 text-white text-sm font-semibold py-0.5 pl-2 rounded mr-1 mb-1 flex items-center whitespace-nowrap min-w-0 rtl:pl-0 rtl:pr-2 rtl:mr-0 rtl:ml-1',
                optionSelected: 'text-white bg-primary-500',
                option: 'text-black font-300 px-2 py-3 hover:text-barnet-primary hover:bg-barnet-primary/10',
                optionSelectedPointed: 'text-white bg-primary-500 opacity-90',
            }"
    >
    </Multiselect>
    <span v-if="error?.length" class="text-red-500 text-sm">{{ error }}</span>
  </div>
</template>
<style scoped>
:deep(.multiselect-tags-search,.multiselect-search):focus {
  border: none;
  outline: none;
  box-shadow: none;
}

:deep(.multiselect-wrapper):focus {
  border: none;
  outline: none;
  box-shadow: none;
}

:deep(.multiselect-wrapper input):focus {
  border: none;
  outline: none;
  box-shadow: none;
}

:deep(input) {
  border-radius: 8px !important;
}

:deep(.multiselect-wrapper input) {
  overflow: hidden;
}
</style>
