<template>
    <div class="row">
        <div class="col-12">
            <div class="fs-5  text-dark">
                All transactions
            </div>
            <p>Manage all your transactions in one place for a seamless experience.</p>
        </div>
        <div class="col-12 my-4">
            <div class="d-flex flex-column md:flex-row justify-content-between gap-1 md:gap-3">
                <div class="w-100">
                    <label class="mb-0"><strong>Transaction ID</strong></label>
                    <InputText type="text" v-model="transaction_filters.id" @change="fetchTransactions"  class="w-100"/>
                </div>
                <div class="w-100">
                    <label class="mb-0"><strong>Transaction Period</strong></label>
                    <DatePicker v-model="transaction_filters.date" showButtonBar @update:modelValue="fetchTransactions()"  selectionMode="range" dateFormat="yy-mm-dd" :manualInput="false" class="w-100"/>
                </div>
                <!-- <div class="w-100">
                    <label class="mb-0"><strong>Transaction Type</strong></label>
                    <Select v-model="transaction_filters.type" @change="fetchTransactions()"  optionValue="value" optionLabel="label" :options="types" placeholder="Select Booking Type" class="w-100" />
                </div>
                <div class="w-100">
                    <label class="mb-0"><strong>Transaction Status</strong></label>
                    <Select v-model="transaction_filters.status" @change="fetchTransactions()"  optionValue="value" optionLabel="label" :options="statuses" placeholder="Select Booking Status" class="w-100" />
                </div> -->
            </div>
        </div>
        <div class="col-12">
            <DataTable :value="transactions" :loading="loading" stripedRows  paginator showGridlines :rows="10" dataKey="id" class="w-100">
                <template  #empty>
                    <p class="text-center theme p-3">No Transactions found. </p>
                </template>
                <template #loading> Loading transactions data. Please wait. </template>

                <Column  header="Transaction ID" style="width: 15%"  class="text-center">
                    <template #body="{ data }">
                        <small><code>{{ data.transaction_id }}</code></small>
                    </template>
                </Column>

                <Column header="Description" style="width: 30%"  class="text-center">
                    <template #body="{ data }">
                        <div class="d-flex flex-column align-items-center justify-content-center text-center  p-1">
                            <a class="text-truncate w-100 fs-6" style="font-weight:550;">
                                {{ data.description }}
                            </a>
                        </div>
                    </template>
                </Column>

                <Column header="Points" class="text-center">
                    <template #body="{ data }">
                        <span :class="data.type === 'deduction' ? 'text-danger' : 'text-success'" class="fw-bold">
                            {{ data.type === 'deduction' ? '-' : '+' }}{{ data.amount }}
                        </span>
                    </template>
                </Column>

                <!-- <Column header="Amount"  class="text-center">
                    <template #body="{ data }">
                        <span class="theme text-truncate" v-if="data.currency === 'MP' || data.currency === null">
                              {{ data.masaya_points || data.amount}} pts
                        </span>
                        <span class="theme text-truncate" v-else>
                          {{ data.amount}}
                        </span>
                    </template>
                </Column> -->

                <Column header="Status"  class="text-center">
                    <template #body="{ data }">
                        <Badge v-if="data.status == 'Completed'" value="Completed" severity="success"></Badge>
                        <Badge v-else-if="data.status == 'Upcoming'" value="Upcoming" severity="info"></Badge>
                        <Badge v-else value="Cancelled" severity="danger"></Badge>
                    </template>
                </Column>

                <!-- <Column header="Actions"  class="text-center">
                    <template #body="{ data }">
                        <Button as="a" :href="`/bookings/details/${data.id}`" icon="pi pi-eye" class="w-100" label="Details"/>
                    </template>
                </Column> -->
            </DataTable>
        </div>
    </div>
</template>

<script setup>
    import { ref, onMounted } from 'vue';
    import axios from 'axios';

    // ⭐️ CRITICAL FIX: Explicitly import all necessary PrimeVue components ⭐️
    import InputText from 'primevue/inputtext';
    import DatePicker from 'primevue/datepicker';
    import Select from 'primevue/select';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Badge from 'primevue/badge';
    import Button from 'primevue/button'; // Added as it was used in the commented-out Action column

    const props = defineProps({
        translations: {
            type: Object,
            required: true,
        }
    });

    const loading = ref(false);

    // Localization functions (Kept for completeness, though not strictly required for table display)
    const getLocalizedCountry = (country) => {
        if (!country || !props.translations) return country;
        const countryKey = country.toLowerCase().replace(/\s+/g, '_');
        return props.translations[countryKey] || country;
    };
    const getLocalizedCity = (city) => {
        if (!city || !props.translations) return city;
        const cityKey = city.toLowerCase().replace(/\s+/g, '_');
        return props.translations[cityKey] || city;
    };
    const getLocalizedHotelName = (hotelName) => {
        if (!hotelName || !props.translations) return hotelName;
        const hotelKey = hotelName.toLowerCase()
            .replace(/\s+/g, '_')
            .replace(/[^\w_]/g, '');
        return props.translations[hotelKey] || hotelName;
    };


    const transaction_filters = ref({
        id: null,
        date: null,
        type: 'all',
        status: 'all',
    });
    const types = ref([
        { label: 'All', value: 'all' },
        { label: 'Hotel', value: 'hotels' },
        { label: 'Tours', value: 'tours' }
    ]);
    // Ensure status values match the strings returned by your API (e.g., 'Completed')
    const statuses = ref([
        { label: 'All', value: 'all' },
        // { label: 'Upcoming', value: 'Upcoming' },
        { label: 'Completed', value: 'Completed' },
        { label: 'Cancelled', value: 'Cancelled' },
    ]);
    const transactions = ref([]);

    onMounted(() => {
        fetchTransactions();
    });

    const fetchTransactions = async (page = 1) => {

        loading.value = true;
        transactions.value = [];

        let booking_period = null;
        if(transaction_filters.value.date != null){
            if(transaction_filters.value.date.length == 1){
                booking_period = [formatDate(transaction_filters.value.date[0])];
            } else if(transaction_filters.value.date.length == 2){
                booking_period = [formatDate(transaction_filters.value.date[0]),formatDate(transaction_filters.value.date[1])];
            }
        }

        let booking_type = transaction_filters.value.type;
        let booking_status = transaction_filters.value.status;

        try {
            const response = await axios.get('/api/transactions',{
                params: {
                    page: page,
                    booking_id: transaction_filters.value.id,
                    booking_period: booking_period,
                    booking_type: booking_type,
                    booking_status: booking_status
                }
            });

            // Assuming the API returns data in the format: { transactions: [...] }
            if (response.data.transactions) {
                 transactions.value = response.data.transactions;
            } else {
                 // Fallback if the array is directly under data (response.data)
                 transactions.value = response.data;
            }


        } catch (error) {
            console.error('Error fetching transactions:', error);
            transactions.value = [];
        }  finally {
            loading.value = false;
        }
    };

    const formatDate = (date) => {
      if (!date) return null;
      const newDate = new Date(date);
      newDate.setHours(0, 0, 0, 0);
      return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' });
    };

</script>
