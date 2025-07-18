<script setup>
import {Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot} from "@headlessui/vue";
import BaseTextArea from "@/Components/Forms/BaseTextArea.vue";
import BaseSwitch from "@/Components/Forms/BaseSwitch.vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import BaseWyswyg from "@/Components/Forms/BaseWyswyg.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import {computed, onMounted, ref, watch} from "vue";
import InputLabel from '@/Components/InputLabel.vue';

const fieldsValue = ref({})
const selectedLabel = ref(null)
const selectedItem = ref([])
const filter = ref({
  non_selected: null,
  selected: null,
  other: null,
})


const emit = defineEmits(['update:modelValue', 'addWidget'])
const props = defineProps({
  modelValue: String,
  selectedWidget: Object,
})

const internalValue = computed({
  set: (val) => {
    emit('update:modelValue', val);
  },
  get: () => props.modelValue,
});

const widgetItemsData = computed(() => props.selectedWidget?.items ?? [])
const labels = computed(() => {
  let data = props.selectedWidget?.items
  if (data.length && Array.isArray(data[1])) {
    return data[1];
  }
  return [];
})


const widgetItems = computed(() => {
  let data = widgetItemsData.value;
  if (data.length && data.length > 1 && Array.isArray(data[0])) {
    data = data[0];
  }

  data = distinct(data);

  if (filter.value.non_selected) {
    const filterValue = filter.value.non_selected.toLowerCase();
    data = data.filter(item => item.title.toLowerCase().includes(filterValue));
  }

  if (filter.value.other) {
    data = data.filter(item => item[filter.value.other['field']] === filter.value.other['value']);
  }


  if (props.selectedWidget?.meta?.filterable && !selectedLabel.value) {
    return [];
  }

  if (props.selectedWidget.value?.meta?.filterable && selectedLabel.value) {
    let label = labels.value.find(item => item.id === selectedLabel.value)
    if (label) {
      data = data.filter(item => item.collection_name === label.value)
    }
  }


  return data.filter(item => !selectedItem.value?.includes(item.id)) ?? []
})

const distinct = (data) => {
  const uniqueIds = new Set();
  return data.filter(item => {
    if (!uniqueIds.has(item.id)) {
      uniqueIds.add(item.id);
      return true;
    }
    return false;
  });
}
const handleSelectItem = (item) => {
  selectedItem.value.push(item);
}
const handleRemoveItem = (index) => {
  selectedItem.value.splice(index, 1);
}
const selectedWidgetItem = computed(() => {
  let data = widgetItemsData.value;
  if (data.length && data.length > 1 && Array.isArray(data[0])) {
    data = data[0];
  }
  data = distinct(data);

  if (filter.value.selected) {
    const filterValue = filter.value.selected.toLowerCase();
    data = data.filter(item => item.title.toLowerCase().includes(filterValue));
  }
  if (props.isEdit) {
    selectedItem.value = props.selectedWidget?.selected_items ?? [];
  }
  return data.filter(item => selectedItem.value?.includes(item.id)) ?? []
})

const list_placeholder = computed(() => {
  let placeholder = 'No item found';
  if (props.selectedWidget?.meta?.filterable && !selectedLabel.value) {
    placeholder = 'Select type first'
  }

  return placeholder;
})
const handleAddWidget = () => {
  let details = null
  details = {
    selected_items: selectedItem.value
  }

  let data = {
    id: props.selectedWidget?.id,
    name: props.selectedWidget?.name,
    path: props.selectedWidget?.path,
    section: props.selectedLabel ?? null,
    ...details,
    items: null,
    fields: null,
    field_value: Object.keys(fieldsValue.value).length ? fieldsValue.value : null,
  }


  // if (props.widgetToEdit === null) {
  //     internalValue.value.push(data)
  // } else {
  //     internalValue.value[props.widgetToEdit] = data;
  // }

  emit('addWidget', data)
  internalValue.value = false
}

watch(() => internalValue.value, (val) => {
  if (val === true) {
    selectedItem.value = props.selectedWidget?.selected_items ?? []
    if (props.selectedWidget?.field_value) {
      fieldsValue.value = {...props.selectedWidget?.field_value};
    }
  }
})


const onSelectOption = (field, type) => {
  if (field.filter ) {
    filter.value.other = {
      field: 'location_type',
      value: type,
    }
  }

}

</script>

