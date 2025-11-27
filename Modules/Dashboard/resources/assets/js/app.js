import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';

import store from './store';
import Dashboard from './components/Dashboard.vue';
import Filters from './components/Filters.vue';
import HotelDashboard from './components/HotelDashboard.vue';
import TourDashboard from './components/TourDashboard.vue';
import DiningDashboard from './components/DiningDashboard.vue';

// PrimeVue Components
import Button from 'primevue/button';
import Tooltip from 'primevue/tooltip';
import ToastService from 'primevue/toastservice';
import ToggleButton from 'primevue/togglebutton';
import DatePicker from 'primevue/datepicker';
import Chart from 'primevue/chart';


const app = createApp({});

app.use(store);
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

app.directive('tooltip', Tooltip);

// Register PrimeVue components globally
app.component('ToggleButton', ToggleButton);
app.component('Button', Button);
app.component('DatePicker', DatePicker);
app.component('Chart', Chart);


app.component('dashboard', Dashboard)
app.component('filters', Filters)
app.component('hotel-dashboard', HotelDashboard)
app.component('tour-dashboard', TourDashboard)
app.component('dining-dashboard', DiningDashboard)

app.mount('#app-dashboard')
