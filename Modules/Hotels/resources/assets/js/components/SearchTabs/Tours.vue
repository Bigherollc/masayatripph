<template>
   <form>
      <div class="row">
         <div class="col-md-12 mb-4">
            <div class="d-flex flex-column">
               <p class="text-dark font-weight-bold">Location</p>
               <div class="position-relative w-100">
                  <select class="custom-select" v-model="destination">
                     <option value="" disabled selected>
                        Destination to search...
                     </option>
                     <option
                        v-for="destination in MOCK_DESTINATIONS"
                        :value="destination.label"
                        :key="destination.id"
                     >
                        {{ destination.label }}
                     </option>
                  </select>
               </div>
            </div>
         </div>
         <div class="col-md-6 mb-4">
            <div class="d-flex flex-column">
               <p class="text-dark font-weight-bold">Start Date</p>
               <DatePicker
                  v-model="startDate"
                  :minDate="minDate"
                  dateFormat="MM d yy"
                  :manualInput="false"
                  class="w-100 flex-1"
                  placeholder="Select Date"
                  @update:modelValue="updateDateRange"
               />
            </div>
         </div>
         <div class="col-md-6 mb-4">
            <div class="d-flex flex-column">
               <p class="text-dark font-weight-bold">End Date</p>
               <DatePicker
                  v-model="endDate"
                  :minDate="minDate"
                  dateFormat="MM d yy"
                  :manualInput="false"
                  class="w-100 flex-1"
                  placeholder="Select Date"
                  @update:modelValue="updateDateRange"
               />
            </div>
         </div>

         <div class="col-md-12 d-flex justify-content-center">
            <Button
               @click="search"
               label="Search"
               icon="pi pi-search"
               class="w-50 align-self-center"
               size="large"
               raised
            ></Button>
         </div>
      </div>
   </form>
</template>

<script setup>
   import { ref, watch } from "vue"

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

   const destination = ref("")
   const dates = ref([])
   const minDate = ref(new Date())
   const startDate = ref(null)
   const endDate = ref(null)

   const formatDate = (date) => {
      if (!date) return null
      const newDate = new Date(date)
      newDate.setHours(0, 0, 0, 0) // Set time to 00:00:00 (midnight)
      return newDate.toLocaleDateString("en-CA", { timeZone: "Asia/Manila" }) // Format as yyyy-mm-dd
   }

   const search = () => {
      window.location.href = `/listTour?destination=${encodeURIComponent(
         destination.value
      )}&startDate=${
         startDate.value ? formatDate(startDate.value) : ""
      }&endDate=${dates.value[1] ? formatDate(dates.value[1]) : ""}`
   }

   const updateDateRange = () => {
      dates.value = [startDate.value, endDate.value]
   }

   watch(dates, (newDates) => {
      startDate.value = newDates?.[0] || null
      endDate.value = newDates?.[1] || null
   })
</script>

<style scoped>
   .custom-select {
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      padding-right: 40px;
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" fill="%23777%22%3E%3C/path%3E%3C/svg%3E');
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 12px;
   }

   .showOption {
      width: 100vw;
      height: 100vh;
      background: none;
      position: absolute;
   }
   .container {
      margin-top: 28px;
      font-weight: 500;
      padding: 0px;
   }
</style>
