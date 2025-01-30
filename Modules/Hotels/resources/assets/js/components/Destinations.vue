<template>
   <div style="margin-top: 24px">
      <p class="text-dark font-weight-bold">Destination</p>
      <div class="d-flex flex-column gap-4">
         <select v-model="selectedDestination" class="custom-select">
            <option value="" disabled selected>Destination to search...</option>
            <option value="indonesia">Indonesia</option>
            <option value="philippines">Philippines</option>
            <option value="singapore">Singapore</option>
         </select>
         <Button
            @click="search"
            label="Search"
            icon="pi pi-search"
            :loading="loading"
            :disabled="loading || rooms > 9"
            class="w-50 align-self-center"
            size="large"
            raised
         ></Button>
      </div>
   </div>
</template>

<script setup>
   import { ref } from "vue"

   const selectedDestination = ref("")

   const search = () => {
      window.location.href = `/listDestination?destination=${encodeURIComponent(
         selectedDestination.value
      )}`
   }
</script>
