<template>
    <div class="container">
       <button
          type="button"
          @click="handleSelectedTab(menu.id)"
          v-for="menu in NAVIGATION"
          class="navigation d-flex justify-content-center align-items-center "
          :key="menu.id"
          :style="getNavigationStyles(selectedTab === menu.id)"
       >
          <i :class="[menu.icon, 'me-2']"></i>
          <p class="text-nowrap mb-0">{{ menu.label }}</p>
       </button>
    </div>
    <div class="pt-4">
       <Destinations
          v-if="selectedTab === NAVIGATIONS.Destinations"
          :loading="loading"
       />
       <Tours v-if="selectedTab === NAVIGATIONS.Tours" />
       <Hotels v-if="selectedTab === NAVIGATIONS.Hotels" />
    </div>
 </template>
 
 <script setup>
    import { ref } from "vue"
    import Destinations from "./tabs/Destinations"
    import Tours from "./tabs/Tours"
    import Hotels from "./tabs/Hotels"
 
    const NAVIGATIONS = {
       Hotels: "Hotels",
       Tours: "Tours",
       Destinations: "Destinations",
    }
 
    const NAVIGATION = [
       {
          id: NAVIGATIONS.Hotels,
          label: NAVIGATIONS.Hotels,
          icon: "fa-solid fa-hotel",
       },
       {
          id: NAVIGATIONS.Tours,
          label: NAVIGATIONS.Tours,
          icon: "fa-solid fa-house",
       },
       {
          id: NAVIGATIONS.Destinations,
          label: NAVIGATIONS.Destinations,
          icon: "fa-solid fa-map-location",
       },
    ]
 
    const loading = ref(false)
    const selectedTab = ref(NAVIGATIONS.Hotels)
 
    const getNavigationStyles = (isSelected) => `
       color: ${isSelected ? "#f614cd" : "#777"};
       border-bottom: ${isSelected ? "4px solid #f614cd" : "none"}
    `
 
    const handleSelectedTab = (tab) => {
       selectedTab.value = tab
    }
 </script>
 
 <style scoped>
    .container {
       background: white;
       margin-top: -50px;
       width: 115%;
       justify-self: anchor-center;
       filter: drop-shadow(0 3px 3px rgb(0 0 0 / 0.16));
       border-radius: 5px;
       display: flex;
       padding: 0px 32px;
       justify-content: center;
       z-index: 99;
       max-width: 780px;
       overflow: hidden;
    }
 
    .navigation {
       margin: 0px 16px;
       padding: 10px;
       background-color: white;
    }
 </style>
 