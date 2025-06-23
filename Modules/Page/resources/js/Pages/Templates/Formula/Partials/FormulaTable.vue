<script setup>
defineProps({
    data: Array
})
</script>

<template>
<table class="w-full border-collapse border border-barnet-accent-5">
    <tr>
        <th>PHASE</th>
        <th>MATERIAL NAME</th>
        <th>INCI</th>
        <th>SUPPLIER</th>
        <th>PROPERTIES</th>
        <th>%</th>
    </tr>
    <template v-for="item in data" :key="item.f_inci">
        <tr class="even:bg-gray-200">
            <td>{{item.phase}}</td>
            <td>{{item.f_material}}</td>
            <td>{{item.f_inci}}</td>
            <td>{{item.f_supplier}}</td>
            <td>{{item.f_properties}}</td>
            <td>{{item.f_percent}}</td>
        </tr>
    </template>
</table>
</template>

<style scoped>
th{
    @apply bg-primary-600 px-2 py-1 text-white text-barnet-medium italic font-200
}
td {
    @apply p-4
}

table,tr,td,th{
    @apply border-collapse border border-barnet-accent-5
}

</style>
