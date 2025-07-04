<template>
    <Toast/>

   <div v-if="details?.type">
       <div class="row" v-if="details?.type === 'Hotel'">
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
                                   <Badge v-if="details?.status == 'Completed'" value="Completed"
                                          severity="success"></Badge>
                                   <Badge v-else-if="details?.status == 'Upcoming'" value="Upcoming"
                                          severity="info"></Badge>
                                   <Badge v-else value="Cancelled" severity="danger"></Badge>
                               </div>
                           </div>
                       </div>
                       <div class="col-md-12 h-100">
                           <div v-if="details?.status === 'Cancelled'"  style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div style="background-color: #0a0c1a; color: white" class="card-header text-center">
                                   This booking was cancelled
                               </div>
                               <div class="card-body text-center">
                                   <p>Booking ID {{details?.transaction_no}}</p>
                                   <p class="mt-2">Your booking was cancelled. You don't have to do anything else!</p>
                                   <a href="/hotels" class="btn btn-info text-white mt-2">Book Again</a>
                               </div>
                           </div>
                           <div style="border-radius: 10px; overflow: hidden" class="card mb-4">
                               <img :src="details?.transaction.hotel.image" style="height: 250px;width: 100%;  object-fit: cover" class="img-fluid"/>
                               <div class="card-body">
                                   <div class="fs-5 fw-bold text-dark">{{ getLocalizedHotelName(details?.transaction.hotel.name) }}</div>

                                   <div class="d-flex gap-1 text-dark">
                                       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" height="20">
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                                       </svg>
                                       <p class="custom-font-h6">{{ details?.transaction.hotel.address }}
                                           {{ getLocalizedCity(details?.transaction.hotel.city) }}, {{ getLocalizedCountry(details?.transaction.hotel.country) }}</p>
                                   </div>
                                   <div class="d-flex gap-1 text-dark">
                                       <div class="flex " style="padding-top: 5px;">
                                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" height="20">
                                               <path stroke-linecap="round" stroke-linejoin="round"
                                                     d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                                           </svg>
                                       </div>
                                       <div class="d-flex align-items-center flex-wrap gap-2">
                                           <p class="custom-font-h6 text-break pt-1" id="contact-number">
                                               {{ details?.transaction.hotel.contact_number }}</p>
                                           <!-- <button class="bg-theme rounded px-2 py-1 text-white bg- border-0 custom-font-h7" id="contact-button" onClick="toggleContactNumbers()">See more +</button> -->
                                       </div>
                                   </div>
                                   <hr>
                                   <div>
                                       <div class="d-flex justify-content-between">
                                           <div class="d-flex flex-column">
                                               <small class="text-sm mb-1">Check In</small>
                                               <p class="text-md text-gray-6">{{ details?.transaction.check_in }},
                                                   {{ details?.transaction.hotel.check_in }}</p>
                                           </div>
                                           <div class="d-flex flex-column">
                                               <Badge :value="`${details?.transaction.nights} &nbsp night${details?.transaction.nights > 1 ? 's' : ''}`" severity="info"/>
                                           </div>
                                           <div class="d-flex flex-column">
                                               <amall class="text-sm mb-1">Check Out</amall>
                                               <p class="text-md text-gray-6">{{ details?.transaction.check_out }},
                                                   {{ details?.transaction.hotel.check_out }}</p>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>

                           <div style="border-radius: 10px; overflow: hidden; background-color: #176aae; color: white" class="card bg-blue mb-4">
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
                           </div>
                           <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div class="card-body">
                                   <h6 class="mb-3">{{ translations.room_information }}</h6>
                                   <div class="d-flex justify-content-between">
                                       <div class="d-flex flex-column">
                                           <h6 class="text-sm mb-1">Type</h6>
                                           <p class="text-md text-gray-6">{{ details?.transaction.hotel.room.type }}</p>
                                       </div>
                                       <div class="d-flex flex-column">
                                           <h6 class="text-sm mb-1">No. of Rooms</h6>
                                           <p class="text-md text-gray-6">{{ details?.transaction.rooms }}</p>
                                       </div>
                                       <div class="d-flex flex-column">
                                           <h6 class="text-sm mb-1">Room Price</h6>
                                           <p class="text-md text-gray-6">{{ details?.transaction.hotel.room.price }}/{{details.masaya_points}} pts</p>
                                       </div>
                                       <div class="d-flex flex-column">
                                           <h6 class="text-sm mb-1">Guests</h6>
                                           <p class="text-md text-gray-6">
                                               <b>{{ details?.transaction.adults }}</b> Adults
                                               <span v-show="details?.transaction.children > 0 ">
                                        , <b>{{ details?.transaction.children }}</b> Children
                                    </span>
                                           </p>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div class="card-body">
                                   <h6 class="mb-3">{{ translations.guest_informations }}</h6>

                                   <DataTable :value="details?.guests" class="w-100">
                                       <Column field="name" header="Full Name" class="text-center"></Column>
                                       <Column field="email" header="Email" class="text-center"></Column>
                                       <Column field="type" header="Type" class="text-center"></Column>
                                   </DataTable>
                               </div>
                           </div>
                           <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div class="card-body">
                                   <h6>Cancellation policy</h6>
                                   <p>
                                       Failure to arrive at your hotel or properly will treated as a No-Show and incur a charge of 79% of the booking value (Hotel Policy)
                                   </p>
                               </div>
                           </div>

                           <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div class="card-body">
                                   <div class="d-flex justify-content-between">
                                       <h6>Payment Information</h6>
                                       <a href="#" class="text-info block"><i class="fa fa-file-alt"></i> Send e-receipt by email</a>
                                   </div>
                                   <hr>
                                   <div>
                                       <small>Payment method</small>
                                       <div>
                                           <Badge :value="(details?.payment_method).toUpperCase()" severity="success"/>
                                       </div>
                                   </div>
                                   <hr>
                                   <div>
                                       <small>Amount Paid</small>
                                       <p class="text-lg text-gray-6  mb-0" v-if="details?.payment_method === 'Masaya Points'"><b> {{   details?.masaya_points }} pts</b></p>
                                       <p class="text-lg text-gray-6  mb-0" v-else><b> {{   details?.amount_paid }}</b></p>
                                   </div>
                               </div>
                           </div>

                           <div style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div v-if="details?.status != 'Cancelled'" class="card-body">
                                   <h6 class="mb-3">{{ translations.cancel_your_booking }}</h6>
                                   <!--                                <div v-if="details.payment_method == 'Masaya Points'">-->
                                   <!--                                    <small class="custom-font-h6">{{ translations.mp_cancellation }}</small>-->
                                   <!--                                </div>-->
                                   <div>
                                       <p class="text-md text-gray-6">{{ translations.cancellation_confirmation }}</p>
                                       <Textarea v-model="reason" rows="5" cols="30" class="w-100 my-2"/>
                                       <Button label="Cancel My Booking" @click="cancelBooking()" :loading="cancelling"
                                               :disable="cancelling" severity="danger" class="w-100"/>
                                   </div>
                               </div>
                               <div v-else class="card-body">
                                   <h6 class="mb-3">{{ translations.reason_for_cancellation }}</h6>
                                   <small class="custom-font-h6">{{ details.cancellation_reason }}</small>
                               </div>
                           </div>

                       </div>

                   </div>


                   <div class="map rounded overflow-hidden bg-danger my-4">
                       <div ref="mapContainer" style="height: 350px; width: 100%">
                       </div>
                   </div>

                   <div class="pt-4 border-top my-4">


                   </div>
               </div>
           </div>

       </div>

       <div class="row" v-else>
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
                                   <Badge v-if="details?.status == 'Completed'" value="Completed"
                                          severity="success"></Badge>
                                   <Badge v-else-if="details?.status == 'Upcoming'" value="Upcoming"
                                          severity="info"></Badge>
                                   <Badge v-else value="Cancelled" severity="danger"></Badge>
                               </div>
                           </div>
                       </div>
                       <div class="col-md-12 h-100">
                           <div v-if="details?.status === 'Cancelled'"  style="border-radius: 10px; overflow: hidden;" class="card mb-4">
                               <div style="background-color: #0a0c1a; color: white" class="card-header text-center">
                                   This booking was cancelled
                               </div>
                               <div class="card-body text-center">
                                   <p>Booking ID {{details?.transaction_no}}</p>
                                   <p class="mt-2">Your booking was cancelled. You don't have to do anything else!</p>
                                   <a href="/hotels" class="btn btn-info text-white mt-2">Book Again</a>
                               </div>
                           </div>
                           <div style="border-radius: 10px; overflow: hidden" class="card mb-4">
                               <img :src="details?.transaction.voucher.images[0].url" style="height: 250px;width: 100%;  object-fit: cover" class="img-fluid"/>
                               <div class="card-body">
                                   <div class="fs-5 fw-bold text-dark">{{ details?.transaction.voucher.name }}</div>

                                   <div class="d-flex gap-1 text-dark">
                                       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" height="20">
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                                       </svg>
                                       <p class="custom-font-h6">{{ details?.transaction.voucher.city }},
                                           {{ details?.transaction.voucher.country }}</p>
                                   </div>
                                   <div class="d-flex gap-1 text-dark">
                                       <div class="flex " style="padding-top: 5px;">
                                           <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" height="20">
                                               <path stroke-linecap="round" stroke-linejoin="round"
                                                     d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                                           </svg>
                                       </div>
                                       <div class="d-flex align-items-center flex-wrap gap-2">
                                           <p class="custom-font-h6">{{ details?.transaction.merchant.contact_number }}</p>
                                           <!-- <button class="bg-theme rounded px-2 py-1 text-white bg- border-0 custom-font-h7" id="contact-button" onClick="toggleContactNumbers()">See more +</button> -->
                                       </div>
                                   </div>
                                   <div class="d-flex gap-1 text-dark">
                                       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" height="20">
                                           <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                                       </svg>
                                       <p class="custom-font-h6">{{ details?.transaction.merchant.email }}</p>
                                   </div>
                                   <hr>
                                   <div class="pb-4 border-bottom my-4">
                                       <h6 class="mb-3">{{ translations.booking_information }}</h6>
                                       <div class="d-flex justify-content-between">
                                           <div class="d-flex flex-column">
                                               <h6 class="text-sm mb-1">Booked On</h6>
                                               <p class="text-md text-gray-6">{{ details?.order_date }}</p>
                                           </div>
                                           <div class="d-flex flex-column">
                                               <h6 class="text-sm mb-1">Desired Date</h6>
                                               <p class="text-md text-gray-6">{{ details?.transaction.desired_date }}</p>
                                           </div>
                                           <div class="d-flex flex-column">
                                               <h6 class="text-sm mb-1">Total Pax</h6>
                                               <p class="text-md text-gray-6">{{ details?.transaction.pax }}</p>
                                           </div>
                                           <div class="d-flex flex-column">
                                               <h6 class="text-sm mb-1">Voucher No</h6>
                                               <p class="text-md text-gray-6">{{ details?.transaction.voucher_no }}</p>
                                           </div>
                                       </div>
                                   </div>
                                   <hr>
                                   <div class="pb-4 border-bottom my-4">
                                       <h6 class="mb-3">{{ translations.itinerary }}</h6>
                                       <p class="text-md text-gray-6  mb-0" v-html="details?.transaction.itinerary"></p>
                                   </div>

                                   <div class="pb-4 border-bottom my-4">
                                       <div class="row">
                                           <div class="col-lg-6">
                                               <h6 class="mb-3">{{ translations.inclusion }}</h6>
                                               <div class="d-flex flex-wrap align-items-center service-info gap-1">
                                    <span v-for="inclusion in  details?.transaction.voucher.inclusions">
                                        <Chip :label="inclusion.label" :icon="inclusion.icon"/>
                                    </span>
                                               </div>
                                           </div>
                                           <div class="col-lg-6">
                                               <h6 class="mb-3">{{ translations.exclusion }}</h6>
                                               <div class="d-flex flex-wrap align-items-center service-info gap-1">
                                    <span v-for="exclusion in  details?.transaction.voucher.exclusions">
                                        <Chip :label="exclusion.label" :icon="exclusion.icon"/>
                                    </span>
                                               </div>
                                           </div>
                                       </div>
                                   </div>

                                   <div class="pb-4 border-bottom my-4">
                                       <h6 class="mb-3">{{ translations.accommodation }}</h6>
                                       <p class="text-md text-gray-6  mb-0" v-html="details?.transaction.accommodation"></p>
                                   </div>

                                   <div class="pb-4 border-bottom my-4">
                                       <h6 class="mb-3">{{ translations.transportation }}</h6>
                                       <p class="text-md text-gray-6  mb-0" v-html="details?.transaction.transportation"></p>
                                   </div>

                                   <div class="pb-4 border-bottom my-4">
                                       <h6 class="mb-3">{{ translations.booking_condition }}</h6>
                                       <p class="text-md text-gray-6  mb-0"
                                          v-html="details?.transaction.merchant.terms_and_conditions"></p>
                                   </div>

                                   <div class="map rounded overflow-hidden bg-danger my-4">
                                       <div ref="mapContainer" style="height: 350px; width: 100%">
                                       </div>
                                   </div>

                                   <div class="pt-4 border-top my-4">
                                       <h6 class="mb-3">{{ translations.guest_informations }}</h6>

                                       <DataTable :value="details?.guests" class="w-100">
                                           <Column field="name" header="Full Name" class="text-center"></Column>
                                           <Column field="email" header="Email" class="text-center"></Column>
                                           <Column field="type" header="Type" class="text-center"></Column>
                                       </DataTable>

                                   </div>

                                   <hr>
                                   <div>
                                       <h6 class="mb-3">{{ translations.payment_information }}</h6>
                                       <div class="d-flex justify-content-between border-bottom-1">
                                           <h6 class="text-sm mb-1">Payment Method</h6>
                                           <p class="text-md text-gray-6">{{ details?.payment_method }}</p>
                                       </div>
                                       <div class="d-flex justify-content-between border-bottom-1 py-2 align-items-center">
                                           <h6 class="text-sm mb-0">Voucher Price</h6>
                                           <p class="text-md text-gray-6">{{ details?.transaction.voucher.price }}</p>
                                       </div>
                                       <div class="d-flex justify-content-between border-bottom-1 py-2 align-items-center">
                                           <h6 class="text-sm mb-0">Total Voucher</h6>
                                           <p class="text-md text-gray-6  mb-0">{{ details?.transaction.total_voucher }}</p>
                                       </div>
                                       <div class="d-flex justify-content-between border-bottom py-2 align-items-center">
                                           <h6 class="text-md mb-0">Total</h6>
                                           <p class="text-lg text-gray-6  theme mb-0"><b><span
                                               v-show="details?.currency == 'MP'">{{ details?.currency }}</span> {{ details?.amount_paid }}</b>
                                           </p>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
