<template>
    <DataTable
        :value="items"
        size="small"
        scrollable
        scrollHeight="600px"
    >
        <Column
            field="id"
            header="#"
            :pt="{
                headerCell: 'rounded-l-2xl',
                headerContent: 'pl-4',
                bodyCell: 'pl-6'
            }"
        >
        </Column>
        <Column
            field="name"
            header="Name"
        >
        </Column>
        <Column
            field="status"
            header="Status"
            :pt="{
                headerCell: 'rounded-r-2xl',
                headerContent: 'justify-center'
            }"
        >
            <template #body="{ data }">
                <div class="flex justify-center">
                    <div :class="`flex justify-center w-28 py-1 rounded text-sm ${getStatusColor(data.status)}`">{{ data.status }}</div>
                </div>
            </template>
        </Column>
        <Column
            v-if="false"
            :pt="{
                headerCell: 'rounded-r-2xl'
            }"
        >
            <template #body="{ data }">
                <div class="flex justify-end">
                    <Button
                        icon="pi pi-ellipsis-h"
                        size="small"
                        :pt="{
                            root: 'py-1 border-none bg-transparent hover:bg-primary-dark-50 text-primary-dark'
                        }"
                        @click="toggleActions($event, data)"
                    >
                    </Button>
                    <Menu
                        ref="actions"
                        :model="options"
                        popup
                    >
                    </Menu>
                </div>
            </template>
        </Column>
    </DataTable>
</template>

<script setup>
import { computed, onMounted, ref, toValue } from "vue";
import { useConfirm } from "primevue/useconfirm";
import Column from "primevue/column";
import Button from "primevue/button";
import Menu from "primevue/menu";
import DataTable from "primevue/datatable";
import { useModuleManager } from "../API/useModuleManager";

const confirm = useConfirm();
const actions = ref(null);
const selectedItem = ref(null);
const items = computed(() => useModuleManager().modules);
const options = computed(() => {
    let menus = [];

    if (true || can("update-role")) {
        menus.push({
            label: "Edit",
            icon: "pi pi-pencil",
            command: handleEdit,
        });
    }

    if (true || can("delete-role")) {
        menus.push({
            label: "Delete",
            icon: "pi pi-trash",
            command: handleDelete,
        });
    }

    return menus;
});

onMounted(() => {
    console.log(items.value);
});

function handleEdit() {
    editRole(selectedItem);
}

function handleDelete() {
    const name = toValue(selectedItem).name;

    confirm.require({
        message: `Are you sure you want to delete ${name} role?`,
        header: "Confirmation",
        icon: "pi pi-exclamation-triangle",
        rejectLabel: "Cancel",
        acceptLabel: "Delete",
        rejectClass: "p-button-sm !shadow-none bg-transparent !text-zinc-700 hover:!bg-primary-50",
        acceptClass: "p-button-sm p-button-danger bg-red-500 !text-white hover:bg-red-600",
        accept: () => {
            destroyRole(selectedItem);
        },
    });
}

function getStatusColor(status) {
    switch (status) {
        case "Active":
            return "bg-green-500 text-white";
        default:
            return "bg-red-500 text-white";
    }
}

function toggleActions(ev, data) {
    actions.value.toggle(ev);
    selectedItem.value = data;
}
</script>