<template>
  <TransitionRoot appear :show="internalValue" as="template">
    <Dialog static as="div" @close="()=>null" class="relative z-50 ">
      <TransitionChild
          as="template"
          enter="duration-300 ease-out"
          enter-from="opacity-0"
          enter-to="opacity-100"
          leave="duration-200 ease-in"
          leave-from="opacity-100"
          leave-to="opacity-0"
      >
        <div class="fixed inset-0 bg-black/25"/>
      </TransitionChild>

      <div class="fixed inset-0 overflow-y-auto">
        <div
            class="flex min-h-full items-center justify-center p-4 text-center"
        >
          <TransitionChild
              as="template"
              enter="duration-300 ease-out"
              enter-from="opacity-0 scale-95"
              enter-to="opacity-100 scale-100"
              leave="duration-200 ease-in"
              leave-from="opacity-100 scale-100"
              leave-to="opacity-0 scale-95"
          >
            <DialogPanel
                class="w-full max-w-5xl transform overflow-hidden rounded-2xl bg-white p-6 text-left align-middle shadow-xl transition-all space-y-4"
            >
              <DialogTitle
                  as="div"
                  class="flex items-center justify-between "
              >
                <div>
                  <h3 class="text-2xl font-semibold leading-6 text-primary-700">
                    {{ selectedWidget.name }}</h3>
                  <small class="text-slate-400"> {{ selectedWidget.path }}</small>
                </div>
                <button @click="internalValue = false">
                  <i class="bi bi-x text-xl text-slate-400 hover:text-slate-700"></i>
                </button>
              </DialogTitle>
              <div class="max-h-[45rem] overflow-y-auto pr-2">
                <div v-if="selectedWidget?.meta?.fields" class="space-y-4">
                  <template v-for="field in selectedWidget?.meta?.fields">
                    <BaseInput
                        v-if="field.type === 'text'"
                        v-model="fieldsValue[field.value]"
                        :label="field.label"
                    />
                    <BaseTextArea
                        v-if="field.type === 'textarea'"
                        v-model="fieldsValue[field.value]"
                        :label="field.label"
                    />
                    <div v-if="field.type === 'wyswyg'">
                      <BaseWyswyg
                          v-model="fieldsValue[field.value]"
                          :label="field.label"
                      />
                    </div>
                    <div v-if="field.type === 'boolean'">
                      <BaseSwitch
                          v-model="fieldsValue[field.value]"
                          :label="field.label"
                      />
                    </div>
                    <div class="space-y-2"  v-if="field.type === 'multiple_toggle'">
                      <InputLabel :value="field.label"></InputLabel>
                      <div class="grid grid-cols-4 gap-x-4 border rounded pt-6 px-6 pb-2">
                        <div  v-for="option in field.options" :key="option.value">
                          <BaseSwitch
                              v-model="fieldsValue[option.value]"
                              :label="option.label"
                          />
                        </div>
                      </div>

                    </div>
                    <div v-if="field.type === 'single_select'">
                      <BaseSelect
                          mode="single"
                          searchable
                          @update:model-value="onSelectOption(field,$event)"
                          placeholder="Select Item"
                          v-model="fieldsValue[field.value]"
                          :items="field.options"
                          :label="field.label"
                      />
                    </div>
                    <div v-if="field.type === 'image'">
                      <MediaPicker label="Image" v-model="fieldsValue[field.value]"/>
                    </div>
                  </template>
                </div>
                <div v-if="widgetItemsData.length "
                     class="space-y-4 mt-4 p-4 border-2 border-dashed rounded-lg border-barnet-accent-7/60">
                  <BaseSelect
                      v-if="labels.length"
                      mode="single"
                      searchable
                      placeholder="Select Item"
                      v-model="selectedLabel"
                      :items="labels.map(item=>{
                                            return {
                                              value: item.id,
                                              label: item.title,
                                            }
                                          })"
                      label="Label"/>
                  <div class="grid grid-cols-2 gap-2">
                    <div class="space-y-2">
                      <h2 class="font-semibold leading-6 text-gray-900">
                        Non-selected
                      </h2>
                    </div>
                    <div class="space-y-2">
                      <h2 class="font-semibold leading-6 text-gray-900">
                        Selected
                      </h2>
                    </div>
                  </div>
                  <div class="grid grid-cols-2 gap-2">
                    <div class="space-y-2">
                      <BaseInput
                          v-model="filter.non_selected"
                          placeholder="Search"
                      />
                    </div>
                    <div class="space-y-2">
                      <BaseInput
                          v-model="filter.selected"
                          placeholder="Search"
                      />
                    </div>
                  </div>
                  <div class="grid grid-cols-2 gap-2">
                    <div
                        class="rounded-lg border p-4 font-300 h-[20rem] text-sm overflow-y-auto space-y-2">
                      <div v-if="widgetItems.length" v-for="(item,index) in  widgetItems"
                           @click="handleSelectItem(item.id)"
                           class="px-3 flex justify-between gap-3 items-center group py-2 hover:bg-primary-100 font-400 rounded text-primary-700 cursor-pointer hover:text-primary-900 hover:border-primary-300 border">
                        <div>
                          <div class="font-semibold" v-html="item.title"></div>
                          <div v-if="item.body" class="text-[12px] line-clamp-1"
                               v-html="item.body"></div>
                        </div>
                        <div class="hidden group-hover:flex text-[12px] whitespace-nowrap">
                          Click to add
                        </div>
                      </div>
                      <div v-else
                           class="h-full flex items-center justify-center text-slate-400">
                        <span class="italic">{{ list_placeholder }}</span>
                      </div>
                    </div>
                    <div
                        class="rounded-lg border p-4 font-300 h-[20rem] text-sm overflow-y-auto space-y-2">
                      <div v-if="selectedWidgetItem.length"
                           v-for="(item,index) in selectedWidgetItem"
                           @click="handleRemoveItem(index)"
                           class="px-3 py-2 group flex justify-between gap-3 items-center hover:bg-primary-100 font-400 rounded text-primary-700 cursor-pointer hover:text-primary-900 hover:border-primary-300 border">
                        <div>
                          <div class="font-semibold" v-html="item.title"></div>
                          <div v-if="item.body" class="text-[12px] line-clamp-1"
                               v-html="item.body"></div>
                        </div>
                        <div
                            class="hidden group-hover:flex text-[12px] text-red-500 whitespace-nowrap">
                          Click to remove
                        </div>
                      </div>
                      <div v-else
                           class="h-full flex items-center justify-center text-slate-400">
                        <span class="italic">{{ list_placeholder }}</span>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
              <div class="mt-4 text-right">
                <button
                    type="button"
                    class="inline-flex justify-center rounded-md border border-transparent bg-primary-100  px-8 uppercase py-2 text-sm font-medium text-primary-900 hover:bg-primary-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
                    @click="handleAddWidget"
                >
                  Done
                </button>
              </div>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<style scoped>

</style>