<!--           <div class="col-lg-8">-->
<!--               <Card>-->
<!--                   <template #content>-->
<!--                       <div class="d-flex align-items-center  row">-->
<!--                           <div class="col-12">-->
<!--                               <div class="d-flex justify-content-between mb-3">-->
<!--                                   <h6 class="mb-1 d-flex gap-2">-->
<!--                                       <span>{{ translations.booking_no }}</span>-->
<!--                                       <span class="theme">{{ details?.transaction_no }}</span>-->
<!--                                   </h6>-->
<!--                                   <div>-->
<!--                                       <Badge v-if="details?.status == 'Completed'" value="Completed"-->
<!--                                              severity="success"></Badge>-->
<!--                                       <Badge v-else-if="details?.status == 'Upcoming'" value="Upcoming"-->
<!--                                              severity="info"></Badge>-->
<!--                                       <Badge v-else value="Cancelled" severity="danger"></Badge>-->
<!--                                   </div>-->
<!--                               </div>-->
<!--                           </div>-->
<!--                           <div class="col-md-4 h-100">-->
<!--                               <img :src="details?.transaction.voucher.images[0].url" class="w-100 img-fluid"/>-->
<!--                           </div>-->
<!--                           <div class="col-md-8 h-100">-->
<!--                               <div class="fs-5 fw-bold text-dark">{{ details?.transaction.voucher.name }}</div>-->

