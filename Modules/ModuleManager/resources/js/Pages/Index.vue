
<template>
    <Head :title="title" />
    <AuthenticatedLayout>
        <PageHeading
            :title="title"
            :pages="pages"
        >    
        </PageHeading>
        <div class="flex-grow py-5">
            <div class="w-full md:w-2/3">
                <div class="md:p-8 bg-white rounded-3xl">
                    <ModuleTable />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import PageHeading from "@/Components/Navigators/PageHeading.vue";

const title = "Module Manager";
const pages = [
    { name: "Module Manager", href: "#", current: true },
];
</script>