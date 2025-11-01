import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';
import VueClickAway from "vue3-click-away";

import Search from './components/Search';
import Bookings from './components/Bookings';
import Transactions from './components/Transactions';
import BookingDetails from './components/BookingDetails';

// PrimeVue Components
import Button from 'primevue/button';
import Tooltip from 'primevue/tooltip';
import DatePicker from 'primevue/datepicker';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Toast from 'primevue/toast';
import ToastService from 'primevue/toastservice';
import Tabs from 'primevue/tabs';
import TabList from 'primevue/tablist';
import Tab from 'primevue/tab';
import TabPanels from 'primevue/tabpanels';
import TabPanel from 'primevue/tabpanel';
import Select from 'primevue/select';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Badge from 'primevue/badge';
import Card from 'primevue/card';
import Chip from 'primevue/chip';
import Textarea from 'primevue/textarea';
import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';
import Divider from 'primevue/divider';
import Checkbox from 'primevue/checkbox';
import Dialog from 'primevue/dialog';


// ====================== BOOKING APP ==========================
const appBookings = createApp({});

appBookings.use(PrimeVue, {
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

appBookings.use(ToastService);
appBookings.use(VueClickAway);

appBookings.directive('tooltip', Tooltip);

// Register components needed in bookings
appBookings.component('Toast', Toast);
appBookings.component('Button', Button);
appBookings.component('DatePicker', DatePicker);
appBookings.component('InputText', InputText);
appBookings.component('InputNumber', InputNumber);
appBookings.component('Tabs', Tabs);
appBookings.component('TabList', TabList);
appBookings.component('Tab', Tab);
appBookings.component('TabPanels', TabPanels);
appBookings.component('TabPanel', TabPanel);
appBookings.component('DataTable', DataTable);
appBookings.component('Column', Column);
appBookings.component('Select', Select);
appBookings.component('Badge', Badge);
appBookings.component('Chip', Chip);
appBookings.component('Card', Card);
appBookings.component('Textarea', Textarea);
appBookings.component('Accordion', Accordion);
appBookings.component('AccordionPanel', AccordionPanel);
appBookings.component('AccordionHeader', AccordionHeader);
appBookings.component('AccordionContent', AccordionContent);
appBookings.component('Divider', Divider);
appBookings.component('Checkbox', Checkbox);
appBookings.component('Dialog', Dialog);

appBookings.component('Search', Search);
appBookings.component('Bookings', Bookings);
appBookings.component('BookingDetails', BookingDetails);

if (document.getElementById('app-bookings')) {
    appBookings.mount('#app-bookings');
}


// ====================== TRANSACTIONS APP ==========================
const appTransactions = createApp({});

appTransactions.use(PrimeVue);
appTransactions.use(ToastService);
appTransactions.use(VueClickAway);

appTransactions.component('Toast', Toast);
appTransactions.component('Button', Button);
appTransactions.component('DataTable', DataTable);
appTransactions.component('Column', Column);
appTransactions.component('Card', Card);
appTransactions.component('Transactions', Transactions);

if (document.getElementById('app-transactions')) {
    appTransactions.mount('#app-transactions');
}
