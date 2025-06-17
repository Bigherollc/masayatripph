<template>
    <Panel ref="wrapper">
        <template #header>
            <div>
                <span class="mr-3">Menu Name</span>
                <InputText
                    v-model="data.name"
                />
            </div>
        </template>

        <div v-if="hasElements">
            <MenuElementList />
        </div>
        <div v-else class="p-10">
            <div class="p-4 flex flex-col justify-center gap-3">

                <div class="text-sm text-center opacity-75">No Items</div>
            </div>
        </div>

        <Divider />
        <h2 class="my-2 font-semibold">Menu Settings</h2>
        <div class="flex flex-col gap-2">
            <div class="flex">
                <div class="w-1/4">Display Location</div>
                <div class="w-3/4 flex flex-col gap-2">
                    <div
                        v-for="location in menuLocations"
                        class="flex items-center gap-2"
                    >
                        <RadioButton
                            v-model="data.location"
                            :value="location.code"
                        />
                        <label for="menu_position">{{ location.name }}</label>
                    </div>
                </div>
            </div>
            <div class="flex">
                <div class="w-1/4">Status</div>
                <div class="w-3/4">
                    <InputSwitch
                        v-model="data.active"
                    />
                </div>
            </div>
        </div>
        <div class="flex justify-between my-5">
            <Button
                v-if="editing"
                label="Delete"
                class="p-button-sm p-button-text bg-red-500 hover:bg-red-600"
                :loading="deleting"
                @click="onDeleteMenu"
            />
            <Button
                v-else
                label="Cancel"
                class="p-button-sm p-button-text"
                @click="reset"
            />
            <Button
                v-if="editing"
                label="Save Menu"
                size="small"
                :loading="processing"
                @click="onUpdateMenu"
            />
            <Button
                v-else
                label="Create Menu"
                size="small"
                :loading="processing"
                @click="onCreateMenu"
            />
        </div>
    </Panel>
</template>

<script setup>
import { computed, ref, toValue, watch } from "vue";
import { useConfirm } from "primevue/useconfirm";
import { useMenu } from "../API/useMenu";
import { useMenuLocation } from "../API/useMenuLocation";

import MenuElementList from "../Components/MenuElementList.vue";

import Accordion from "primevue/accordion";
import AccordionTab from "primevue/accordiontab";
import Button from "primevue/button";
import Checkbox from "primevue/checkbox";
import Divider from "primevue/divider";
import Dropdown from "primevue/dropdown";
import InputText from "primevue/inputtext";
import InputSwitch from "primevue/inputswitch";
import Listbox from "primevue/listbox";
import Panel from "primevue/panel";
import RadioButton from "primevue/radiobutton";
import TabPanel from "primevue/tabpanel";
import TabView from "primevue/tabview";

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const confirm = useConfirm();
const {
    createMenu,
    updateMenu,
    deleteMenu,
    editMenu,
    clearMenu,
} = useMenu();
const DEFAULT_DATA = {
    name: null,
    location: null,
    active: false,
};
const wrapper = ref(null);
const processing = ref(false);
const deleting = ref(false);
const data = ref({...DEFAULT_DATA});
const menu = computed(() => useMenu().menu);
const menuLocations = computed(() => useMenuLocation().menuLocations);
const elements = computed(() => useMenu().elements);
const hasElements = computed(() => toValue(elements).length > 0);
const editing = computed(() => !!toValue(menu));

watch(editing, () => {
    const activeMenu = toValue(menu);

    data.value = {
        id: activeMenu?.id,
        name: activeMenu?.name,
        location: activeMenu?.location,
        active: activeMenu?.active,
    };
});

watch(menu, () => {
    if (toValue(editing)) {
        const activeMenu = toValue(menu);

        data.value = {
            id: activeMenu?.id,
            name: activeMenu?.name,
            location: activeMenu?.location,
            active: activeMenu?.active,
        };
    }
});

function onCreateMenu() {
    processing.value = true;
    createMenu(data)
        .then(item => editMenu(item))
        .finally(() => processing.value = false);
}

function onUpdateMenu() {
    processing.value = true;
    updateMenu(data)
        .then(item => editMenu(item))
        .finally(() => processing.value = false);
}

function onDeleteMenu() {
    confirm.require({
        message: `Are you sure you want to delete ${data.value.name}?`,
        header: "Confirmation",
        icon: "pi pi-exclamation-triangle",
        rejectLabel: "Cancel",
        acceptLabel: "Delete",
        rejectClass: "p-button-sm !shadow-none border-0 bg-transparent !text-primary-500 hover:!bg-primary-50",
        acceptClass: "p-button-sm p-button-danger bg-red-500 !text-white hover:bg-red-600",
        accept: () => {
            deleting.value = true;
            deleteMenu(data)
                .then(() => reset())
                .finally(() => deleting.value = false);
        },
    });
}

function reset() {
    data.value = {...DEFAULT_DATA};
    clearMenu();
}

defineExpose({
    wrapper,
    reset,
});
</script>
