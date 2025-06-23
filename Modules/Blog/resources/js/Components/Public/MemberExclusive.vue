<script setup></script>

<template>
  <div class="rounded bg-teal-100 shadow-lg">
    <div
      class="mx-auto max-w-sm px-4 pb-12 pt-10 text-center sm:max-w-md md:max-w-xl"
    >
      <div class="flex items-center justify-center">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="size-5 text-gray-700"
          viewBox="0 0 448 512"
          fill="currentColor"
        >
          <path
            d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"
          />
        </svg>

        <h1 class="ml-4 text-2xl text-gray-700">Member Exclusive</h1>
      </div>

      <p class="mt-6 text-sm leading-relaxed text-gray-700">
        This article requires membership for access. Full access is usually
        granted within 24 hours. Once approved you will have access to the
        insights, product information, starting formulas and more.
      </p>

      <div class="mt-8">
        <a
          href="#"
          class="rounded bg-teal-600 px-6 py-3 text-sm font-semibold uppercase text-white shadow-sm hover:bg-teal-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600"
        >
          Request Access
        </a>
      </div>

      <div class="mt-8">
        <span class="text-gray-800">Already have an account?</span>

        <a href="#" class="ml-2 font-bold underline">Sign in</a>
      </div>
    </div>
  </div>
</template>
