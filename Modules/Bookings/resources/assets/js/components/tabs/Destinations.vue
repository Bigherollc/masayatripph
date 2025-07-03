<template>
    <div class="position-relative">
        <div class="row px-0 md:px-2 g-2 g-md-3 pb-4">
            <div class="col-lg-12">
                <Select 
                    v-model="selectedDestination" 
                    :options="destinations"  
                    optionLabel="country" 
                    :placeholder="props.translations.destination || 'Destination'" 
                    class="w-full" 
                />
            </div>
        </div>
        <Button
            @click="search()"
            :label="props.translations.search || 'Search'"
            icon="pi pi-search"
            :loading="loading"
            :disabled="loading"
            class="search-btn w-6"
            size="large"
            raised
        />
    </div>
 </template>
 
 <script setup>
    import { ref, onMounted } from "vue"
    import axios from "axios"

    // Define props to receive translations and loading state
    const props = defineProps({
        loading: {
            type: Boolean,
            default: false
        },
        translations: {
            type: Object,
            default: () => ({})
        }
    })
   
    const selectedDestination = ref("");
    const destinations = ref([]);
    const loading = ref(false);

    onMounted(() => {
        getDestinations();
    });

    const getDestinations = async () => {
        const response = await axios.get(`/api/public/destinations/all`);
        destinations.value = response.data;
    };

    const search = () => {
        window.location.href = `/destinationDetail/${selectedDestination.value.id}?destination=${encodeURIComponent(
            selectedDestination.value.country
        )}`;
    };


 </script>
 
 