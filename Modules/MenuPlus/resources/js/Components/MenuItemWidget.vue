<template>
    <ul :class="`mp-menu`">
        <li
            v-for="element in item.elements"
            :class="`mp-menu-element ${element.items.length == 0 && 'link'}`"
        >
            <a
                v-if="element.visible"
                :href="element.link"
                :id="element.metadata?.id"
                :class="`mp-menu-element-link ${element.metadata?.class}`"
            >
                <i
                    v-if="element.metadata.icon"
                    :class="`mp-menu-element-icon ${element.metadata.icon.prefix} fa-${element.metadata.icon.iconName}`"
                >
                </i>
                <span class="mp-menu-element-label">{{ element.label }}</span>
            </a>
            <MenuItemWidget
                v-if="element.items.length > 0"
                :items="element.items"
            />
        </li>
    </ul>
</template>

<script setup>
import { ref } from "vue";

const props = defineProps({
    items: {
        type: Array,
        default: [],
    },
});

const item = ref({
    elements: props.items,
});
</script>