<!--                               <div class="d-flex gap-1 text-dark">-->
<!--                                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"-->
<!--                                        stroke-width="1.5" stroke="currentColor" height="20">-->
<!--                                       <path stroke-linecap="round" stroke-linejoin="round"-->
<!--                                             d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>-->
<!--                                       <path stroke-linecap="round" stroke-linejoin="round"-->
<!--                                             d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>-->
<!--                                   </svg>-->
<!--                                   <p class="custom-font-h6">{{ details?.transaction.voucher.city }},-->
<!--                                       {{ details?.transaction.voucher.country }}</p>-->
<!--                               </div>-->
<!--                               <div class="d-flex gap-1 text-dark">-->
<!--                                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"-->
<!--                                        stroke-width="1.5" stroke="currentColor" height="20">-->
<!--                                       <path stroke-linecap="round" stroke-linejoin="round"-->
<!--                                             d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>-->
<!--                                   </svg>-->
<!--                                   <p class="custom-font-h6">{{ details?.transaction.merchant.contact_number }}</p>-->
<!--                               </div>-->
<!--                               <div class="d-flex gap-1 text-dark">-->
<!--                                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"-->
<!--                                        stroke-width="1.5" stroke="currentColor" height="20">-->
<!--                                       <path stroke-linecap="round" stroke-linejoin="round"-->
<!--                                             d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>-->
<!--                                   </svg>-->
<!--                                   <p class="custom-font-h6">{{ details?.transaction.merchant.email }}</p>-->
<!--                               </div>-->
<!--                           </div>-->
<!--                       </div>-->

