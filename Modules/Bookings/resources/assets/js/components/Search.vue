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
          :translations="translations"
       />
       <Tours 
          v-if="selectedTab === NAVIGATIONS.Tours"
          :translations="translations"
       />
       <Hotels 
          v-if="selectedTab === NAVIGATIONS.Hotels"
          :translations="translations"
       />
    </div>
 </template>
 
 <script setup>
    import { ref, computed } from "vue"
    import Destinations from "./tabs/Destinations"
    import Tours from "./tabs/Tours"
    import Hotels from "./tabs/Hotels"
 
    // Define props to receive translations
    const props = defineProps({
        translations: {
            type: Object,
            default: () => ({})
        }
    })
 
    const NAVIGATIONS = {
       Hotels: "Hotels",
       Tours: "Tours",
       Destinations: "Destinations",
    }
 
    const NAVIGATION = computed(() => [
       {
          id: NAVIGATIONS.Hotels,
          label: props.translations.hotels || NAVIGATIONS.Hotels,
          icon: "fa-solid fa-hotel",
       },
       {
          id: NAVIGATIONS.Tours,
          label: props.translations.tours || NAVIGATIONS.Tours,
          icon: "fa-solid fa-house",
       },
       {
          id: NAVIGATIONS.Destinations,
          label: props.translations.destinations || NAVIGATIONS.Destinations,
          icon: "fa-solid fa-map-location",
       },
    ])
 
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
 