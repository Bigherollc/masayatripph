<script setup>
import {computed, ref, watch} from 'vue'
import {
    TransitionRoot,
    TransitionChild,
    Dialog,
    DialogPanel,
    DialogTitle,
} from '@headlessui/vue'
import {useForm, usePage} from "@inertiajs/vue3";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import BaseTextArea from "@/Components/Forms/BaseTextArea.vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import BaseWyswyg from "@/Components/Forms/BaseWyswyg.vue";
import BaseSwitch from "@/Components/Forms/BaseSwitch.vue";

const props = defineProps({
    modelValue: Array,
    isEdit: Boolean,
    widgetToEdit: {
        type: [Number, String],
        default: null,
    }
})

const emit = defineEmits(['update:modelValue', 'click-edit'])

const internalValue = computed({
    set: (val) => {
        emit('update:modelValue', val);
    },
    get: () => props.modelValue,
});

const fieldsValue = ref({})
const labels = computed(() => {
    let data = selectedWidget.value?.items
    if (data.length && Array.isArray(data[1])) {
        return data[1];
    }
    return [];
})
const isOpen = ref(false)
const isSelectWidget = ref(false)

const widgets = computed(() => usePage().props.widgets)
const selectedLabel = ref(null)

const closeModal = () => {
    isOpen.value = false;
}

const closeWidgetModal = () => {
    let details = null
    details = {
        selected_items: selectedItem.value
    }

    let data = {
        id: selectedWidget.value?.id,
        name: selectedWidget.value?.name,
        path: selectedWidget.value?.path,
        section: selectedLabel.value ?? null,
        ...details,
        items: null,
        fields: null,
        field_value: Object.keys(fieldsValue.value).length ? fieldsValue.value : null,
    }

    if (props.widgetToEdit === null) {
        internalValue.value.push(data)
    } else {
        internalValue.value[props.widgetToEdit] = data;
    }

    isSelectWidget.value = false;
    isOpen.value = false;
}


const openModal = () => {
    isOpen.value = true
}

const openWidgetModal = () => {
    isSelectWidget.value = true
}
const filter = ref({
    non_selected: null,
    selected: null,
})

const selectedWidget = ref([]);
const nonSelectedItem = ref([])
const selectedItem = ref([])


const handleSelectWidget = async (widget) => {
    if (props.isEdit){
        selectedWidget.value = internalValue.value?.find(item => {
            if (item.section){
                return item.id === widget.id && item.section === widget.section
            }
            return item.id === widget.id
        });
    }else{
        selectedWidget.value = widgets.value?.find(item => {
            if (item.section){
                return item.id === widget.id && item.section === widget.section
            }
            return item.id === widget.id
        });
    }



    if (widget.field_value) {
        fieldsValue.value = widget.field_value;
    }
    let data = selectedWidget.value?.items ?? [];

    if (data.length && data.length > 1 && Array.isArray(data[0])) {
        data = data[0];
    }
    if (widget.section) {
        selectedLabel.value = widget.section
    }
    selectedItem.value = widget.selected_items ?? [];


    if (data?.length || selectedWidget.value?.meta?.fields) {
        openWidgetModal()
    } else {
        closeWidgetModal()
    }

}

const widgetItemsData = computed(() => selectedWidget.value?.items ?? [])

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

const list_placeholder = computed(() => {
    let placeholder = 'No item found';
    if (selectedWidget.value?.meta?.filterable && !selectedLabel.value) {
        placeholder = 'Select type first'
    }

    return placeholder;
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


    if (selectedWidget.value?.meta?.filterable && !selectedLabel.value) {
        return [];
    }

    if (selectedWidget.value?.meta?.filterable && selectedLabel.value) {
        let label = labels.value.find(item => item.id === selectedLabel.value)
        if (label) {
            data = data.filter(item => item.collection_name === label.value)
        }
    }


    return data.filter(item => !selectedItem.value?.includes(item.id)) ?? []
})

watch(() => selectedLabel.value, () => {
    selectedItem.value = [];
})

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
    if (props.isEdit){
        selectedItem.value = selectedWidget?.value?.selected_items ?? [];
    }
    return data.filter(item => selectedItem.value?.includes(item.id)) ?? []
})

const widgetForm = useForm({
    image: null,
})


const handleSelectItem = (item) => {
    selectedItem.value.push(item);
}
const handleRemoveItem = (index) => {
    selectedItem.value.splice(index, 1);
}
const filterQuery = ref(null)
const filteredWidgets = computed(() => {
    if (filterQuery.value) {
        return widgets.value.filter(item =>
            item.name.toLowerCase().includes(filterQuery.value.toLowerCase()));
    }
    return widgets.value

})
</script>

<template>
    <div>
        <button v-if="isEdit" @click="handleSelectWidget(internalValue[widgetToEdit],true)" class="text-primary-400">
            Edit
        </button>
        <button v-else class="btn-action bg-white" @click="openModal"><i class="bi bi-gear mr-2"></i>Add Widget</button>

        <TransitionRoot appear :show="isOpen && !isSelectWidget" as="template">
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
                                    <button @click="closeModal">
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
                                    <!--                                    <div class="absolute h-6 bg-gradient-to-b from-white  from-10% top-0 left-0 w-full"></div>-->
                                    <!--                                    <div class="absolute h-6 bg-gradient-to-t from-white from-10% bottom-0 left-0 w-full"></div>-->
                                </div>

                                <div class="mt-4 text-right">
                                    <button
                                        type="button"
                                        class="inline-flex justify-center rounded-md border border-transparent bg-primary-100 px-4 py-2 text-sm font-medium text-primary-900 hover:bg-primary-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
                                        @click="closeModal"
                                    >
                                        Cancel
                                    </button>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </Dialog>
        </TransitionRoot>

        <TransitionRoot appear :show="isSelectWidget" as="template">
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
                                    <button @click="isSelectWidget = false">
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
                                            <div v-if="field.type === 'single_select'">
                                                <BaseSelect
                                                    mode="single"
                                                    searchable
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
                                        class="inline-flex justify-center rounded-md border border-transparent bg-primary-100 px-4 py-2 text-sm font-medium text-primary-900 hover:bg-primary-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
                                        @click="closeWidgetModal"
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

    </div>
</template>

<style scoped>
.btn-action {
    @apply border rounded py-1 px-3 text-sm font-medium hover:bg-primary-600 hover:text-white
}
</style>
