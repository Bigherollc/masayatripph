<template>
   <form id="searchForm">
      <div class="row gap-2" v-if="FF">
         <div class="col-md-12">
            <div class="d-flex flex-column gap-4">
               <div
                  style="position: relative; width: 100%"
                  tabindex="0"
                  @blur="handleTypeAheadBlur"
               >
                  <InputText
                     @focus="handleInputTextFocus"
                     v-model="destination"
                  />
                  <div
                     v-if="showTypeAhead"
                     style="
                        position: absolute;
                        background-color: white;
                        width: 100%;
                        padding: 16px;
                        border-radius: 8px;
                        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1),
                           0 1px 3px rgba(0, 0, 0, 0.06);
                        z-index: 999;
                        top: 55px;
                     "
                  >
                     <div class="row">
                        <div class="col-md-12 d-flex flex-column gap-2">
                           <label>Destinations in the Philippines</label>
                           <div class="d-flex gap-2 flex-wrap">
                              <div
                                 class="d-flex gap-2 align-items-center"
                                 v-for="destination in MOCK_DESTINATIONS"
                                 :key="destination.id"
                                 :style="
                                    getItemStyles(
                                       mouseOveredDestination.id ===
                                          destination.id
                                    )
                                 "
                                 @mouseover="
                                    handleDestinationMouseover(destination)
                                 "
                                 @mouseleave="handleDestinationMouseleave"
                                 @click="handleDestinationClick(destination)"
                              >
                                 <img
                                    src="https://www.executivecentre.com/_next/image/?url=https%3A%2F%2Fassets.executivecentre.com%2Fassets%2FArticle-GuideToManila-CityTEC.jpeg&w=3840&q=75"
                                    alt=""
                                    style="
                                       width: 48px;
                                       height: 48px;
                                       border-radius: 8px;
                                    "
                                 />
                                 <div
                                    class="d-flex flex-column gap-1 text-left"
                                 >
                                    <p
                                       class="m-0"
                                       style="font-weight: 600; font-size: 14px"
                                    >
                                       {{ destination.label }}
                                    </p>
                                    <p class="m-0">
                                       {{ destination.categories }}
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="d-flex gap-4">
                  <DatePicker
                     v-model="dates"
                     :minDate="minDate"
                     selectionMode="range"
                     dateFormat="MM d yy"
                     :manualInput="false"
                     class="w-100 flex-1"
                     placeholder="Select Dates"
                  />

                  <div class="flex-1">
                     <button
                        type="button"
                        id="occupancy"
                        class="btn occupancy-btn w-100 h-100"
                     >
                        <span id="adults-value">{{ adults }} adults</span> .
                        <span id="children-value">{{ childrens }}</span>
                        children .
                        <span id="rooms-value">{{ rooms }}</span> room
                     </button>
                     <!-- Occupancy Popup -->
                     <div
                        id="occupancy-popup"
                        style="min-width: 350px; z-index: 999999"
                        class="position-absolute rounded bg-white shadow border d-none animate__animated p-4 mt-1"
                     >
                        <div class="d-flex flex-column gap-3">
                           <!-- Adults Input -->
                           <div
                              class="d-flex justify-content-between align-items-center gap-2"
                           >
                              <div>Adults</div>
                              <div>
                                 <InputNumber
                                    v-model="adults"
                                    mode="decimal"
                                    showButtons
                                    :min="1"
                                    :max="18"
                                    fluid
                                 />
                              </div>
                           </div>
                           <!-- Children Input -->
                           <div
                              class="d-flex justify-content-between align-items-center"
                           >
                              <div>Children</div>
                              <div>
                                 <InputNumber
                                    v-model="childrens"
                                    mode="decimal"
                                    showButtons
                                    :min="0"
                                    :max="18"
                                    fluid
                                 />
                              </div>
                           </div>
                           <!-- Rooms Input -->
                           <div
                              class="d-flex justify-content-between align-items-center"
                           >
                              <div>Rooms</div>
                              <div>
                                 <InputNumber
                                    v-model="rooms"
                                    mode="decimal"
                                    showButtons
                                    :min="1"
                                    :max="20"
                                    fluid
                                 />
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
                  class="w-100"
                  size="large"
                  raised
               />
            </div>
         </div>
      </div>
      <div class="row px-0 md:px-2 g-2 g-md-5 customSearch" v-else>
         <!-- Destination AutoComplete -->
         <div class="col-lg-3 col-sm-12">
            <AutoComplete
               v-model="destination"
               optionLabel="name"
               :showEmptyMessage="false"
               :suggestions="filteredDestination"
               @complete="searchDestination"
               placeholder="Where To?"
               class="w-100"
            >
               <template #option="slotProps">
                  <div
                     class="d-flex align-items-center justify-content-between gap-2"
                  >
                     <div style="width: 20%">
                        <img
                           :alt="slotProps.option.name"
                           :src="slotProps.option.image"
                           class="w-100 img-fluid"
                           style="height: 50px"
                        />
                     </div>
                     <div class="flex flex-column flex-fill items-center">
                        <div>{{ slotProps.option.name }}</div>
                        <div>
                           <small class="theme text-truncate"
                              >{{ slotProps.option.city }},
                              {{ slotProps.option.country }}</small
                           >
                        </div>
                     </div>
                  </div>
               </template>
            </AutoComplete>
         </div>

         <!-- Date Picker -->
         <div class="col-lg-3 col-sm-12">
            <DatePicker
               v-model="dates"
               :minDate="minDate"
               selectionMode="range"
               dateFormat="MM d yy"
               :manualInput="false"
               class="w-100"
               placeholder="Select Dates"
            />
         </div>

         <!-- Occupancy Button -->
         <div class="col-lg-3 col-sm-12">
            <button
               type="button"
               id="occupancy"
               class="btn occupancy-btn w-100 h-100"
            >
               <span id="adults-value">{{ adults }} adults</span> .
               <span id="children-value">{{ childrens }}</span> children .
               <span id="rooms-value">{{ rooms }}</span> room
            </button>
            <!-- Occupancy Popup -->
            <div
               id="occupancy-popup"
               style="min-width: 350px; z-index: 999999"
               class="position-absolute rounded bg-white shadow border d-none animate__animated p-4 mt-1"
            >
               <div class="d-flex flex-column gap-3">
                  <!-- Adults Input -->
                  <div
                     class="d-flex justify-content-between align-items-center gap-2"
                  >
                     <div>Adults</div>
                     <div>
                        <InputNumber
                           v-model="adults"
                           mode="decimal"
                           showButtons
                           :min="1"
                           :max="18"
                           fluid
                        />
                     </div>
                  </div>
                  <!-- Children Input -->
                  <div
                     class="d-flex justify-content-between align-items-center"
                  >
                     <div>Children</div>
                     <div>
                        <InputNumber
                           v-model="childrens"
                           mode="decimal"
                           showButtons
                           :min="0"
                           :max="18"
                           fluid
                        />
                     </div>
                  </div>
                  <!-- Rooms Input -->
                  <div
                     class="d-flex justify-content-between align-items-center"
                  >
                     <div>Rooms</div>
                     <div>
                        <InputNumber
                           v-model="rooms"
                           mode="decimal"
                           showButtons
                           :min="1"
                           :max="20"
                           fluid
                        />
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

         <!-- Search Button -->
         <div class="col-lg-3 col-sm-12">
            <Button
               @click="search"
               label="Search"
               icon="pi pi-search"
               :loading="loading"
               :disabled="loading || rooms > 9"
               class="w-100"
               size="large"
               raised
            />
         </div>
      </div>
   </form>
