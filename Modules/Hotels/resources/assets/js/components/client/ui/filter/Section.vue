<template>
	<div :class="[className || ``]">
		<div class="section-title valign-text-middle rubik-medium-bright-gray-17px">
			{{ title }}

      <img
        class="icon-5"
        src="https://cdn.animaapp.com/projects/67ca7ea1089a4f368fd4cad6/releases/67d18bd8e6f687268aa9acfb/img/icon-15.svg"
        alt="Icon"
      />
		</div>
    <div 
      ref="containerRef" 
      :class="[hasShowAllButton ? 'slot-container' : '', showAll ? 'show' : '']"
    >
      <slot></slot>
    </div>
    <div v-if="hasShowAllButton" @click="toggleShowAll" class="show-all valign-text-middle rubik-normal-denim-14px">{{ showAll ? 'Show less' : 'Show all' }}</div>
	</div>
</template>
  
<script setup>
	import { ref, defineProps } from 'vue';

	defineProps({
		title: {
			type: String,
			required: true
		},
		className: {
			type: String
		},
    hasShowAllButton: {
      type: Boolean,
      default: false
    }
	});

  const showAll = ref(false);
  const containerRef = ref(null);

  const toggleShowAll = () => showAll.value = !showAll.value;
</script>
  
<style scoped>
  .slot-container {
    max-height: 200px;
    overflow: hidden;
    transition: max-height 0.3s ease-in-out;
  }

  .show {
    max-height: max-content;
  }
  
  .section-title {
    height: 20px;
    letter-spacing: 0;
    white-space: nowrap;
    position: relative;
    margin-bottom: 35px;
  }

  .icon-5 {
    position: absolute;
    right: 0;
    top: 5px;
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

  .show-all {
    align-self: flex-start;
    height: 21px;
    letter-spacing: 0;
    line-height: 21px;
    margin-top: 23px;
    white-space: nowrap;
    cursor: pointer;
  }

  .valign-text-middle {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .rubik-normal-denim-14px {
    color: #297cbb;
    font-family: "Rubik", Helvetica;
    font-size: 14px;
    font-style: normal;
    font-weight: 400;
  }
</style>
  