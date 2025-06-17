<template>
    <div :class="baseStyle">
        <MenuItemWidget v-if="item" :items="item.elements" />
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import axios from "axios";
import { route } from 'ziggy-js';
import MenuItemWidget from "../Components/MenuItemWidget.vue";

const props = defineProps({
    location: String,
    baseStyle: String,
});
const request = axios.create();
const item = ref(null);

onMounted(() => {
    getMenu(props.location);
});

async function getMenu(location) {
    const response = await request.get(route("menu.fetch"), {
        params: {
            location,
        },
    });
    const { data } = response;

    item.value = data;

    console.log(data);
}
</script>
