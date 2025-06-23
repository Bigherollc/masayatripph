<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import {Head, Link, useForm, usePage} from "@inertiajs/vue3";
import PageHeading from "@/Components/Navigators/PageHeading.vue";
import BaseInput from "@/Components/Forms/BaseInput.vue";
import BaseWyswyg from "@/Components/Forms/BaseWyswyg.vue";
import BaseTextArea from "@/Components/Forms/BaseTextArea.vue";
import {computed, onMounted, ref, watch} from "vue";
import BaseButtonOutline from "@/Components/Button/BaseButtonOutline.vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import {useCrud} from "@/Composables/useCrud.js";
import InputLabel from "@/Components/InputLabel.vue";
import PageBuilder from "../Component/Common/Builder/PageBuilder.vue";
import GradientPicker from "@/Components/ColorPicker/GradientPicker.vue";
import BarnetButton from "../Component/Common/Form/BarnetButton.vue";
import {useFormat} from "@/Composables/useFormat.js";
const props = defineProps({
  statuses: {
    type: Array,
    required: true,
  },
  visibilities: {
    type: Array,
    required: true,
  },
  parents: {
    type: Array,
    required: true,
  },
  data: {
    type: Object,
    required: true,
  },
  authors: {
    type: Array,
    required: true,
  },
  templates: {
    type: Array,
    required: true,
  },
});

const editing = computed(() => !!usePage().props.post?.id);
const app_url = computed(() => usePage().props.app_url);
const page = computed(() => usePage().props.data);
const product_types = computed(() => usePage().props.product_types);

const {slug} = useFormat()

const form = useForm({
  id: props.data?.id ?? null,
  author_id: props.post?.author_id ?? usePage().props.auth.user.id,
  permalink: props.data?.permalink ?? null,
  title: props.data?.title ?? null,
  subtitle: props.data?.subtitle ?? null,
  short_description: props.data?.short_description ?? null,
  keywords: props.data?.keywords ?? null,
  meta_description: props.data?.meta_description ?? null,
  body: props.data?.body ?? null,
  status: props.data?.status ?? null,
  visibility: props.data?.visibility ?? null,
  parent: props.data?.parent ?? null,
  template: props.data?.template ?? null,
  featured_image: props.data?.featured_image ?? null,
  publish_at: props.data?.publish_at ?? null,
  product_type: props.data?.product_type ?? null,
  bg_color:  props.data?.bg_color ?? null,
  bg_image: props.data?.bg_image ?? null,
  widgets: props.data?.widgets ?? [],
  rows: props.data?.rows?.content ?? [],
  slug: props.data?.slug ?? null,
})

const formattedAuthors = computed(() => {
  return props.authors.map((author) => {
    return {
      label: author.first_name + " " + author.last_name,
      value: author.id,
    };
  });
});

watch(()=>form.title, (val)=>{
  if(!form.id){
    form.slug = slug(val)
  }
})

const title = form.id ? form.title : 'New Page';

const pages = [
  {
    name: "Pages",
    href: route("pages.index"),
  },
  {
    name: title,
    current: true,
  },
];
const {submitForm} = useCrud();
const handleSubmit = async () => {
    if(![1,2].includes(form.template)){
        form.product_type = null;
    }
  await submitForm(form, `pages.${form.id ? 'update' : 'store'}`,
      route('pages.index'),
      true,
      true)
      .then((result) => {
        form.reset();
      })
}

const isPublishImmediately = ref(true);

const currentTab = ref('Text')
const tabs = [
  {name: 'Text'},
  {name: 'Page Builder'},
]

onMounted(() => {
  if (form.rows.length) {
    currentTab.value = 'Page Builder';
  }
})

</script>

