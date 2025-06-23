<script setup>
import {computed, ref} from "vue";
import PageWidgetList from "./PageWidgetList.vue";
import PageWidgetDetails from "./PageWidgetDetails.vue";
import {usePage} from "@inertiajs/vue3";

const widgets = computed(() => usePage().props.widgets)
const isEdit = ref(false)

const emit = defineEmits(['update:modelValue', 'update:rowModelValue',])
const props = defineProps({
    modelValue: Array,
    rowModelValue: Array,
    edit: Boolean,
    selectedWidget: Object,
    widgetIndex: String,

})

const internalValue = computed({
    set: (val) => {
        emit('update:modelValue', val);
    },
    get: () => props.modelValue,
});

const internalRowValue = computed({
    set: (val) => {
        emit('update:rowModelValue', val);
    },
    get: () => props.rowModelValue,
});

const widgetListModal = ref(false)
const widgetDetailModal = ref(false)
const selectedWidget = ref(null)
const openWidgetListModal = () => {
    widgetListModal.value = true
}

const closeWidgetListModal = () => {
    widgetListModal.value = false
}
const handleSelectWidget = (widget) => {
    selectedWidget.value = widget;
    widgetDetailModal.value = true;

    closeWidgetListModal()
}

const handleAddWidget = (data) => {
    if (internalRowValue.value) {
        internalRowValue.value.push(
            {
                title: '',
                background_color: '',
                class: '',
                columns: [{
                    span: 1,
                    widgets: [{...data}],
                }]
            })
    }
    if (isEdit.value) {
        internalValue.value[props.widgetIndex] = data
    } else {
        internalValue.value.push(data);
    }
    widgetDetailModal.value = false;
}

const handleEditWidget = () => {
    isEdit.value = true;
    selectedWidget.value = internalValue.value[props.widgetIndex]

    let widget = widgets.value.find(item => item.id === selectedWidget.value.id)

    selectedWidget.value = {
        ...widget, ...selectedWidget.value,items: widget.items
    };

    widgetDetailModal.value = true;
}
</script>

<template>
    <div>
        <button v-if="edit" @click="handleEditWidget" class="text-primary-400">
            Edit
        </button>
        <button v-else class="btn-action bg-white" @click="openWidgetListModal"><i class="bi bi-gear mr-2"></i>Add
            Widget
        </button>
        <PageWidgetList
            v-model="widgetListModal"
            @select-widget="handleSelectWidget"/>

        <PageWidgetDetails
            @add-widget="handleAddWidget"
            v-model="widgetDetailModal"
            :selected-widget="selectedWidget"/>
    </div>
</template>

<style scoped>
.btn-action {
    @apply border rounded py-1 px-3 text-sm font-medium hover:bg-primary-600 hover:text-white
}
</style>
