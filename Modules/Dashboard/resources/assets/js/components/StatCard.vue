<script setup>
    import { ref, defineProps } from 'vue';

    defineProps({
        stat: Object
    })

    const linkLabels = ref([
        'Total Bookings',
        'Transactions'
    ]);

    const handleClick = (label) => {
        switch (label) {
            case 'Total Bookings': 
                window.location.href = '/hotel/bookings/?status=all';
                break;
            case 'Transactions': 
                window.location.href = '/transaction/room';
                break;
        }
    }

    const isLinkLabel = (label) => {
        return linkLabels.value.includes(label)
    }
</script>

<template>
    <div class="card report-card w-100">
        <div class="card-body" :class="{ 'is-link': isLinkLabel(stat['label']) }" @click="handleClick(stat['label'])">                
            <div class="row d-flex justify-content-center">                
                <div class="col-12 text-center">
                    <h2 class="my-3 text-primary font-semibold font-34">{{stat['value']}}</h2>
                    <h2 class="text-dark font-14">{{stat['label']}}</h2>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .is-link {
        cursor: pointer;
        color: #0ea5e9;
    }
    .is-link:hover {
        color: #0284C7;
    }
</style>