<template>
  <Head :title="title"/>
  <AuthenticatedLayout>
    <PageHeading :title="title" :pages="pages">
      <template #action>
        <div class="space-x-4">
          <Link
              :disabled="form.processing"
              link
              :href="route('pages.index')"
              type="button"
              class="relative disabled:opacity-50  inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
          >
            Back
          </Link>
          <button :disabled="form.processing" @click="handleSubmit"
                  class="relative disabled:opacity-50  inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
            {{ form.processing ? 'Please wait...' : (form.id ? 'Save Changes' : 'Save Page') }}
          </button>
        </div>
      </template>
    </PageHeading>
    <div
        class="h-full pt-8 grid xl:grid-cols-3 flex-grow overflow-hidden gap-6"
    >
      <div
          class="col-span-full xl:col-span-2 h-full flex-grow overflow-y-auto pb-10"
      >
        <div class="bg-white shadow-md rounded-xl p-8 mb-6">
          <div class="z-50 bg-white">
            <div v-if="form.id" class="flex gap-x-2 items-center mb-4">
              <InputLabel value="Preview Link:"/>
              <a :href="form.permalink" target="_blank"
                 class="text-primary-500 underline">{{ form.permalink }}</a>
            </div>
            <BaseInput
                label="Title"
                v-model="form.title"
                placeholder="Enter Title"
                :error="form.errors['title']"
                @update:modelValue="form.clearErrors('title')"
            />
            <BaseInput
                label="Subtitle"
                v-model="form.subtitle"
                placeholder="Enter Subtitle"
                :error="form.errors['subtitle']"
                @update:modelValue="form.clearErrors('subtitle')"
            />
            <BaseInput
                label="Slug"
                v-model="form.slug"
                placeholder="Enter Slug"
                :error="form.errors['slug']"
                @update:modelValue="form.clearErrors('slug')"
            />

            <template v-if="editing">
              <div class="flex pb-4 space-x-2 items-center">
                <div class="max-w-sm">
                  <p class="text-sm text-gray-600 truncate">
                    <span class="font-semibold">Permalink:</span>
                    {{ app_url }}/{{ page.slug }}
                  </p>
                </div>

                <BaseButtonOutline color="gray" @click="editSlug = !editSlug">
                  Edit
                </BaseButtonOutline>

                <a
                    :href="route('pages.show', post)"
                    target="_blank"
                    class="relative text-center items-center rounded-md border px-3 py-2 text-sm font-semibold shadow-sm border-gray-400 text-gray-600 hover:border-gray-500 focus-visible:outline-gray-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2"
                >
                  View Post
                </a>
              </div>

              <BaseInput
                  v-model="form.slug"
                  label="Slug"
                  placeholder="Slug"
                  :error="form.errors['slug']"
                  v-if="editSlug"
                  @update:modelValue="form.clearErrors('slug')"
              />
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

            <BaseWyswyg
                v-model="form.short_description"
                label="Short Description"
                :error="form.errors['short_description']"
                @update:modelValue="form.clearErrors('short_description')"
            />
            <div>
              <div class="mb-3 flex justify-between">
                <div></div>
                <div>
                  <div class="sm:hidden">
                    <label for="tabs" class="sr-only">Select a tab</label>
                    <select id="tabs" name="tabs"
                            class="block w-full rounded-md border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                      <option v-for="tab in tabs" :key="tab.name" :selected="tab.current">{{ tab.name }}</option>
                    </select>
                  </div>
                  <div class="hidden sm:block">
                    <nav class="flex space-x-4" aria-label="Tabs">
                      <button v-for="tab in tabs" :key="tab.name" @click="currentTab = tab.name"
                              :class="[currentTab === tab.name ? 'bg-primary-100 text-primary-700' : 'text-gray-500 hover:text-gray-700', 'rounded-md px-3 py-2 text-sm font-medium']"
                              :aria-current="currentTab === tab.name  ? 'page' : undefined">{{ tab.name }}
                      </button>
                    </nav>
                  </div>
                </div>
              </div>
              <div v-if="currentTab === 'Text'">
                <BaseWyswyg
                    placeholder="Content"
                    v-model="form.body"
                    :error="form.errors['body']"
                    @update:modelValue="form.clearErrors('body')"
                />
                <div v-html="form.body"></div>
              </div>
              <div class="pb-16" v-if="currentTab === 'Page Builder'">
                <PageBuilder v-model="form.rows"/>
              </div>
            </div>

          </div>
        </div>
      </div>
      <div
          class="col-span-full xl:col-span-1 h-full flex-grow overflow-y-auto pb-10 space-y-4"
      >
        <div class="bg-white shadow-md rounded-xl p-8 mb-6">
          <div class="z-50 bg-white">
            <div class="grid lg:grid-cols-2 gap-4">
              <BaseSelect
                  :can-clear="false"
                  placeholder="Status"
                  item-value="value"
                  item-label="label"
                  :items="statuses"
                  v-model="form.status"
                  :error="form.errors['status']"
                  @update:modelValue="form.clearErrors('status')"
                  label="Status"
              />

              <BaseSelect
                  :can-clear="false"
                  placeholder="Visibility"
                  item-value="value"
                  item-label="label"
                  :items="visibilities"
                  v-model="form.visibility"
                  :error="form.errors['visibility']"
                  @update:modelValue="form.clearErrors('visibility')"
                  label="Visibility"
              />

            </div>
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
            <div class="grid lg:grid-cols-1">
              <BaseSelect
                  :can-clear="false"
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
              <BaseSelect
                  placeholder="Select Page Parent"
                  item-value="value"
                  item-label="label"
                  :items="parents"
                  v-model="form.parent"
                  :error="form.errors['parent']"
                  @update:modelValue="form.clearErrors('parent')"
                  label="Parent"
              />
            </div>
            <div class="grid lg:grid-cols-1">
            <BaseSelect
                placeholder="Select Page Templates"
                item-value="value"
                item-label="label"
                :items="templates"
                v-model="form.template"
                :error="form.errors['template']"
                @update:modelValue="form.clearErrors('template')"
                label="Template"
            />


            <BaseSelect
                v-if="[1,2].includes(form.template)"
                placeholder="Select Product Type"
                item-value="value"
                item-label="label"
                :items="product_types"
                v-model="form.product_type"
                :error="form.errors['product_type']"
                @update:modelValue="form.clearErrors('product_type')"
                label="Product Type"
            />
            </div>

            <div class="pt-10">
              <MediaPicker
                  v-model="form.featured_image"
                  label="Featured Image"
                  :error="form.errors['featured_image']"
                  @update:modelValue="form.clearErrors('featured_image')"
              />
            </div>
          </div>
        </div>
        <div class="bg-white shadow-md rounded-xl p-8 mb- space-y-6">
          <MediaPicker
              v-model="form.bg_image"
              label="Background Image"
              :error="form.errors['featured_image']"
              @update:modelValue="form.clearErrors('featured_image')"
          />
        <div>
         <div class="flex justify-between">
           <InputLabel value="Background Color"/>
           <button @click="form.bg_color = null"
                   class="relative inline-flex items-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
           Default
           </button>
         </div>

          <GradientPicker v-model="form.bg_color" small />
        </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>

</style>
