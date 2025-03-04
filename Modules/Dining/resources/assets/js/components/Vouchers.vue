<template>
  <div class="container my-4 position-relative">
    <div class="row">
      <div v-for="(item, index) in vouchers" :key="index" class="col-md-4">
        <div style="overflow: hidden" class="card mb-4">
          <img style="height: 13rem; width: 100%; object-fit: cover" src="https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg" alt="">
          <div class="card-body">
            <h3 class="custom-font-h2 text-start">{{ item.name }}</h3>
            <div class="mt-2">
              <p style="font-size: 14px" class="tw-line-clamp-2">
                  {{ item.description ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque ut scelerisque justo, sit amet mattis neque. Vivamus et eros vitae arcu pellentesque scelerisque. Etiam condimentum id mauris id gravida. Sed elementum ante in finibus accumsan. Donec sit amet nulla euismod, fringilla nulla sed, cursus est. In ornare velit in lacus rhoncus pretium. Vivamus sit amet metus nec velit euismod sodales ut ut purus. ' }}
              </p>
            </div>
            <div class="mt-3">
              <Button 
                v-if="isLoggedIn" 
                @click="console.log('clicked')"
                style="background-color: #f614cd; border-color: #f614cd; text-transform: uppercase"
                class="btn btn-primary w-100"
              >
                {{ item.button_label ?? 'CLAIM COUPON' }}
              </Button>
              <Button 
                v-else 
                data-bs-toggle="modal"
                data-bs-target="#loginModal"
                style="background-color: #f614cd; border-color: #f614cd"
                class="btn btn-primary w-100"
              >
                {{ item.button_label ?? 'CLAIM COUPON' }}
              </Button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, computed } from "vue";
  import Button from "primevue/button";

  const props = defineProps({
    user: Object,
    vouchers: Array,
  });
  
  const isLoggedIn = computed(() => props.user && Object.keys(props.user).length > 0);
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
