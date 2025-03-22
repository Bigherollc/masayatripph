<script setup>
import {onMounted, ref, watch} from "vue";
import axios from "axios";
import StatCard from "./StatCard.vue";
import GraphStat from "./GraphStat.vue";

const filter_by = ref("total");
const date_range = ref([]);
const stats = ref([]);

const filters = [
    {label: "Today", value: "daily"},
    {label: "This Month", value: "monthly"},
    {label: "This Year", value: "annual"},
    // {label: "All", value: "total"},
];

const selectFilter = (value) => {
    filter_by.value = value;
};

const getStatData = async () => {
    try {
        const response = await axios.get("/api/dashboard/tours");
        stats.value = response.data;
        console.log(response.data)
    } catch (error) {
        console.error("Error fetching stats:", error);
    }
};

// Fetch data on mount and when filter changes
onMounted(getStatData);


</script>


<template>
    <div>
        <div class="row">
            <div class="col-12">
                <div class="flex justify-content-end space-x-2 align-content-center">
                    <div v-if="filter_by === 'custom'" class="pr-2">
                        <DatePicker placeholder="Select date range" size="small" v-model="date_range"
                                    :number-of-months="2" selection-mode="range"/>
                    </div>
                    <div>
                        <template v-for="filter in filters">
                            <Button
                                :severity="filter_by === filter.value ? 'info' : 'secondary'"
                                @click="selectFilter(filter.value)"
                                size="small" :label="filter.label"
                                :variant="filter_by === filter.value ? '' : 'text'"
                                :raised="filter_by === filter.value"/>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-2 col-sm-4 d-flex align-items-stretch">
                <StatCard class="w-full" :stat="{
                    label: 'Revenue',
                    value: stats[filter_by+'Revenue']
                }"/>
            </div>
            <div class="col-md-2 col-sm-4 d-flex align-items-stretch">
                <StatCard class="w-full" :stat="{
                    label: 'Masaya Revenue',
                    value: stats[filter_by+'MasayaRevenue']
                }"/>
            </div>
            <div class="col-md-2 col-sm-4 d-flex align-items-stretch">
                <StatCard class="w-full" :stat="{
                    label: 'Epic Revenue',
                    value: stats[filter_by+'EpicRevenue']
                }"/>
            </div>
            <div class="col-md-2 col-sm-4 d-flex align-items-stretch">
                <StatCard class="w-full" :stat="{
                    label: 'Bookings',
                    value: stats[filter_by+'Bookings']
                }"/>
            </div>
            <div class="col-md-2 col-sm-4 d-flex align-items-stretch">
                <StatCard class="w-full" :stat="{
                    label: 'Active Bookings',
                    value: stats['activeVouchers']
                }"/>
            </div>
            <div class="col-md-2 col-sm-4 d-flex align-items-stretch">
                <StatCard class="w-full" :stat="{
                    label: 'Tour Voucher Sold',
                    value: stats['annualTourVouchersSold']
                }"/>
            </div>
        </div>


        <div class="row mt-4">
            <div class="col-md-12">
                <GraphStat/>
            </div>
        </div>

    </div>
</template>

<style scoped>

</style>