</template>

<script setup>
   import { ref, reactive, computed, onMounted } from "vue"
   import GroupRatesDialog from "./dialogs/GroupRatesDialog"
   import axios from "axios"

   const MOCK_DESTINATIONS = [
      {
         id: 1,
         label: "Davao City",
         categories: "beaches, nature",
      },
      {
         id: 2,
         label: "Cebu City",
         categories: "beaches, nature",
      },
      {
         id: 3,
         label: "Manila City",
         categories: "shopping, restaurants",
      },
      {
         id: 4,
         label: "Palawan City",
         categories: "beaches, nature",
      },
   ]
   const mouseOveredDestination = ref({})
   const FF = true
   const destination = ref("")
   const dates = ref([])
   const minDate = ref(new Date())
   const adults = ref(2)
   const childrens = ref(0)
   const hotels = ref({})
   const rooms = ref(1)
   const groupRates = ref(false)
   const groupRatesRef = ref(null)
   const loading = ref(false)

   const showTypeAhead = ref(false)
   const selectedDestination = ref({})
   const newSearch = ref("")

   const handleInputTextFocus = () => {
      showTypeAhead.value = true
   }

   const handleTypeAheadBlur = () => {
      showTypeAhead.value = false
   }

   const handleDestinationMouseover = (destination) => {
      mouseOveredDestination.value = destination
   }

   const handleDestinationMouseleave = () => {
      mouseOveredDestination.value = {}
   }

   const handleDestinationClick = (selectedDest) => {
      selectedDestination.value = selectedDest
      showTypeAhead.value = false
      destination.value = selectedDest.label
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
   `

   onMounted(() => {
      fetchHotels()
   })

   const fetchHotels = async () => {
      try {
         const response = await axios.get("/api/hotels/all")
         hotels.value = response.data.hotels
      } catch (error) {
         console.error("Error fetching hotels:", error)
      } finally {
         loading.value = false
      }
   }

   // Example of the filtered destination (replace with actual data fetching)
   const filteredDestination = ref([])
   const searchDestination = (event) => {
      setTimeout(() => {
         if (!event.query.trim().length) {
            filteredDestination.value = [...hotels.value]
         } else {
            filteredDestination.value = hotels.value.filter((hotel) => {
               return (
                  hotel.name
                     .toLowerCase()
                     .startsWith(event.query.toLowerCase()) ||
                  hotel.country
                     .toLowerCase()
                     .startsWith(event.query.toLowerCase()) ||
                  hotel.city.toLowerCase().startsWith(event.query.toLowerCase())
               )
            })
         }
      }, 250)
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
      window.location.href = `/hotels?destination=${encodeURIComponent(
         destination.value
      )}&startDate=${
         dates.value[0] ? formatDate(dates.value[0]) : ""
      }&endDate=${dates.value[1] ? formatDate(dates.value[1]) : ""}&adults=${
         adults.value
      }&children=${childrens.value}&rooms=${rooms.value}`
   }

   const toggleGroupRates = (event) => {
      groupRatesRef.value.show(event.target.checked)
   }
</script>
