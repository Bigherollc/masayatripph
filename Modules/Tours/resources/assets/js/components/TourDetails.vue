<template>
    <Toast />
    <div class="row" v-if="tour != null">
        <div class="col-lg-7 col-xl-8">
            <div class="single-content">
                <nav aria-label="breadcrumb" class="mt-1">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/tours">{{ translations.tours }}</a></li>
                        <li class="breadcrumb-item active text-muted" aria-current="page">
                            {{ tour.details.name }}
                        </li>
                    </ul>
                </nav>

                <div id="carouselExampleAutoplaying" class="carousel slide w-100 carousel-fade mt-1"
                    data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div v-for="(image, index) in tour.details.images"
                            :class="['carousel-item', { active: index == 0 }]">
                            <div class="cover-image-main rounded"
                                v-bind:style="{ backgroundImage: 'url(' + encodeURI(image.url) + ')' }">
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">{{ translations.previous || 'Previous' }}</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">{{ translations.next || 'Next' }}</span>
                    </button>
                </div>

                <div class="fs-4 lh-1 fw-bold mt-3 text-dark">{{ tour.details.name }}</div>

                <div class="custom-font-h2 theme mt-3">{{ translations.description }}</div>
                <div class="custom-font-h6" v-html="tour.details.description"></div>


                <Tabs value="0" class="mt-5" scrollable>
                    <TabList class="w-100">
                        <Tab value="0" as="div" class="d-flex align-items-center gap-2">
                            <i class="fas fa-list-check fa-fw"></i>
                            <span class="font-bold whitespace-nowrap">{{ translations.itinerary }}</span>
                        </Tab>
                        <Tab value="1" as="div" class="d-flex align-items-center gap-2"
                            v-if="tour.details.package_inclusions != null">
                            <i class="fas fa-check fa-fw"></i>
                            <span class="font-bold whitespace-nowrap">{{ translations.inclusions }}</span>
                        </Tab>
                        <Tab value="2" as="div" class="d-flex align-items-center gap-2"
                            v-if="tour.details.package_exclusions != null">
                            <i class="fas fa-times fa-fw"></i>
                            <span class="font-bold whitespace-nowrap">{{ translations.exclusions }}</span>
                        </Tab>
                        <Tab value="3" as="div" class="d-flex align-items-center gap-2"
                            v-show="tour.accommodation != null">
                            <i class="fas fa-bed fa-fw"></i>
                            <span class="font-bold whitespace-nowrap">{{ translations.accommodation }}</span>
                        </Tab>
                        <Tab value="4" as="div" class="d-flex align-items-center gap-2"
                            v-show="tour.transportation != null">
                            <i class="fas fa-car fa-fw"></i>
                            <span class="font-bold whitespace-nowrap">{{ translations.transportation }}</span>
                        </Tab>
                        <Tab value="5" as="div" class="d-flex align-items-center gap-2"
                            v-show="tour.terms_and_conditions != null">
                            <i class="fas fa-file-contract fa-fw"></i>
                            <span class="font-bold whitespace-nowrap">{{ translations.terms_conditions }}</span>
                        </Tab>
                    </TabList>
                    <TabPanels>
                        <TabPanel value="0" as="p" class="m-0">
                            <div class="text-dark itinerary" v-html="tour.itinerary"></div>
                        </TabPanel>
                        <TabPanel value="1" as="p" class="m-0">
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <!-- <div class="d-flex gap-2 align-items-center text-dark custom-font-h6" v-for="inclusion in tour.details.package_inclusions">
                                    <i  :class="`${inclusion.details.icon != null ? inclusion.details.icon : 'fa fa-check'} fa-fw fs-5`"></i>
                                    <div>{{ inclusion.details.label }}</div>
                                </div> -->
                                <div class="d-flex flex-wrap gap-3 align-items-center"
                                    v-html="tour.details.package_inclusions">
                                </div>
                            </div>
                        </TabPanel>
                        <TabPanel value="2" as="p" class="m-0">
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <!-- <div class="d-flex gap-2 align-items-center text-dark custom-font-h6" v-for="exclusion in tour.details.package_exclusions">
                                    <i  :class="`${exclusion.details.icon != null ? exclusion.details.icon : 'fa fa-check'} fa-fw fs-5`"></i>
                                    <div>{{ exclusion.details.label }}</div>
                                </div> -->
                                <div class="d-flex flex-wrap gap-3 align-items-center"
                                    v-html="tour.details.package_exclusions">
                                </div>
                            </div>
                        </TabPanel>
                        <TabPanel value="3" as="p" class="m-0">
                            <div class="text-dark itinerary" v-html="tour.accommodation"></div>
                        </TabPanel>
                        <TabPanel value="4" as="p" class="m-0">
                            <div class="text-dark itinerary" v-html="tour.transportation"></div>
                        </TabPanel>
                        <TabPanel value="5" as="p" class="m-0">
                            <div class="text-dark itinerary" v-html="tour.terms_and_conditions"></div>
                        </TabPanel>
                    </TabPanels>
                </Tabs>
            </div>
        </div>
        <div class="col-lg-5 col-xl-4">
            <div class="border rounded bg-title p-4 py-6 mt-5" v-if="!tour.details.expired">
                <div class="text-center custom-font-h2 fw-bold text-white">{{ translations.buy_voucher }}</div>
                <!-- <small class="theme" hidden id="errorMessage">{{ $masaya->translate('Please select a valid date and number of rooms.') }}</small> -->
                <div class="my-3">
                    <label for="" class="text-white">{{ translations.dates }}</label>
                    <DatePicker v-model="desiredDate" :minDate="minDate" :maxDate="maxDate" dateFormat="yy-mm-dd"
                        :manualInput="false" :placeholder="translations.select_date" class="w-100" />
                </div>
                <div class="my-3">
                    <label for="pax" class="text-white">{{ translations.pax }} </label>
                    <InputNumber v-model="pax" showButtons :min="1" :useGrouping="false" fluid />
                    <small style="color: red" v-show="pax > (total_voucher * tour.details.pax)">{{
                        translations.maximum_pax }}</small>
                </div>
                <div class="my-3">
                    <label for="adults" class="text-white d-flex justify-content-between">{{ translations.no_voucher }}
                        <small class="float-end">{{ total_voucher }} Voucher ({{ total_voucher * tour.details.pax }}
                            Pax)</small></label>
                    <InputNumber v-model="total_voucher" showButtons :min="1" :max="tour.details.quantity"
                        :useGrouping="false" fluid />
                    <small style="color: red" v-show="total_voucher == tour.details.quantity">{{
                        translations.maximum_voucher }}</small>
                </div>

                <div class="my-3 p-2 bg-white rounded">
                    <div class="mb-1 text-dark">{{ translations.price_details }}</div>
                    <div class="d-flex justify-content-between p-1">
                        <div class="custom-font-h6">{{ translations.no_voucher }}</div>
                        <div class="custom-font-h6" id="noOfVouchers">{{ total_voucher }} Voucher</div>
                    </div>
                    <div class="d-flex justify-content-between p-1" style="border-bottom:1px dashed black;">
                        <div class="custom-font-h6">{{ translations.unit_price }}</div>
                        <div class="custom-font-h6" id="unitPrice">{{ currency }} {{ new
                            Intl.NumberFormat().format(tour.details.price) }}</div>
                    </div>
                    <div class="d-flex justify-content-between p-1">
                        <div class="custom-font-h6">{{ translations.total }}</div>
                        <div class="custom-font-h2 fw-bold text-dark"><span id="totalPriceText">{{ currency }} {{ new
                            Intl.NumberFormat().format(total_voucher * tour.details.price) }}</span></div>
                    </div>
                </div>

                <Button v-if="authenticated" @click="checkoutVoucher" :label="translations.next" :loading="processing"
                    :disabled="checkoutDisabled || processing" class="w-100" size="large" raised />
                <Button v-else :label="translations.next" data-bs-toggle="modal" data-bs-target="#loginModal"
                    class="w-100" size="large" raised />
            </div>
            <div v-else class=" mt-5">
                <Message class="w-100 text-center" severity="error">{{ translations.voucher_expired }}</Message>
            </div>
        </div>
    </div>
    <div v-else>

    </div>