<!--                       <div class="pb-4 border-bottom my-4">-->
<!--                           <h6 class="mb-3">{{ translations.booking_information }}</h6>-->
<!--                           <div class="d-flex justify-content-between">-->
<!--                               <div class="d-flex flex-column">-->
<!--                                   <h6 class="text-sm mb-1">Booked On</h6>-->
<!--                                   <p class="text-md text-gray-6">{{ details?.order_date }}</p>-->
<!--                               </div>-->
<!--                               <div class="d-flex flex-column">-->
<!--                                   <h6 class="text-sm mb-1">Desired Date</h6>-->
<!--                                   <p class="text-md text-gray-6">{{ details?.transaction.desired_date }}</p>-->
<!--                               </div>-->
<!--                               <div class="d-flex flex-column">-->
<!--                                   <h6 class="text-sm mb-1">Total Pax</h6>-->
<!--                                   <p class="text-md text-gray-6">{{ details?.transaction.pax }}</p>-->
<!--                               </div>-->
<!--                               <div class="d-flex flex-column">-->
<!--                                   <h6 class="text-sm mb-1">Voucher No</h6>-->
<!--                                   <p class="text-md text-gray-6">{{ details?.transaction.voucher_no }}</p>-->
<!--                               </div>-->
<!--                           </div>-->
<!--                       </div>-->

