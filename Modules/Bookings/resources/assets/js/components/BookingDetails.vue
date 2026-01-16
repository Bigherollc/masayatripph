<template>
    <Toast />

    <div v-if="details?.transaction">
        <div class="row">
            <div class="col-lg-8 col-offset-2">
                <div>
                    <div class="d-flex align-items-center  row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between mb-3">
                                <h6 class="mb-1 d-flex gap-2">
                                    <span>{{ translations.booking_no }}</span>
                                    <span class="theme">{{ details?.transaction_no }}</span>
                                </h6>
                                <div>
                                    <Badge v-if="details?.status == 'Completed'" value="Completed" severity="success">
                                    </Badge>
                                    <Badge v-else-if="details?.status == 'Upcoming'" value="Upcoming" severity="info">
                                    </Badge>
                                    <Badge v-else value="Cancelled" severity="danger"></Badge>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 h-100">
                            <div v-if="details?.status === 'Cancelled'" style="border-radius: 10px; overflow: hidden;"
                                class="card mb-4">
                                <div style="background-color: #0a0c1a; color: white" class="card-header text-center">
                                    This booking was cancelled
                                </div>
                                <div class="card-body text-center">
                                    <p>Booking ID {{ details?.transaction_no }}</p>
                                    <p class="mt-2">Your booking was cancelled. You don't have to do anything else!</p>
                                    <a href="/hotels" class="btn btn-info text-white mt-2">Book Again</a>
                                </div>
                            </div>
                            <div style="border-radius: 10px; overflow: hidden" class="card mb-4">
                                <img :src="details?.transaction.image || '/customer/images/placeholder.jpg'"
                                    style="height: 250px;width: 100%;  object-fit: cover" class="img-fluid" />
                                <div class="card-body">
                                    <div class="fs-5 fw-bold text-dark">{{ details?.transaction.title }}</div>
                                    <Badge :value="details?.transaction.booking_type"
                                        :severity="getTypeSeverity(details?.transaction.booking_type)" class="mb-2" />

                                    <div class="d-flex gap-1 text-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <p class="custom-font-h6">
                                            <span v-if="details?.transaction.location?.address">{{
                                                details?.transaction.location.address }}, </span>
                                            {{ getLocalizedCity(details?.transaction.city) }}, {{
                                                getLocalizedCountry(details?.transaction.country) }}
                                        </p>
                                    </div>
                                    <div class="d-flex gap-1 text-dark"
                                        v-if="details?.transaction.details?.contact_number">
                                        <div class="flex " style="padding-top: 5px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" height="20">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                            </svg>
                                        </div>
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <p class="custom-font-h6 text-break pt-1">{{
                                                details?.transaction.details.contact_number }}</p>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 text-dark" v-if="details?.transaction.details?.email">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        <p class="custom-font-h6">{{ details?.transaction.details.email }}</p>
                                    </div>
                                    <div class="d-flex gap-1 text-dark"
                                        v-if="details?.transaction.details?.contact_email">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" height="20">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                        </svg>
                                        <p class="custom-font-h6">{{ details?.transaction.details.contact_email }}</p>
                                    </div>
                                    <hr>
                                    <!-- Hotel: Check-in and Check-out -->
                                    <div v-if="details?.transaction.booking_type === 'hotel'">
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex flex-column">
                                                <small class="text-sm mb-1">Check In</small>
                                                <p class="text-md text-gray-6">{{ details?.transaction.check_in_date }}
                                                    <span v-if="details?.transaction.details?.check_in_time">, {{
                                                        details?.transaction.details.check_in_time }}</span>
                                                </p>
                                            </div>
                                            <div class="d-flex flex-column"
                                                v-if="details?.transaction.customer_details?.nights">
                                                <Badge
                                                    :value="`${details?.transaction.customer_details.nights} &nbsp night${details?.transaction.customer_details.nights > 1 ? 's' : ''}`"
                                                    severity="info" />
                                            </div>
                                            <div class="d-flex flex-column">
                                                <small class="text-sm mb-1">Check Out</small>
                                                <p class="text-md text-gray-6">{{ details?.transaction.check_out_date }}
                                                    <span v-if="details?.transaction.details?.check_out_time">, {{
                                                        details?.transaction.details.check_out_time }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Tour or Dining: Booking Date -->
                                    <div v-else>
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex flex-column">
                                                <small class="text-sm mb-1">Booking Date</small>
                                                <p class="text-md text-gray-6">{{ details?.transaction.booking_date }}
                                                </p>
                                            </div>
                                            <div class="d-flex flex-column"
                                                v-if="details?.transaction.details?.voucher_no">
                                                <small class="text-sm mb-1">Voucher No</small>
                                                <p class="text-md text-gray-6">{{
                                                    details?.transaction.details.voucher_no }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- <div style="border-radius: 10px; overflow: hidden; background-color: #176aae; color: white" class="card bg-blue mb-4">
                               <div class="card-body">
                                   <div class="row">
                                       <div class="col-8 d-flex">
                                           <div class="d-flex align-items-center h-100 pr-2">
                                               <i style="font-size: 50px" class="fa fa-question-circle"></i>
                                           </div>
                                           <div class="pl-3">
                                               <p>Need help?</p>
                                               <p class="mt-2">
                                                   Get quick answers, contact info, and more for this booking with our interactive help feature
                                               </p>
                                           </div>
                                       </div>
                                       <div class="col-4">
                                           <div class="d-flex align-items-center h-100 justify-content-end">
                                               <button class="btn btn-outline-info bg-white">Contact Customer Service</button>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div> -->
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.transaction.booking_type === 'hotel'">
                                <div class="card-body">
                                    <h6 class="mb-3">{{ translations.room_information }}</h6>
                                    <div class="d-flex justify-content-between">
                                        <div class="d-flex flex-column" v-if="details?.transaction.details?.room_type">
                                            <h6 class="text-sm mb-1">Type</h6>
                                            <p class="text-md text-gray-6">{{ details?.transaction.details.room_type }}
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.customer_details?.rooms">
                                            <h6 class="text-sm mb-1">No. of Rooms</h6>
                                            <p class="text-md text-gray-6">{{
                                                details?.transaction.customer_details.rooms }}</p>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-sm mb-1">Room Price</h6>
                                            <p class="text-md text-gray-6">
                                                <span v-if="details?.payment_method === 'Masaya Points'">{{
                                                    details?.masaya_points }} pts</span>
                                                <span v-else>{{ details?.amount_paid }}</span>
                                            </p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.customer_details?.adults">
                                            <h6 class="text-sm mb-1">Guests</h6>
                                            <p class="text-md text-gray-6">
                                                <b>{{ details?.transaction.customer_details.adults }}</b> Adults
                                                <span v-show="details?.transaction.customer_details.children > 0">
                                                    , <b>{{ details?.transaction.customer_details.children }}</b>
                                                    Children
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tour Specific Information -->
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.transaction.booking_type === 'tour'">
                                <div class="card-body">
                                    <h6 class="mb-3">{{ translations.booking_information }}</h6>
                                    <div class="d-flex justify-content-between">
                                        <div class="d-flex flex-column">
                                            <h6 class="text-sm mb-1">Booked On</h6>
                                            <p class="text-md text-gray-6">{{ details?.order_date }}</p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.customer_details?.pax">
                                            <h6 class="text-sm mb-1">Total Pax</h6>
                                            <p class="text-md text-gray-6">{{ details?.transaction.customer_details.pax
                                            }}</p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.customer_details?.total_voucher">
                                            <h6 class="text-sm mb-1">Total Voucher</h6>
                                            <p class="text-md text-gray-6">{{
                                                details?.transaction.customer_details.total_voucher }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tour Itinerary & Details -->
                            <div
                                v-if="details?.transaction.booking_type === 'tour' && details?.transaction.details?.itinerary">
                                <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                                    <div class="card-body">
                                        <h6 class="mb-3">{{ translations.itinerary }}</h6>
                                        <p class="text-md text-gray-6 mb-0"
                                            v-html="details?.transaction.details.itinerary"></p>
                                    </div>
                                </div>
                                <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                    v-if="details?.transaction.details?.accommodation">
                                    <div class="card-body">
                                        <h6 class="mb-3">{{ translations.accommodation }}</h6>
                                        <p class="text-md text-gray-6 mb-0"
                                            v-html="details?.transaction.details.accommodation"></p>
                                    </div>
                                </div>
                                <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                    v-if="details?.transaction.details?.transportation">
                                    <div class="card-body">
                                        <h6 class="mb-3">{{ translations.transportation }}</h6>
                                        <p class="text-md text-gray-6 mb-0"
                                            v-html="details?.transaction.details.transportation"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Dining Specific Information -->
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.transaction.booking_type === 'dining'">
                                <div class="card-body">
                                    <h6 class="mb-3">Dining Information</h6>
                                    <div class="d-flex justify-content-between">
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.details?.voucher_name">
                                            <h6 class="text-sm mb-1">Voucher Name</h6>
                                            <p class="text-md text-gray-6">{{ details?.transaction.details.voucher_name
                                            }}</p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.details?.validity_to">
                                            <h6 class="text-sm mb-1">Valid Till</h6>
                                            <p class="text-md text-gray-6">{{ details?.transaction.details.validity_to
                                            }}</p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.customer_details?.vouchers">
                                            <h6 class="text-sm mb-1">Total Vouchers</h6>
                                            <p class="text-md text-gray-6">{{
                                                details?.transaction.customer_details.vouchers }}</p>
                                        </div>
                                        <div class="d-flex flex-column"
                                            v-if="details?.transaction.details?.discount_type">
                                            <h6 class="text-sm mb-1">Discount</h6>
                                            <p class="text-md text-gray-6">{{
                                                details?.transaction.details.discount_value }} {{
                                                    details?.transaction.details.discount_type }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-3" v-if="details?.transaction.details?.description">
                                        <h6 class="text-sm mb-1">Description</h6>
                                        <p class="text-md text-gray-6">{{ details?.transaction.details.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- Transport Specific Information -->
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.transaction.booking_type === 'transport'">
                                <div class="card-body">
                                    <h6 class="mb-3">Transportation Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-flex flex-column">
                                                <h6 class="text-sm mb-1">Service Type</h6>
                                                <p class="text-md text-gray-6">{{ details?.service_type }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex flex-column">
                                                <h6 class="text-sm mb-1">Pickup Date & Time</h6>
                                                <p class="text-md text-gray-6">{{ details?.pickup_date }} - {{
                                                    details?.pickup_time }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-if="details?.pickup_location">
                                            <div class="d-flex flex-column">
                                                <h6 class="text-sm mb-1">Pickup Location</h6>
                                                <p class="text-md text-gray-6">{{ details?.pickup_location }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-if="details?.dropoff_location">
                                            <div class="d-flex flex-column">
                                                <h6 class="text-sm mb-1">Dropoff Location</h6>
                                                <p class="text-md text-gray-6">{{ details?.dropoff_location }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.guests && details.guests.length > 0">
                                <div class="card-body">
                                    <h6 class="mb-3">{{ translations.guest_informations }}</h6>

                                    <DataTable :value="details?.guests" class="w-100">
                                        <Column field="name" header="Full Name" class="text-center"></Column>
                                        <Column field="email" header="Email" class="text-center"></Column>
                                        <Column field="type" header="Type" class="text-center"></Column>
                                    </DataTable>
                                </div>
                            </div>
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.transaction?.cancellation_info?.policy">
                                <div class="card-body">
                                    <h6>Cancellation policy</h6>
                                    <p v-html="details?.transaction?.cancellation_info?.policy">
                                    </p>
                                    <p v-if="details?.transaction?.cancellation_info?.cancel_until">
                                        <small>Cancel until: {{ details?.transaction?.cancellation_info?.cancel_until
                                        }}</small>
                                    </p>
                                </div>
                            </div>
                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-else-if="details?.transaction.booking_type !== 'transport'">
                                <div class="card-body">
                                    <h6>Cancellation policy</h6>
                                    <p>
                                        Failure to arrive at your hotel or properly will treated as a No-Show and incur
                                        a charge of 79% of the booking value (Hotel Policy)
                                    </p>
                                </div>
                            </div>

                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h6>Payment Information</h6>
                                        <a href="#" class="text-info block" @click.prevent="sendReceipt">
                                            <i class="fa"
                                                :class="{ 'fa-spin fa-spinner': sendingReceipt, 'fa-file-alt': !sendingReceipt }"></i>
                                            {{ sendingReceipt ? 'Sending...' : 'Send e-receipt by email' }}
                                        </a>
                                    </div>
                                    <hr>
                                    <div>
                                        <small>Payment method</small>
                                        <div>
                                            <Badge :value="(details?.payment_method).toUpperCase()"
                                                severity="success" />
                                        </div>
                                    </div>
                                    <hr>
                                    <div>
                                        <small>Amount Paid</small>
                                        <p class="text-lg text-gray-6  mb-0"
                                            v-if="details?.payment_method === 'Masaya Points'"><b> {{
                                                details?.masaya_points }} pts</b></p>
                                        <p class="text-lg text-gray-6  mb-0" v-else><b> {{ details?.amount_paid }}</b>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div style="border-radius: 10px; overflow: hidden;" class="card mb-4"
                                v-if="details?.transaction?.booking_type === 'hotel' || details?.status === 'Cancelled'">
                                <div v-if="details?.status != 'Cancelled' && (details?.transaction?.booking_type !== 'hotel' || details?.transaction?.cancellation_info?.is_cancellable)"
                                    class="card-body">
                                    <h6 class="mb-3">{{ translations.cancel_your_booking }}</h6>
                                    <!--                                <div v-if="details.payment_method == 'Masaya Points'">-->
                                    <!--                                    <small class="custom-font-h6">{{ translations.mp_cancellation }}</small>-->
                                    <!--                                </div>-->
                                    <div>
                                        <p class="text-md text-gray-6">{{ translations.cancellation_confirmation }}</p>
                                        <Textarea v-model="reason" rows="5" cols="30" class="w-100 my-2" />
                                        <Button label="Cancel My Booking" @click="cancelBooking()" :loading="cancelling"
                                            :disable="cancelling" severity="danger" class="w-100" />
                                    </div>
                                </div>
                                <div v-else-if="details?.status != 'Cancelled' && details?.transaction?.booking_type === 'hotel' && !details?.transaction?.cancellation_info?.is_cancellable"
                                    class="card-body">
                                    <h6 class="mb-3">Cancellation Unavailable</h6>
                                    <p>You can no longer cancel this booking as the cancellation deadline <span
                                            v-if="details?.transaction?.cancellation_info?.cancel_until">({{
                                                details?.transaction?.cancellation_info?.cancel_until }})</span> has passed.
                                    </p>
                                </div>
                                <div v-else class="card-body">
                                    <h6 class="mb-3">{{ translations.reason_for_cancellation }}</h6>
                                    <small class="custom-font-h6">{{ details.cancellation_reason }}</small>
                                </div>
                            </div>

                        </div>

                    </div>


                    <div class="map rounded overflow-hidden bg-danger my-4"
                        v-if="(details?.transaction?.location?.latitude && details?.transaction?.location?.longitude) != 0">
                        <div ref="mapContainer" style="height: 350px; width: 100%">
                        </div>
                    </div>

                    <div class="pt-4 border-top my-4">


                    </div>
                </div>
            </div>

        </div>

    </div>

</template>

<style>
.p-accordioncontent-content {
    padding: 0px !important;
}
</style>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const toast = useToast();
const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    translations: {
        type: Object,
        required: true,
    }
});

const loading = ref(false);
const details = ref(null);
const cancelling = ref(false);
const sendingReceipt = ref(false);
const reason = ref(null);
const mapContainer = ref(null);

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

// Helper function to get badge severity based on booking type
const getTypeSeverity = (type) => {
    const severityMap = {
        'hotel': 'info',
        'tour': 'warning',
        'dining': 'success'
    };
    return severityMap[type] || 'secondary';
};

onMounted(() => {
    fetchBookingDetails();
});

const fetchBookingDetails = async () => {

    loading.value = true;

    try {

        const response = await axios.get(`/api/bookings/details/${props.id}`);

        details.value = response.data.details;


        setTimeout(function () {

            if (details.value != null && window.google) {

                console.log(details.value?.transaction?.location?.latitude || 0)

                let map = new google.maps.Map(mapContainer.value, {
                    center: {
                        lat: details.value?.transaction?.location?.latitude || 0,
                        lng: details.value?.transaction?.location?.longitude || 0
                    },
                    zoom: 20
                });

                new google.maps.Marker({
                    map: map,
                    position: map.getCenter(),
                    draggable: false
                });


            } else {
                console.error('Google Maps API is not loaded')
            }

        }, 100);


    } catch (error) {
        console.error('Error fetching bookings:', error);
    } finally {
        loading.value = false;
    }
};

const cancelBooking = async () => {

    try {

        cancelling.value = true;

        const response = await axios.post(`/api/bookings/cancel/${props.id}`, {
            reason: reason.value
        });

        toast.add({ severity: 'success', summary: 'Success', detail: 'Booking Successfully Cancelled!', life: 3000 });
        window.location.href = '/membership/my-account#bookings';

    } catch (error) {
        console.error('Error during cancelation:', error.message);
    } finally {
        cancelling.value = false;
    }
};

const sendReceipt = async () => {
    if (sendingReceipt.value) return;

    sendingReceipt.value = true;

    try {
        const response = await axios.post(`/api/bookings/send-receipt/${props.id}`);
        toast.add({ severity: 'success', summary: 'Success', detail: 'Booking confirmation sent to your email!', life: 3000 });
    } catch (error) {
        console.error('Error sending receipt:', error);
        const errorMsg = error.response?.data?.error || 'Failed to send receipt.';
        toast.add({ severity: 'error', summary: 'Error', detail: errorMsg, life: 3000 });
    } finally {
        sendingReceipt.value = false;
    }
};

</script>
