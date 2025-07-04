<template>
	<div ref="datePickerWrapperRef">
		<button type="button" id="dates" class="btn custom-btn w-100 h-100 d-flex justify-content-around align-content-center flex-wrap" @click="toggleDatePicker">
			<div class="flex align-content-center flex-wrap gap-2">
				<div class="flex align-items-center justify-content-center">
					<i class="pi pi-calendar"></i>
				</div>
				<div class="flex align-items-center justify-content-center">
					{{ formatDateString(dates[0]) }}
				</div>
			</div>
			<Divider layout="vertical" class="hidden md:flex"></Divider>
			<div class="flex align-content-center flex-wrap gap-2">
				<div class="flex align-items-center justify-content-center">
					<i class="pi pi-calendar"></i>
				</div>
				<div class="flex align-items-center justify-content-center">
					{{ formatDateString(dates[1]) }}
				</div>
			</div>
		</button>

		<DatePicker
			v-if="showDatePicker"
			inline
			v-model="dates"
			:minDate="minDate"
			:numberOfMonths="2"
			selectionMode="range"
			dateFormat="dd M yy"
			@date-select="onDateSelect"
			:manualInput="false"
			style="position: absolute!important; z-index: 9999!important;"
		/>		
	</div>
</template>

<script setup>
	import { ref, onMounted, onBeforeUnmount } from 'vue';
	import useState from '../../../../store/useState';

	// Define props to receive translations
	const props = defineProps({
		translations: {
			type: Object,
			default: () => ({})
		}
	});
	
	const datePickerWrapperRef = ref(null);
	const showDatePicker = ref(false);

	const {
    dates
  } = useState();

	const toggleDatePicker = () => showDatePicker.value = !showDatePicker.value;

	const onDateSelect = () => {
    if (dates.value[1] !== null) {
      toggleDatePicker();
    }
  };

	const handleClickOutsideDatePicker = (event) => {
		if (datePickerWrapperRef.value && !datePickerWrapperRef.value.contains(event.target)) {
			showDatePicker.value = false;
      
      if (dates.value[1] === null) {
        const start = new Date(dates.value[0]);
        const end = new Date(start);
        end.setDate(start.getDate() + 1);
        dates.value = [start, end];
      }
		}
	};

	const formatDateString = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0);
    return newDate.toLocaleDateString('en-CA', { 
      timeZone: 'Asia/Manila', 
      year: 'numeric', 
      month: 'short', 
      day: 'numeric' 
    });
  };

	onMounted(() => {
		document.addEventListener('click', handleClickOutsideDatePicker);
	});

	onBeforeUnmount(() => {
		document.removeEventListener('click', handleClickOutsideDatePicker);
	});
</script>