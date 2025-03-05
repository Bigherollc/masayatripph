<template>
  <div class="container my-4 position-relative" @click="closeHours">
    <div class="row">
      <!-- Left Side: Restaurant Images & Details -->
      <div class="col-md-8">
        <!-- Image Gallery -->
        <ImageSlider :images="restaurant.images.length > 0 ? restaurant.images : [restaurant.image]" />

        <div class="bg-white p-4 mt-3">
          <!-- About Section -->
          <h5>About</h5>
          <hr />

          <!-- Description -->
          <h5>Description</h5>
          <p>{{ restaurant.description }}</p>
          <p class="pt-2">
            {{ restaurant.street_address }}, {{ restaurant.city }}, {{ restaurant.country.name }}
            <span class="copy-address" @click="copyToClipboard">
              <i class="pi pi-copy"></i> Copy Address
            </span>
          </p>

          <!-- Google Map -->
          <iframe
            :src="`https://www.google.com/maps?q=${restaurant.latitude},${restaurant.longitude}&output=embed`"
            width="100%" height="300" class="rounded shadow-sm"
            frameborder="0" allowfullscreen
          ></iframe>

          <hr />

          <!-- Operating Hours Dropdown -->
          <h5>Operating Hours</h5>
          <div v-for="(schedule, key) in restaurant.schedules" :key="key" class="d-flex justify-content-between">
            <strong>{{ schedule.days }}:</strong> {{ schedule.opening_times }} - {{ schedule.closing_times }}
          </div>

          <hr />

          <!-- Facilities -->
          <h5>Facilities</h5>
          <p>✅ Child Friendly</p>
          <p>✅ Accepts Credit Cards</p>
          <p>✅ WiFi</p>
          <p>✅ Private Dining Area</p>

          <hr />

          <!-- Cuisines -->
          <h5>Cuisines</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>{{ restaurant.cuisines?.join(', ') || 'No cuisines available' }}</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>Atmosphere</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>Casual Dining, Family Friendly</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>Spoken Language</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>English</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>Payment Options</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>Mastercard, Visa</p>
          </div>
        </div>

        <!-- <div class="bg-white p-4 mt-3">
          !-- Recommended Menu --
          <h5>Recommended Menu</h5>
          <div class="text-muted small">Promotion cannot be combined with other in-house offers</div>
          <div v-for="item in restaurant.menus" :key="item.id" class="d-flex justify-content-between">
            <span>{{ item.name }}</span>
            <strong>₱{{ item.price }}</strong>
          </div>
        </div> -->
      </div>

      <!-- Right Side: Restaurant Info & Booking -->
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <img :src="restaurant.image" class="card-img-top rounded" alt="Restaurant Image" />

          <div class="card-body">
            <h4 class="fw-bold">{{ restaurant.name }}</h4>
            <p class="text-muted">{{ restaurant.street_address }}, {{ restaurant.city }}, {{ restaurant.country.name }}</p>

            <!-- Cuisine Type and Price Range -->
            <div class="d-flex justify-content-between">
              <span>
                <span v-if="restaurant.city" class="text-muted small">{{ restaurant.city }} · </span>
                <span v-if="restaurant.cuisines[0]" class="text-muted small">{{ restaurant.cuisines[0] }} · </span>
                <span v-for="i in restaurant.priceCategory" :key="i" class="text-warning">$</span>
                <span v-for="i in 5 - restaurant.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
              </span>

              <!-- <span><Rating v-model="restaurant.rating" :cancel="false" /></span> -->
            </div>

            <!-- Discount -->
            <div class="my-3">
              <!-- Voucher Selection -->
              <div class="voucher-list">
                <label class="fw-bold">Select a Voucher:</label>
                <div
                  v-for="(voucher, key) in restaurant.vouchers" 
                  :key="key" 
                  class="voucher-item"
                  :class="{ 'selected': selectedVouchers.includes(voucher) }"
                  @click="toggleVoucher(voucher)"
                >
                  <span>{{ voucher.name }}</span> 
                  <span class="discount">
                    <strong>{{ voucher.discount_type === 'percentage' ? `${voucher.discount_value}% OFF` : `₱${voucher.discount_value} OFF` }}</strong> 
                    ({{ formatPrice(voucher.selling_price) }})
                  </span>
                </div>
              </div>

              
              <h2 class="fw-bold text-center mt-3">{{ formatPrice(totalSellingPrice) }}</h2>
            </div>

            <!-- Booking Button -->
            <Button 
              v-if="isLoggedIn" 
              @click="console.log('clicked')"
              style="background-color: #f614cd; border-color: #f614cd; text-transform: uppercase"
              class="btn btn-primary w-100"
              :disabled="totalSellingPrice === 0"
            >
              Buy Voucher
            </Button>
            <Button 
              v-else 
              data-bs-toggle="modal"
              data-bs-target="#loginModal"
              style="background-color: #f614cd; border-color: #f614cd"
              class="btn btn-primary w-100"
              :disabled="totalSellingPrice === 0"
            >
              Buy Voucher
            </Button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, computed, onMounted } from "vue";
  import ImageSlider from './ui/ImageSlider.vue';
  import moment from "moment";
  import Rating from "primevue/rating";

  const props = defineProps({
    user: Object,
    restaurant: Object,
  });

  const isLoggedIn = computed(() => props.user && Object.keys(props.user).length > 0);

  const restaurant = computed(() => {
    if (!props.restaurant) return {};

    return {
      ...props.restaurant,
      schedules: props.restaurant.schedules?.map(schedule => ({
        ...schedule,
        opening_times: moment(schedule.opening_times, "HH:mm:ss").format("hh:mm A"),
        closing_times: moment(schedule.closing_times, "HH:mm:ss").format("hh:mm A"),
      })) || [],
      cuisines: [...new Set(props.restaurant.menu.flatMap(item => item.categories))],
       // Temporary fix for the missing colums
      reviews: [],
      rating: 0,
      priceCategory: Math.floor(Math.random() * 5) + 1,
    };
  });

  const selectedVouchers = ref([]);
  const userLocation = ref({ lat: null, lng: null });

  const toggleVoucher = (voucher) => {
    const index = selectedVouchers.value.findIndex(v => v.id === voucher.id);
    
    if (index !== -1) {
      selectedVouchers.value.splice(index, 1);
    } else {
      selectedVouchers.value.push(voucher);
    }
  };

  // Compute total selling price dynamically
  const totalSellingPrice = computed(() => {
    return selectedVouchers.value.reduce((sum, voucher) => sum + voucher.selling_price, 0);
  });

  // Function to format price to PHP currency (₱)
  const formatPrice = (value) => {
    return new Intl.NumberFormat("en-PH", { style: "currency", currency: "PHP" }).format(value);
  };

  const copyToClipboard = async () => {
    try {
      await navigator.clipboard.writeText(`${restaurant.value.street_address}, ${restaurant.value.city}, ${restaurant.value.country.name}`);
      alert("Address copied to clipboard!");
    } catch (err) {
      console.error("Failed to copy address:", err);
    }
  };

  const getLocation = () => {
    navigator.geolocation.getCurrentPosition((position) => {
      userLocation.value.lat = position.coords.latitude;
      userLocation.value.lng = position.coords.longitude;
    });
  };

  onMounted(getLocation);
</script>

<style scoped>
  .voucher-list {
    margin-top: 10px;
    text-align: left;
  }

  .voucher-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 15px;
    border: 2px solid #ccc;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 5px;
    background-color: #f9f9f9;
  }

  .voucher-item.selected {
    background-color: #fce4ec; /* Light pink background */
    border-color: #e91e63; /* Pink border */
  }

  .discount {
    font-weight: bold;
    color: #e91e63; /* Pink color for discount */
  }

  .price {
    font-weight: normal;
    color: #666;
  }

  .copy-address {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 16px;
    color: #333;
  }

  .copy-address:hover {
    color: #007bff;
  }

  .copy-address i {
    margin-right: 8px;
    font-size: 18px;
  }

  .badge {
    font-size: 14px;
    padding: 6px 10px;
  }
</style>
