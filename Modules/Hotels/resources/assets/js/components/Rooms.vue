<template>
    <div>
            <div class="custom-font-h2 theme1 text-center">What we offer</div>
            <div class="border-b custom-font-h1 text-center">{{ hotel.hotelName }} Rooms</div>
            <form action="" id="sortRoom">
                <div class="row mt-4">
                    <div class="col-md-8 col-lg-9 mb-md-0 p-3">
                        <div class="list-results-sort">
                            <p class="m-0">Showing {{ rooms.length }} resutls</p>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3 p-3">
                        <div class="click-menu w-100 d-flex align-items-center justify-content-between">
                            <div class="sortby d-flex align-items-center justify-content-between ml-2 w-100 ms-md-auto">
                                <select class="niceSelect" v-model="sortOrder" name="sortBy" id="sortBy">
                                    <option value="" hidden disabled>Sort By</option>
                                    <option value="asc">Price: low to high</option>
                                    <option value="desc">Price: high to low</option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="dates" value="">
                    </div>
                </div>
            </form>

            <div class="row px-2">
                <div v-for="room in sortedRooms" class="col-md-6 col-lg-4 p-1">
                    <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                        <a :href="'/hotels/room/'+room.encrypted_id+'?startDate='+start_date+'&endDate='+end_date+'&adults='+total_adults+'&children='+total_children+'&rooms='+total_rooms" aria-label="{{ hotel.hotelName }} Room image">
                            <div class="trend-image position-relative">
                                <div class="card-bg-img" :style="{ 'background-image': 'url(' + room.image + ')' }">
                                </div>

                                <div class="color-overlay"></div>
                            </div>
                        </a>
                        <div class="trend-content p-3 position-relative mb-6 pb-4">
                           

                            <div class=" d-flex flex-column">
                                <small class="theme text-truncate"> {{ hotel.city  }}, {{ hotel.country  }} </small>
                                <a class="text-truncate w-100 fs-5" style="font-weight:550;" :href="'/hotels/room/'+room.encrypted_id+'?startDate='+start_date+'&endDate='+end_date">
                                    {{ hotel.hotelName  }}
                                </a>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="">{{ room.room_type.type  }}</div>
                                <div class="">|</div>
                                <div class="tooltip-main d-flex align-items-center">
                                    <div class="rating">
                                        <span 
                                            v-for="index in 5" 
                                            :key="index" 
                                            class="fa fa-star"
                                            :class="{ checked: room.userRating >= index + 1 }">
                                        </span>
                                    </div>
                                    <div class="tooltip-content-auto border">

                                        {{ room.userRating > 0 ? 'Received ' + room.userRating + ' ratings from guests.' : 'No reviews yet.' }}
                                    </div>
                                </div>
                            </div>

                            <div class="mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-user fa-fw text-dark"></i>
                                    <small class="me-2">{{ room.room_type.adultMax  }} adults, {{ room.room_type.childMax  }}
                                        child/children</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-bed fa-fw text-dark"></i>
                                    <small>{{ room.room_type.bedConfiguration  }}</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle fa-fw text-success"></i>
                                    <small> {{ room.availability  }} rooms available</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div v-for="(inclusion, index) in room.rate_plan.inclusion" :key="index" >
                                        <i :class="inclusion.amenity.icon + ' text-dark'" style="height: 1.2rem" v-tooltip.top="inclusion.amenity.amenity"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute bottom-0 start-0 p-3 d-flex flex-column gap-1">
                            <small  style="font-size:12px">From</small>
                            <div class="tooltip-main">
                                <div class="fs-6 lh-1 fw-bold theme"> {{ room.converted_price }}  /  {{ room.masayaPoints }} pts</div>
                                <div class="tooltip-content border">
                                    Use <b> {{ room.masayaPoints }}</b> Masaya points to book this hotel!

                                    <a v-if="authenticated" href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>
                                    <a v-else href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">Log in to purchase Masaya points!</a>
                                    .
                                   
                                </div>
                            </div>
                            <small class="" style="font-size:12px">Per Night</small>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</template>


<script setup>
	import { ref, computed, defineProps } from 'vue';
    const props = defineProps({
        hotel: {
            type: Object,
            required: true,
        },
        rooms: {
            type: Object,
            required: true,
        },
        authenticated: {
            type: Boolean,
            required: true,
        },
        start_date: {
            type: Date,
            required: false,
        },
        end_date: {
            type: Date,
            required: false,
        },
        total_adults: {
            type: Number,
            required: false,
        },
        total_children: {
            type: Number,
            required: false,
        },
        total_rooms: {
            type: Number,
            required: false,
        }
    });

    const sortOrder = ref('asc');

    const sortedRooms = computed(() => {
        return [...props.rooms].sort((a, b) => {
            if (sortOrder.value === 'asc') {
            return a.price - b.price;  // Ascending order
            } else {
            return b.price - a.price;  // Descending order
            }
        });
    });

</script>