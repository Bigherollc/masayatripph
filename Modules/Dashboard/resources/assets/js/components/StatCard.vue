<script setup>
    import { defineProps } from 'vue';
    import Skeleton from 'primevue/skeleton';

    defineProps({
        stat: Object,
        isLoading: Boolean
    })

    const handleClick = (url) => {
        if (url) window.location.href = url;
    }
</script>

<template>
    <div class="card report-card w-100">
        <div class="card-body" :class="{ 'is-link': !isLoading && stat.url }" @click="handleClick(stat.url)">                
            <div class="row d-flex justify-content-center">                
                <div class="col-12 text-center">
                    <div v-if="isLoading" class="d-flex flex-column justify-content-center">
                        <Skeleton width="50%" class="mb-2"></Skeleton>
                        <Skeleton width="25%" class="mb-2"></Skeleton>
                    </div>
                    <div v-else>
                        <h2 class="my-3 text-primary font-semibold font-34">{{stat['value']}}</h2>
                        <h2 class="text-dark font-14">{{stat['label']}}</h2>
                    </div>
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
