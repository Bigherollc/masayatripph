<template>
    <Toast />
    <ConfirmDialog />
    <div class="card">
        <div class="card-header">
            <!-- <h5>{{ status ? 'Active' : 'Inactive' }} Hotels</h5> -->
            <small>Below are the list of hotels.</small>
        </div>
        <div class="card-body">
            <Toolbar class="mb-6 border-0">
                <template #start>
                    <InputText v-model="search" placeholder="Search" class="mr-2" @input="onSearchInput" @keydown.enter="fetchHotels" />
                </template>
                <template #end>
                    <Button
                        v-if="canCreate"
                        label="Add Hotel"
                        icon="pi pi-plus"
                        class="mr-2 primary"
                        as="a"
                        href="/hotel/create"
                        :disabled="loading"
                    />
                    <Button
                        v-if="canDelete"
                        label="Delete Selected"
                        icon="pi pi-trash"
                        severity="danger"
                        outlined
                        @click="deleteHotels"
                        :disabled="!selectedHotels.length || loading"
                    />
                </template>
            </Toolbar>
            <DataTable
                :value="hotels"
                :loading="loading"
                :rowsPerPageOptions="[5, 10, 25, 50, 100]"
            >
                <Column headerStyle="width: 3rem" :exportable="false">
                    <template #header>
                        <Checkbox 
                            :indeterminate="selectAllIndeterminate"
                            :modelValue="selectedHotels.length > 0"
                            @click="toggleSelectAll()"
                            binary
                        />
                    </template>
                    <template #body="slotProps">
                        <Checkbox
                            binary
                            :modelValue="selectedHotels.includes(slotProps.data.id)"
                            @change="toggleRowSelection(slotProps.data.id)"
                            :disabled="slotProps.data.isFeatured || loading"
                            :aria-label="`Select ${slotProps.data.hotelName}`"
                        />
                    </template>
                </Column>
                <Column
                    v-for="(column, index) in columns"
                    :key="index"
                    :field="column.field"
                    :header="column.title"
                    :sortable="column.sortable"
                    :style="{ width: column.width }"
                >
                    <template #body="slotProps">
                        <span v-if="column.field === 'isFeatured'">
                            <span v-if="slotProps.data.isFeatured" class="badge-featured">FEATURED</span>
                        </span>
                        <span v-else-if="column.type === 'datetime'">
                            {{ formatDate(getNestedValue(slotProps.data, column.field)) }}
                        </span>
                        <span v-else>
                            {{ getNestedValue(slotProps.data, column.field) }}
                        </span>
                    </template>
                </Column>
                <Column header="Actions" :exportable="false">
                    <template #body="slotProps">
                        <div class="btn-group shadow-none border-0" role="group">
                            <Button
                                icon="fas fa-home"
                                class="p-button-text p-button-secondary"
                                :disabled="loading"
                                :href="`/hotel/ratePlan/${slotProps.data.encrypted_id}`"
                                label="Manage Hotel"
                                as="a"
                            />
                            <Button
                                v-if="canEdit"
                                icon="fas fa-pen"
                                class="p-button-text p-button-secondary"
                                :disabled="loading"
                                :href="`/hotel/view/${slotProps.data.encrypted_id}`"
								label="Edit Hotel"
                                as="a"
                            />
                            <Button
                                v-if="canEdit"
                                :icon="slotProps.data.status ? 'fas fa-toggle-on' : 'fas fa-toggle-off'"
                                class="p-button-text p-button-secondary"
                                :class="slotProps.data.status ? 'text-success' : 'text-muted'"
                                :disabled="loading"
                                @click="() => setStatus(slotProps.data)"
								:label="slotProps.data.status ? 'Deactivate' : 'Activate'"
                            />
                            <Button
                                v-if="canEdit"
                                icon="fas fa-star"
                                class="p-button-text p-button-secondary"
                                :class="slotProps.data.isFeatured ? 'text-warning' : 'text-muted'"
                                :disabled="loading"
                                @click="() => setFeatured(slotProps.data)"
								:label="slotProps.data.isFeatured ? 'Remove featured' : 'Set featured'"
                            />
                            <Button
                                v-if="canDelete"
                                icon="fas fa-trash"
                                class="p-button-text p-button-secondary"
                                :class="slotProps.data.isFeatured ? 'text-muted' : 'text-danger'"
                                :disabled="slotProps.data.isFeatured || loading"
                                @click="() => deleteHotel(slotProps.data)"
								label="Delete Hotel"
                            />
                        </div>
                    </template>
                </Column>
            </DataTable>
            <!-- Add the Paginator component -->
            <Paginator
                :first="first"
                :rows="rowsPerPage"
                :totalRecords="totalRecords"
                :rowsPerPageOptions="[5, 10, 25, 50, 100]"
                @page="onPage"
            />
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useStore } from 'vuex';
import { useToast } from 'primevue/usetoast';
import { useConfirm } from 'primevue/useconfirm';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Toolbar from 'primevue/toolbar';
import Checkbox from 'primevue/checkbox';
import Paginator from 'primevue/paginator';
import InputText from 'primevue/inputtext';

