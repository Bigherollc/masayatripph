<template>
    <div class="position-relative">
        <div class="row px-0 md:px-2 g-2 g-md-3 pb-4">
            <div class="col-lg-12">
                <div
                class="w-100 position-relative"
                ref="destinationRef"
                tabindex="-1"
                @blur="handleTypeAheadBlur"
                >
                <InputText
                    @focus="handleInputTextFocus"
                    v-model="destination"
                    :placeholder="props.translations.where_to || 'Where to?'"
                    size="large"
                    @blur="handleTypeAheadBlur"
                />
                <div v-if="showTypeAhead" class="popper-destination">
                    <div class="row">
                        <div class="col-md-12">
                            
                            <div v-if="loading" class="d-flex justify-content-center">
                                <i class="fa-solid fa-spinner spinner"></i>
                            </div>
                            <div class="d-flex flex-column gap-2 w-100" v-else>
                                <div
                                    class="d-flex gap-2 align-items-center"
                                    v-for="location in locations"
                                    :key="location.country"
                                    :style="
                                        getItemStyles(
                                            mouseOveredDestination.country === location.country
                                        )
                                    "
                                    @mouseover="handleDestinationMouseover(location)"
                                    @mouseleave="handleDestinationMouseleave"
                                    @click="handleDestinationClick(location)"
                                >
                                    <div>
                                        <i class="fas fa-map-location"></i>
                                    </div>
                                    <div class="d-flex flex-column gap-1 text-left">
                                        <p class="m-0 fw-semibold fs-6">
                                            {{ location.country }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="col-lg-6">
                <DatePicker 
                    v-model="desired_date" 
                    :minDate="minDate" 
                    dateFormat="dd M yy" 
                    class="w-100" 
                    :placeholder="props.translations.travel_date || 'Travel Date'"
                />
            </div>
            <div class="col-lg-6">
                <InputNumber 
                    v-model="pax" 
                    :step="1" 
                    :min="1" 
                    showButtons 
                    fluid 
                    :placeholder="props.translations.number_of_travellers || 'Number of Travellers'"
                />
            </div>
        </div>
        <Button
            @click="search()"
            :label="props.translations.search || 'Search'"
            icon="pi pi-search"
            :loading="loading"
            :disabled="loading"
            class="search-btn w-6"
            size="large"
            raised
        />
    </div>
 </template>
 
 <script setup>
    import { ref, onMounted } from "vue"
    import axios from "axios"

    // Define props to receive translations
    const props = defineProps({
        translations: {
            type: Object,
            default: () => ({})
        }
    })
   
    const locations = ref(null)
    const destination = ref(null)
    const desired_date = ref(null)
    const pax = ref(null)
    const minDate = ref(new Date())
    const loading = ref(false)
    const destinationRef = ref(null)
    const mouseOveredDestination = ref({})
    const showTypeAhead = ref(false)
    const selectedDestination = ref({})
 
   
    const handleInputTextFocus = () => {
       showTypeAhead.value = true
    }
 
    const handleTypeAheadBlur = (event) => {
       if (!destinationRef.value.contains(event.relatedTarget)) {
          showTypeAhead.value = false
       }
    }
 
    const handleDestinationMouseover = (destination) => {
       mouseOveredDestination.value = destination
    }
 
    const handleDestinationMouseleave = () => {
       mouseOveredDestination.value = {}
    }

 
    const handleDestinationClick = (location) => {
       selectedDestination.value = location
       showTypeAhead.value = false
       destination.value = location.country
    }
 
    const getItemStyles = (isHover) => `
       background-color: ${isHover ? "#F614CD" : "white"};
       flex: 0 0 calc(50% - 4px); /* Each item takes up 50% of the row */
       box-sizing: border-box;
       padding: 10px;
       text-align: center;
       color: ${isHover ? "white" : "#777777"};
       border-radius: 8px;
       cursor: pointer;
       transition: 300ms;
    `

    onMounted(() => {
        fetchLocations()
    })

    const fetchLocations = async () => {
        try {
            const response = await axios.get('/api/tours/locations');
            locations.value = response.data.locations;
        } catch (error) {
            console.error('Error fetching locations:', error);
        } 
    };

    const formatDate = (date) => {
       if (!date) return null
       const newDate = new Date(date)
       newDate.setHours(0, 0, 0, 0) // Set time to 00:00:00 (midnight)
       return newDate.toLocaleDateString("en-CA", { timeZone: "Asia/Manila" }) // Format as yyyy-mm-dd
    }
 
    const search = () => {
      window.location.href = `/tours?destination=${encodeURIComponent(
         destination.value
      )}&desired_date=${
        desired_date.value ? formatDate(desired_date.value) : ""
      }&pax=${pax.value}`
   }

 </script>
 
 