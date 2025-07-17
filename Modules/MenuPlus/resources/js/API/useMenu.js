import { ref, toValue } from "vue";
import { serialize } from "object-to-formdata";
import { defineStore } from "pinia";
import { usePage } from "@inertiajs/vue3";
import { toast } from "vue3-toastify";
import { request } from "../Helpers/axios";
import { useHelper } from "./useHelper";

export const useMenu = defineStore("menus", () => {
    const { getRandomString } = useHelper();
    const menus = ref(usePage().props.menus);
    const pages = ref(usePage().props.pages);
    const posts = ref(usePage().props.posts);
    const menu = ref(null);
    const elements = ref([]);

    async function getMenus() {
        const response = await request().get(route("menu.all"));
        const { data } = response;

        menus.value = data;
    }

    function createMenu(payload) {
        return new Promise(async (resolve, reject) => {
            try {
                payload = toValue(payload);
                payload.active = payload.active ? 1 : 0;
                payload.items = toValue(elements);

                const response = await request().post(route("dining-menu.store"), serialize(payload, { indices: true }));
                const { data } = response;
                const { message, item } = data;
    
                getMenus();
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

    function updateMenu(payload) {
        return new Promise(async (resolve, reject) => {
            try {
                payload = toValue(payload);
                payload.active = payload.active ? 1 : 0;
                payload.items = toValue(elements).map(item => (item.active = item.active ?? item.active ? 1 : 0, item));
                payload._method = "PUT";

                const id = toValue(menu).id;
                const response = await request().post(route("menu.update", { menu: id }), serialize(payload, { indices: true }));
                const { data } = response;
                const { message, item } = data;
    
                getMenus();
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

    function deleteMenu(payload) {
        return new Promise(async (resolve, reject) => {
            try {
                payload = toValue(payload);

                const response = await request().delete(route("menu.destroy", payload.id));
                const { data } = response;
                const { message } = data;

                getMenus();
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

    function editMenu(item) {
        if (toValue(item)) {
            menu.value = toValue(item);
            elements.value = toValue(item).elements;
        } else {
            clearMenu();
        }
    }

    function clearMenu() {
        menu.value = null;
        elements.value = [];
    }

    function addMenuElement(payload) {
        elements.value = [
            ...toValue(elements),
            {
                ...toValue(payload),
                id: getRandomString(),
            },
        ];
    }

    function addMenuElements(payload) {
        payload = toValue(payload);
        
        payload.forEach(item => {
            addMenuElement(item);
        });
    }

    function removeMenuElement(payload) {
        payload = toValue(payload);

        const id = payload.id;
        const depth = payload.depth;

        elements.value = toValue(elements).filter(item => item.id != id && item.depth <= depth);
    }

    function updateMenuElementDepth(id, depth) {
        elements.value = toValue(elements).map(item => {
            if (item.id == id) {
                item.depth = depth;
            }

            return item;
        });
    }

    function updateMenuElementDragMode(id, state) {
        elements.value = toValue(elements).map(item => {
            if (item.id == id) {
                item.dragging = state;
            }

            return item;
        });
    }

    function sortMenuElements(order) {
        const nElements = [];

        order = toValue(order);
        order.map(id => {
            const element = toValue(elements).find(item => item.id == id);

            nElements.push({...element});
        });

        elements.value = nElements;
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
        menu,
        menus,
        pages,
        posts,
        elements,
        getMenus,
        createMenu,
        updateMenu,
        deleteMenu,
        editMenu,
        clearMenu,
        addMenuElement,
        addMenuElements,
        removeMenuElement,
        updateMenuElementDepth,
        updateMenuElementDragMode,
        sortMenuElements,
    };
});