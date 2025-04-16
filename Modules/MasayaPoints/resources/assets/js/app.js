import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';
import VueCreditCardValidation from 'vue-credit-card-validation';

import Purchase from './components/Purchase';
import StripeCheckout from "./components/StripeCheckout.vue";
import EpicPoint from "./components/EpicPoint.vue";
// PrimeVue Components
import Button from 'primevue/button';
import Image from 'primevue/image';
import RadioButton from 'primevue/radiobutton';
import InputText from 'primevue/inputtext';
import InputNumber from 'primevue/inputnumber';
import Select from 'primevue/select';
import Toast from 'primevue/toast';
import ToastService from 'primevue/toastservice';
import Stepper from 'primevue/stepper';
import StepList from 'primevue/steplist';
import StepPanels from 'primevue/steppanels';
import StepItem from 'primevue/stepitem';
import Step from 'primevue/step';
import StepPanel from 'primevue/steppanel';
import Divider from 'primevue/divider';
import Card from 'primevue/card';
import Listbox from 'primevue/listbox';
import Checkbox from 'primevue/checkbox';
import Message from 'primevue/message';
import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';
import Splitter from 'primevue/splitter';
import SplitterPanel from 'primevue/splitterpanel';
import Dialog from 'primevue/dialog';
import Panel from 'primevue/panel';
import 'primeicons/primeicons.css';
import 'primeflex/primeflex.css';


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
app.use(VueCreditCardValidation);

// Register PrimeVue components globally
app.component('Panel', Panel);
app.component('Toast', Toast);
app.component('Button', Button);
app.component('InputText', InputText);
app.component('InputNumber', InputNumber);
app.component('Select', Select);
app.component('Stepper', Stepper);
app.component('StepList', StepList);
app.component('StepPanel', StepPanel);
app.component('StepPanels', StepPanels);
app.component('Step', Step);
app.component('StepItem', StepItem);
app.component('Divider', Divider);
app.component('Card', Card);
app.component('Listbox', Listbox);
app.component('Checkbox', Checkbox);
app.component('Message', Message);
app.component('Accordion', Accordion);
app.component('AccordionHeader', AccordionHeader);
app.component('AccordionPanel', AccordionPanel);
app.component('AccordionContent', AccordionContent);
app.component('Splitter', Splitter);
app.component('SplitterPanel', SplitterPanel);
app.component('RadioButton', RadioButton);
app.component('Image', Image)
app.component('Dialog', Dialog);
app.component('EpicPoint', EpicPoint)
app.component('StripeCheckout', StripeCheckout)
app.component('Purchase', Purchase)
// app.component('StripeTest', StripeTest)
app.mount('#app-masaya-points')
