<template>
   <div class="row gap-2">
      <div class="col-md-12">
         <div class="d-flex flex-column gap-4">
            <div
               class="w-100 position-relative"
               ref="hotelsRef"
               tabindex="-1"
               @blur="handleTypeAheadBlur"
            >
               <InputText
                  @focus="handleInputTextFocus"
                  v-model="searchHotels"
                  placeholder="Where to?"
                  @blur="handleTypeAheadBlur"
               />
               <div v-if="showTypeAhead" class="popper-destination">
                  <div class="row">
                     <div class="col-md-12 d-flex flex-column gap-2">
                        <label>Destinations we serve "bali, Indonesia", Philippines</label>
                        <div
                           v-if="loadingSearchHotels"
                           class="d-flex justify-content-center"
                        >
                           <i class="fa-solid fa-spinner spinner"></i>
                        </div>
                        <div class="d-flex gap-2 flex-wrap" v-else>
                           <div
                              class="d-flex gap-2 align-items-center"
                              v-for="hotel in filteredHotels"
                              :key="hotel.id"
                              :style="
                                 getItemStyles(
                                    mouseOveredDestination.id === hotel.id
                                 )
                              "
                              @mouseover="handleDestinationMouseover(hotel)"
                              @mouseleave="handleDestinationMouseleave"
                              @click="handleDestinationClick(hotel)"
                           >
                              <img
                                 :src="hotel.image"
                                 alt=""
                                 class="custom-image"
                              />
                              <div class="d-flex flex-column gap-1 text-left">
                                 <p class="m-0 fw-semibold fs-6">
                                    {{ getLocalizedHotelName(hotel.name) }}
                                 </p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <div class="d-flex gap-4 flex-column">
               <div class="gap-4 d-flex">
                  <DatePicker
                     v-model="dates"
                     :minDate="minDate"
                     selectionMode="range"
                     dateFormat="MM d yy"
                     :manualInput="false"
                     class="w-100 flex-1 d-none"
                  />
                  <div class="d-flex flex-column w-100 flex-1">
                     <p></p>
                     <DatePicker
                        v-model="startDate"
                        :minDate="minDate"
                        dateFormat="MM d yy"
                        :manualInput="false"
                        class="w-100 flex-1"
                        placeholder="Select Start Date"
                        @update:modelValue="updateDateRange"
                     />
                  </div>
                  <!-- Start Date Picker (Uses Only First Date in Range) -->

                  <!-- End Date Picker (Uses Only Second Date in Range) -->
                  <DatePicker
                     v-model="endDate"
                     :minDate="startDate || minDate"
                     dateFormat="MM d yy"
                     :manualInput="false"
                     class="w-100 flex-1"
                     placeholder="Select End Date"
                     @update:modelValue="updateDateRange"
                  />
               </div>

               <div class="flex-1">
                  <button
                     type="button"
                     class="btn occupancy-btn w-100 h-100"
                     @click="handleClickShowOccupancy"
                  >
                     <span id="adults-value">{{ adults }} adults</span>
                     .
                     <span id="children-value">{{ childrens }}</span>
                     children .
                     <span id="rooms-value">{{ rooms }}</span> room
                  </button>
                  <!-- Occupancy Popup -->
                  <div
                     v-if="showOccupancy"
                     style="min-width: 350px; z-index: 999999"
                     class="position-absolute rounded bg-white shadow border animate__animated p-4 mt-1"
                     tabindex="-1"
                     @blur="handleOccupancyBlur"
                     ref="occupancyRef"
                  >
                     <div class="d-flex flex-column gap-3">
                        <!-- Rooms Input -->
                        <div
                           class="d-flex justify-content-between align-items-center"
                           style="height: 40px"
                        >
                           <div class="text-black m-0 fw-medium">Room</div>
                           <div
                              class="d-flex gap-3 justify-content-center align-items-center"
                           >
                              <Button
                                 @click="handleRoomButtonClick('decrement')"
                                 icon="fa-solid fa-minus"
                                 :disabled="rooms === 1"
                                 class="occupancy-button"
                                 size="large"
                                 raised
                              />
                              <p class="occupancy-text">
                                 {{ rooms }}
                              </p>
                              <Button
                                 @click="handleRoomButtonClick('increment')"
                                 icon="fa-solid fa-plus"
                                 class="occupancy-button"
                                 size="large"
                                 raised
                              />
                           </div>
                        </div>
                        <!-- Adults Input -->
                        <div
                           class="d-flex justify-content-between align-items-center gap-2"
                        >
                           <div style="margin-right: 12px">
                              <p class="text-black m-0 fw-medium">Adults</p>
                              <p style="font-size: 12px">Ages 18 or above</p>
                           </div>
                           <div
                              class="d-flex gap-3 justify-content-center align-items-center"
                           >
                              <Button
                                 @click="handleAdultButtonClick('decrement')"
                                 icon="fa-solid fa-minus"
                                 :disabled="adults === 1"
                                 class="occupancy-button"
                                 size="large"
                                 raised
                              />
                              <p class="occupancy-text">
                                 {{ adults }}
                              </p>
                              <Button
                                 @click="handleAdultButtonClick('increment')"
                                 icon="fa-solid fa-plus"
                                 class="occupancy-button"
                                 size="large"
                                 raised
                              />
                           </div>
                        </div>
                        <!-- Children Input -->
                        <div
                           class="d-flex justify-content-between align-items-center"
                        >
                           <div class="me-2">
                              <p class="text-black m-0 fw-medium">Children</p>
                              <p style="font-size: 12px">Ages 0-17</p>
                           </div>
                           <div>
                              <div
                                 class="d-flex gap-3 justify-content-center align-items-center"
                              >
                                 <Button
                                    @click="
                                       handleChildrenButtonClick('decrement')
                                    "
                                    icon="fa-solid fa-minus"
                                    :disabled="childrens === 0"
                                    class="occupancy-button"
                                    size="large"
                                    raised
                                 />
                                 <p class="occupancy-text">
                                    {{ childrens }}
                                 </p>
                                 <Button
                                    @click="
                                       handleChildrenButtonClick('increment')
                                    "
                                    icon="fa-solid fa-plus"
                                    class="occupancy-button"
                                    size="large"
                                    raised
                                 />
                              </div>
                           </div>
                        </div>

                        <!-- Exclusive Group Rates Checkbox -->
                        <div
                           v-if="rooms > 9"
                           class="d-flex gap-2 justify-content-center"
                        >
                           <Checkbox
                              v-model="groupRates"
                              binary
                              @change="toggleGroupRates"
                           />
                           <div>Exclusive Group Rates</div>
                           <GroupRatesDialog
                              ref="groupRatesRef"
                              :destination="destination"
                              :dates="formattedDateRange"
                              :adults="adults"
                              :childrens="childrens"
                              :rooms="rooms"
                              @close="groupRates = false"
                           />
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <Button
               @click="search"
               label="Search"
               icon="pi pi-search"
               :loading="loading"
               :disabled="loading || rooms > 9"
               class="w-50 align-self-center"
               size="large"
               raised
            />
         </div>
      </div>
   </div>
