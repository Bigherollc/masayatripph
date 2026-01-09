<template>
  <div class="col-md-3 p-2">
    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition-all">
      <!-- Restaurant Image -->
      <a :href="`/dining/restaurant/${restaurant?.slug}`" class="text-decoration-none">
        <div class="position-relative" style="height: 200px;">
          <div
            class="w-100 h-100 bg-cover"
            :style="{ 
              backgroundImage: `url(${ encodeURI(restaurant?.restaurant_image || 'https://picsum.photos/id/42/300/200') })`,
              backgroundSize: 'cover',
              backgroundPosition: 'center'
            }"
          ></div>
          <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-t" style="background: linear-gradient(to bottom, rgba(0,0,0,0) 60%, rgba(0,0,0,0.6) 100%);"></div>
          
          <!-- Voucher Icon Overlay -->
          <div class="position-absolute top-0 end-0 m-2">
            <VoucherIcon v-for="(voucher, key) in sortedVouchers.slice(0, 1)" :key="key" :voucher="voucher" />
          </div>
        </div>
      </a>

      <div class="card-body p-3 d-flex flex-column">
        <!-- Location -->
        <small class="text-muted text-truncate mb-1">
          <i class="pi pi-map-marker me-1" style="font-size: 0.8rem;"></i>
          {{ restaurant?.street_address }}, {{ restaurant?.city }}
        </small>

        <!-- Restaurant Name -->
        <a :href="`/dining/restaurant/${restaurant?.slug}`" class="text-decoration-none text-dark">
          <h5 class="card-title fw-bold text-truncate mb-2" style="font-family: 'Inter', sans-serif;">
            {{ restaurant?.name }}
          </h5>
        </a>

        <!-- Promo Text -->
        <div class="mt-auto">
          <div v-if="maxDiscount > 0" class="d-flex align-items-center text-danger fw-semibold" style="font-size: 0.9rem; font-weight: 600 !important;">
             <i class="pi pi-tag me-2" style="font-weight: 600 !important;"></i>
             <span>Enjoy up to {{ maxDiscount }}% off</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { computed } from 'vue';
  import VoucherIcon from './VoucherIcon.vue';

  const props = defineProps({
    restaurant: Object,
    translations: Object,
  });

  const sortedVouchers = computed(() => {
    const vouchers = props.restaurant?.vouchers;
    if (!vouchers) return [];
    const list = Array.isArray(vouchers) ? [...vouchers] : Object.values(vouchers);
    // Sort by discount_value descending
    return list.sort((a, b) => (Number(b.discount_value) || 0) - (Number(a.discount_value) || 0));
  });

  const maxDiscount = computed(() => {
    const vouchers = props.restaurant?.vouchers;
    if (!vouchers) return 0;
    
    const list = Array.isArray(vouchers) ? vouchers : Object.values(vouchers);
    
    const percentages = list
      .filter(v => v.discount_type !== 'fixed' && v.discount_value)
      .map(v => Number(v.discount_value));
      
    return percentages.length ? Math.max(...percentages) : 0;
  });
</script>
