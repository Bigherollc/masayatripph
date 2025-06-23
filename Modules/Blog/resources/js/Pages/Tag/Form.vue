<script setup>
import { computed, watch } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

import PageHeading from "@/Components/Navigators/PageHeading.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";

import { slug } from "@/Utils/slug.js";
import { useCrud } from "@/Composables/useCrud.js";

const props = defineProps({
  tag: {
    type: Object,
    required: true,
  },
});

const editing = computed(() => !!props.tag?.id);

const form = useForm({
  id: props.tag.id ?? null,
  name: props.tag.name ?? null,
  slug: props.tag.slug ?? null,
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
    `blog.tags.${props.tag.id ? "update" : "store"}`,
    route("blog.tags.index"),
    true,
    true
  ).then(() => {
    form.reset();
  });
};

const title = editing.value ? `Editing ${props.tag.name}` : "Add New Tag";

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
            {{ editing ? "Save Changes" : "Save Tag" }}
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
