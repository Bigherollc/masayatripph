<script setup>
import {Head, Link, router, useForm} from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

import DataTable from "@/Components/Table/DataTable.vue";
import PageHeading from "@/Components/Navigators/PageHeading.vue";
import ActionDelete from "@/Components/Button/ActionDelete.vue";
import ActionEdit from "@/Components/Button/ActionEdit.vue";

import {useToast} from "vue-toast-notification";
import "vue-toast-notification/dist/theme-sugar.css";

import {useFormat} from "@/Composables/useFormat.js";
import {useCrud} from "@/Composables/useCrud.js";

import {StarIcon as StarSolidIcon} from "@heroicons/vue/24/solid";
import {StarIcon as StarOutlineIcon} from "@heroicons/vue/24/outline";
import BaseButton from "@/Components/Forms/BaseButton.vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import {computed, ref} from "vue";

const props = defineProps({
  data: {
    type: Object,
    required: true,
  },
  statuses: {
    type: Array,
    required: true,
  },
});

const {date} = useFormat();
const {destroy,submitForm} = useCrud();

const handleDestroy = (post) => {
  destroy(route("blog.posts.destroy", post));
};

const toggleFeatured = (post) => {
  console.log(post);

  router.patch(
      route("blog.posts.featured", post),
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

const formattedStatuses = computed(() => {
  return props.statuses.map((status) => {
    return {
      label: status.label,
      value: status.value,
    };
  });
});

const toast = useToast({
  position: "top-right",
  queue: true,
});

const title = "All Posts";
const pages = [{name: "Blog", href: "#", current: true}];
const quick_edit_id = ref(null)

const headers = [
  {label: "Title", field: "title"},
  {label: "Author", field: "author"},
  {label: "Status", field: "status", width: "15%"},
  {label: "Featured", field: "featured", width: "10%"},
  {label: "Date Modified", field: "updated_at", width: "15%"},
  {label: "Date Created", field: "created_at", width: "15%"},
  {label: "Action", field: "actions", width: "5%"},
];


const form = useForm({
  id: null,
  title: null,
  slug: null,
  status: null,
  author_id: null,
  author: null,
  body: null,
  visibility: null,
})

const handleQuickEdit = (data) => {
    console.log(data);
  quick_edit_id.value = data.id
  form.id = data.id;
  form.title = data.title;
  form.slug = data.slug;
  form.status = data.status;
  form.author_id = data.author_id;
  form.author = data.author_id;
  form.body = data.body;
  form.visibility = data.visibility;

}

const handleSubmit = async () => {
    console.log(form)
    await submitForm(
        form,
        `blog.posts.${form.id ? "update" : "store"}`,
        null,
        true,
        true
    ).then(() => {
        form.reset();
        quick_edit_id.value = null;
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
              :href="route('blog.posts.create')"
              type="button"
              class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            Add New Post
          </Link>
        </div>
      </template>
    </PageHeading>

    <div class="py-6">
      <DataTable
          quick-edit
          :quick-edit-id="quick_edit_id"
          :columns="headers"
          :data="data"
          :filter-link="route('blog.posts.index')"
      >
        <template #column_title="{ props,index }">
          <div class="">
           <span class="font-semibold text-barnet-accent-7">
              {{ props.title }}
           </span>
            <div>
              <button @click="handleQuickEdit(props,index)"
                      class="hidden group-hover:block text-opacity-70">
                <small class="text-sm text-slate-500">Quick Edit</small>
              </button>
            </div>
          </div>
        </template>
        <template #column_author="{ props }">
          {{ props.author?.name ?? "-" }}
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

        <template #column_actions="{ props }">
          <div class="flex justify-end items-center">
            <ActionEdit link :to="route('blog.posts.edit', props.id)"/>

            <ActionDelete @click="handleDestroy(props)"/>
          </div>
        </template>
        <template #quick-edit="{ props }">
          <div class="py-4">
            <div class="p-6 space-y-4 rounded border-2 border-dashed">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-x-4 ">
                <BaseInput v-model="form.title" label="Title"/>
                <BaseInput v-model="form.slug" label="Slug"/>
                <BaseSelect
                    v-model="form.status"
                    label="Status"
                    :can-clear="false"
                    item-value="value"
                    item-label="label"
                    :items="formattedStatuses"
                    placeholder="Select"
                    :error="form.errors['status']"
                    @update:modelValue="form.clearErrors('status')"
                />

              </div>
              <div class="flex gap-4">
                <BaseButton :disabled="form.processing" class="disabled:opacity-50 bg-red-600 hover:bg-red-400"
                            @click="quick_edit_id = null">
                  Cancel
                </BaseButton>
                <BaseButton class="disabled:opacity-50" :disabled="form.processing" @click="handleSubmit">
                  {{ form.processing ? 'Please wait...' : 'Update' }}
                </BaseButton>
              </div>
            </div>
          </div>
        </template>
      </DataTable>
    </div>
  </AuthenticatedLayout>
</template>