const confirm = useConfirm();
const toast = useToast();
const store = useStore();

const props = defineProps({
    user: Object,
    columns: Array,
    userPermissions: Array,
});

const selectedHotels = ref([]);
const loading = computed(() => store.state.admin.loading);

// Computed properties for hotels and pagination
const hotels = computed(() => store.state.admin.hotels);
const pagination = computed(() => store.state.admin.pagination);

const rowsPerPage = computed(() => pagination.value.perPage);
const totalRecords = computed(() => pagination.value.total);
const currentPage = computed(() => pagination.value.current_page);
const first = computed(() => (currentPage.value - 1) * rowsPerPage.value);

const canCreate = computed(() => props.userPermissions.includes('hotel management create'));
const canDelete = computed(() => props.userPermissions.includes('hotel management delete'));
const canEdit = computed(() => props.userPermissions.includes('hotel management update') );
const selectAllIndeterminate = computed(() =>
    selectedHotels.value.length > 0 &&
    selectedHotels.value.length < hotels.value.length
);

const search = ref('');

const debounce = (fn, delay) => {
    let timeoutId;
    return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
};

const onSearchInput = debounce(() => {
    fetchHotels();
}, 500);

const fetchHotels = async () => {
    try {
        await store.dispatch('admin/fetchHotels', {
            search: search.value,
            page: currentPage.value,
            perPage: rowsPerPage.value,
        });
    } catch (error) {
        toast.add({
            severity: 'error',
            summary: 'Fetch Hotels Failed',
            detail: error.response?.data?.message || error.message,
            life: 4000,
        });
    }
};

watch(
    () => store.state.admin.hotels,
    (newHotels) => {
        // Remove from selectedHotels any hotel that is now featured
        const featuredIds = newHotels.filter(h => h.isFeatured).map(h => h.id);
        selectedHotels.value = selectedHotels.value.filter(id => !featuredIds.includes(id));
    },
    { immediate: true }
);

onMounted(() => {
    fetchHotels();
});

// Methods
const toggleSelectAll = () => {
    const nonFeaturedList = hotels.value.filter(item => !item.isFeatured).map(item => item.id);
    if (selectedHotels.value.length === nonFeaturedList.length) {
        selectedHotels.value = [];
    } else {
        selectedHotels.value = nonFeaturedList;
    }
};

const toggleRowSelection = (id) => {
    const index = selectedHotels.value.indexOf(id);
    if (index > -1) {
        selectedHotels.value.splice(index, 1);
    } else {
        selectedHotels.value.push(id);
    }
};

// DataTable row class for featured
const rowClass = (data) => data.isFeatured ? 'tw-bg-green-50' : '';

// Format a datetime string
const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

// Safely access nested fields
const getNestedValue = (obj, path) => {
    return path.split('.').reduce((acc, key) => acc?.[key], obj);
};

