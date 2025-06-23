<script setup>
import { computed, ref, watch } from "vue";
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

import PageHeading from "@/Components/Navigators/PageHeading.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import BaseWyswyg from "@/Components/Forms/BaseWyswyg.vue";
import MediaPicker from "../../../../MediaLibrary/resources/js/Pages/MediaPicker.vue";
import BaseTextArea from "@/Components/Forms/BaseTextArea.vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import BaseSwitch from "@/Components/Forms/BaseSwitch.vue";
import BaseButtonOutline from "@/Components/Button/BaseButtonOutline.vue";
import SeoPreview from "./Partials/SeoPreview.vue";

import { slug } from "@/Utils/slug.js";
import { useCrud } from "@/Composables/useCrud.js";

const props = defineProps({
  post: {
    type: Object,
    required: true,
  },
  categories: {
    type: Array,
    required: true,
  },
  tags: {
    type: Array,
    required: true,
  },
  statuses: {
    type: Array,
    required: true,
  },
  visibilities: {
    type: Array,
    required: true,
  },
  authors: {
    type: Array,
    required: true,
  },
});

const editing = computed(() => !!props.post?.id);

const form = useForm({
  id: props.post.id ?? null,
  author_id: props.post.author_id ?? usePage().props.auth.user.id,
  title: props.post.title ?? null,
  slug: props.post.slug ?? null,
  body: props.post.body ?? null,
  featured_image_path: props.post.featured_image_path ?? null,
  publish_at: props.post.publish_at ?? null,
  status: props.post.status ?? "draft",
  visibility: props.post.visibility ?? "public",
  categories: props.post.categories
    ? props.post.categories.map((category) => category.id)
    : null,
  tags: props.post.tags ? props.post.tags.map((category) => category.id) : null,
  seo_keywords: props.post.seo_keywords ?? null,
  seo_description: props.post.seo_description ?? null,
  is_premium: props.post.is_premium ?? false,
  short_description: props.post.short_description ?? '',
});

const formattedStatuses = computed(() => {
  return props.statuses.map((status) => {
    return {
      label: status.label,
      value: status.value,
      disabled:
        (!editing.value && status.value === "archived") ||
        (editing.value && status.value === "draft"), // disable archived status for new posts and draft status for editing posts
    };
  });
});

const fomattedCategories = computed(() => {
  return props.categories.map((category) => {
    return {
      label: category.name,
      value: category.id,
    };
  });
});

const formattedTags = computed(() => {
  return props.tags.map((tag) => {
    return {
      label: tag.name,
      value: tag.id,
    };
  });
});

const formattedAuthors = computed(() => {
  return props.authors.map((author) => {
    return {
      label: author.first_name + " " + author.last_name,
      value: author.id,
    };
  });
});

const isPublishImmediately = ref(true);
const editSlug = ref(false);

watch(
  () => form.title,
  (title) => {
    if (!editing.value) {
      form.slug = slug(title);
    }
  }
);

const { submitForm } = useCrud();

const handleSubmit = async () => {
  await submitForm(
    form,
    `blog.posts.${props.post.id ? "update" : "store"}`,
    route("blog.posts.index"),
    true,
    true
  ).then(() => {
    form.reset();
  });
};

