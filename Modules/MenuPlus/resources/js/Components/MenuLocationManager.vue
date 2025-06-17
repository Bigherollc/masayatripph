<template>
    <div class="flex gap-12">
        <div class="w-1/5">
            <MenuLocationForm />
        </div>

        <div class="w-2/3 flex flex-col gap-3">
            <div>
                <h3 class="font-bold">Active Menus</h3>
                <small class="text-gray-400">Manage active menus for all display locations here.</small>
                <Divider
                    class="my-2"
                />
            </div>
            <MenuLocation
                v-for="item in items"
                :value="item"
            />
            <div class="flex py-2">
                <div class="w-2/12"></div>
                <div class="w-1/3 flex justify-end">
                    <Button
                        label="Save"
                        size="small"
                        :loading="processing"
                        @click="onSave"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useMenuLocation } from "../API/useMenuLocation";
import MenuLocationForm from "../Components/MenuLocationForm.vue";
import MenuLocation from "../Components/MenuLocation.vue";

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

const { updateActiveMenus } = useMenuLocation();
const processing = ref(false);
const items = computed(() => useMenuLocation().menuLocations);

function onSave() {
    processing.value = true;
    updateActiveMenus(items)
        .finally(() => processing.value = false);
}
</script>
