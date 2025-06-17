import { ref, toValue } from "vue";
import { usePage } from "@inertiajs/vue3";
import { defineStore } from "pinia";
import { toast } from "vue3-toastify";
import { request } from "../Helpers/axios";
import { route } from 'ziggy-js';

export const useMenuLocation = defineStore("menu-locations", () => {
    const menuLocation = ref(null);
    const menuLocations = ref(usePage().props.locations);

    async function getMenuLocations() {
        const response = await request().get(route("menu.location.all"));
        const { data } = response;

        menuLocations.value = data;
    }

    function createMenuLocation(payload) {
        return new Promise(async (resolve, reject) => {
            try {
                payload = toValue(payload);

                const response = await request().post(route("menu.location.store"), payload);
                const { data } = response;
                const { message, item } = data;

                getMenuLocations();
                toast(message, {
                    type: toast.TYPE.SUCCESS,
                    position: toast.POSITION.TOP_RIGHT,
                });
                resolve(item);
            } catch (error) {
                handleError(error);
                reject(error);
            }
        });
    }

    function updateMenuLocation(payload) {
        return new Promise(async (resolve, reject) => {
            try {
                payload = toValue(payload);

                const id = toValue(menuLocation).id;
                const response = await request().put(route("menu.location.update", { location: id }), payload);
                const { data } = response;
                const { message, item } = data;

                getMenuLocations();
                toast(message, {
                    type: toast.TYPE.SUCCESS,
                    position: toast.POSITION.TOP_RIGHT,
                });
                resolve(item);
            } catch (error) {
                handleError(error);
                reject(error);
            }
        });
    }

    function deleteMenuLocation(item) {
        return new Promise(async (resolve, reject) => {
            try {
                const id = toValue(item).id;
                const response = await request().delete(route("menu.location.destroy", { location: id }));
                const { data } = response;
                const { message } = data;

                getMenuLocations();
                toast(message, {
                    type: toast.TYPE.SUCCESS,
                    position: toast.POSITION.TOP_RIGHT,
                });
                resolve();
            } catch (error) {
                handleError(error);
                reject(error);
            }
        });
    }

    function editMenuLocation(item) {
        role.value = toValue(item);
    }

    function clearMenuLocation() {
        role.value = null;
    }

    function updateActiveMenus(payload) {
        return new Promise(async (resolve, reject) => {
            try {
                payload = toValue(payload).map(item => ({
                    id: item.id,
                    menu: item.menu?.id,
                }));

                const response = await request().put(route("menu.active.update"), { items: payload });
                const { data } = response;
                const { message, item } = data;

                getMenuLocations();
                toast(message, {
                    type: toast.TYPE.SUCCESS,
                    position: toast.POSITION.TOP_RIGHT,
                });
                resolve(item);
            } catch (error) {
                handleError(error);
                reject(error);
            }
        });
    }

    function handleError(error) {
        const { response } = error;
        const { data } = response;
        const { message } = data;

        toast(message, {
            type: toast.TYPE.ERROR,
            position: toast.POSITION.TOP_RIGHT,
        });
    }

    return {
        menuLocation,
        menuLocations,
        getMenuLocations,
        createMenuLocation,
        updateMenuLocation,
        deleteMenuLocation,
        editMenuLocation,
        clearMenuLocation,
        updateActiveMenus,
    };
});