<!--                       <div class="pb-4 border-bottom my-4">-->
<!--                           <h6 class="mb-3">{{ translations.itinerary }}</h6>-->
<!--                           <p class="text-md text-gray-6  mb-0" v-html="details?.transaction.itinerary"></p>-->
<!--                       </div>-->

<!--                       <div class="pb-4 border-bottom my-4">-->
<!--                           <div class="row">-->
<!--                               <div class="col-lg-6">-->
<!--                                   <h6 class="mb-3">{{ translations.inclusion }}</h6>-->
<!--                                   <div class="d-flex flex-wrap align-items-center service-info gap-1">-->
<!--                                    <span v-for="inclusion in  details?.transaction.voucher.inclusions">-->
<!--                                        <Chip :label="inclusion.label" :icon="inclusion.icon"/>-->
<!--                                    </span>-->
<!--                                   </div>-->
<!--                               </div>-->
<!--                               <div class="col-lg-6">-->
<!--                                   <h6 class="mb-3">{{ translations.exclusion }}</h6>-->
<!--                                   <div class="d-flex flex-wrap align-items-center service-info gap-1">-->
<!--                                    <span v-for="exclusion in  details?.transaction.voucher.exclusions">-->
<!--                                        <Chip :label="exclusion.label" :icon="exclusion.icon"/>-->
<!--                                    </span>-->
<!--                                   </div>-->
<!--                               </div>-->
<!--                           </div>-->
<!--                       </div>-->

