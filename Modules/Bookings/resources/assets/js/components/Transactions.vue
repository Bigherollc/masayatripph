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
                <div class="w-100">
                    <label class="mb-0"><strong>Transaction Type</strong></label>
                    <Select v-model="transaction_filters.type" @change="fetchTransactions()"  optionValue="value" optionLabel="label" :options="types" placeholder="Select Booking Type" class="w-100" />
                </div>
                <div class="w-100">
                    <label class="mb-0"><strong>Transaction Status</strong></label>
                    <Select v-model="transaction_filters.status" @change="fetchTransactions()"  optionValue="value" optionLabel="label" :options="statuses" placeholder="Select Booking Status" class="w-100" />
                </div>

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
                        <small><code>{{ data.transaction_no }}</code></small>
                    </template>
                </Column>
                <!-- <Column field="type" header="Type"></Column> -->
                <Column header="Description" style="width: 30%"  class="text-center">
                    <template #body="{ data }">
                        <div class="d-flex align-items-center">
                            <div class="d-flex flex-column align-items-center justify-content-center text-center  p-1">
                                <!-- <div class="w-4 surface-500 mb-2">
                                    <img :src="data.transaction.hotel.image"  class="w-100 shadow-sm">
                                </div> -->
                                <!-- <a class="text-truncate w-100 fs-6" style="font-weight:550;"
                                    :href="`/bookings/details/${data.id}`">{{ getLocalizedHotelName(data.transaction.hotel.name) }}
                                </a> -->
                                <!-- <small class="theme one-truncated">
                                    {{ getLocalizedCity(data.transaction.) }}, {{ getLocalizedCountry(data.transaction.hotel.country) }}
                                </small> -->
                                This is description
                            </div>
                        </div>
                        <!-- <div v-else class="d-flex align-items-center">
                            <div class="d-flex flex-column align-items-center justify-content-center text-center  p-1">
                                <div class="w-4 surface-500 mb-2">
                                    <img :src="data.transaction.voucher.images[0].url" class="w-100">
                                </div>
                                <a class="text-truncate w-100 fs-6" style="font-weight:550;"
                                    :href="`/bookings/details/${data.id}`">{{data.transaction.voucher.name }}
                                </a>
                                <small class="theme one-truncated">
                                    {{ getLocalizedCity(data.transaction.voucher.city) }}, {{ getLocalizedCountry(data.transaction.voucher.country) }}
                                </small>
                            </div>
                        </div> -->
                    </template>
                </Column>
                <!-- <Column header="Booking Period" style="width: 20%"  class="text-center">
                    <template #body="{ data }">
                        <div class="d-flex justify-content-between gap-4 align-items-center" v-if="data.type == 'Hotel'">
                            <div class="d-flex flex-column text-center">
                                <small>Check in</small>
                                <small class="theme">{{ data.transaction.check_in }}</small>
                            </div>
                            <div class="d-flex flex-column text-center">
                                <small>Check out</small>
                                <small class="theme">{{ data.transaction.check_out }}</small>
                            </div>
                        </div>
                        <div v-else class="d-flex flex-column align-items-center">
                            <small>Desired Date</small>
                            <small class="theme">{{ data.transaction.desired_date }}</small>
                        </div>
                    </template>
                </Column> -->
                <Column header="Amount"  class="text-center">
                    <template #body="{ data }">
                        <span class="theme text-truncate" v-if="data.currency === 'MP' || data.currency === null">
                              {{ data.masaya_points}} pts
                        </span>
                        <span class="theme text-truncate" v-else>
                          {{ data.amount_paid}}
                        </span>
                    </template>
                </Column>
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
    import { ref, computed, onMounted, reactive } from 'vue';
    import axios from 'axios';

    const props = defineProps({
        translations: {
            type: Object,
            required: true,
        }
    });

    const loading = ref(false);
    
    // Helper function for localized country names
    const getLocalizedCountry = (country) => {
        if (!country || !props.translations) return country;
        
        const countryKey = country.toLowerCase().replace(/\s+/g, '_');
        return props.translations[countryKey] || country;
    };

    // Helper function for localized city names
    const getLocalizedCity = (city) => {
        if (!city || !props.translations) return city;
        
        const cityKey = city.toLowerCase().replace(/\s+/g, '_');
        return props.translations[cityKey] || city;
    };

    // Helper function for localized hotel names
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
    const statuses = ref([
        { label: 'All', value: 'all' },
        { label: 'Upcoming', value: 'upcoming' },
        { label: 'Completed', value: 'completed' },
        { label: 'Cancelled', value: 'cancelled' },
    ]);
    const bookings = ref();

    onMounted(() => {
        fetchTransactions();
    });

    const fetchTransactions = async (page = 1) => {

        loading.value = true;
        bookings.value = null;

        let booking_period = null;
        if(transaction_filters.value.date != null){
            if(transaction_filters.value.date.length == 1){
                booking_period = [formatDate(transaction_filters.value.date[0])];
            } else if(transaction_filters.value.date.length == 2){
                booking_period = [formatDate(transaction_filters.value.date[0]),formatDate(transaction_filters.value.date[1])];
            }
        }

        // Handle booking type - send 'all' to backend which will include both hotels and tours
        // since the backend transaction_filters out other transaction types anyway
        let booking_type = transaction_filters.value.type;

        try {
            const response = await axios.get('/api/transactions',{
                params: {
                    page: page,
                    booking_id: transaction_filters.value.id,
                    booking_period: booking_period,
                    booking_type: booking_type,
                    booking_status: transaction_filters.value.status
                }
            });

           bookings.value = response.data.bookings;

        } catch (error) {
            console.error('Error fetching bookings:', error);
        }  finally {
            loading.value = false;
        }
    };

    const formatDate = (date) => {
      if (!date) return null;
      const newDate = new Date(date);
      newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
      return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
    };

</script>
