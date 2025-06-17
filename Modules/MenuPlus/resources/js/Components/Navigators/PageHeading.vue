<script setup>
defineProps({
    title: String,
    pages: Array
});
</script>
<template>
    <div class="bg-gray-100 py-4 px-6 rounded-md shadow-md">
        <h1 class="text-2xl font-bold text-gray-900">{{ title }}</h1>
        <nav class="mt-2">
            <ul class="flex space-x-4">
                <li v-for="page in pages" :key="page.name">
                    <a :href="page.href" :class="{'font-semibold text-blue-600': page.current}">
                        {{ page.name }}
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</template>



<style>
/* Add any custom styling here */
</style>
