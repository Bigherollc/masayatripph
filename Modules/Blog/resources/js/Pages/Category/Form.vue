<script setup>
import { computed, watch } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

import PageHeading from "@/Components/Navigators/PageHeading.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";

import { slug } from "@/Utils/slug.js";
import { useCrud } from "@/Composables/useCrud.js";

const props = defineProps({
  category: {
    type: Object,
    required: true,
  },
});

const editing = computed(() => !!props.category?.id);

const form = useForm({
  id: props.category.id ?? null,
  name: props.category.name ?? null,
  slug: props.category.slug ?? null,
});

watch(
  () => form.name,
  (name) => {
    form.slug = slug(name);
  }
);

const { submitForm } = useCrud();

const handleSubmit = async () => {
  await submitForm(
    form,
    `blog.categories.${props.category.id ? "update" : "store"}`,
    route("blog.categories.index"),
    true,
    true
  ).then(() => {
    form.reset();
  });
};

const title = editing.value
  ? `Editing ${props.category.name}`
  : "Add New Category";

const pages = [
  {
    name: "Blog",
    href: route("blog.posts.index"),
  },
  {
    name: title,
    current: true,
  },
];
</script>

<template>
  <Head :title="title" />

  <AuthenticatedLayout>
    <PageHeading :title="title" :pages="pages">
      <template #action>
        <div class="space-x-4">
          <Link
            :href="route('sample-request.list.index')"
            type="button"
            class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            Back
          </Link>

          <button
            @click="handleSubmit"
            class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            {{ editing ? "Save Changes" : "Save Category" }}
          </button>
        </div>
      </template>
    </PageHeading>

    <div class="pt-8">
      <div class="bg-white shadow-md rounded-xl p-8 mb-6">
        <BaseInput
          v-model="form.name"
          label="Name"
          :error="form.errors['name']"
          @update:modelValue="form.clearErrors('name')"
        />

        <BaseInput
          v-model="form.slug"
          label="Slug"
          :error="form.errors['slug']"
          @update:modelValue="form.clearErrors('slug')"
        />
      </div>
    </div>
  </AuthenticatedLayout>
</template>
