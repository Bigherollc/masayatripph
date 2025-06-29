import { createApp } from 'vue';
import Partner from "./components/Partner.vue";

const app = createApp({});
app.component("partner", Partner);
app.mount("#RestaurantManager-app");
