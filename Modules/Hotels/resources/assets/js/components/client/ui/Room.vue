<template>
    <div class="col-md-6 col-lg-4 p-1">
        <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
            <div class="trend-image position-relative">
                <div class="card-bg-img"
                    :style="{ 'background-image': 'url(' + encodeURI(room.room_type.primary_image_url) + ')' }"></div>
                <div class="color-overlay"></div>
            </div>
            <div class="trend-content p-3 position-relative">
                <div class=" d-flex flex-column">
                    <small class="theme text-truncate"> {{ getLocalizedCity(hotel.city) }}, {{
                        getLocalizedCountry(hotel.country) }} </small>
                    <span class="text-truncate w-100 fs-5" style="font-weight:550;">
                        {{ room.room_type.type }}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="tooltip-main d-flex align-items-center">
                        <div class="rating">
                            <span v-for="index in 5" :key="index" class="fa fa-star"
                                :class="{ checked: room.userRating >= index + 1 }">
                            </span>
                        </div>
                        <div class="tooltip-content-auto border">
                            {{
                                room.userRating > 0 ? (translations.received_ratings || 'Received :rating ratings from guests.').replace(':rating', room.userRating) : (translations.no_reviews_yet || 'No reviews yet.')
                            }}
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-user fa-fw text-dark"></i>
                        <small class="me-2">{{ room.room_type.adultMax }} {{ translations.adults || 'adults' }}, {{
                            room.room_type.childMax }}
                            {{ translations.child_children || 'child/children' }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-bed fa-fw text-dark"></i>
                        <small>{{ room.room_type.bedConfiguration }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle fa-fw text-success"></i>
                        <small> {{ room.availability }} {{ translations.rooms_available || 'rooms available' }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div v-for="(inclusion, index) in room.rate_plan.inclusion" :key="index">
                            <i :class="inclusion.amenity.icon + ' text-dark'" style="height: 1.2rem"
                                v-tooltip.top="inclusion.amenity.amenity"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-3 d-flex flex-column gap-1">
                <small style="font-size:12px">{{ translations.from || 'From' }}</small>
                <div class="tooltip-main">
                    <div class="fs-6 lh-1 fw-bold theme"> {{ room.converted_price }} / {{ room.masayaPoints }}
                        {{ translations.pts || 'pts' }}
                    </div>
                    <div class="tooltip-content border">
                        <span
                            v-html="(translations.use_masaya_points_msg || 'Use <b>:points</b> Masaya points to book this hotel!').replace(':points', room.calculated_masaya_points)"></span>

                        <a v-if="authenticated" href="/masayaPoints" class="fw-bold theme">{{
                            translations.buy_masaya_points || 'Buy masaya points here' }}</a>
                        <a v-else href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">{{
                            translations.login_purchase_points || 'Log in to purchase Masaya points!' }}</a>
                        .

                    </div>
                </div>
                <small class="" style="font-size:12px">{{ translations.per_night || 'Per Night' }}</small>
            </div>
            <Button v-if="authenticated" @click="bookNow(room)" :label="translations.booknow" :loading="processing"
                :disabled="model" class="w-100" size="large" raised />
            <Button v-else :label="translations.booknow" data-bs-toggle="modal" data-bs-target="#loginModal"
                class="w-100" size="large" raised />
        </div>
    </div>
</template>

<script setup>
import { ref, defineProps, defineModel } from 'vue';
import { useToast } from 'primevue/usetoast';

const toast = useToast();
const model = defineModel()
const props = defineProps({
    hotel: {
        type: Object,
        required: true
    },
    room: {
        type: Object,
        required: true
    },
    translations: {
        type: Object,
        required: true
    },
    startDate: {
        required: true,
    },
    endDate: {
        required: true,
    },
    adults: {
        required: true,
    },
    childrens: {
        required: true,
    },
    rooms: {
        required: true,
    },
    currency: {
        required: true,
    },
    authenticated: {
        required: true,
    },
});

const processing = ref(false);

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

const bookNow = async (room) => {
    processing.value = true;
    model.value = true;

    try {
        const response = await axios.get('/api/hotels/room/available', {
            params: {
                startDate: props.startDate,
                endDate: props.endDate ?? null,
                ratePlanId: room.ratePlanId,
                roomTypeId: room.roomTypeId,
                currency: props.currency,
                total_rooms: props.rooms
            }
        });

        await axios.post('/api/hotels/book',
            {
                dates: [props.startDate, props.endDate ?? null],
                adults: props.adults,
                children: props.childrens,
                total_rooms: props.rooms,
                total_nights: response.data.nights,
                rooms: response.data.details.map(room => room.id),
                original_sub_total: response.data.originalPrice
            }
        ).then(response => {
            const { data } = response;
            window.location.href = data.checkout_url;
        })
    } catch (error) {
        toast.add({ severity: 'error', summary: 'Error', detail: error.response.data.message, life: 10000 });
        processing.value = false;
        model.value = false;
    }
};
</script>
