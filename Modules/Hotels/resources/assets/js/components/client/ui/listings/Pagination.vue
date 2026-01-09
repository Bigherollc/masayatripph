<template>
	<div class="d-flex align-items-center justify-content-center mt-2" v-if="hotels.total > 12">
		<nav aria-label="Page navigation">
			<ul class="pagination pagination-lg">
				<li class="page-item" :class="{ 'disabled': !hotels.prev_page_url }">
					<button class="page-link" @click="searchHotels(hasFilters, hotels.current_page - 1)"
						:disabled="!hotels.prev_page_url">
						{{ translations.previous || (translations.back || 'Previous') }}
					</button>
				</li>
				<li class="page-item" :class="{ 'disabled': !hotels.next_page_url }">
					<button class="page-link" @click="searchHotels(hasFilters, hotels.current_page + 1)"
						:disabled="!hotels.next_page_url">
						{{ translations.next || 'Next' }}
					</button>
				</li>
			</ul>
		</nav>
	</div>
</template>

<script setup>
import useState from '../../../../store/useState';
import { defineProps } from 'vue';

const props = defineProps({
	translations: {
		type: Object,
		default: () => ({})
	}
});

const {
	hotels,
	hasFilters,
	searchHotels,
} = useState();
</script>