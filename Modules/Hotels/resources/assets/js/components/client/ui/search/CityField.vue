<template>
	<div class="w-100 position-relative" tabindex="-1" ref="cityFieldWrapperRef">
		<InputText
			v-model="city"
			placeholder="What city?"
			size="large"
			@keydown.enter="searchHotels(hasFilters)"
		/>
	</div>
</template>

<script setup>
  import { ref } from 'vue';
  import useState from '../../../../store/useState';

  const cityFieldWrapperRef = ref(null);

  const {
    city,
		hasFilters,
		searchHotels,
  } = useState();
</script>
