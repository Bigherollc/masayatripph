<template>
    <div class="restaurant-manager-dashboard">
        <!-- Header Section -->
        <div class="header">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <h1>Restaurant Manager Dashboard</h1>
                        <div class="manager-info">
                            <strong>{{ managerData.name }}</strong> - {{ managerData.designation }}
                            <span v-if="managerData.role" class="badge bg-primary ms-2">{{ managerData.role.toUpperCase() }}</span>
                            <br>
                            <span v-if="managerData.restaurant">{{ managerData.restaurant.name }}</span>
                            <span v-else class="text-muted">No restaurant assigned yet</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="manager-actions">
                            <button class="btn btn-light btn-sm me-2">
                                <i class="fas fa-cog"></i> Settings
                            </button>
                            <button class="btn btn-light btn-sm" @click="logout">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="container">
            <!-- No Restaurant Assigned Notice -->
            <div v-if="!managerData.hasRestaurant" class="alert alert-info mb-4">
                <div class="row">
                    <div class="col-md-8">
                        <h5><i class="fas fa-info-circle"></i> Welcome to Restaurant Manager Dashboard</h5>
                        <p class="mb-2">You haven't been assigned to any restaurant yet. Please contact the administrator to get assigned to a restaurant, or create your own restaurant profile.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Restaurant Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Cards (only show when restaurant is assigned) -->
            <div v-if="managerData.hasRestaurant" class="stats-cards">
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-value">{{ stats.todayBookings }}</div>
                            <div class="stat-label">Today's Bookings</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-value">{{ stats.monthlyRevenue }}</div>
                            <div class="stat-label">Monthly Revenue</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-value">{{ stats.tableCapacity }}</div>
                            <div class="stat-label">Table Capacity</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-value">{{ stats.avgRating }}</div>
                            <div class="stat-label">Average Rating</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management Sections (only show when restaurant is assigned) -->
            <div v-if="managerData.hasRestaurant"  class="row">
                <div class="col-md-6">
                    <div class="management-section">
                        <h3><i class="fas fa-calendar-alt"></i> Reservations</h3>
                        <p>Manage today's reservations and upcoming bookings.</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm">View All</button>
                            <button class="btn btn-outline-primary btn-sm">New Reservation</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="management-section">
                        <h3><i class="fas fa-utensils"></i> Menu Management</h3>
                        <p>Update menu items, prices, and availability.</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm">Edit Menu</button>
                            <button class="btn btn-outline-primary btn-sm">Add Item</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="management-section">
                        <h3><i class="fas fa-users"></i> Staff Management</h3>
                        <p>Manage staff schedules and performance.</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm">View Staff</button>
                            <button class="btn btn-outline-primary btn-sm">Schedule</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="management-section">
                        <h3><i class="fas fa-chart-bar"></i> Analytics</h3>
                        <p>View restaurant performance and insights.</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm">View Reports</button>
                            <button class="btn btn-outline-primary btn-sm">Export Data</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'RestaurantDashboard',
    props: {
        managerData: {
            type: Object,
            default: () => ({
                id: 1,
                name: 'Manager Name',
                designation: 'Restaurant Manager',
                restaurant: {
                    name: 'Restaurant Name'
                },
                hasRestaurant: false
            })
        }
    },
    data() {
        return {
            stats: {
                todayBookings: 12,
                monthlyRevenue: '₱25,000',
                tableCapacity: 50,
                avgRating: 4.5
            }
        }
    },
    mounted() {
        this.loadDashboardData();
    },
    methods: {
        loadDashboardData() {
            // Load real-time dashboard data
            this.fetchStats();
        },
        fetchStats() {
            // Fetch actual statistics from API
            // This would typically be an axios call
            console.log('Loading restaurant statistics...');
        },
        logout() {
            // Call the global logout function
            if (window.logout) {
                window.logout();
            }
        }
    }
}
</script>

<style scoped>
.manager-actions .btn {
    margin-left: 0.5rem;
}

.stats-cards {
    position: relative;
    z-index: 10;
}

.management-section {
    transition: transform 0.2s ease;
}

.management-section:hover {
    transform: translateY(-2px);
}
</style>
