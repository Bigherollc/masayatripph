<template>
    <div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5>My Restaurant Status</h5>
                <small>Below are the details of your restaurant assignment.</small>
            </div>
            <div>
                <button
                    @click="addRestaurant"
                    class="btn btn-primary me-2"
                    :disabled="loading"
                >
                    <i class="fas fa-plus"></i> Add Restaurant
                </button>
                <button
                    @click="deleteSelected"
                    class="btn btn-danger"
                    :disabled="!selectedItems.length || loading"
                >
                    <i class="fas fa-trash"></i> Delete Selected
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                :checked="selectAllChecked"
                                :indeterminate="selectAllIndeterminate"
                                @change="toggleSelectAll"
                            />
                        </th>
                        <th>ID</th>
                        <th>Restaurant Name</th>
                        <th>Location</th>
                        <th>Contact Number</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                    <tbody>
                        <tr v-if="managerData.hasRestaurant && managerData.restaurant">
                            <td>
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    :value="managerData.restaurant.id"
                                    v-model="selectedItems"
                                />
                            </td>
                            <td>{{ managerData.restaurant.id }}</td>
                            <td>{{ managerData.restaurant.name }}</td>
                            <td>{{ managerData.restaurant.location || 'N/A' }}</td>
                            <td>{{ managerData.restaurant.contact_number || 'N/A' }}</td>
                            <td>
                                <span class="badge bg-primary">{{ managerData.role | capitalize }}</span>
                            </td>
                            <td>
                                <span 
                                    :class="managerData.restaurant.status === 'active' ? 'badge bg-success' : 'badge bg-danger'"
                                >
                                    {{ managerData.restaurant.status | capitalize }}
                                </span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button
                                        class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        :disabled="loading"
                                    >
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="#" @click="editRestaurant(managerData.restaurant)">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#" @click="viewRestaurant(managerData.restaurant)">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#" @click="deleteRestaurant(managerData.restaurant)">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr v-else>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-utensils fa-3x mb-3"></i>
                                    <h5>No Restaurant Assigned</h5>
                                    <p>You haven't been assigned to any restaurant yet. Contact your administrator or create a new restaurant profile.</p>
                                    <button
                                        @click="createRestaurant"
                                        class="btn btn-primary"
                                        :disabled="loading"
                                    >
                                        <i class="fas fa-plus"></i> Create Restaurant Profile
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <nav aria-label="Page navigation" class="mt-3">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>

<script setup>
    import { ref, computed } from 'vue';

    const props = defineProps({
        user: Object,
        managerData: Object,
        userPermissions: Array,
    });

    const selectedItems = ref([]);
    const loading = ref(false);

    const selectAllChecked = computed(() => {
        return props.managerData.hasRestaurant && selectedItems.value.length > 0;
    });

    const selectAllIndeterminate = computed(() => {
        return selectedItems.value.length > 0 && !selectAllChecked.value;
    });

    const toggleSelectAll = (event) => {
        if (event.target.checked && props.managerData.hasRestaurant) {
            selectedItems.value = [props.managerData.restaurant.id];
        } else {
            selectedItems.value = [];
        }
    };

    const addRestaurant = () => {
        console.log('Add Restaurant clicked');
        // Here you would typically open a modal or navigate to create form
    };

    const createRestaurant = () => {
        console.log('Create Restaurant Profile clicked');
        // Here you would typically open a modal or navigate to create form
    };

    const deleteSelected = () => {
        if (selectedItems.value.length === 0) return;
        
        if (confirm('Are you sure you want to delete the selected items?')) {
            loading.value = true;
            console.log('Deleting selected items:', selectedItems.value);
            // Here you would typically make an API call to delete
            
            setTimeout(() => {
                loading.value = false;
                selectedItems.value = [];
            }, 1000);
        }
    };

    const editRestaurant = (restaurant) => {
        console.log('Edit restaurant:', restaurant);
        // Here you would typically open edit modal or navigate to edit form
    };

    const viewRestaurant = (restaurant) => {
        console.log('View restaurant:', restaurant);
        // Here you would typically open view modal or navigate to view page
    };

    const deleteRestaurant = (restaurant) => {
        if (confirm('Are you sure you want to delete this restaurant?')) {
            loading.value = true;
            console.log('Deleting restaurant:', restaurant);
            // Here you would typically make an API call to delete
            
            setTimeout(() => {
                loading.value = false;
            }, 1000);
        }
    };
</script>

<script>
    export default {
        filters: {
            capitalize(value) {
                if (!value) return '';
                return value.toString().charAt(0).toUpperCase() + value.slice(1);
            }
        }
    }
</script>

<style scoped>
    .badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
        font-size: 0.875rem;
        color: #333;
        border-bottom: 2px solid #dee2e6;
    }
    
    .table td {
        font-size: 0.875rem;
        color: #555;
        vertical-align: middle;
    }
    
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
    
    .btn-danger {
        background-color: #e74c3c;
        border-color: #e74c3c;
    }
    
    .btn-danger:hover {
        background-color: #c0392b;
        border-color: #c0392b;
    }
</style>
