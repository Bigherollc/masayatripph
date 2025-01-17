import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import Aura from '@primevue/themes/aura';
import { definePreset } from '@primevue/themes';
import VueTelInput from 'vue-tel-input';

import Hotels from './components/Hotels';
import Rooms from './components/Rooms';
import Booking from './components/Booking';
import Checkout from './components/Checkout';
import Search from './components/Search';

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


import 'vue-tel-input/vue-tel-input.css';

app.use(VueTelInput);

app.directive('tooltip', Tooltip);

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

app.component('Hotels', Hotels)
app.component('Rooms', Rooms)
app.component('Booking', Booking)
app.component('Checkout', Checkout)
app.component('Search', Search)
app.mount('#app-hotels')

document.addEventListener("DOMContentLoaded", () => {
  const occupancyButton = document.getElementById("occupancy");
  const popup = document.getElementById("occupancy-popup");

  // Show or hide the popup when the button is clicked
  occupancyButton.addEventListener("click", (event) => {
      event.stopPropagation(); // Prevent click from propagating to the document
      popup.classList.toggle("d-none");
  });

  document.addEventListener("click", (event) => {
      if (!popup.contains(event.target) && !occupancyButton.contains(event.target)) {
          popup.classList.add("d-none");
      }
  });
});