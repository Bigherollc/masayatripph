<template>
    <div class="row">
        <div class="col-12">
            <div class="fs-5  text-dark">
                Manage Bookings
            </div>
            <p>Manage your hotel reservations and tour bookings all in one place for a seamless experience.</p>
        </div>
        <div class="col-12 my-4">
            <div class="d-flex flex-column md:flex-row justify-content-between gap-1 md:gap-3">
                <div class="w-100">
                    <label class="mb-0"><strong>{{ translations?.booking_id || 'Booking ID' }}</strong></label>
                    <InputText type="text" v-model="filters.id" @change="fetchBookings" :placeholder="translations?.search_by_id || 'Search by booking ID...'"  class="w-100"/>
                </div>
                <div class="w-100">
                    <label class="mb-0"><strong>{{ translations?.booking_period || 'Booking Period' }}</strong></label>
                    <DatePicker v-model="filters.date" showButtonBar @update:modelValue="fetchBookings()"  selectionMode="range" dateFormat="yy-mm-dd" :manualInput="false" class="w-100"/>

                </div>
                <div class="w-100">
                    <label class="mb-0"><strong>{{ translations?.booking_type || 'Booking Type' }}</strong></label>
                    <Select v-model="filters.type" @change="fetchBookings()"  optionValue="value" optionLabel="label" :options="types" :placeholder="translations?.select_type || 'Select Booking Type'" class="w-100" />
                </div>
                <div class="w-100">
                    <label class="mb-0"><strong>{{ translations?.status || 'Status' }}</strong></label>
                    <Select v-model="filters.status" @change="fetchBookings()"  optionValue="value" optionLabel="label" :options="statuses" :placeholder="translations?.select_status || 'Select Status'" class="w-100" />
                </div>

            </div>
        </div>
        <div class="col-12">
            <DataTable :value="bookings" :loading="loading" stripedRows  paginator showGridlines :rows="10" dataKey="id" class="w-100">
                <template  #empty>
                    <p class="text-center theme p-3">No bookings found. </p>
                </template>
                <template #loading> {{ translations?.loading || 'Loading bookings data. Please wait...' }} </template>
                <Column  header="Booking ID" style="width: 15%"  class="text-center">
                    <template #body="{ data }">
                        <small><code>{{ data.transaction_no }}</code></small>
                    </template>
                </Column>
                <!-- <Column field="type" header="Type"></Column> -->
                <Column header="Hotel / Tour / Dining Details" style="width: 30%"  class="text-center">
                    <template #body="{ data }">
                        <div class="d-flex align-items-center">
                            <div class="d-flex flex-column align-items-center justify-content-center text-center  p-1">
                                <div class="w-4 surface-500 mb-2">
                                    <img :src="data.transaction.image || '/customer/images/placeholder.jpg'" class="w-100 shadow-sm" @error="handleImageError">
                                </div>
                                <a class="text-truncate w-100 fs-6" style="font-weight:550;"
                                    :href="`/bookings/details/${data.id}`">{{ data.transaction.title }}
                                </a>
                                <small class="theme one-truncated">
                                    {{ getLocalizedCity(data.transaction.city) }}, {{ getLocalizedCountry(data.transaction.country) }}
                                </small>
                                <Badge :value="data.transaction.booking_type" :severity="getTypeSeverity(data.transaction.booking_type)" class="mt-1" />
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Booking Period" style="width: 20%"  class="text-center">
                    <template #body="{ data }">
                        <!-- Hotel: Check-in and Check-out -->
                        <div class="d-flex justify-content-between gap-4 align-items-center" v-if="data.transaction.booking_type === 'hotel'">
                            <div class="d-flex flex-column text-center">
                                <small>Check in</small>
                                <small class="theme">{{ data.transaction.check_in_date }}</small>
                            </div>
                            <div class="d-flex flex-column text-center">
                                <small>Check out</small>
                                <small class="theme">{{ data.transaction.check_out_date }}</small>
                            </div>
                        </div>
                        <!-- Tour or Dining: Booking Date -->
                        <div v-else class="d-flex flex-column align-items-center">
                            <small>{{ data.transaction.booking_type === 'tour' ? 'Tour Date' : 'Booking Date' }}</small>
                            <small class="theme">{{ data.transaction.booking_date }}</small>
                        </div>
                    </template>
                </Column>
                <Column header="Amount Charge"  class="text-center">
                    <template #body="{ data }">
                        <span class="theme text-truncate" v-if="data.payment_method === 'Masaya Points'">
                            {{ data.masaya_points }} pts
                        </span>
                        <span class="theme text-truncate" v-else>
                            {{ data.amount_paid }}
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
                <Column header="Actions"  class="text-center">
                    <template #body="{ data }">
                        <Button as="a" :href="`/bookings/details/${data.id}`" icon="pi pi-eye" class="w-100" label="Details"/>
                    </template>
                </Column>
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
    
    const filters = ref({
        id: null,
        date: null,
        type: 'all',
        status: 'all',
    });
    const types = ref([
        { label: 'All', value: 'all' },
        { label: 'Hotels', value: 'hotels' },
        { label: 'Tours', value: 'tours' },
        { label: 'Dining', value: 'dining' }
    ]);
    const statuses = ref([
        { label: 'All', value: 'all' },
        { label: 'Upcoming', value: 'upcoming' },
        { label: 'Completed', value: 'completed' },
        { label: 'Cancelled', value: 'cancelled' },
    ]);
    const bookings = ref();

    onMounted(() => {
        fetchBookings();
    });

    const fetchBookings = async (page = 1) => {

        loading.value = true;
        bookings.value = null;

        let booking_period = null;
        if(filters.value.date != null){
            if(filters.value.date.length == 1){
                booking_period = [formatDate(filters.value.date[0])];
            } else if(filters.value.date.length == 2){
                booking_period = [formatDate(filters.value.date[0]),formatDate(filters.value.date[1])];
            }
        }

        // Handle booking type - send 'all' to backend which will include both hotels and tours
        // since the backend filters out other transaction types anyway
        let booking_type = filters.value.type;

        try {
            const response = await axios.get('/api/bookings',{
                params: {
                    page: page,
                    booking_id: filters.value.id,
                    booking_period: booking_period,
                    booking_type: booking_type,
                    booking_status: filters.value.status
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

    // Get badge severity based on booking type
    const getTypeSeverity = (type) => {
        const severities = {
            hotel: 'info',
            tour: 'warning',
            dining: 'success'
        };
        return severities[type] || 'secondary';
    };

    // Handle image loading errors
    const handleImageError = (event) => {
        event.target.src = '/customer/images/placeholder.jpg';
    };

</script>
