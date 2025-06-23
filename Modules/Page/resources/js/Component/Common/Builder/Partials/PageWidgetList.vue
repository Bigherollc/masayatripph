<script setup>

import {computed, ref} from "vue";
import {usePage} from "@inertiajs/vue3";
import {Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot} from "@headlessui/vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";

const widgets = computed(() => usePage().props.widgets)
const filterQuery = ref(null)

const emit = defineEmits(['update:filterQuery','update:modelValue','selectWidget'])
const props = defineProps({
    modelValue: String,
})

const internalValue = computed({
    set: (val) => {
        emit('update:modelValue', val);
    },
    get: () => props.modelValue,
});


const filteredWidgets = computed(() => {
    if (filterQuery.value) {
        return widgets.value.filter(item =>
            item.name.toLowerCase().includes(filterQuery.value.toLowerCase()));
    }
    return widgets.value

})

const handleSelectWidget = (widget) => {
  emit('selectWidget',widget)
}
</script>

<template>
    <TransitionRoot appear :show="internalValue" as="template">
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
                            class="w-full max-w-5xl transform overflow-hidden rounded-2xl bg-white p-6 text-left align-middle shadow-xl transition-all space-y-4"
                        >
                            <DialogTitle
                                as="div"
                                class="flex items-center justify-between"
                            >
                                <h3 class="text-lg font-semibold leading-6 text-gray-900">
                                    Select Widget
                                </h3>
                                <button @click="internalValue = false">
                                    <i class="bi bi-x text-xl text-slate-400 hover:text-slate-700"></i>
                                </button>
                            </DialogTitle>
                            <div class=" relative h-[2rem]">
                                <div>
                                    <BaseInput v-model="filterQuery" class="w-full group"
                                               placeholder="Find widget here">
                                        <template #prepend>
                                            <i class="bi bi-search ml-4 text-slate-400"></i>
                                        </template>
                                        <template #append>
                                            <button class="group-hover:block hidden">
                                                <i class="bi bi-x mr-2 text-xl text-slate-400"></i>
                                            </button>
                                        </template>
                                    </BaseInput>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="h-[35rem] overflow-y-auto ">
                                    <div v-if="filteredWidgets.length" class="grid grid-cols-3 gap-4 mt-4">
                                        <div v-for="widget in filteredWidgets"
                                             @click="handleSelectWidget(widget)"
                                             class="border  group rounded-lg overflow-hidden space-y-1 cursor-pointer  text-primary-700 ">
                                            <div class="h-[9rem] bg-primary-600 overflow-hidden relative">
                                                <img
                                                    :src="widget?.meta?.image ??`/assets/images/default_formula.png`"
                                                    class="h-full w-full object-cover group-hover:scale-110">
                                                <div
                                                    class="flex items-end space-x-2  text-white h-[5rem]  p-3 absolute bottom-0 left-0 bg-gradient-to-t w-full from-primary-700">
                                                    <span>{{ widget.name }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="flex items-center justify-center  h-full">
                                        <span class="text-slate-400 text-sm italic">No item found</span>
                                    </div>
                                </div>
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
