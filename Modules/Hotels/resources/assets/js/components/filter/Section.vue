<template>
	<div :class="[className || ``]">
		<div class="title valign-text-middle rubik-medium-bright-gray-17px">
			{{ title }}
		</div>
		<slot></slot>
	</div>
</template>
  
<script setup>
	import { defineProps } from 'vue';

	defineProps({
		title: {
			type: String,
			required: true
		},
		className: {
			type: String
		}
	});
</script>
  
<style scoped>
  .container-1 {
    align-items: flex-start;
    display: flex;
    gap: 125px;
    height: 69px;
    min-width: 298px;
    padding: 23px 17px;
  }
  
  .title {
    height: 20px;
    letter-spacing: 0;
    line-height: 51px;
    white-space: nowrap;
    width: 126px;
  }
  
  /* Responsive child styling */
  ::v-deep(.icon-5) {
    align-self: center;
    height: 13px;
    width: 13px;
  }
  
  .container-1.container-2 {
    gap: 138px;
  }
  
  .container-1.container-3 {
    gap: 178px;
  }
  
  .container-1.container-4 {
    gap: 141px;
  }
</style>
  