<script setup>
import {computed, onMounted, ref} from "vue";

import {usePage} from "@inertiajs/vue3";
import {useDeviceDetection} from "@/Composables/useDeviceDetection.js";

const props = defineProps({
    widgets: Array,
})

const components = ref([]);
const mainContentName = `main-content-barnet-page-widgets}`;
const loadComponent = async () => {
    for (const widget of props.widgets) {

        const componentModule = await import(/* @vite-ignore */ widget.path);
        components.value.push(
            {
                ...componentModule.default,
                list: widget.selected_items,
                items: widget.items,
                section: widget.section,
                field_value: widget.field_value,
                // __name: widget.name,
            });
    }

};

onMounted(async () => {
    await loadComponent();
});
const { device } = useDeviceDetection();
const isVisible = (field) => {

  const user = usePage().props.auth.user;

  if (field) {
    // Hide widget on all devices
    if (field['hide_widget_on_all_devices']) {
      return false;
    }

    // Device-specific visibility
    if (device.value === 'mobile' && field['hide_on_mobile']) return false;
    if (device.value === 'tablet' && field['hide_on_tablet']) return false;
    if (device.value === 'desktop' && field['hide_on_desktop']) return false;

    // Hide based on login status
    if (field['hide_when_logged_in'] && user) return false;
    if (field['hide_when_logged_out'] && !user) return false;
  }

  return true;
};
</script>

<template>

    <template v-for="(component,index) in components" :key="index">
      <template v-if="isVisible(component?.field_value)">
        <component v-if="component.__name !== 'Main Content'" :field-value="component?.field_value" :section="component?.section" :list="component?.items" :items="component?.list"
                   :is="component"/>
        <div v-else>
          <slot/>
        </div>
      </template>


    </template>
</template>

<style scoped>

</style>  
