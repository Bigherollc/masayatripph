<template>
	<div id="searchForm">
    <div style="z-index: 8" class="container-fluid px-2 headerBg">
      <div class="container w-12 md:w-7 position-absolute top-50 start-50 translate-middle">
        <div class="search-container px-2 pt-4 shadow rounded">
          <div class="row px-0 md:px-2 g-2 g-md-3 customSearch position-relative">
						<div class="col-12">
							<HotelField :translations="props.translations" />
						</div>
						<!-- <div class="col-lg-6">
							<CityField />
						</div> -->

            <!-- Date Picker -->
            <div class="col-lg-6">
              <DateField :translations="props.translations" />
            </div>

            <!-- Occupancy -->
            <div class="col-lg-6 col-sm-12">
              <OccupancyField :translations="props.translations" />
            </div>
          </div>

          <!-- Search Button -->
          <Button
            @click="searchHotels()"
            :label="props.translations.search || 'Search'"
            icon="pi pi-search"
            :loading="loading"
            class="search-btn w-6"
            size="large"
            raised
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
	import CityField from './CityField.vue';
	import HotelField from './HotelField.vue';
	import OccupancyField from './OccupancyField.vue';
	import useState from '../../../../store/useState';
  import DateField from './DateField.vue';

	// Define props to receive translations
	const props = defineProps({
		translations: {
			type: Object,
			default: () => ({})
		}
	});

	const { destination, dates, adults, childrens, rooms, loading } = useState();

  const formatDate = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0);
    return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as YYYY-MM-DD
  };

  const searchHotels = () => window.location.href = `/hotels?destination=${!!destination.value ? encodeURIComponent(destination.value) : ''}
    &startDate=${dates.value.length > 1 ? formatDate(dates.value[0]) : ''}
    &endDate=${dates.value.length === 2 ? formatDate(dates.value[1]) : ''}
    &adults=${adults.value}
    &children=${childrens.value}
    &rooms=${rooms.value}`;
</script>