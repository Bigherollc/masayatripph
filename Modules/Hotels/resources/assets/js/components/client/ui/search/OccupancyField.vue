<template>
	<div ref="occupancyWrapperRef">
		<button @click="toggleOccupancy" type="button" class="btn custom-btn w-100 h-100">
			<span>{{ adults }} {{ props.translations.adults || 'adults' }}</span> . <span>{{ childrens }}</span> {{ props.translations.children || 'children' }} . <span>{{ rooms }}</span> {{ props.translations.room || 'room' }}
		</button>

		<div
			v-if="showOccupancy"
			style="min-width: 350px; z-index: 999999"
			class="position-absolute rounded bg-white shadow border animate__animated p-4 mt-1"
			tabindex="-1"
			ref="occupancyRef"
		>
			<div class="d-flex flex-column gap-3">
				<!-- Room Count -->
				<div class="d-flex justify-content-between align-items-center" style="height: 40px">
					<span class="fw-medium">{{ props.translations.room || 'Room' }}</span>
					<div class="d-flex gap-3 justify-content-center align-items-center">
						<Button @click="setOccupancy('rooms', -1)" icon="fa-solid fa-minus" :disabled="rooms === 1" class="occupancy-button" size="large" raised />
						<span class="occupancy-text">{{ rooms }}</span>
						<Button @click="setOccupancy('rooms', 1)" icon="fa-solid fa-plus" class="occupancy-button" size="large" raised />
					</div>
				</div>

				<!-- Adults Count -->
				<div class="d-flex justify-content-between align-items-center">
					<span class="fw-medium">{{ props.translations.adults || 'Adults' }}</span>
					<div class="d-flex gap-3 justify-content-center align-items-center">
						<Button @click="setOccupancy('adults', -1)" icon="fa-solid fa-minus" :disabled="adults === 1" class="occupancy-button" size="large" raised />
						<span class="occupancy-text">{{ adults }}</span>
						<Button @click="setOccupancy('adults', 1)" icon="fa-solid fa-plus" class="occupancy-button" size="large" raised />
					</div>
				</div>

				<!-- Children Count -->
				<div class="d-flex justify-content-between align-items-center">
					<span class="fw-medium">{{ props.translations.children || 'Children' }}</span>
					<div class="d-flex gap-3">
						<Button @click="setOccupancy('childrens', -1)" icon="fa-solid fa-minus" :disabled="childrens === 0" class="occupancy-button" size="large" raised />
						<span class="occupancy-text">{{ childrens }}</span>
						<Button @click="setOccupancy('childrens', 1)" icon="fa-solid fa-plus" class="occupancy-button" size="large" raised />
					</div>
				</div>

        <!-- Exclusive Group Rates Checkbox -->
        <div
          v-if="rooms > 9"
          class="d-flex gap-2 justify-content-center"
        >
          <Checkbox
            v-model="groupRates"
            binary
            @change="toggleGroupRates"
          />
          <div>{{ props.translations.exclusive_group_rates || 'Exclusive Group Rates' }}</div>
          <GroupRatesDialog
            ref="groupRatesRef"
            :destination="destination"
            :dates="formattedDateRange"
            :adults="adults"
            :childrens="childrens"
            :rooms="rooms"
            @close="groupRates = false"
          />
      </div>
			</div>
		</div>
	</div>
</template>

<script setup>
	import { ref, onMounted, onBeforeUnmount, computed } from 'vue';
  import GroupRatesDialog from "../../dialogs/GroupRatesDialog.vue"
  import useState from '../../../../store/useState';

	// Define props to receive translations
	const props = defineProps({
		translations: {
			type: Object,
			default: () => ({})
		}
	});

	const occupancyWrapperRef = ref(null);
	const showOccupancy = ref(false);
  const groupRatesRef = ref(null);
  const groupRates = ref(false);

	const {
    dates,
    rooms,
    adults,
		childrens,
		setOccupancy
  } = useState();

  const formatDate = (date) => {
    if (!date) return null
    const newDate = new Date(date)
    newDate.setHours(0, 0, 0, 0) // Set time to 00:00:00 (midnight)
    return newDate.toLocaleDateString("en-CA", { timeZone: "Asia/Manila" }) // Format as yyyy-mm-dd
  }

  const formattedDateRange = computed(() => {
    if (dates.value.length === 2) {
        return [formatDate(dates.value[0]), formatDate(dates.value[1])]
    }
    return []
  })

	const toggleOccupancy = () => showOccupancy.value = !showOccupancy.value;

  const toggleGroupRates = (event) => groupRatesRef.value.show(event.target.checked);

	const handleClickOutsideOccupancy = (event) => {
		if (
			showOccupancy.value &&
			occupancyWrapperRef.value &&
			!occupancyWrapperRef.value.contains(event.target)
		) {
			showOccupancy.value = false;
		}
	};

	onMounted(() => {
		document.addEventListener('click', handleClickOutsideOccupancy);
	});

	onBeforeUnmount(() => {
		document.removeEventListener('click', handleClickOutsideOccupancy);
	});

</script>

<style scoped>
  .popper-destination {
    position: absolute;
    background-color: white;
    width: 100%;
    padding: 16px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
    z-index: 999;
    top: 55px;
  }

  .hotelTabs {
    margin-bottom: 1rem;
    margin-top: 18px;
  }
  .custom-image {
    width: 48px;
    height: 48px;
    border-radius: 8px;
  }

  .custom-input {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 1rem;
    border: 1px solid #ccc;
    border-radius: 4px;
    cursor: pointer;
    background-color: #fff;
    width: 300px;
  }

  .custom-input:hover {
    border-color: #6366f1;
  }

  .custom-input i {
    margin-left: 0.5rem;
    color: #6366f1;
  }

  .occupancy-button {
      width: 28px;
      height: 28px;
      border-radius: 100%;
  }

  .occupancy-text {
      font-size: 14px;
      font-weight: 600;
      margin: 0;
      width: 40px;
      text-align: center;
  }

  .spinner {
      animation: spin 1s linear infinite;
      font-size: 36px;
      width: 36px;
      height: 36px;
  }

  @keyframes spin {
      from {
        transform: rotate(0deg);
      }
      to {
        transform: rotate(360deg);
      }
  }
</style>