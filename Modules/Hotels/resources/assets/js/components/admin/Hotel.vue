<template>
    <Filters
        :property-types="propertyTypes"
    />
    <Table
        :user="user"
        :hotels="hotels"
        :columns="columns"
        :user-permissions="userPermissions"
    />
</template>

<script setup>
    import Filters from './Filters.vue';
    import Table from './Table.vue';

    const props = defineProps({
		user: Object,
		hotels: Array,
		columns: Array,
		userPermissions: Array,
		propertyTypes: Array,
	})
</script>