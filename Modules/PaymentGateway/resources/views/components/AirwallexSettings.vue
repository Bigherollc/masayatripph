<template>
  <div class="max-w-2xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6">Airwallex Settings</h2>
    
    <form @submit.prevent="saveSettings">
      <div class="space-y-4 mb-6">
        <div>
          <label class="block text-sm font-medium mb-1">Client ID</label>
          <input v-model="form.clientId" type="text" class="input-primary">
          <span v-if="v$.form.clientId.$error" class="text-red-500 text-sm">
            Client ID is required
          </span>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">API Key</label>
          <input v-model="form.apiKey" type="password" class="input-primary">
          <span v-if="v$.form.apiKey.$error" class="text-red-500 text-sm">
            API Key is required
          </span>
        </div>

        <div class="flex items-center space-x-2">
          <input v-model="form.isActive" type="checkbox" id="active" class="checkbox-primary">
          <label for="active" class="text-sm font-medium">Enable Airwallex</label>
        </div>
      </div>

      <button type="submit" class="btn-primary" :disabled="loading">
        {{ loading ? 'Saving...' : 'Save Settings' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue';
import { useVuelidate } from '@vuelidate/core';
import { required } from '@vuelidate/validators';
import axios from 'axios';

const form = reactive({
  clientId: '',
  apiKey: '',
  isActive: false
});

const rules = {
  form: {
    clientId: { required },
    apiKey: { required }
  }
};

const v$ = useVuelidate(rules, { form });
const loading = ref(false);

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/airwallex/settings');
    form.clientId = data.credentials.client_id;
    form.apiKey = data.credentials.api_key;
    form.isActive = data.is_active;
  } catch (error) {
    console.error('Error loading settings:', error);
  }
});

const saveSettings = async () => {
  const isValid = await v$.value.$validate();
  if (!isValid) return;

  try {
    loading.value = true;
    await axios.post('/api/airwallex/settings', form);
    // Show success notification
  } catch (error) {
    console.error('Error saving settings:', error);
  } finally {
    loading.value = false;
  }
};
</script>