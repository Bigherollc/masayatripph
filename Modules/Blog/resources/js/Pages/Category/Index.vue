<script setup>
import { Head, Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

import DataTable from "@/Components/Table/DataTable.vue";
import PageHeading from "@/Components/Navigators/PageHeading.vue";
import ActionDelete from "@/Components/Button/ActionDelete.vue";
import ActionEdit from "@/Components/Button/ActionEdit.vue";

import { useFormat } from "@/Composables/useFormat.js";
import { useCrud } from "@/Composables/useCrud.js";

const props = defineProps({
  data: {
    type: Object,
    required: true,
  },
});

const { date } = useFormat();
const { destroy } = useCrud();

const handleDestroy = (category) => {
  destroy(route("blog.categories.destroy", category));
};

const title = "All Categories";
const pages = [{ name: "Blog", href: "#", current: true }];

const headers = [
  { label: "Name", field: "name" },
  { label: "Slug", field: "slug" },
  { label: "Date Modified", field: "updated_at", width: "15%" },
  { label: "Date Created", field: "created_at", width: "15%" },
  { label: "Action", field: "actions", width: "5%" },
];
</script>

<template>
  <Head :title="title" />

  <AuthenticatedLayout>
    <PageHeading :title="title" :pages="pages">
      <template #action>
        <div class="space-x-4">
          <Link
            :href="route('blog.categories.create')"
            type="button"
            class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            Add New Category
          </Link>
        </div>
      </template>
    </PageHeading>

    <div class="py-6">
      <DataTable
        :columns="headers"
        :data="data"
        :filter-link="route('blog.categories.index')"
      >
        <template #column_created_at="{ props }">
          {{ date(props.created_at) }}
        </template>

        <template #column_updated_at="{ props }">
          {{ date(props.updated_at) }}
        </template>

        <template #column_actions="{ props }">
          <div class="flex justify-end items-center">
            <ActionEdit link :to="route('blog.categories.edit', props.id)" />

            <ActionDelete @click="handleDestroy(props)" />
          </div>
        </template>
      </DataTable>
    </div>
  </AuthenticatedLayout>
</template>