const setFeatured = (item) => confirm.require({
    message: `Are you sure you want to ${item.isFeatured ? 'remove' : 'set'} ${item.hotelName} as Featured?`,
    header: `${item.isFeatured ? 'Remove as featured' : 'Set as featured'} hotel`,
    rejectProps: {
        label: 'Cancel',
        severity: 'secondary',
        outlined: true,
    },
    acceptProps: {
        label: 'Yes',
        severity: item.isFeatured ? 'warn' : 'info',
    },
    accept: async () => {
        try {
            await store.dispatch('admin/setFeatured', item.encrypted_id);
            toast.add({
                severity: 'success',
                summary: 'Success',
                detail: `Hotel ${item.hotelName} ${item.isFeatured ? 'removed from' : 'set as'} featured.`,
                life: 3000,
            });
        } catch (error) {
            toast.add({
                severity: 'error',
                summary: 'Set Featured Failed',
                detail: error.response?.data?.message || error.message,
                life: 4000,
            });
        }
    },
});

const setStatus = async (item) => {
	try {
		await store.dispatch('admin/setStatus', item.encrypted_id);
		toast.add({
			severity: 'success',
			summary: 'Success',
			detail: `Hotel has been ${item.hotelName} ${item.status ? 'deactivated' : 'activated'}!`,
			life: 3000,
		});
	} catch (error) {
		toast.add({
			severity: 'error',
			summary: 'Set hotel status Failed',
			detail: error.response?.data?.message || error.message,
			life: 4000,
		});
	}
};

const deleteHotel = (item) => confirm.require({
    message: `Are you sure you want to delete ${item.hotelName}?`,
    header: `Delete Hotel`,
    rejectProps: {
        label: 'Cancel',
        severity: 'secondary',
        outlined: true,
    },
    acceptProps: {
        label: 'Yes',
        severity: 'danger',
    },
    accept: async () => {
        try {
            await store.dispatch('admin/delete', item.encrypted_id);
            toast.add({
                severity: 'success',
                summary: 'Deleted',
                detail: `Hotel ${item.hotelName} deleted.`,
                life: 3000,
            });
        } catch (error) {
            toast.add({
                severity: 'error',
                summary: 'Delete Failed',
                detail: error.response?.data?.message || error.message,
                life: 4000,
            });
        }
    },
});

const deleteHotels = () => confirm.require({
    message: `Are you sure you want to delete selected hotels?`,
    header: `Delete Selected Hotels`,
    rejectProps: {
        label: 'Cancel',
        severity: 'secondary',
        outlined: true,
    },
    acceptProps: {
        label: 'Yes',
        severity: 'danger',
    },
    accept: async () => {
        try {
            await store.dispatch('admin/delete', selectedHotels.value);
            toast.add({
                severity: 'success',
                summary: 'Deleted',
                detail: `Selected hotels deleted.`,
                life: 3000,
            });
            selectedHotels.value = [];
        } catch (error) {
            toast.add({
                severity: 'error',
                summary: 'Delete Failed',
                detail: error.response?.data?.message || error.message,
                life: 4000,
            });
        }
    },
});

const onPage = (event) => {
    store.commit('admin/SET_PAGINATION', {
        ...pagination.value,
        current_page: event.page + 1,
        perPage: event.rows,
    });
    fetchHotels();
};
</script>

<style scoped>
.primary {
    color: #fff;
    background-color: #506ee4;
    border-color: #506ee4;
}
.primary:hover {
    color: #fff;
    background-color: #2f53df;
    border-color: #2449dd;
}
.primary-button-text {
  	color: #506ee4;
}
.transparent-btn,
.transparent-btn:hover,
.transparent-btn:focus {
    background: transparent !important;
    box-shadow: none !important;
}
.badge-featured {
    background: #1de9b6;
    color: #fff;
    font-weight: bold;
    border-radius: 12px;
    padding: 2px 12px;
    font-size: 0.85rem;
    letter-spacing: 1px;
}
</style>