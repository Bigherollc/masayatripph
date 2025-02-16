<script setup>
defineProps({
    stat: Object
})
</script>

<template>
    <div class="card report-card w-100">
        <div class="card-body">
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

</style>
