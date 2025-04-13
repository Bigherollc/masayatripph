<script setup>
import { onMounted, ref, watch } from "vue";
import axios from "../axios";
import StatCard from "./StatCard.vue";
import GraphStat from "./GraphStat.vue";

const filter_by = ref("all");
const date_range = ref([]);
const stats = ref([
    { label: "-", value: 0 },
    { label: "-", value: 0 },
    { label: "-", value: 0 },
    { label: "-", value: 0 },
    // { label: "-", value: 0 },
    // { label: "-", value: 0 },
]);

const filters = [
    { label: "Custom", value: "custom" },
    { label: "All", value: "all" },
    { label: "Today", value: "daily" },
    { label: "This Week", value: "weekly" },
    { label: "This Month", value: "monthly" },
    { label: "This Year", value: "yearly" },
];

const selectFilter = (value) => {
    filter_by.value = value;
};

const getStatData = async () => {
    try {
        const response = await axios.get("/api/v1/hotel-dashboard/get-stat-data", {params:{
                filter_by: filter_by.value,
                date_range: date_range.value,
            }});
        stats.value = response.data;
    } catch (error) {
        console.error("Error fetching stats:", error);
    }
};

// Fetch data on mount and when filter changes
onMounted(getStatData);
watch(filter_by, ()=>{
    if(filter_by.value !== 'custom'){
        getStatData();
    }

});
watch( date_range, ()=>{
    date_range.value = [];
    if(date_range.value.length === 2){
        getStatData();
    }
});

// ⬇️ NEW: Export Logic
const reportType = ref("booking");
const granularity = ref("monthly");
const startDate = ref("");
const endDate = ref("");
const showExportMenu = ref(false);

const toggleExportMenu = () => {
    showExportMenu.value = !showExportMenu.value;
};

const exportFile = (format) => {
    const params = new URLSearchParams({
        report_type: reportType.value,
        granularity: granularity.value,
        start_date: startDate.value,
        end_date: endDate.value,
        format,
    });

    // trigger file download via backend
    window.open(`/api/export-report?${params.toString()}`, "_blank");
};
</script>


<template>
    <div>
        <div class="row">
            <div class="col-12">
                <div class="flex justify-content-end space-x-2 align-content-center">
                    <div v-if="filter_by === 'custom'" class="pr-2">
                        <DatePicker placeholder="Select date range" size="small" v-model="date_range" :number-of-months="2" selection-mode="range" />
                    </div>
                    <div >
                        <template v-for="filter in filters">
                            <Button
                                :severity="filter_by === filter.value ? 'info' : 'secondary'"
                                @click="selectFilter(filter.value)"
                                size="small" :label="filter.label"
                                :variant="filter_by === filter.value ? '' : 'text'"
                                :raised="filter_by === filter.value" />
                        </template>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="col-12 report-export">
                    
                    <select v-model="reportType" class="col-3">
                        <option value="booking">Booking Financial Report</option>
                        <option value="masaya">Masaya Financial Report</option>
                    </select>

                    <select v-model="granularity" class="col-2">
                        <option value="daily">Daily</option>
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>

                    <input type="date" v-model="startDate" class="col-2" />
                    <input type="date" v-model="endDate" class="col-2" />

                    <div class="col-2 export-dropdown relative inline-block text-left">
                        <button @click="toggleExportMenu" class="export-btn">
                            Export ▼
                        </button>
                        <div v-if="showExportMenu" class="export-menu absolute z-10 bg-white border mt-1 w-40 rounded shadow">
                            <ul class="py-1 text-sm">
                                <li>
                                    <a @click="exportFile('excel')" href="#" class="block px-4 py-2 hover:bg-gray-100">Export Excel</a>
                                </li>
                                <li>
                                    <a @click="exportFile('csv')" href="#" class="block px-4 py-2 hover:bg-gray-100">Export CSV</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <template v-for="stat in stats">
                <div class="col-md-3 col-sm-6 d-flex align-items-stretch">
                    <StatCard class="w-full" :stat="stat"/>
                </div>
            </template>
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
