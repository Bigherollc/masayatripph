<script setup>
    import { onMounted, ref, watch, computed } from "vue";
    import { useStore } from 'vuex';
    import StatCard from "./StatCard.vue";

    const store = useStore();
        
    const dateRange = computed(() => store.state.dateRange);    
    const filter_by = computed(() => store.state.filter_by);
    const isLoading = computed(() => store.state.isLoading);

    const stats = ref([
        { label: 'Total Revenue', value: 0, key: 'total_revenue' },
        { label: 'Total Bookings', value: 0, key: 'total_bookings', url: '/transaction/travelPackage' },
        { label: 'Active Bookings', value: 0, key: 'active_bookings' },
        { label: 'Masaya Revenue', value: 0, key: 'masaya_points_revenue' },
    ]);

    const getStatData = async () => {
        try {
            const { data } = await store.dispatch('getStatData', 'dining');
            stats.value = stats.value.map(stat => {
                const match = data.find(obj => obj.key === stat.key)
                return {
                    ...stat,
                    value: match.value ?? 0
                }
            })
        } catch (error) {
            
        }
    };

    // Fetch data on mount and when filter changes
    onMounted(getStatData);

    watch([filter_by, dateRange], () => {
        getStatData();
    });
</script>


<template>
    <div>
        <div class="row">
            <div class="col-12">
                <div class="flex justify-content-start align-content-center">
                    <span class="text-xl">Dining</span>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <template v-for="stat in stats">
                <div class="col-md-3 col-sm-6 d-flex align-items-stretch">
                    <StatCard class="w-full" :stat="stat" :is-loading="isLoading" />
                </div>
            </template>
        </div>
    </div>
</template>

<style scoped>

</style>