</template>

<script setup>
   import { ref, computed, onMounted, watch, nextTick } from "vue"
   import GroupRatesDialog from "../dialogs/GroupRatesDialog"
   import axios from "axios"
   import { debounce, isEmpty } from "lodash"

   // Define props for translations
   const props = defineProps({
      translations: {
         type: Object,
         default: () => ({})
      }
   });

   // Helper function for localized hotel names
   const getLocalizedHotelName = (hotelName) => {
      if (!hotelName || !props.translations) return hotelName;
      
      const hotelKey = hotelName.toLowerCase()
         .replace(/\s+/g, '_')
         .replace(/[^\w_]/g, '');
      return props.translations[hotelKey] || hotelName;
   };

   const mouseOveredDestination = ref({})
   const destination = ref("")
   const dates = ref([])
   const minDate = ref(new Date())
   const adults = ref(2)
   const childrens = ref(0)
   const defaultHotels = ref([])
   const hotels = ref([])
   const searchHotels = ref("")
   const loadingSearchHotels = ref(false)
   const rooms = ref(1)
   const groupRates = ref(false)
   const groupRatesRef = ref(null)
   const loading = ref(false)

   const showTypeAhead = ref(false)
   const selectedDestination = ref({})
   const showOccupancy = ref(false)

   const startDate = ref(null)
   const endDate = ref(null)
   const occupancyRef = ref(null)
   const hotelsRef = ref(null)

   const handleClickShowOccupancy = () => {
      showOccupancy.value = !showOccupancy.value
   }

   const handleInputTextFocus = () => {
      showTypeAhead.value = true
   }

   const handleTypeAheadBlur = (event) => {
      if (!hotelsRef.value.contains(event.relatedTarget)) {
         showTypeAhead.value = false
      }
   }

   const handleDestinationMouseover = (destination) => {
      mouseOveredDestination.value = destination
   }

   const handleDestinationMouseleave = () => {
      mouseOveredDestination.value = {}
   }

   const handleOccupancyBlur = (event) => {
      if (!occupancyRef.value.contains(event.relatedTarget)) {
         showOccupancy.value = false
      }
   }

   const handleDestinationClick = (hotel) => {
      selectedDestination.value = hotel
      showTypeAhead.value = false
      destination.value = hotel.name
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

   const handleRoomButtonClick = (type) => {
      if (type === "increment") {
         rooms.value += 1
      } else {
         rooms.value = rooms.value > 1 ? rooms.value - 1 : 1
      }
      occupancyRef.value?.focus()
   }

   const handleAdultButtonClick = (type) => {
      if (type === "increment") {
         adults.value += 1
      } else {
         adults.value = adults.value > 1 ? adults.value - 1 : 1
      }
      occupancyRef.value?.focus()
   }

   const handleChildrenButtonClick = (type) => {
      if (type === "increment") {
         childrens.value += 1
      } else {
         childrens.value = childrens.value > 0 ? childrens.value - 1 : 0
      }
      occupancyRef.value?.focus()
   }

   onMounted(() => {
      fetchDefaultHotels()
   })

   const fetchDefaultHotels = async () => {
      loadingSearchHotels.value = true
      try {
         const response = await axios.get("/api/hotels?perPage=4")
         defaultHotels.value = response.data.data
      } catch (error) {
         console.error("Error fetching hotels:", error)
      } finally {
         loadingSearchHotels.value = false
      }
   }

   const fetchHotels = async (search) => {
      loadingSearchHotels.value = true
      try {
         const response = await axios.get(
            `/api/hotels?perPage=4&search=${search}`
         )
         hotels.value = response.data.data
      } catch (error) {
         console.error("Error fetching hotels:", error)
      } finally {
         loadingSearchHotels.value = false
      }
   }

   const formatDate = (date) => {
      if (!date) return null
      const newDate = new Date(date)
      newDate.setHours(0, 0, 0, 0) // Set time to 00:00:00 (midnight)
      return newDate.toLocaleDateString("en-CA", { timeZone: "Asia/Manila" }) // Format as yyyy-mm-dd
   }

   const formattedDateRange = computed(() => {
      if (dates.value.length === 2) {
         return [formatDate(dates.value[0]), formatDate(dates.value[1])]
      }
      return []
   })

   const search = () => {
      window.location.href = `/hotels?destination=${encodeURIComponent(destination.value)}
      &startDate=${dates.value[0] ? formatDate(dates.value[0]) : ""}
      &endDate=${dates.value[1] ? formatDate(dates.value[1]) : ""}
      &adults=${adults.value}
      &children=${childrens.value}
      &rooms=${rooms.value}`
   }

   const toggleGroupRates = (event) => {
      groupRatesRef.value.show(event.target.checked)
   }

   const updateDateRange = () => {
      dates.value = [startDate.value, endDate.value]
   }

   watch(dates, (newDates) => {
      startDate.value = newDates?.[0] || null
      endDate.value = newDates?.[1] || null
   })

   watch(showOccupancy, async (newValue) => {
      if (newValue) {
         await nextTick()
         occupancyRef.value?.focus()
      }
   })

   watch(
      searchHotels,
      debounce(async (newValue) => {
         if (newValue.length > 2) {
            fetchHotels(newValue)
         }

         if (newValue.length === 0) {
            hotels.value = []
         }
      }, 500)
   )

   const filteredHotels = computed(() => {
      return !isEmpty(hotels.value) ? hotels.value : defaultHotels.value
   })
</script>

<style scoped>
   .cursor-pointer {
      cursor: pointer;
   }
   .category:hover {
      background: #f614cd42;
      color: #f614cd;
      border: 1px solid #ffffff00;
   }
   .category {
      background: white;
      border-radius: 30px;
      border: 1px solid #7777;
      padding: 5px 18px;
      font-size: 14px;
      transition-duration: 300ms;
   }
   .active {
      background: #f614cd42;
      color: #f614cd;
      border: 1px solid #f614cd;
   }

   .button-stay-type {
      display: flex;
      gap: 8px;
   }

   .calendar-icon {
      font-size: 20px;
      align-content: center;
      background: linear-gradient(45deg, #dc3545, #8e3135);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
   }

   .popper-destination {
      position: absolute;
      background-color: white;
      width: 100%;
      padding: 16px;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
      z-index: 999;
      top: 55px;
   }

   .remove-flight-paragraph {
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      color: #f614cd;
      padding-left: 16px;
      padding-right: 16px;
      margin-left: 16px;
      margin-right: 16px;
   }

   .flight-paragraph {
      color: black;
      font-weight: 600;
      align-self: end;
   }
   .stayType2 {
      display: flex;
      gap: 16px;
      margin-top: 12px;
   }

   .hotelTabs {
      margin-bottom: 1rem;
      margin-top: 18px;
   }
   .custom-image {
      width: 48px;
      height: 48px;
      border-radius: 8px;
   }
   .custom-color {
      color: #f614cd;
   }

   .occupancy-button {
      width: 28px;
      height: 28px;
      border-radius: 100%;
   }

   .occupancy-text {
      font-size: 14px;
      font-weight: 600;
      margin: 0;
      width: 40px;
      text-align: center;
   }

   .spinner {
      animation: spin 1s linear infinite;
      font-size: 36px;
      width: 36px;
      height: 36px;
   }

   @keyframes spin {
      from {
         transform: rotate(0deg);
      }
      to {
         transform: rotate(360deg);
      }
   }
</style>
