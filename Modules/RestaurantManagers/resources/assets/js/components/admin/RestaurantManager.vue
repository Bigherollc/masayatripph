<template>
    <Filters />

    <Table
        :user="user"
        :manager-data="managerData"
        :user-permissions="userPermissions"
    />
</template>

<script setup>
    import Filters from './Filters.vue';
    import Table from './Table.vue';

    const props = defineProps({
        user: Object,
        managerData: Object,
        userPermissions: Array,
    })
</script>
