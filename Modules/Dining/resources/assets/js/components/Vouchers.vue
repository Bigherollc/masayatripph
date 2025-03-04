<template>
  <div class="container my-4 position-relative">
    <div class="row">
      <!-- Left: Menu Items Section -->
      <div class="col-md-8">
        <h4 class="fw-bold">Menu Options</h4>
        <div class="row">
          <div v-for="(item, index) in restaurant.menu" :key="index" class="col-md-6">
            <div
              class="card shadow-sm mb-3 p-2 selectable-menu-item"
              :class="{ 'selected-menu': selectedMenuItems.some(selected => selected.name === item.name) }"
              @click="toggleMenuItem(item)"
            >
              <img :src="item.image" class="card-img-top" alt="Menu Item">
              <div class="card-body">
                <h5 class="fw-bold">{{ item.name }}</h5>
                <p class="text-muted">{{ item.description }}</p>
                <p><strong>Price:</strong> ₱{{ item.price }}</p>
                <p><strong>Good for:</strong> {{ item.servingSize }} people</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Reservation Summary -->
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <h4 class="fw-bold">Your Reservation</h4>
          <p class="text-muted">{{ restaurant.name }}</p>

          <!-- Guest & Date Selection -->
          <h5 class="fw-bold mt-3">Number of guests</h5>
          <InputNumber v-model="guests" inputId="guests" mode="decimal" showButtons :min="1" :max="18" fluid />

          <h5 class="fw-bold mt-3">Date & Time</h5>
          <DatePicker v-model="selectedDateTime" :minDate="new Date()" selectionMode="range" :showTime="true"
            hourFormat="12" dateFormat="MM dd, yy hh:mm a" :manualInput="false" class="w-100"
            placeholder="Select Date & Time" />

          <!-- Selected Items Summary -->
          <h5 class="fw-bold mt-3">Selected Items</h5>
          <ul v-if="selectedMenuItems.length > 0">
            <li v-for="(item, index) in selectedMenuItems" :key="index" class="d-flex justify-content-between align-items-center mb-1">
              <div>
                {{ item.name }} - ₱{{ item.price * item.quantity }}
              </div>
              <InputNumber v-model="item.quantity" :min="1" :max="10" @change="updateSelectedItems" showButtons class="quantity-input" />
            </li>
          </ul>
          <p v-else class="text-center text-muted">No menu items selected</p>

          <hr />

          <!-- Voucher Code Input -->
          <h5 class="fw-bold mt-3">Voucher Code</h5>
          <InputText v-model="voucherCode" @change="applyVoucher" placeholder="Enter voucher code" class="w-100 mb-2" />

          <hr />
          
          <!-- Summary of Totals -->
          <h5 class="fw-bold mt-3">Summary</h5>
          <p><strong>Subtotal:</strong> ₱{{ subtotal }}</p>
          <p><strong>Discount:</strong> {{ discountAmount ? `-₱` : `₱` }}{{ discountAmount }}</p>
          <p class="fw-bold"><strong>Total:</strong> ₱{{ total }}</p>

          <div v-if="!isLoggedIn" class="alert alert-warning p-3 mt-3">
            <p class="text-center"><strong>⚠️ Sign Up Required!</strong></p>
            <p>You must be a Masaya member to complete your reservation. <a href="/register">Sign Up</a> or <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></p>
          </div>

          <Button v-else label="Confirm Reservation" icon="pi pi-check" class="p-button-success w-100 mt-3" :disabled="total <= 0" @click="confirmReservation" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, computed } from "vue";
  import InputNumber from "primevue/inputnumber";
  import DatePicker from "primevue/datepicker";
  import InputText from "primevue/inputtext";
  import Button from "primevue/button";

  const props = defineProps({
    user: Object,
    vouchers: Array,
  });
  const isLoggedIn = computed(() => props.user && Object.keys(props.user).length > 0);

  const guests = ref(2);
  const selectedDateTime = ref(null);
  const voucherCode = ref("");
  const selectedMenuItems = ref([]);
  const discountAmount = ref(0);

  const validVouchers = {
    "DISCOUNT10": 10,
    "SAVE20": 20,
  };

  const restaurant = ref({
    id: 1,
    name: "Crossroads Buffet @ Singapore Marriott Tang Plaza Hotel",
    menu: [
      {
        name: "Grilled Salmon",
        description: "Perfectly grilled salmon with lemon butter sauce.",
        price: 550,
        servingSize: 2,
        image: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
      },
      {
        name: "Beef Steak",
        description: "Juicy beef steak served with mashed potatoes.",
        price: 850,
        servingSize: 3,
        image: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
      },
      {
        name: "Chicken Alfredo Pasta",
        description: "Creamy Alfredo pasta topped with grilled chicken.",
        price: 480,
        servingSize: 2,
        image: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
      },
    ],
  });

  // Toggle menu selection (Click to Select/Deselect)
  const toggleMenuItem = (item) => {
    const existingIndex = selectedMenuItems.value.findIndex(selected => selected.name === item.name);
    if (existingIndex === -1) {
      selectedMenuItems.value.push({ ...item, quantity: 1 });
    } else {
      selectedMenuItems.value.splice(existingIndex, 1);
    }
  };

  // Update selected items (remove items with quantity 0)
  const updateSelectedItems = () => {
    selectedMenuItems.value = selectedMenuItems.value.filter(item => item.quantity > 0);
  };

  // Compute total price before discount
  const subtotal = computed(() => {
    return selectedMenuItems.value.reduce((total, item) => total + item.quantity * item.price, 0);
  });

  // Compute final price after discount
  const total = computed(() => {
    return subtotal.value - discountAmount.value;
  });

  // Apply voucher discount
  const applyVoucher = () => {
    const code = voucherCode.value.trim().toUpperCase();
    if (validVouchers[code]) {
      discountAmount.value = (subtotal.value * validVouchers[code]) / 100;
    } else {
      discountAmount.value = 0;
    }
  };

  // Confirm reservation
  const confirmReservation = () => {
    alert(`Reservation confirmed! Total: ₱${total.value} \nVoucher: ${voucherCode.value || "None"}`);
  };
</script>

<style scoped>
  /* Tooltip-like floating opening hours */
  .opening-hours-tooltip {
    position: absolute;
    top: 110%;
    width: 300px;
    z-index: 1050;
    border: 1px solid #ddd;
  }

  /* Fade animation for the tooltip */
  .opening-hours-tooltip-enter-active,
  .opening-hours-tooltip-leave-active {
    transition: opacity 0.3s ease-in-out;
  }
  .opening-hours-tooltip-enter,
  .opening-hours-tooltip-leave-to {
    opacity: 0;
  }

  .img-thumbnail {
    width: 60px;
    height: 60px;
    object-fit: cover;
    cursor: pointer;
  }
  
  .discount-badge {
    min-width: 55px;
  }

  /* Style for selected menu items */
  .selectable-menu-item {
    cursor: pointer;
    transition: all 0.3s ease-in-out;
  }

  .selectable-menu-item:hover {
    transform: scale(1.02);
  }

  .selected-menu {
    border: 2px solid #007bff !important; /* Blue border for selected items */
    box-shadow: 0px 4px 10px rgba(0, 123, 255, 0.3) !important;
  }

  /* Style for total price and selected items */
  .list-group-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  /* Quantity Input Styling */
  .quantity-input {
    width: 70px;
  }
</style>
