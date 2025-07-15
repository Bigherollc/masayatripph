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

	// Get user's timezone and set minimum date to today
	const getUserTimezone = () => {
		// Try to get timezone from various sources
		const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Asia/Manila';
		return timezone;
	};

	const userTimezone = getUserTimezone();
	const minDate = ref(new Date()); // Set minimum date to today to prevent past date selection

	// Expose timezone for parent components or other parts of the app
	const getTimezone = () => userTimezone;

	const toggleDatePicker = () => showDatePicker.value = !showDatePicker.value;

	const onDateSelect = () => {
    if (dates.value[1] !== null) {
      toggleDatePicker();
      // Send timezone information to backend for proper date/time handling
      sendTimezoneToBackend();
    }
  };

	const sendTimezoneToBackend = () => {
		// Store timezone in session storage for API requests
		sessionStorage.setItem('user_timezone', userTimezone);
		
		// You can also send it immediately to the backend if needed
		// This will be used by axios interceptors or in API calls
		if (window.axios) {
			window.axios.defaults.headers.common['X-Timezone'] = userTimezone;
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
      timeZone: userTimezone, 
      year: 'numeric', 
      month: 'short', 
      day: 'numeric' 
    });
  };

	onMounted(() => {
		document.addEventListener('click', handleClickOutsideDatePicker);
		
		// Initialize timezone on component mount
		sendTimezoneToBackend();
		
		// Update minimum date to current date in user's timezone
		const now = new Date();
		minDate.value = new Date(now.getFullYear(), now.getMonth(), now.getDate());
	});

	onBeforeUnmount(() => {
		document.removeEventListener('click', handleClickOutsideDatePicker);
	});

	// Expose methods and data for parent components
	defineExpose({
		getTimezone,
		userTimezone
	});
</script>