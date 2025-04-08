<script setup>

import {onMounted, ref} from "vue";
import axios from "axios";

const form = ref({
    points: null,
})
const epicPointDetail = ref(false)
const point_prices = ref([]);

const fetchPointsPrices = async () => {
    try {
        const response = await axios.get('/api/masaya-points/prices');
        point_prices.value = response.data.point_prices;
    } catch (error) {
        console.error('Error fetching point_prices:', error);
    }
};


onMounted(() => {
    fetchPointsPrices();
})
</script>

<template>
    <Card>
        <template #title>
            <div>
                <h4>You can exchange Epic points for Masaya points.</h4>
            </div>
        </template>
        <template #content>
            <label>Select the amount to exchange</label>
            <Select v-model="form.points" optionLabel="points" :options="point_prices"
                    placeholder="Points Selection" class="w-100">
                <template #value="slotProps">
                    <div v-if="slotProps.value" class="flex items-center">
                        {{ slotProps.value.points }} points
                        <span v-if="slotProps.value.extra_points_granted_percentage > 0"
                              class="text-success ml-2">
                            ( + {{ slotProps.value?.additional_points }} Extra Points )
                         </span>
                    </div>
                    <span v-else>{{ slotProps.placeholder }} </span>
                </template>
                <template #option="slotProps">
                    <div class="flex items-center">
                        {{ slotProps.option.points }} points
                        <span v-if="slotProps.option.extra_points_granted_percentage > 0"
                              class="text-success ml-2"> ( + {{ slotProps.option?.additional_points }} Extra Points ) </span>
                    </div>
                </template>
            </Select>
            <div v-if="form.points !== null" class="mt-3 text-right">
                <Button class="w-100" label="Exchange Epic Points for Masaya Points"
                        @click="epicPointDetail = true" />
            </div>

        </template>
    </Card>
    <div>
        <Dialog v-model:visible=epicPointDetail :closable="false" modal header="Epic Points" :style="{ width: '25rem' }">
            <span class="text-surface-500 dark:text-surface-400 block mb-3">Enter your Member ID and PIN to exchange with Epic Points.</span>
            <div class=" items-center mb-4">
                <label for="member_id" class="">Member ID</label>
                <InputText id="member_id" class="flex-auto" autocomplete="off" />
            </div>
            <div class=" items-center mb-4">
                <label for="pin" class="">PIN</label>
                <InputText id="pin" class="flex-auto" autocomplete="off" />
            </div>
            <div>
                <Button type="button" label="Send OTP" class="w-100"  @click="visible = false"></Button>
            </div>
        </Dialog>

    </div>
</template>

<style scoped>

</style>
