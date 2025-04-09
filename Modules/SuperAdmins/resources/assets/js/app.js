import { createApp } from "vue";
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';

import SuperAdminsTable from "./components/SuperAdminsTable.vue";

// PrimeVue Components
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Toast from 'primevue/toast';
import ToastService from 'primevue/toastservice';
import Message from 'primevue/message';
import Checkbox from 'primevue/checkbox';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import ConfirmDialog from 'primevue/confirmdialog';
import ConfirmationService from 'primevue/confirmationservice';

const app = createApp({});

app.use(PrimeVue, {
    ripple: true,
    theme: {
        preset: definePreset(Aura, {
            semantic: {
                primary: {
                    50: "#f0f7ff",
                    100: "#c2ddff",
                    200: "#94c3ff",
                    300: "#66a9ff",
                    400: "#398fff",
                    500: "#0b75ff",
                    600: "#0963d9",
                    700: "#074eb3",
                    800: "#053a8d",
                    900: "#032667",
                    950: "#011641"
                }
            }
        }),
        options: {
            darkModeSelector: false || 'none',
        }
    }
});
app.use(ToastService);
app.use(ConfirmationService);

// Register PrimeVue components globally
app.component('Toast', Toast);
app.component('Button', Button);
app.component('Message', Message);
app.component('Checkbox', Checkbox);
app.component('Dialog', Dialog);
app.component('Select', Select);
app.component('ConfirmDialog', ConfirmDialog);
app.component('DataTable', DataTable);
app.component('Column', Column);
app.component('InputText', InputText);

app.component("super-admins-table", SuperAdminsTable);
app.mount("#super-admins");
