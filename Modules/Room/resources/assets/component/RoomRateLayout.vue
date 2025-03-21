<script setup>
import {ref} from "vue";

const props = defineProps({
    hotel: {required: true, type: Object},
});

const selectedTab = ref('room_rates');
const tabs = [
    { value: 'room_rates', label: 'Room Rates' },
    { value: 'masaya_points', label: 'Masaya Points' },
    { value: 'room_availability', label: 'Room Availability' },
    { value: 'close_out', label: 'Close Out' }
];

</script>

<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-right">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                            <li class="breadcrumb-item"><a href="/hotel"></a>{{ hotel?.hotelName }}</li>
                            <li class="breadcrumb-item active current-tab">Room Rates</li>
                        </ol>
                    </div>
                    <h4 class="page-title current-tab">Room Rates</h4>
                </div><!--end page-title-box-->
            </div><!--end col-->
        </div>

        <div class="row" >
            <div class="col-12">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li v-for="tab in tabs" class="nav-item" role="presentation">
                        <button @click="selectedTab = tab.value" class="nav-link" :class="selectedTab === tab.value ? ' active show' : ''" id="pills-rates-tab" data-bs-toggle="pill" data-bs-target="#pills-rates" type="button" role="tab" aria-controls="pills-rates" aria-selected="false">
                            {{tab.label}}
                        </button>
                    </li>
                </ul>
                <div>
                    <room-rate v-if="selectedTab === 'room_rates'" :hotel="hotel"/>
                    <masaya-point-rate v-if="selectedTab === 'masaya_points'" :hotel="hotel"/>
                    <room-availability v-if="selectedTab === 'room_availability'" :hotel="hotel"/>
                    <close-out v-if="selectedTab === 'close_out'" :hotel="hotel"/>
                </div>
<!--                <div class="tab-content" id="pills-tabContent">-->
<!--                    <div class="tab-pane fade show active" id="pills-rates" role="tabpanel" aria-labelledby="pills-rates-tab">-->
<!--                     -->
<!--                    </div>-->
<!--                    <div class="tab-pane fade" id="pills-masaya" role="tabpanel" aria-labelledby="pills-masaya-tab">-->
<!--                        <masaya-point-rate :hotel="hotel"/>-->
<!--                    </div>-->
<!--                    <div class="tab-pane fade" id="pills-availability" role="tabpanel" aria-labelledby="pills-availability-tab">-->
<!--                        <room-availability :hotel="hotel"/>-->
<!--                    </div>-->
<!--                    <div class="tab-pane fade" id="pills-close" role="tabpanel" aria-labelledby="pills-close-tab">-->
<!--                        <close-out :hotel="hotel"/>-->
<!--                    </div>-->
<!--                </div>-->
            </div> <!--end col-->
        </div><!--end row-->
    </div>
</template>

<style scoped>

</style>
