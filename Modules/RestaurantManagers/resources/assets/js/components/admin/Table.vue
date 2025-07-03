<template>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Restaurants</h5>
                <small class="text-muted">Below are the list of restaurants.</small>
            </div>
            <button
                @click="addRestaurant"
                class="btn btn-primary"
                :disabled="loading"
            >
                <i class="fas fa-plus"></i> Add Restaurant
            </button>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                    <span class="me-2">Items per page</span>
                    <select v-model="itemsPerPage" class="form-select form-select-sm" style="width: 80px;">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="text-muted">
                    Showing {{ startItem }} to {{ endItem }} of {{ totalItems }} entries
                </div>
            </div>
            
            <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th style="width: 120px;">City</th>
                        <th style="width: 120px;">Country</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="restaurant in restaurants" :key="restaurant.id">
                        <td class="fw-bold">{{ restaurant.id }}</td>
                        <td>
                            <div class="fw-semibold text-primary">{{ restaurant.name }}</div>
                        </td>
                        <td class="text-muted">{{ restaurant.address }}</td>
                        <td>{{ restaurant.city }}</td>
                        <td>{{ restaurant.country }}</td>
                        <td>
                            <span 
                                :class="restaurant.status === 'Active' ? 'badge bg-success' : 'badge bg-secondary'"
                            >
                                {{ restaurant.status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button
                                    @click="editRestaurant(restaurant)"
                                    class="btn btn-outline-primary btn-sm"
                                    title="Edit"
                                >
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button
                                    @click="viewRestaurant(restaurant)"
                                    class="btn btn-outline-info btn-sm"
                                    title="View"
                                >
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button
                                    @click="deleteRestaurant(restaurant)"
                                    class="btn btn-outline-danger btn-sm"
                                    title="Delete"
                                >
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="restaurants.length === 0">
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-utensils fa-3x mb-3"></i>
                                <h5>No Restaurants Found</h5>
                                <p>No restaurants have been added yet. Start by creating your first restaurant.</p>
                                <button
                                    @click="addRestaurant"
                                    class="btn btn-primary"
                                    :disabled="loading"
                                >
                                    <i class="fas fa-plus"></i> Add First Restaurant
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
                <li class="page-item" :class="{ disabled: currentPage === 1 }">
                    <a class="page-link" href="#" @click.prevent="changePage(currentPage - 1)" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <li 
                    class="page-item" 
                    v-for="page in visiblePages" 
                    :key="page"
                    :class="{ active: page === currentPage }"
                >
                    <a class="page-link" href="#" @click.prevent="changePage(page)">{{ page }}</a>
                </li>
                <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                    <a class="page-link" href="#" @click.prevent="changePage(currentPage + 1)" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
        </div>
    </div>
</template>

<script setup>
    import { ref, computed, onMounted } from 'vue';

    const props = defineProps({
        user: Object,
        managerData: Object,
        userPermissions: Array,
    });

    const loading = ref(false);
    const itemsPerPage = ref(10);
    const currentPage = ref(1);
    
    // Sample restaurant data - replace with actual API call
    const restaurants = ref([
        {
            id: 1,
            name: 'jolibee',
            address: '2/F, Newport World Resorts, Grand Wing, Pasay City, Metro Manila, Philippines',
            city: 'manila',
            country: 'Philippines',
            status: 'Active'
        }
    ]);

    const totalItems = computed(() => restaurants.value.length);
    const totalPages = computed(() => Math.ceil(totalItems.value / itemsPerPage.value));
    const startItem = computed(() => (currentPage.value - 1) * itemsPerPage.value + 1);
    const endItem = computed(() => Math.min(currentPage.value * itemsPerPage.value, totalItems.value));

    const visiblePages = computed(() => {
        const pages = [];
        const start = Math.max(1, currentPage.value - 2);
        const end = Math.min(totalPages.value, currentPage.value + 2);
        
        for (let i = start; i <= end; i++) {
            pages.push(i);
        }
        return pages;
    });

    const changePage = (page) => {
        if (page >= 1 && page <= totalPages.value) {
            currentPage.value = page;
            // Here you would typically fetch new data for the page
            loadRestaurants();
        }
    };

    const loadRestaurants = async () => {
        loading.value = true;
        try {
            // Here you would make an API call to fetch restaurants
            // const response = await fetch(`/api/restaurants?page=${currentPage.value}&limit=${itemsPerPage.value}`);
            // restaurants.value = await response.json();
            
            // For now, using sample data
            console.log(`Loading restaurants for page ${currentPage.value}`);
        } catch (error) {
            console.error('Error loading restaurants:', error);
        } finally {
            loading.value = false;
        }
    };

    const addRestaurant = () => {
        console.log('Add Restaurant clicked');
        // Here you would typically open a modal or navigate to create form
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
        if (confirm(`Are you sure you want to delete "${restaurant.name}"?`)) {
            loading.value = true;
            console.log('Deleting restaurant:', restaurant);
            
            // Here you would typically make an API call to delete
            setTimeout(() => {
                restaurants.value = restaurants.value.filter(r => r.id !== restaurant.id);
                loading.value = false;
            }, 1000);
        }
    };

    onMounted(() => {
        loadRestaurants();
    });
</script>

<style scoped>
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
        font-size: 0.875rem;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
        padding: 0.75rem;
    }
    
    .table td {
        font-size: 0.875rem;
        color: #6c757d;
        vertical-align: middle;
        padding: 0.875rem 0.75rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .fw-semibold {
        font-weight: 600;
    }
    
    .text-primary {
        color: #506ee4 !important;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
        font-weight: 500;
    }
    
    .btn-group-sm > .btn, .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        border-radius: 0.25rem;
    }
    
    .btn-outline-primary {
        color: #506ee4;
        border-color: #506ee4;
    }
    
    .btn-outline-primary:hover {
        color: #fff;
        background-color: #506ee4;
        border-color: #506ee4;
    }
    
    .btn-outline-info {
        color: #17a2b8;
        border-color: #17a2b8;
    }
    
    .btn-outline-info:hover {
        color: #fff;
        background-color: #17a2b8;
        border-color: #17a2b8;
    }
    
    .btn-outline-danger {
        color: #e74c3c;
        border-color: #e74c3c;
    }
    
    .btn-outline-danger:hover {
        color: #fff;
        background-color: #e74c3c;
        border-color: #e74c3c;
    }
    
    .btn-primary {
        background-color: #506ee4;
        border-color: #506ee4;
    }
    
    .btn-primary:hover {
        background-color: #2f53df;
        border-color: #2449dd;
    }
    
    .form-select-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .pagination .page-link {
        color: #506ee4;
        border: 1px solid #dee2e6;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #506ee4;
        border-color: #506ee4;
    }
    
    .pagination .page-link:hover {
        color: #2f53df;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }
    
    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e3e6f0;
    }
</style>
