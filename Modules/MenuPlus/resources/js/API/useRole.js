import { ref } from "vue";
import { usePage } from "@inertiajs/vue3";
import { defineStore } from "pinia";
import { request } from "../Helpers/axios";

export const useRole = defineStore("roles", () => {
    const roles = ref(usePage().props.roles);

    async function getRoles() {
        const response = await request().get(route("user-role.all"));
        const { data } = response;

        roles.value = data;
    }

    return {
        roles,
        getRoles,
    };
});