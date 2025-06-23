<script setup>
defineProps({
  isBreadcrumb: {
    type: Boolean,
    default: false,
  },
  title: {
    type: String,
  },
});
</script>

<template>
  <div
    class="relative overflow-hidden after:absolute after:inset-0 after:bg-gradient-to-t after:from-white after:to-transparent after:content-['']"
  >
    <img
      src="/assets/images/img_bg-blog-top@2x.png"
      alt=""
      class="h-72 w-full scale-150 object-cover pt-10"
    />

    <div
      class="absolute inset-0 z-10 -mt-16 flex items-center justify-center text-center"
      v-if="!isBreadcrumb"
    >
      <div>
        <h2 class="block text-4xl uppercase text-teal-800">
          Title of the Blog
        </h2>

        <p class="mt-3 block text-teal-800">
          Insights, tips and ideas from Barnet's Global Innovation Center.
        </p>
      </div>
    </div>

    <div class="absolute inset-0 z-10" v-else>
      <div class="container mx-auto px-10">
        <nav class="mt-8 flex" aria-label="Breadcrumb">
          <ol role="list" class="flex items-center space-x-4">
            <li>
              <div>
                <a href="#" class="text-gray-400 hover:text-gray-500">
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    class="size-5 flex-shrink-0"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z"
                      clip-rule="evenodd"
                    />
                  </svg>

                  <span class="sr-only">Home</span>
                </a>
              </div>
            </li>
            <li>
              <div class="flex items-center">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 20 20"
                  fill="currentColor"
                  class="size-5 flex-shrink-0 text-gray-400"
                >
                  <path
                    fill-rule="evenodd"
                    d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z"
                    clip-rule="evenodd"
                  />
                </svg>

                <a
                  href="#"
                  class="ml-4 text-base text-teal-500 hover:text-teal-700"
                >
                  Title of the Blog
                </a>
              </div>
            </li>
            <li>
              <div class="flex items-center">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 20 20"
                  fill="currentColor"
                  class="size-5 flex-shrink-0 text-gray-400"
                >
                  <path
                    fill-rule="evenodd"
                    d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z"
                    clip-rule="evenodd"
                  />
                </svg>

                <a
                  href="#"
                  class="ml-4 text-base text-teal-500 hover:text-teal-700"
                  :aria-current="true"
                >
                  {{ title }}
                </a>
              </div>
            </li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</template>
