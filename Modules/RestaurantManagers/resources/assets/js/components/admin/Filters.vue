<template>
    <div class="card">
        <div class="card-header">
            <h5>Filter Restaurant</h5>
            <small>Select filter button to view results.</small>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 col-12">
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input
                            id="search"
                            placeholder="Search..."
                            v-model="filters.search"
                            @input="debounceSearch(filters.search)"
                            class="form-control w-100"
                        />
                    </div>
                </div>
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select
                            id="status"
                            v-model="filters.status"
                            @change="updateFilter('status', filters.status)"
                            class="form-control w-100"
                        >
                            <option value="">All</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select
                            id="role"
                            v-model="filters.role"
                            @change="updateFilter('role', filters.role)"
                            class="form-control w-100"
                        >
                            <option value="">All Roles</option>
                            <option value="owner">Owner</option>
                            <option value="manager">Manager</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-12">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <select
                            id="location"
                            v-model="filters.location"
                            @change="updateFilter('location', filters.location)"
                            class="form-control w-100"
                        >
                            <option value="">All Locations</option>
                            <option value="manila">Manila</option>
                            <option value="cebu">Cebu</option>
                            <option value="davao">Davao</option>
                        </select>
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
    import { ref } from 'vue';

    // Use reactive filters
    const filters = ref({
        search: '',
        status: '',
        role: '',
        location: ''
    });

    const debounceSearch = (value) => {
        // Simple debounce implementation
        clearTimeout(debounceSearch.timer);
        debounceSearch.timer = setTimeout(() => {
            updateFilter('search', value);
        }, 300);
    };

    const updateFilter = (field, value) => {
        // Update filters and trigger data refresh
        console.log(`Filter updated: ${field} = ${value}`);
        // Here you would typically call an API or emit an event
    };

    const resetFilters = () => {
        filters.value = {
            search: '',
            status: '',
            role: '',
            location: ''
        };
        console.log('Filters reset');
        // Here you would typically call an API or emit an event
    };
</script>

<style scoped>
.btn-primary {
    color: #fff;
    background-color: #506ee4;
    border-color: #506ee4;
}

.btn-primary:hover {
    color: #fff;
    background-color: #2f53df;
    border-color: #2449dd;
}
</style>
