<script setup>
import {Head, Link, router, useForm} from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

import DataTable from "@/Components/Table/DataTable.vue";
import PageHeading from "@/Components/Navigators/PageHeading.vue";
import ActionDelete from "@/Components/Button/ActionDelete.vue";
import ActionEdit from "@/Components/Button/ActionEdit.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import BaseButton from "@/Components/Forms/BaseButton.vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";

import {useToast} from "vue-toast-notification";
import "vue-toast-notification/dist/theme-sugar.css";

import {useFormat} from "@/Composables/useFormat.js";
import {useCrud} from "@/Composables/useCrud.js";

import {StarIcon as StarSolidIcon} from "@heroicons/vue/24/solid";
import {StarIcon as StarOutlineIcon} from "@heroicons/vue/24/outline";
import {defineAsyncComponent, nextTick, onMounted, ref} from "vue";

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
    parents: {
        type: Array,
        required: true,
    },
    templates: {
        type: Array,
        required: true,
    },
    visibilities: {
        type: Array,
        required: true,
    },

});

const {date} = useFormat();
const {destroy, submitForm} = useCrud();

const handleDestroy = (post) => {
    destroy(route("pages.destroy", post));
};

const toggleFeatured = (post) => {
    console.log(post);

    router.patch(
        route("pages.featured", post),
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                const message = post.is_featured
                    ? "Post removed from featured successfully"
                    : "Post added to featured successfully";

                toast.success(message);
            },
        }
    );
};

const quick_edit_id = ref(null)

const toast = useToast({
    position: "top-right",
    queue: true,
});

const title = "All Pages";
const pages = [{name: "Pages", href: "#", current: true}];

const headers = [
    {label: "Title", field: "title"},
    {label: "Author", field: "author"},
    // { label: "Preview Link", field: "permalink" },
    {label: "Status", field: "status", width: "15%"},
    {label: "Visibility", field: "visibility", width: "10%"},
    {label: "Date Modified", field: "updated_at", width: "15%"},
    {label: "Date Created", field: "created_at", width: "15%"},
    // {label: "Action", field: "actions", width: "5%"},
];

const quick_edit_fields = [
    {label: 'Title', model_value: 'name', type: 'text'},
    {label: 'Slug', model_value: 'slug', type: 'text'},
    {label: 'Order', model_value: 'order', type: 'text'},
    {label: 'Template', model_value: 'template', type: 'select', options: []},
    {label: 'Status', model_value: 'status', type: 'select', options: []},
]

const form = useForm({
    id: null,
    title: null,
    slug: null,
    parent: null,
    template: null,
    status: null,
    order: null,
    visibility: null,
    subtitle: null,
})

const handleQuickEdit = (data, index) => {
    quick_edit_id.value = data.id
    form.id = data.id;
    form.title = data.title;
    form.subtitle = data.subtitle;
    form.slug = data.slug;
    form.parent = data.parent;
    form.template = data.template;
    form.status = data.status;
    form.order = data.order;
    form.visibility = data.visibility;
    if (parseInt(index) > 6) {
        scrollToBottom()
    }
}

const handleUpdate = async () => {
    await submitForm(form, `pages.${form.id ? 'update' : 'store'}`,
        null,
        true,
        true)
        .then(() => {
            form.reset();
            quick_edit_id.value = null;
        })
}

const scrollToBottom = () => {
    window.scrollTo({
        top: document.documentElement.scrollHeight,
        behavior: 'smooth'
    });
};

</script>

