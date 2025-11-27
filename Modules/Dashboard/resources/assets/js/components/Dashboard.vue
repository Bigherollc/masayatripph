<template>
    <HotelDashboard />

    <TourDashboard />
    <DiningDashboard />

    <div class="row mt-4">
        <div class="col-md-12">
            <GraphStat/>
        </div>
    </div>
</template>

<script setup>
    import HotelDashboard from './HotelDashboard.vue';
    import TourDashboard from './TourDashboard.vue';
    import DiningDashboard from './DiningDashboard.vue';
    import GraphStat from './GraphStat.vue'
</script>