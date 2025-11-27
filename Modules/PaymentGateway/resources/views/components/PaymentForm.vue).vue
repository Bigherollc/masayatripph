<template>
  <div class="max-w-md mx-auto p-6 bg-white rounded-lg shadow-md">
    <div v-if="paymentSuccess" class="success-message">
      Payment processed successfully!
    </div>

    <form v-else @submit.prevent="processPayment">
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium mb-1">Card Number</label>
          <input v-model="card.number" type="text" class="input-primary">
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Exp Month</label>
            <input v-model="card.expMonth" type="text" class="input-primary">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Exp Year</label>
            <input v-model="card.expYear" type="text" class="input-primary">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">CVC</label>
            <input v-model="card.cvc" type="password" class="input-primary">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Amount (USD)</label>
          <input v-model="amount" type="number" class="input-primary">
        </div>

        <div v-if="errorMessage" class="error-message">
          {{ errorMessage }}
        </div>

        <button type="submit" class="btn-primary" :disabled="processing">
          {{ processing ? 'Processing...' : 'Pay Now' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';

const card = reactive({
  number: '',
  expMonth: '',
  expYear: '',
  cvc: ''
});
const amount = ref(0);
const paymentSuccess = ref(false);
const errorMessage = ref('');
const processing = ref(false);

const validateCard = () => {
  // Add more robust validation as needed
  return card.number.length === 16 && 
         card.expMonth && 
         card.expYear && 
         card.cvc.length === 3;
};

const processPayment = async () => {
  if (!validateCard()) {
    errorMessage.value = 'Please fill all card details correctly';
    return;
  }

  try {
    processing.value = true;
    const response = await axios.post('/api/payments/process', {
      amount: amount.value,
      card_details: card
    });

    if (response.data.success) {
      paymentSuccess.value = true;
      resetForm();
    }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Payment failed';
  } finally {
    processing.value = false;
  }
};

const resetForm = () => {
  card.number = '';
  card.expMonth = '';
  card.expYear = '';
  card.cvc = '';
  amount.value = 0;
};
</script>