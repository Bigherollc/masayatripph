import { ref } from "vue";
import { defineStore } from "pinia";
import { usePage } from "@inertiajs/vue3";

export const useModuleManager = defineStore("module-manager", () => {
    const modules = ref(usePage().props.ModuleManager.modules);

    return {
        modules,
    };
});