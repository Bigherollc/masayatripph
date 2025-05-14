<template>
    <div class="card">
        <div class="card-header">
            <h5>Filter Hotel</h5>
            <small>Select filter button to view results.</small>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 col-12">
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input
                            id="search"
                            placeholder="Search"
                            v-model="filters.search"
                            @input="debounceSearch(filters.search)"
                            class="form-control w-100"
                        />
                    </div>
                </div>
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <Select
                            id="status"
                            name="status"
                            :options="statuses"
                            option-label="name"
                            option-value="value"
                            v-model="filters.status"
                            @change="updateFilter('status', filters.status)"
                            class="w-100"
                        />
                    </div>
                </div>
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label for="featured">Featured</label>
                        <Select
                            id="featured"
                            name="featured"
                            :options="featuredStatuses"
                            option-label="name"
                            option-value="value"
                            v-model="filters.featured"
                            @change="updateFilter('featured', filters.featured)"
                            class="w-100"
                        />
                    </div>
                </div>
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label for="propertyType">Property Type</label>
                        <Select
                            id="propertyType"
                            name="propertyType"
                            :options="propertyTypes"
                            option-label="name"
                            option-value="value"
                            v-model="filters.propertyType"
                            @change="updateFilter('propertyType', filters.propertyType)"
                            class="w-100"
                        />
                    </div>
                </div>
                <div class="col-md-1 col-12 d-flex justify-content-center align-items-center">
                    <button @click="resetFilters" class="btn btn-primary w-full mt-md-2">
                        Clear Filter
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref, computed } from 'vue';
    import { useStore } from 'vuex';
    import Select from 'primevue/select';

    const store = useStore();

    const props = defineProps({
        propertyTypes: Array,
    });

    // Use the store's filters directly
    const filters = computed(() => store.state.admin.filters);

    const statuses = ref([
        { value: 'all', name: 'All' },
        { value: '1', name: 'Active Hotel' },
        { value: '0', name: 'Inactive Hotel' },
    ]);

    const featuredStatuses = ref([
        { value: 'all', name: 'All' },
        { value: '1', name: 'Only Featured' },
        { value: '0', name: 'Not Featured' },
    ]);

    // const perPages = ref([
    //     { value: 5, name: '5' },
    //     { value: 10, name: '10' },
    //     { value: 25, name: '25' },
    //     { value: 50, name: '50' },
    //     { value: 100, name: '100' },
    // ]);

    // Methods
    const debounceSearch = _.debounce(() => {
        updateFilter('search', filters.value.search);
    }, 300);

    // Update a single filter value
    const updateFilter = (key, value) => store.dispatch('admin/updateFilter', { [key]: value });

    const resetFilters = () => store.dispatch('admin/resetFilters');
</script>

<style scoped>
/* Add any custom styles here */
</style>