<template>
    <Head :title="title"/>

    <AuthenticatedLayout>

        <PageHeading :title="title" :pages="pages">
            <template #action>
                <div class="space-x-4">
                    <Link
                        :href="route('pages.create')"
                        type="button"
                        class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
                    >
                        Add New Page
                    </Link>
                </div>
            </template>
        </PageHeading>

        <div class="py-6 h-full  pb-24 ">
            <div class="h-full overflow-y-auto">
                <DataTable
                    quick-edit
                    :quick-edit-id="quick_edit_id"
                    :columns="headers"
                    :data="data"
                    :filter-link="route('pages.index')"
                >
                    <template #column_author="{ props }">
                        {{ props.author?.name ?? "-" }}
                    </template>
                    <template #column_title="{ props,index }">
                        <div class="">
                            <a :href="props.permalink" target="_blank" class="text-primary-500">
                                {{ props.title }}
                            </a>
                            <div class="hidden group-hover:flex gap-2">
                                <button @click="handleQuickEdit(props,index)"
                                        class="text-opacity-70">
                                    <small class="text-sm text-slate-500">Quick Edit</small>
                                </button>
                                <span>|</span>
                                <Link :href="route('pages.edit', props.id)"
                                      class="text-opacity-70">
                                    <small class="text-sm text-primary-600">Edit</small>
                                </Link>
                                <span>|</span>
                                <button @click="handleDestroy(props)"
                                        class="text-opacity-70">
                                    <small class="text-sm text-red-600">Delete</small>
                                </button>
                            </div>
                        </div>
                    </template>

                    <template #column_featured="{ props }">
                        <div class="flex justify-center">
                            <button
                                @click="toggleFeatured(props)"
                                class="text-primary"
                                v-if="props.is_featured"
                                title="Remove as Featured"
                            >
                                <StarSolidIcon class="size-6 text-primary-500"/>
                            </button>

                            <button
                                @click="toggleFeatured(props)"
                                class="text-primary"
                                title="Set as Featured"
                                v-else
                            >
                                <StarOutlineIcon class="size-6 text-primary-500"/>
                            </button>
                        </div>
                    </template>

                    <template #column_created_at="{ props }">
                        {{ date(props.created_at) }}
                    </template>

                    <template #column_updated_at="{ props }">
                        {{ date(props.updated_at) }}
                    </template>

<!--                    <template #column_actions="{ props }">-->
<!--                        <div class="flex justify-end items-center">-->
<!--                            &lt;!&ndash;                        <ActionView link target="_blank" :to="props.permalink" />&ndash;&gt;-->
<!--&lt;!&ndash;                            <ActionEdit link :to="route('pages.edit', props.id)"/>&ndash;&gt;-->
<!--&lt;!&ndash;                            <ActionDelete @click="handleDestroy(props)"/>&ndash;&gt;-->
<!--                        </div>-->
<!--                    </template>-->

                    <template #quick-edit="{ props }">
                        <div class="py-4">
                            <div class="p-6 space-y-4 rounded border-2 border-dashed">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-4 ">
                                    <BaseInput v-model="form.title" label="Title"/>
                                    <BaseInput v-model="form.slug" label="Slug"/>
                                    <BaseSelect
                                        v-model="form.visibility"
                                        label="Visibility"
                                        placeholder="Select"
                                        :can-clear="false"
                                        item-value="value"
                                        item-label="label"
                                        :items="visibilities"
                                        :error="form.errors['visibility']"
                                        @update:modelValue="form.clearErrors('visibility')"
                                    />
                                    <BaseSelect
                                        v-model="form.parent"
                                        label="Parent"
                                        placeholder="Select"
                                        :can-clear="false"
                                        item-value="value"
                                        item-label="label"
                                        :items="parents"
                                        :error="form.errors['parent']"
                                        @update:modelValue="form.clearErrors('parent')"
                                    />
                                    <BaseSelect
                                        v-model="form.template"
                                        label="Template"
                                        :can-clear="false"
                                        item-value="value"
                                        item-label="label"
                                        placeholder="Select"
                                        :items="templates"
                                        :error="form.errors['template']"
                                        @update:modelValue="form.clearErrors('template')"
                                    />
                                    <BaseSelect
                                        v-model="form.status"
                                        label="Status"
                                        :can-clear="false"
                                        item-value="value"
                                        item-label="label"
                                        :items="statuses"
                                        placeholder="Select"
                                        :error="form.errors['status']"
                                        @update:modelValue="form.clearErrors('status')"
                                    />
                                </div>
                                <div class="flex gap-4">
                                    <BaseButton :disabled="form.processing"
                                                class="disabled:opacity-50 bg-red-600 hover:bg-red-400"
                                                @click="quick_edit_id = null">
                                        Cancel
                                    </BaseButton>
                                    <BaseButton class="disabled:opacity-50" :disabled="form.processing"
                                                @click="handleUpdate">
                                        {{ form.processing ? 'Please wait...' : 'Update' }}
                                    </BaseButton>
                                </div>
                            </div>
                        </div>
                    </template>
                </DataTable>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
