import { createApp } from "vue";
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';

import Partner from "./components/Partner.vue";
import RestaurantDashboard from './components/RestaurantDashboard.vue';
import RestaurantManagerAdmin from './components/admin/RestaurantManager.vue';

// PrimeVue Components
import Button from 'primevue/button';
import Tooltip from 'primevue/tooltip';
import DatePicker from 'primevue/datepicker';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Toast from 'primevue/toast';
import ToastService from 'primevue/toastservice';
import Stepper from 'primevue/stepper';
import StepList from 'primevue/steplist';
import StepPanels from 'primevue/steppanels';
import StepItem from 'primevue/stepitem';
import Step from 'primevue/step';
import StepPanel from 'primevue/steppanel';
import Divider from 'primevue/divider';
import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';
import SelectButton from 'primevue/selectbutton';
import Message from 'primevue/message';
import Checkbox from 'primevue/checkbox';
import Textarea from 'primevue/textarea';
import Slider from 'primevue/slider';
import AutoComplete from 'primevue/autocomplete';
import Dialog from 'primevue/dialog';
import RadioButton from 'primevue/radiobutton';
import Card from 'primevue/card';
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
app.component('DatePicker', DatePicker);
app.component('InputText', InputText);
app.component('InputNumber', InputNumber);
app.component('Stepper', Stepper);
app.component('StepList', StepList);
app.component('StepPanel', StepPanel);
app.component('StepPanels', StepPanels);
app.component('Step', Step);
app.component('StepItem', StepItem);
app.component('Divider', Divider);
app.component('Accordion', Accordion);
app.component('AccordionPanel', AccordionPanel);
app.component('AccordionHeader', AccordionHeader);
app.component('AccordionContent', AccordionContent);
app.component('SelectButton', SelectButton);
app.component('Message', Message);
app.component('Checkbox', Checkbox);
app.component('Textarea', Textarea);
app.component('Slider', Slider);
app.component('AutoComplete', AutoComplete);
app.component('Dialog', Dialog);
app.component('RadioButton', RadioButton);
app.component('Card', Card);
app.component('Select', Select);
app.component('ConfirmDialog', ConfirmDialog);
app.component('Toast', Toast);
app.component('ConfirmDialog', ConfirmDialog);

app.component('partner', Partner);
app.component('restaurant-dashboard', RestaurantDashboard);
app.component('restaurant-manager-admin', RestaurantManagerAdmin);

// Add console log to debug
console.log('Vue app is mounting to #partner-dashboard');
console.log('RestaurantManagerAdmin component:', RestaurantManagerAdmin);
console.log('Element exists:', document.querySelector('#partner-dashboard'));

// Mount the app to the partner dashboard element
try {
    const mountElement = document.querySelector('#partner-dashboard');
    if (mountElement) {
        app.mount('#partner-dashboard');
        console.log('App mounted successfully');
    } else {
        console.error('Element #partner-dashboard not found');
    }
} catch (error) {
    console.error('Error mounting app:', error);
}
