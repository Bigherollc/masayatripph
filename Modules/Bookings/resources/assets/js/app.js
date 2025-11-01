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
app.use(VueClickAway)

app.directive('tooltip', Tooltip);

app.component('Toast', Toast);
app.component('Button', Button);
app.component('DatePicker', DatePicker);
app.component('InputText', InputText);
app.component('InputNumber', InputNumber);
app.component('Tabs', Tabs);
app.component('TabList', TabList);
app.component('Tab', Tab);
app.component('TabPanels', TabPanels);
app.component('TabPanel', TabPanel);
app.component('DataTable', DataTable);
app.component('Column', Column);
app.component('Select', Select);
app.component('Badge', Badge);
app.component('Chip', Chip);
app.component('Card', Card);
app.component('Textarea', Textarea);
app.component('Accordion', Accordion);
app.component('AccordionPanel', AccordionPanel);
app.component('AccordionHeader', AccordionHeader);
app.component('AccordionContent', AccordionContent);
app.component('Divider', Divider);
app.component('Checkbox', Checkbox);
app.component('Dialog', Dialog);

app.component('Search', Search)
app.component('Bookings', Bookings)
app.component('Transactions', Bookings)
app.component('BookingDetails', BookingDetails)
app.mount('#app-bookings')
app.mount('#app-transactions')