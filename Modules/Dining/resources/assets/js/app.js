import { createApp } from "vue";
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';

import Dining from "./components/Dining";
import Restaurant from "./components/Restaurant";
import Partner from "./components/Partner";
import Checkout from "./components/Checkout";

// PrimeVue Components
import Button from 'primevue/button';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import AutoComplete from 'primevue/autocomplete';
import ToastService from "primevue/toastservice";
import Checkbox from 'primevue/checkbox';

import 'primeicons/primeicons.css';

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
            darkModeSelector: false || 'none',
        }
   }
  });
app.use(ToastService);

// Register PrimeVue components globally
app.component('Button', Button);
app.component('InputNumber', InputNumber);
app.component('InputText', InputText);
app.component('AutoComplete', AutoComplete);
app.component('Checkbox', Checkbox);

app.component("dining", Dining);
app.component("restaurant", Restaurant);
app.component("partner", Partner);
app.component("checkout", Checkout);
app.mount("#dining-app");
