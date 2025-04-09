<template>
    <Toast />
    <ConfirmDialog></ConfirmDialog>
    <Dialog v-model:visible="visible" modal header="Delete Super Admin" :style="{ width: '30rem' }" :breakpoints="{ '1199px': '75vw', '575px': '90vw' }">
        <!-- Username Field -->
        <div class="form-group d-flex align-items-center mb-4">
            <label class="font-weight-semibold mr-3 mb-0">Attribute all permissions to:</label>
            <Select v-model="selectedSuperAdmin" :options="filteredUsers" optionLabel="name" placeholder="Select a super admin" class="w-full md:w-56" />
        </div>

        <!-- Buttons Aligned to Right -->
        <div class="d-flex justify-end">
            <div class="ml-auto">
                <Button
                    type="button"
                    label="Cancel"
                    severity="secondary"
                    :outlined="true"
                    class="mr-2"
                    @click="() => { visible = false; selectedUsers = [] }"
                    :disabled="isProcessing"
                />
                <Button
                    type="button"
                    label="Delete"
                    severity="danger"
                    :disabled="!selectedSuperAdmin || isProcessing"
                    @click="confirmDelete"
                />
            </div>
        </div>
    </Dialog>


    <DataTable
        :value="userList"
        v-model:selection="selectedUsers"
        selectionMode="multiple"
        dataKey="id"
        paginator
        :rows="10"
        :rowsPerPageOptions="[5, 10, 25, 50]"
        :globalFilterFields="['name', 'email', 'mobileNumber']"
        :filters="filters"
        filterDisplay="menu"
        responsiveLayout="scroll"
        class="table table-sm"
    >
        <!-- Header -->
        <template #header>
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <!-- Left side: Search -->
                <div class="d-flex align-items-center mb-2">
                    <!-- Search Input -->
                    <div class="input-group input-group-sm mr-4 rounded border overflow-hidden">
                        <div class="input-group-prepend border-0">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                        <InputText
                            v-model="filters.global.value"
                            placeholder="Search..."
                            class="form-control border-0"
                        />
                    </div>
                </div>

                <!-- Right side: Action Buttons -->
                <div class="d-flex align-items-center flex-wrap mb-2">
                    <!-- Create Button -->
                    <a
                        href="/superAdmin/create/1"
                        class="btn btn-primary btn-sm d-inline-flex align-items-center mr-2"
                        :disabled="isProcessing"
                    >
                        <i class="mdi mdi-plus-circle-outline mr-2"></i>
                        Create Masaya Admin User
                    </a>

                    <!-- Bulk Delete Button -->
                    <button
                        type="button"
                        id="bulkDeleteBtn"
                        class="btn btn-danger btn-sm d-inline-flex align-items-center"
                        :disabled="!selectedUsers.length || isProcessing"
                        @click="visible = true"
                    >
                        <i class="fas fa-trash mr-2"></i>
                        Delete Selected
                    </button>
                </div>
            </div>
        </template>

        <!-- Table Columns -->
        <Column selectionMode="multiple" headerStyle="width: 3rem"></Column>
        <Column field="id" header="ID" sortable></Column>
        <Column field="name" header="Name" sortable></Column>
        <Column field="email" header="Email" sortable></Column>
        <Column field="mobileNumber" header="Mobile No" sortable></Column>
        <Column field="created_at" header="Created At" sortable>
            <template #body="{ data }">
                {{ formatDate(data.created_at) }}
            </template>
        </Column>

        <!-- Actions -->
        <Column header="Actions" style="width: 12rem">
            <template #body="{ data }">
                <div class="d-flex align-items-center">
                    <Button class="bg-transparent border p-0 text-primary mr-2" @click="edit(data.encrypted_id)" :disabled="isProcessing">
                        <i class="fas fa-edit" title="Edit User"></i>
                    </Button>
                    <Button class="bg-transparent border p-0 text-warning mr-2" @click="updateStatus(data)" :disabled="isProcessing">
                        <i v-if="data.status == '1'" class="fas fa-lock" title="Deactivate User"></i>
                        <i v-else class="fas fa-lock-open text-success" title="Activate User"></i>
                    </Button>
                    <Button class="bg-transparent border p-0 text-info mr-2" @click="reset(data)" :disabled="isProcessing">
                        <i class="fas fa-key" title="Reset User"></i>
                    </Button>
                    <Button class="bg-transparent border p-0 text-danger" @click="deleteAdmin(data)" :disabled="selectedUsers.length > 1 || isProcessing">
                        <i class="fas fa-trash" title="Delete User"></i>
                    </Button>
                </div>
            </template>
        </Column>
    </DataTable>
</template>

