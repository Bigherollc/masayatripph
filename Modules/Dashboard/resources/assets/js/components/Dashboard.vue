<template>
    <HotelDashboard />

    <TourDashboard />

    <div class="row mt-4">
        <div class="col-md-12">
            <GraphStat/>
        </div>
    </div>
</template>

<script setup>
    import HotelDashboard from './HotelDashboard.vue';
    import TourDashboard from './TourDashboard.vue';
    import GraphStat from './GraphStat.vue'
</script>