<template>
    <Accordion
        :pt="{
            accordiontab: {
                headerAction: options => ({
                    class: {
                        'text-primary-600': options.context.active,
                    },
                }),
                headerTitle: 'font-semibold',
            },
        }"
    >
        <AccordionTab
            header="Pages"
            :pt="{
                content: 'px-0'
            }"
        >
            <div v-if="pages.length > 0">
                <div>
                    <TabView>
                        <TabPanel
                            header="Most Recent"
                            :pt="{
                                headerAction: 'text-sm p-2',
                            }"
                        >

                        </TabPanel>
                        <TabPanel
                            header="View All"
                            :pt="{
                                headerAction: 'text-sm p-2',
                            }"
                        >
                            <div v-for="item in pages" class="flex gap-2">
                                <Checkbox
                                    v-model="item.selected"
                                    :binary="true"
                                />
                                <span>{{ item.title }}</span>
                            </div>
                            <div class="mt-3 flex justify-between items-center">
                                <div class="flex gap-2">
                                    <Checkbox
                                        v-model="selectAllPages"
                                        :binary="true"
                                    />
                                    <span>Select All</span>
                                </div>
                                <Button
                                    label="Add to menu"
                                    @click="onAddPage"
                                >
                                </Button>
                            </div>
                        </TabPanel>
                        <TabPanel
                            header="Search"
                            :pt="{
                                headerAction: 'text-sm p-2',
                            }"
                        >
                            <InputText
                                class="p-inputtext-sm w-full"
                            />
                        </TabPanel>
                    </TabView>
                </div>
                <Listbox
                    v-if="false"
                    v-model="selectedPages"
                    :options="pages"
                    optionLabel="title"
                    listStyle="max-height:250px"
                    multiple
                    :pt="{
                        item: options => {
                            if (options.context.selected) {
                                return 'bg-primary-50 text-primary-600';
                            }
                        },
                    }"
                >
                </Listbox>
                <div v-if="false" class="mt-3 text-right">
                    <Button
                        label="Add to menu"
                        @click="onAddPage"
                    >
                    </Button>
                </div>
            </div>
            <div v-else class="p-4 flex flex-col justify-center gap-3">
                <font-awesome-icon
                    :icon="['fas', 'rectangle-list']"
                    class="text-3xl text-primary-600"
                />
                <div class="text-xs text-center opacity-75">No Pages</div>
            </div>
        </AccordionTab>
        <AccordionTab header="Custom Links">
            <div class="flex flex-col gap-3">
                <InputField
                    label="URL"
                    class="text-sm"
                >
                    <InputText
                        v-model="link.url"
                        class="w-full"
                        placeholder="https://"
                    />
                </InputField>
                <InputField
                    label="Link Text"
                    class="text-sm"
                >
                    <InputText
                        v-model="link.label"
                        class="w-full"
                    />
                </InputField>
                <div class="text-right">
                    <Button
                        label="Add to menu"
                        class="p-button-sm"
                        @click="onAddLink"
                    />
                </div>
            </div>
        </AccordionTab>
        <AccordionTab
            header="Posts"
            :pt="{
                content: 'px-0',
            }"
        >
            <div v-if="posts.length > 0">
                <div>
                    <TabView>
                        <TabPanel
                            header="Most Recent"
                            :pt="{
                                headerAction: 'text-sm p-2',
                            }"
                        >

                        </TabPanel>
                        <TabPanel
                            header="View All"
                            :pt="{
                                headerAction: 'text-sm p-2',
                            }"
                        >
                            <div v-for="item in posts" class="flex gap-2">
                                <Checkbox
                                    v-model="item.selected"
                                    :binary="true"
                                />
                                <span>{{ item.title }}</span>
                            </div>
                            <div class="mt-3 flex justify-between items-center">
                                <div class="flex gap-2">
                                    <Checkbox
                                        v-model="selectAllPosts"
                                        :binary="true"
                                    />
                                    <span>Select All</span>
                                </div>
                                <Button
                                    label="Add to menu"
                                    @click="onAddPost"
                                >
                                </Button>
                            </div>
                        </TabPanel>
                        <TabPanel
                            header="Search"
                            :pt="{
                                headerAction: 'text-sm p-2',
                            }"
                        >
                            <InputText
                                class="p-inputtext-sm w-full"
                            />
                        </TabPanel>
                    </TabView>
                </div>
                <Listbox
                    v-if="false"
                    v-model="selectedPosts"
                    :options="posts"
                    optionLabel="title"
                    listStyle="max-height:250px"
                    multiple
                    :pt="{
                        item: options => {
                            if (options.context.selected) {
                                return 'bg-primary-50 text-primary-600';
                            }
                        },
                    }"
                >
                </Listbox>
                <div v-if="false" class="mt-3 text-right">
                    <Button
                        label="Add to menu"
                        @click="onAddPost"
                    >
                    </Button>
                </div>
            </div>
            <div v-else class="p-4 flex flex-col justify-center gap-3">
                <font-awesome-icon
                    :icon="['fas', 'rectangle-list']"
                    class="text-3xl text-primary-600"
                />
                <div class="text-xs text-center opacity-75">No Posts</div>
            </div>
        </AccordionTab>
    </Accordion>
</template>

<script setup>
import { computed, ref, toValue, watch } from "vue";
import { useMenu } from "../API/useMenu";

import InputField from "../Components/InputField.vue";

import Accordion from "primevue/accordion";
import AccordionTab from "primevue/accordiontab";
import Button from "primevue/button";
import Checkbox from "primevue/checkbox";
import Dropdown from "primevue/dropdown";
import InputText from "primevue/inputtext";
import Listbox from "primevue/listbox";
import TabPanel from "primevue/tabpanel";
import TabView from "primevue/tabview";

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';


const DEFAULT_LINK_DATA = {
    url: null,
    label: null,
    type: "link",
    depth: 0,
};

const {
    addMenuElement,
    addMenuElements,
} = useMenu();
const link = ref({...DEFAULT_LINK_DATA});
const selectedPagesx = ref(null);
const selectedPostss = ref(null);
const selectAllPages = ref(false);
const selectAllPosts = ref(false);
const pagesx = computed(() => useMenu().pages.map(item => ({ ...item, element_id: item.id, label: item.title, depth: 0, type: "page", selected: false})));
const postsx = computed(() => useMenu().posts.map(item => ({ ...item, element_id: item.id, label: item.title, depth: 0, type: "post" })));
const pages = ref(useMenu().pages.map(item => ({ ...item, element_id: item.id, label: item.title, depth: 0, type: "page", selected: false})));
const posts = ref(useMenu().posts.map(item => ({ ...item, element_id: item.id, label: item.title, depth: 0, type: "post", selected: false })));
const selectedPages = computed(() => toValue(pages).filter(item => item.selected));
const selectedPosts = computed(() => toValue(posts).filter(item => item.selected));

watch(selectAllPages, nValue => {
    pages.value = toValue(pages).map(item => ({ ...item, selected: nValue }));
});

watch(selectAllPosts, nValue => {
    posts.value = toValue(posts).map(item => ({ ...item, selected: nValue }));
});

function onAddLink() {
    addMenuElement(link);
    resetLinkForm();
}

function onAddPage() {
    addMenuElements(selectedPages);
    pages.value = toValue(pages).map(item => ({ ...item, selected: false }));
    selectAllPages.value = false;
}

function onAddPost() {
    addMenuElements(selectedPosts);
    posts.value = toValue(posts).map(item => ({ ...item, selected: false }));
    selectAllPosts.value = false;
}

function resetLinkForm() {
    link.value = {...DEFAULT_LINK_DATA};
}
</script>
