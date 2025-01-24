<template lang="">
   <div class="container">
      <div class="row gap-4">
         <div class="col-md-12 text-center">
            <h1 class="fs-1">Super VIP</h1>
         </div>
         <div class="col-md-12">
            <div class="d-flex gap-4 justify-content-center">
               <div v-for="visa in visas" :key="index" class="pe-auto">
                  <label>{{ visa.label }}</label>
                  <img :src="visa.image" class="pe-auto" />
               </div>
            </div>
         </div>
      </div>
   </div>
</template>
<script>
   export default {
      data: () => ({
         visas: [
            {
               id: 1,
               label: "Philippines",
               image: "https://images3.c-ctrip.com/dj/201612/images/mg.jpg",
            },
            {
               id: 2,
               label: "Bali Indonesia",
               image: "https://images3.c-ctrip.com/dj/201612/images/mg.jpg",
            },
            {
               id: 3,
               label: "Hong Kong",
               image: "https://images3.c-ctrip.com/dj/201612/images/mg.jpg",
            },
         ],
      }),
   }
</script>
<style scoped></style>
