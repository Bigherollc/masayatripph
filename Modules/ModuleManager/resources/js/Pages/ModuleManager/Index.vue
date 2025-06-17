<script setup>
console.log("Module Manager Index Page Loaded");

import { Head, Link } from "@inertiajs/vue3";
import AuthenticatedLayout from "../../Layouts/AuthenticatedLayout.vue";

import PageHeading from "../../Components/Navigators/PageHeading.vue";
import ModuleTable from "../../Components/ModuleTable.vue";

const title = "Module Manager";
const pages = [{ name: "Module Manager", href: "#", current: true }];

const props = defineProps({
    modules: {
        type: Object,
        default: () => ({}),
    },
});

console.log("modules:", props.modules);


</script>

<template>
    <Head :title="title" />
    <AuthenticatedLayout>
        <PageHeading :title="title" :pages="pages"> </PageHeading>

        <ModuleTable />

        <div class="flex-grow py-5">
            <div class="w-full md:w-2/3">
                <div class="md:p-8 bg-white rounded-3xl">
                    <!--<table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    scope="col"
                                    class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6"
                                >
                                    ID
                                </th>
                                <th
                                    scope="col"
                                    class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6"
                                >
                                    Name
                                </th>

                                <th
                                    scope="col"
                                    class="relative py-3.5 pl-3 pr-4 sm:pr-6"
                                />
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr
                                v-for="module in modules"
                                :key="module.id"
                            >
                                <td
                                    class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6"
                                >
                                    {{ module.id }}
                                </td>
                                <td
                                    class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6"
                                >
                                    {{ module.name }}
                                </td>


                                <td
                                    class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6"
                                >

                                </td>
                            </tr>
                        </tbody>
                    </table>-->
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
