<template>
    <div class="flex items-center">
        <div class="w-2/12">{{ value.name }}</div>
        <div class="w-1/3">
            <Dropdown
                v-model="selected"
                :options="items"
                option-label="name"
                placeholder="Select a menu"
                class="p-inputtext-sm w-full"
            />
            
        </div>
        <div class="px-3">
            <Button
                icon="pi pi-trash"
                :loading="processing"
                @click="onDelete"
            />
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, toValue, watch } from "vue";
import { useConfirm } from "primevue/useconfirm";
import { useMenu } from "../API/useMenu";
import { useMenuLocation } from "../API/useMenuLocation";

const props = defineProps({
    value: Object,
});
const confirm = useConfirm();
const { deleteMenuLocation } = useMenuLocation();
const processing = ref(false);
const selected = ref();
const menus = computed(() => useMenu().menus);
const items = computed(() => toValue(menus).filter(item => item.location == props.value.code));

watch(selected, () => {
    props.value.menu = toValue(selected);
});

onMounted(() => {
    selected.value = toValue(items).find(item => item.id == props.value.menu_id);
});

function onDelete() {
    console.log(props.value);
    confirm.require({
        message: `Are you sure you want to delete ${props.value.name} menu location?`,
        header: "Confirmation",
        icon: "pi pi-exclamation-triangle",
        rejectLabel: "Cancel",
        acceptLabel: "Delete",
        rejectClass: "p-button-sm shadow-none border-0 bg-transparent !text-primary-500 hover:!bg-primary-50",
        acceptClass: "p-button-sm p-button-danger bg-red-500 !text-white hover:bg-red-600",
        accept: () => {
            deleteMenuLocation(props.value);
        },
    });
}
</script>