<script setup>
import {onMounted, ref, watch} from "vue";
import Chart from "primevue/chart";
import axios from "axios";

const chartData = ref({
    labels: ["January", "February", "March", "April", "May", "June", "July"],
    datasets: [
        {
            label: "Revenue",
            data: [],
            borderColor: "rgb(75, 192, 192)",
            backgroundColor: "rgba(75, 192, 192, 0.2)",
            tension: 0.4,
            fill: true,
        },
        // {
        //     label: "Masaya Points",
        //     data: [],
        //     borderColor: "rgba(246,20,205,0.71)",
        //     backgroundColor: "rgba(246,20,205,0.35)",
        //     tension: 0.4,
        //     fill: true,
        // },
    ],
});

const chartOptions = ref({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true,
        },
    },
});

const filter_by = ref("this_month");
const date_range = ref([]);

const filters = [
    { label: "This Month", value: "this_month" },
    { label: "Last Month", value: "last_month" },
];

const selectFilter = (value) => {
    filter_by.value = value;
};

const getStatData = async () => {
    try {
        const response = await axios.get("/api/v1/hotel-dashboard/get-graph-data", {params:{
                filter_by: filter_by.value,
            }});
        chartData.value.labels = response.data.labels
        chartData.value.datasets[0].data = response.data.data.revenue;
    } catch (error) {
        console.error("Error fetching graph data:", error);
    }
};

onMounted(getStatData);

watch(filter_by, ()=>{
    getStatData();
});
</script>

<template>
   <div class="card">
       <div class="card-body" >
           <div class="row">
               <div class="col">
                   <div class="flex justify-content-end space-x-2 align-content-center">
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
           </div>
           <div class="row">
               <div class="col">
                   <Chart height="400" type="line" :data="chartData" :options="chartOptions"  />
               </div>
           </div>
       </div>
   </div>
</template>
