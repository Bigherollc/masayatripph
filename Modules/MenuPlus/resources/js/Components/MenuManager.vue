<template>
    <div>
        <TabView>
            <TabPanel header="Edit Menus">
                <div class="flex pb-3">
                    <div class="w-1/3 flex items-center">
                        <Dropdown
                            v-model="menu"
                            :options="items"
                            option-label="name"
                            placeholder="Select a menu to edit"
                            class="w-full p-inputtext-sm"
                        >
                        </Dropdown>
                    </div>
                    <div class="w-2/3 text-right">
                        <Button
                            label="Create New Menu"
                            size="small"
                            @click="onCreateNewMenu"
                        />
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="w-1/4">
                        <MenuElementExplorer />
                    </div>
                    <div class="w-3/4">
                        <MenuElementManager
                            ref="manager"
                        />
                    </div>
                </div>
            </TabPanel>
            <TabPanel header="Manage Locations">
                <MenuLocationManager />
            </TabPanel>
            <TabPanel header="Test Panel">
                <MenuWidget v-if="false" location="main-menu" />
                <MenuWidget v-if="false" location="main-menu" base-style="style-2" />
                <div class="relative">
                    <MenuWidget location="top-bar" base-style="menu-style-1" />
                </div>
                <div class="pt-20">
                    <p>This is test menu rendering using the MenuWidget Vue Component and custom css menu style.</p>
                    <p>You can change the menu used in here in the MenuPlus manager by changing the active menu for Top Bar location.</p>
                    <p>Sample usage in vue files:</p>
                    <p class="py-3">
                        {{ `<MenuWidget location="top-bar" base-style="menu-style-1" />` }}
                    </p>
                    <p>This directive will retrieve the current active menu for top-bar location and apply the menu-style-1 to the menu.</p>
                </div>
            </TabPanel>
        </TabView>
    </div>
</template>

<style>
.style-2 {
    display: flex;
}
</style>

<style>
.menu-style-1 {
    --menu-height: 40px;
    box-sizing: border-box;
    position: absolute;
    top: 0;
    left: 0;
    width: 100vw;
}
.menu-style-1 ul {
    list-style: none;
    padding: 16px;
    margin: 0;
}
.menu-style-1 ul li, .menu-style-1 ul li a {
    opacity: 0.8;
    color: #ffffff;
    cursor: pointer;
    transition: 200ms;
    text-decoration: none;
    white-space: nowrap;
    font-weight: 700;
    display: flex;
    gap: 0.75rem;
}
.menu-style-1 ul li:hover, .menu-style-1 ul li a:hover {
    opacity: 1;
}
.menu-style-1 ul li a, .menu-style-1 ul li a a {
    display: flex;
    align-items: center;
    height: 100%;
    width: 100%;
}
.menu-style-1 ul li {
    padding-right: 36px;
}
.menu-style-1 ul li::before {
    content: "";
    width: 0;
    height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 5px solid #FFA500;
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
}
.menu-style-1 ul .link::before {
    padding-right: 0;
    display: none;
}
.menu-style-1 > ul {
    display: flex;
    /*height: var(--menu-height);*/
    align-items: center;
    background-color: #000000;
}
.menu-style-1 > ul li {
    position: relative;
    margin: 0 8px;
}
.menu-style-1 > ul li ul {
    visibility: hidden;
    opacity: 0;
    padding: 0;
    min-width: 160px;
    background-color: #333;
    position: absolute;
    top: calc(var(--menu-height) + 5px);
    left: 50%;
    transform: translateX(-50%);
    transition: 200ms;
    transition-delay: 200ms;
}
.menu-style-1 > ul li ul li {
    margin: 0;
    padding: 8px 16px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    height: 40px;
    padding-right: 40px;
}
.menu-style-1 > ul li ul li::before {
    width: 0;
    height: 0;
    border-top: 5px solid transparent;
    border-bottom: 5px solid transparent;
    border-left: 5px solid #FFA500;
}
.menu-style-1 > ul li ul li ul {
    top: -2%;
    left: 100%;
    transform: translate(0);
}
.menu-style-1 > ul li ul li:hover {
    background-color: #000000;
}
.menu-style-1 > ul li:hover > ul {
    opacity: 1;
    visibility: visible;
    transition-delay: 0ms;
}
</style>

<script setup>
import { computed, ref, toValue, watch } from "vue";
import { useMenu } from "../API/useMenu";
import MenuElementExplorer from "../Components/MenuElementExplorer.vue";
import MenuElementManager from "../Components/MenuElementManager.vue";
import MenuLocationManager from "../Components/MenuLocationManager.vue";
import MenuWidget from "../Components/MenuWidget.vue";
import Button from "primevue/button";
import Checkbox from "primevue/checkbox";
import Dropdown from "primevue/dropdown";
import TabPanel from "primevue/tabpanel";
import TabView from "primevue/tabview";



const {
    editMenu,
    clearMenu,
} = useMenu();
const manager = ref(null);
const menu = ref(null);
const items = computed(() => useMenu().menus);

watch(menu, () => {
    editMenu(menu);
});

function onCreateNewMenu() {
    menu.value = null;
    clearMenu();
    toValue(manager).reset();
}
</script>
