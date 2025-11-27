<template>
  <div class="voucher-icon" v-if="voucher.discount_value && voucher.discount_value > 0">
    <span class="text">{{ voucher.discount_type === 'fixed' ? `₱${voucher.discount_value}` : `${voucher.discount_value}%` }}</span>
  </div>
</template>

<script setup>
  const { voucher } = defineProps({
    voucher: Object,
  });
</script>

<style scoped>
  .voucher-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 51px;
    height: 51px;
    border-radius: 8px;
    position: relative;
    background-image: url('../../../images/voucher-icon-red.png');
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;

    /* f32735 */
  }

  .text {
    color: white;
    font-size: 10px;
    font-weight: bold;
    text-align: center;
  }
</style>