</template>
<script setup>
import { ref, computed, onMounted, defineProps } from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const toast = useToast();
const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    authenticated: {
        type: Boolean,
        required: true,
    },
    translations: {
        type: String,
        required: true,
    },
    currency: {
        type: Object,
        required: true,
    }
});


const tour = ref(null);
const processing = ref(false);
const minDate = ref(null);
const maxDate = ref([]);
const desiredDate = ref(null);
const pax = ref(1);
const total_voucher = ref(1);

onMounted(() => {
    fetchTourDetails();
});




const fetchTourDetails = async () => {
    try {
        const response = await axios.get('/api/tours/' + props.id);
        tour.value = response.data.tour;
        minDate.value = new Date();
        maxDate.value = new Date(tour.value.details.valid_until);
    } catch (error) {
        console.error('Error fetching locations:', error);
    }
};

const checkoutDisabled = computed(() => {
    if (pax.value > (total_voucher.value * tour.value.details.pax)) {
        return true;
    }
    return false;
});

const formatDate = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
    return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};

const checkoutVoucher = async () => {

    if (desiredDate.value == null) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'Please select the desired date!', life: 3000 });
        return;
    }

    processing.value = true;

    await axios.post('/api/tours/checkout',
        {
            desired_date: formatDate(desiredDate.value),
            pax: pax.value,
            total_voucher: total_voucher.value,
            tour_id: tour.value.id
        }
    ).then(response => {
        processing.value = false;

        const { data } = response;
        if (data.status == 'success') {
            window.location.href = data.checkout_url;
        } else {
            toast.add({ severity: 'error', summary: 'Error', detail: data.message, life: 3000 });
        }

    }).catch(error => {
        const { response } = error;
        const { status, data } = response;

        if (status == 422) {
            toast.add({ severity: 'warn', summary: 'Warning', detail: 'Some data is missing.', life: 3000 });
        }
        else {
            toast.add({ severity: 'error', summary: 'Error', detail: data.message, life: 3000 });
        }

        processing.value = false;
    });
};
</script>
