<template>
     <Toast />
     <Dialog
        v-model:visible="visible"
        modal
        header="Exclusive Group Rates"
        @hide="close"
        :style="{ width: '30vw' }"
        :breakpoints="{ '1199px': '30vw', '575px': '90vw' }"
    >
        <span
            class="text-surface-500 dark:text-surface-400 block mb-2 text-center"
            >Fill up the form to unlock exclusive group
            rates</span
        >
        <div class="d-flex flex-column gap-3 w-full">
            <div class="d-flex flex-column">
            <InputText
                v-model="groupRatesForm.group"
                name="name"
                type="text"
                placeholder="Event Group Name"
                fluid
                :class="{ 'p-invalid': errors.group }"
            />
            <small
                v-if="errors.group"
                class="text-danger"
                >{{ errors.group }}</small
            >
            </div>
            <div class="d-flex flex-column">
            <InputText
                v-model="groupRatesForm.name"
                name="name"
                type="text"
                placeholder="Contact Persons Full Name"
                fluid
                :class="{ 'p-invalid': errors.name }"
            />
            <small
                v-if="errors.name"
                class="text-danger"
                >{{ errors.name }}</small
            >
            </div>
            <div class="d-flex flex-column">
            <InputText
                v-model="groupRatesForm.email"
                name="email"
                type="email"
                placeholder="Email Address"
                fluid
                :class="{ 'p-invalid': errors.email }"
            />
            <small
                v-if="errors.email"
                class="text-danger"
                >{{ errors.email }}</small
            >
            </div>
            <div class="d-flex flex-column">
                <InputText
                v-model="groupRatesForm.phone"
                name="name"
                type="text"
                placeholder="Phone Number"
                fluid
                :class="{ 'p-invalid': errors.phone }"
            />
            <small
                v-if="errors.phone"
                class="text-danger"
                >{{ errors.phone }}</small
            >
            </div>
            <Button
            @click="onGroupRatesSubmit"
            :loading="sending"
            :disabled="sending"
            label="Submit"
            />
        </div>
    </Dialog>
</template>

<script setup>
import { ref, defineExpose, defineEmits, defineProps} from 'vue';
import { useToast } from 'primevue/usetoast';
import axios from 'axios';

const props = defineProps({
    destination: {
      type: String
    },
    dates: {
      type: String
    },
    adults: {
      type: String
    },
    childrens: {
      type: String
    },
    rooms: {
      type: String
    },
});

const emit = defineEmits();
const toast = useToast();
const visible = ref(false);
const groupRatesForm = ref({
  group: '',
  name: '',
  email: '',
  phone: ''
});
const sending = ref(false);
const errors = ref({});

const show = (value) => {
    visible.value = value;
};

const close = () => {
    groupRatesForm.value = {
        group: null,
        name: null,
        email: null,
        phone: null
    };
    visible.value = false;
    emit('close');
}

const validateForm = () => {
  errors.value = {}; // Reset errors

  if (!groupRatesForm.value.group) {
    errors.value.group = 'Event Group Name is required.';
  }

  if (!groupRatesForm.value.name) {
    errors.value.name = 'Contact Persons Full Name is required.';
  }

  if (!groupRatesForm.value.email) {
    errors.value.email = 'Email Address is required.';
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(groupRatesForm.value.email)) {
    errors.value.email = 'Invalid email address.';
  }

  if (!groupRatesForm.value.phone) {
    errors.value.phone = 'Phone Number is required.';
  }

  return Object.keys(errors.value).length === 0;
};

const onGroupRatesSubmit = async (event) => {
  event.preventDefault();
  if (validateForm()) {

    sending.value = true;

    try {

        const response = await axios.post('/api/hotels/group-rates',{
            name: groupRatesForm.value.name,
            email: groupRatesForm.value.email,
            group: groupRatesForm.value.group,
            phone: groupRatesForm.value.phone,
            destination:  props.destination?.name ? props.destination.name : props.destination,
            dates: props.dates,
            adults: props.adults,
            childrens: props.childrens,
            rooms: props.rooms,
        });

        close();
      
        toast.add({ severity: 'success', summary: response.data.message, life: 3000 });

    } catch (error) {
        console.error('Error sending exclusive group rates:', error);
    } finally {
      sending.value = false;
    }
  } else {
    console.log('Validation failed:', errors.value);
  }
};

defineExpose({
    show,
    close,
  });

</script>