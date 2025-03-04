import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';


import EpicVerify from './components/EpicVerify.vue';
import EpicSendOtp from './components/EpicSendOtp.vue';
import {ToastService} from "primevue";



const app = createApp({});


app.use(PrimeVue, {
    ripple: true,
    theme: {
        preset: definePreset(Aura, {
            semantic: {
                primary: {
                    50: "#fff3fd",
                    100: "#fdc7f3",
                    200: "#fb9aea",
                    300: "#f96de0",
                    400: "#f841d7",
                    500: "#f614cd",
                    600: "#d111ae",
                    700: "#ac0e90",
                    800: "#870b71",
                    900: "#620852",
                    950: "#3e0533"
                }
            }
        }),
        options: {
            darkModeSelector: 'none',
        }
    }
});
app.use(ToastService);

app.directive('tooltip', Tooltip);

// Register PrimeVue components globally


app.component('EpicVerify', EpicVerify);
app.component('EpicSendOtp', EpicSendOtp);



app.mount('#app-checkout')
