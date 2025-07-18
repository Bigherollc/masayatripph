
<template>
    <Head :title="title" />
    <AuthenticatedLayout>
        <PageHeading
            :title="title"
            :pages="pages"
        >
        </PageHeading>
        <div class="my-4 p-8 bg-white rounded-3xl h-[78vh] overflow-auto">
            <MenuManager />
        </div>
        <ConfirmDialog />
    </AuthenticatedLayout>
</template>

<script setup>
import { onMounted } from "vue";
import { Head } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import PageHeading from "@/Components/Navigators/PageHeading.vue";

const title = "Menu Plus";
const pages = [
    { name: "Menu Plus", href: "#", current: true },
];

onMounted(() => {
    
});
</script>