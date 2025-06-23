<script setup>
import {computed, onMounted, onUnmounted, ref, watch} from 'vue'
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle,
} from '@headlessui/vue'
import InputLabel from '@/Components/InputLabel.vue'
import AdjustableGrid from "./AdjustableGrid.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import BaseSwitch from "@/Components/Forms/BaseSwitch.vue";
import GradientPicker from "@/Components/ColorPicker/GradientPicker.vue";

const isOpen = ref(false)
const isEdit = ref(false);
const isEditColumn = ref([]);

const props = defineProps({
  modelValue: Array,
  edit: Boolean,
  modelIndex: String,
})

const emit = defineEmits(['update:modelValue'])

const internalValue = computed({
  set: (val) => {
    emit('update:modelValue', val);
  },
  get: () => props.modelValue,
})

function closeModal() {
  isOpen.value = false
}

function openModal() {
  isOpen.value = true
}

const columns = ref(2);
const grid = ref(null);
const form = ref({
      title: null,
      background_color: null,
      class: null,
      title_visible: false,
    }
)
const handleAddRow = () => {
  if (isEdit.value) {
    let newGrid = mergeGrid(isEditColumn.value,grid.value);
    if(grid.value.length < isEditColumn.value.length){
      newGrid = grid.value;
    }
    internalValue.value[props.modelIndex] = {...form.value, columns: newGrid};
  } else {
    internalValue.value?.push({...form.value, columns: grid.value})
  }
  isEdit.value = false;
  closeModal();
}
const mergeGrid = (arr1, arr2) => {
  const result = [...arr1];
  const extraItems = arr2.slice(arr1.length);
  return result.concat(extraItems);
};

const handleEditRow = () => {
  isEdit.value = true;
  let data = internalValue.value[props.modelIndex]
  if (data) {
    form.value.title = data.title;
    form.value.background_color = data.background_color;
    form.value.title_visible = data.title_visible;
    form.value.class = data.class;
    grid.value = data.columns;
    isEditColumn.value = data.columns;
    columns.value = data.columns?.length ?? 2;

  }
  isOpen.value = true;
}

watch(()=>isOpen.value,(val)=>{
  if(!val){
    grid.value = null;
  }
})
</script>

<template>
  <div>
    <button v-if="edit" @click="handleEditRow"
            class="bg-white border shadow-lg text-primary-700 h-8 aspect-square rounded-full">
      <i class="fa fa-pencil" title="Edit"></i>
    </button>
    <button v-else class="btn-action" @click="openModal"><i class="bi bi-border-all mr-2"></i>Add Row</button>


    <TransitionRoot appear :show="isOpen" as="template">
      <Dialog static as="div" @close="()=>null" class="relative z-50">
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
                  class="w-full max-w-7xl transform overflow-hidden rounded-2xl bg-white p-6 text-left align-middle shadow-xl transition-all space-y-4"
              >
                <DialogTitle
                    as="div"
                    class="flex items-center justify-between"
                >
                  <h3 class="text-lg font-semibold leading-6 text-gray-900">
                    New Row
                  </h3>
                  <button @click="closeModal">
                    <i class="bi bi-x text-xl text-slate-400 hover:text-slate-700"></i>
                  </button>
                </DialogTitle>
                <div class="space-y-4">
                  <div class="">
                    <div class="grid grid-cols-2 gap-4 space-y-4">
                      <div>
                        <BaseSwitch
                            v-model="form.title_visible"
                            label="Show Title"
                        />
                        <BaseInput
                            v-model="form.title"
                            label="Title"
                        />
                        <BaseInput
                            v-model="form.class"
                            label="Class"
                        />
                        <div class="space-y-2">
                          <InputLabel value="Columns"/>
                          <div class="border-2 border-barnet-accent-5 border-dashed rounded-lg">
                            <div class="bg-barnet-primary/10 p-4 rounded flex  gap-4">
                              <div class="flex items-center gap-2">
                                <InputLabel value="Column Count"/>
                                <input v-model="columns" :min="2" :max="5" type="number"
                                       class="focus:outline-none focus:ring-0 border border-slate-400 rounded w-20">
                              </div>

                            </div>
                            <div class="bg-barnet-primary/10 p-4 rounded col-span-3 space-y-2">
                              <AdjustableGrid v-model="grid" :grid-columns="columns"/>
                              <div>
                                <i class="font-200 text-sm">
                                  <span class="text-red-500">*</span> Drag or highlight a column to adjust its
                                  span.
                                </i>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div>
                        <InputLabel value="Background Color"/>
                        <GradientPicker small v-model="form.background_color"/>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="mt-4 text-right">
                  <button
                      type="button"
                      class="inline-flex px-8 uppercase justify-center rounded-md border border-transparent bg-primary-100  py-2 text-sm font-medium text-primary-900 hover:bg-primary-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
                      @click="handleAddRow"
                  >
                    {{isEdit ? 'Update' : 'Insert'}}
                  </button>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>

  </div>
</template>

<style scoped>
.btn-action {
  @apply border rounded py-1 px-3 text-sm font-medium hover:bg-primary-600 hover:text-white
}

.flex {
  display: flex;
}

.cursor-col-resize {
  cursor: col-resize;
}

</style>