<script setup>
    import { ref, computed } from 'vue'    
    import { useConfirm } from "primevue/useconfirm";
    import { useToast } from "primevue/usetoast";
    import axios from 'axios';

    const confirm = useConfirm();
    const toast = useToast();

    const props = defineProps({
        users: {
            type: Array,
            required: true,
        },
    })

    const isProcessing = ref(false);
    const selectedSuperAdmin = ref(null);
    const selectedUsers = ref([]);
    const userList = ref([...props.users]);
    const visible = ref(false);
    const filters = ref({
        global: { value: '', matchMode: 'contains' },
    });
    const filteredUsers = computed(() =>
        userList.value.filter(user =>
            selectedUsers.value.some(selected => selected.id !== user.id)
        )
    )

    const edit = (id) => window.location.href = `/superAdmin/view/1/${id}`;

    const updateStatus = (user) => confirm.require({
        message: `Are you sure you want to ${user.status ? 'deactivate' : 'activate'} ${user.name}?`,
        header: `${user.status ? 'Deactivate' : 'Activate'} Super Admin`,
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true
        },
        acceptProps: {
            label: 'Yes',
            severity: user.status ? 'warn' : '',
        },
        accept: async () => {
            isProcessing.value = true;

            try {
                const url = user.status
                    ? `/api/user/deactivate/${user.id}`
                    : `/api/user/activate/${user.id}`

                const { data } = await axios.put(url);

                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: data.message || 'Status updated successfully!',
                    life: 3000
                })

                userList.value = userList.value.map(u => u.id === user.id ? { ...u, status: user.status ? 0 : 1 } : u);
            } catch (error) {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'An error occurred while updating status.',
                    life: 3000
                })
            }

            isProcessing.value = false;
        },
    });

    const reset = (user) => confirm.require({
        message: `Are you sure you want to reset ${user.name} password?`,
        header: `Reset Super Admin Password`,
        rejectProps: {
            label: 'Cancel',
            severity: 'secondary',
            outlined: true
        },
        acceptProps: {
            label: 'Yes',
            severity: 'warn',
        },
        accept: async () => {
            isProcessing.value = true;

            try {
                const { data } = await axios.get(`/user/reset/${user.id}`);

                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: data.message || 'Password reset successful!',
                    life: 3000
                })
            } catch (error) {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'An error occurred while resetting the password.',
                    life: 3000
                })
            }

            isProcessing.value = false;
        },
    })
    
    const deleteAdmin = (user) => {
        selectedUsers.value = [user]
        visible.value = true;
    }

    const confirmDelete = () => {
        const isBulk = selectedUsers.value.length > 1
        const superAdminId = selectedSuperAdmin.value?.id

        confirm.require({
            message: isBulk
                ? 'Are you sure you want to delete selected super admins?'
                : `Are you sure you want to delete super admin ${selectedUsers.value[0].name}?`,
            header: isBulk ? 'Delete Super Admins' : 'Delete Super Admin',
            rejectProps: {
                label: 'Cancel',
                severity: 'secondary',
                outlined: true
            },
            acceptProps: {
                label: 'Yes',
                severity: 'danger'
            },
            accept: async () => {
                isProcessing.value = true;

                try {
                    let response

                    if (isBulk) {
                        response = await axios.delete(`/api/user/superadmin/bulk-delete/${superAdminId}`, {
                            data: {
                            user_ids: selectedUsers.value.map(u => u.id)
                            }
                        })
                    } else {
                        const id = selectedUsers.value[0].id
                        response = await axios.get(`/superAdmin/delete/${id}`)
                    }

                    const deletedIds = selectedUsers.value.map(u => u.id)

                    userList.value = userList.value.filter(
                        user => !deletedIds.includes(user.id)
                    )

                    toast.add({
                        severity: 'success',
                        summary: 'Success',
                        detail: response.data.message || 'Super admin(s) deleted successfully!',
                        life: 3000
                    })

                    // Reset state
                    selectedUsers.value = []
                    selectedSuperAdmin.value = null
                    visible.value = false
                } catch (error) {
                    toast.add({
                        severity: 'error',
                        summary: 'Error',
                        detail: 'An error occurred while deleting the super admin.',
                        life: 3000
                    })
                }

                isProcessing.value = false;
            },
            reject: () => {
                selectedUsers.value = []
            }
        })
        }

    const formatDate = (dateStr) => {
        const date = new Date(dateStr)
        return date.toLocaleString('en-US', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
        })
    }
</script>

<style scoped>
    /* Override PrimeVue button padding */
    .p-datatable .btn-link {
        padding: 0;
    }
    .p-datatable-column-header-content {
        justify-content: center;
    }
</style>