const title = editing.value ? `Editing ${props.post.title}` : "Add New Post";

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
  <Head :title />

  <AuthenticatedLayout>
    <PageHeading :title="title" :pages="pages">
      <template #action>
        <div class="space-x-4">
          <Link
            :href="route('blog.posts.index')"
            type="button"
            class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            Back
          </Link>

          <button
            @click="handleSubmit"
            class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            {{ editing ? "Save Changes" : "Publish" }}
          </button>
        </div>
      </template>
    </PageHeading>

    <div
      class="h-full pt-8 grid xl:grid-cols-5 flex-grow overflow-hidden gap-6"
    >
      <div
        class="col-span-full xl:col-span-3 h-full flex-grow overflow-y-auto pb-10"
      >
        <div class="bg-white shadow-md rounded-xl p-8 mb-6">
          <div class="z-50 bg-white">
            <BaseInput
              v-model="form.title"
              placeholder="Title"
              :error="form.errors['title']"
              @update:modelValue="form.clearErrors('title')"
            />

            <template v-if="editing">
              <div class="flex pb-4 space-x-2 items-center">
                <div class="max-w-sm">
                  <p class="text-sm text-gray-600 truncate">
                    <span class="font-semibold">Permalink:</span>
                    https://barnetsync.app/{{ post.slug }}
                  </p>
                </div>

                <BaseButtonOutline color="gray" @click="editSlug = !editSlug">
                  Edit
                </BaseButtonOutline>

                <a
                  :href="route('blog.show', post)"
                  target="_blank"
                  class="relative text-center items-center rounded-md border px-3 py-2 text-sm font-semibold shadow-sm border-gray-400 text-gray-600 hover:border-gray-500 focus-visible:outline-gray-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2"
                >
                  View Post
                </a>
              </div>

              <BaseInput
                v-model="form.slug"
                placeholder="Slug"
                :error="form.errors['slug']"
                v-if="editSlug"
                @update:modelValue="form.clearErrors('slug')"
              />
            </template>

            <template v-else>
              <div class="mt-8">
                <BaseInput
                  v-model="form.slug"
                  placeholder="Slug"
                  :error="form.errors['slug']"
                  @update:modelValue="form.clearErrors('slug')"
                />
              </div>
            </template>

            <BaseTextArea
              v-model="form.seo_keywords"
              label="Keywords"
              :error="form.errors['seo_keywords']"
              @update:modelValue="form.clearErrors('seo_keywords')"
            />

            <BaseTextArea
              v-model="form.seo_description"
              label="Meta Description"
              :error="form.errors['seo_description']"
              @update:modelValue="form.clearErrors('seo_description')"
            />
            <BaseTextArea
                v-model="form.short_description"
                label="Short Description"
                :error="form.errors['short_description']"
                @update:modelValue="form.clearErrors('short_description')"
            />
            <div>
              <BaseWyswyg
                placeholder="Content"
                v-model="form.body"
                :error="form.errors['body']"
                @update:modelValue="form.clearErrors('body')"
              />
            </div>
          </div>
        </div>

        <div
          class="bg-white border-2 border-green-500 border-dashed rounded-xl p-8 mb-10"
        >
          <div class="z-50 bg-white">
            <SeoPreview :post="form" />
          </div>
        </div>
      </div>

      <div class="xl:col-span-2 overflow-y-auto pb-10">
        <div class="bg-white shadow-md rounded-xl p-6 mb-6">
          <BaseSelect
            placeholder="Status"
            item-value="value"
            item-label="label"
            :items="formattedStatuses"
            v-model="form.status"
            :error="form.errors['status']"
            @update:modelValue="form.clearErrors('status')"
            label="Status"
          />

          <BaseSelect
            placeholder="Visibility"
            item-value="value"
            item-label="label"
            :items="visibilities"
            v-model="form.visibility"
            :error="form.errors['visibility']"
            @update:modelValue="form.clearErrors('visibility')"
            label="Visibility"
          />

          <div class="pb-4 m-0 space-y-2 w-full">
            <label class="font-medium text-sm text-gray-600">Publish</label>

            <span class="ml-1 text-sm font-medium">Immediately</span>

            <button
              @click="isPublishImmediately = !isPublishImmediately"
              type="button"
              class="ml-2 text-sm underline text-blue-500 hover:text-blue-600"
            >
              Edit
            </button>

            <input
              v-show="!isPublishImmediately"
              :class="{
                '!border-red-500': form.errors.publish_at,
              }"
              class="border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm w-full text-sm leading-6 text-gray-600"
              v-model="form.publish_at"
              :disabled="isPublishImmediately"
              id="publish_at"
              type="datetime-local"
            />

            <span v-if="form.errors.publish_at" class="text-red-500 text-sm">
              {{ form.errors.publish_at }}
            </span>
          </div>

          <BaseSelect
            placeholder="Select Categories"
            item-value="value"
            item-label="label"
            :items="fomattedCategories"
            searchable
            mode="tags"
            v-model="form.categories"
            :error="form.errors['categories']"
            @update:modelValue="form.clearErrors('categories')"
            label="Categories"
          />

          <BaseSelect
            placeholder="Select Tags"
            item-value="value"
            item-label="label"
            :items="formattedTags"
            searchable
            mode="tags"
            v-model="form.tags"
            :error="form.errors['tags']"
            @update:modelValue="form.clearErrors('tags')"
            label="Tags"
          />

          <BaseSelect
            placeholder="Select Author"
            item-value="value"
            item-label="label"
            :items="formattedAuthors"
            v-model="form.author_id"
            searchable
            :error="form.errors['author_id']"
            @update:modelValue="form.clearErrors('author_id')"
            label="Author"
          />

          <div>
            <BaseSwitch
              v-model="form.is_premium"
              label="Premium Post"
              :error="form.errors['is_premium']"
              @update:modelValue="form.clearErrors('is_premium')"
            />

            <p class="text-gray-600 text-sm">
              If this is enabled, post will not be visible to all users that do
              not have the roles you set in the Settings > General.
            </p>
          </div>
        </div>

        <div class="pb-10">
          <MediaPicker
            v-model="form.featured_image_path"
            label="Featured Image"
            :error="form.errors['featured_image_path']"
            @update:modelValue="form.clearErrors('featured_image_path')"
          />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