<!--                       <div class="pb-4 border-bottom my-4">-->
<!--                           <h6 class="mb-3">{{ translations.accommodation }}</h6>-->
<!--                           <p class="text-md text-gray-6  mb-0" v-html="details?.transaction.accommodation"></p>-->
<!--                       </div>-->

<!--                       <div class="pb-4 border-bottom my-4">-->
<!--                           <h6 class="mb-3">{{ translations.transportation }}</h6>-->
<!--                           <p class="text-md text-gray-6  mb-0" v-html="details?.transaction.transportation"></p>-->
<!--                       </div>-->

<!--                       <div class="pb-4 border-bottom my-4">-->
<!--                           <h6 class="mb-3">{{ translations.booking_condition }}</h6>-->
<!--                           <p class="text-md text-gray-6  mb-0"-->
<!--                              v-html="details?.transaction.merchant.terms_and_conditions"></p>-->
<!--                       </div>-->

<!--                       <div class="map rounded overflow-hidden bg-danger my-4">-->
<!--                           <div ref="mapContainer" style="height: 350px; width: 100%">-->
<!--                           </div>-->
<!--                       </div>-->

<!--                       <div class="pt-4 border-top my-4">-->
<!--                           <h6 class="mb-3">{{ translations.guest_informations }}</h6>-->

<!--                           <DataTable :value="details?.guests" class="w-100">-->
<!--                               <Column field="name" header="Full Name" class="text-center"></Column>-->
<!--                               <Column field="email" header="Email" class="text-center"></Column>-->
<!--                               <Column field="type" header="Type" class="text-center"></Column>-->
<!--                           </DataTable>-->

<!--                       </div>-->

<!--                   </template>-->
<!--               </Card>-->

<!--           </div>-->
<!--           <div class="col-lg-4">-->
<!--               <Card class="mb-3">-->
<!--                   <template #content>-->
<!--                       -->
<!--                   </template>-->
<!--               </Card>-->
<!--           </div>-->
       </div>
   </div>

</template>

<style>
.p-accordioncontent-content {
    padding: 0px !important;
}
</style>

<script setup>
import {ref, computed, onMounted, reactive} from 'vue';
import {useToast} from 'primevue/usetoast';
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

                console.log(details.value.type === 'Hotel' ? details?.value.transaction.hotel.latitude : details?.value.transaction.latitude)

                let map = new google.maps.Map(mapContainer.value, {
                    center: {
                        lat: details.value.type === 'Hotel' ? details?.value.transaction.hotel.latitude : details?.value.transaction.latitude,
                        lng: details.value.type === 'Hotel' ? details?.value.transaction.hotel.longitude : details?.value.transaction.longitude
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

        toast.add({severity: 'success', summary: 'Success', detail: 'Booking Successfully Cancelled!', life: 3000});
        window.location.href = '/membership/my-account#bookings';

    } catch (error) {
        console.error('Error during cancelation:', error.message);
    } finally {
        cancelling.value = false;
    }
};

</script>
