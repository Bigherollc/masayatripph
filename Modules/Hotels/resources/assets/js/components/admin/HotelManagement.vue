<template>
	<div>
		<!-- Filter Section -->
		<div class="card mb-4">
			<div class="card-header">
				<h5>Filter Hotel</h5>
				<small>Select filter button to view results.</small>
			</div>
			<div class="card-body">
				<div class="row g-2">
					<div class="col-md-2">
						<label>Search</label>
						<input type="text" class="form-control" v-model="search" placeholder="Search" />
					</div>

					<div class="col-md-2">
						<label>Status</label>
						<select class="form-control" v-model="status">
							<option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
						</select>
					</div>

					<div class="col-md-2">
						<label>Featured</label>
						<select class="form-control" v-model="featured">
							<option v-for="(label, key) in featuredStatuses" :key="key" :value="key">{{ label }}</option>
						</select>
					</div>

					<div class="col-md-2">
						<label>Per Page</label>
						<select class="form-control" v-model="perPage">
							<option v-for="option in perPages" :key="option" :value="option">{{ option }}</option>
						</select>
					</div>

					<div class="col-md-4 d-flex align-items-end justify-content-between">
						<div class="w-100 mr-2">
							<label>Property Type</label>
							<select class="form-control" v-model="propertyType">
							<option v-for="(label, key) in propertyTypes" :key="key" :value="key">{{ label }}</option>
							</select>
						</div>
						<button class="btn btn-primary" @click="resetFilter">Clear Filter</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Success Message -->
		<div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>

		<!-- Listing Section -->
		<div class="card">
			<div class="card-header d-flex justify-content-between">
				<div>
					<h5>{{ status === '1' ? 'Active' : 'Inactive' }} Hotels</h5>
					<small>Below are the list of hotels.</small>
				</div>
				<a v-if="canCreate" href="/hotel/create" class="btn btn-primary">Add Hotel</a>
			</div>

			<div class="card-body table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th v-for="col in columns" :key="col.title" :style="{ width: col.width || 'auto' }">
							{{ col.title }}
							</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<tr v-if="hotels.length === 0">
							<td colspan="100%" class="text-center py-4">No data</td>
						</tr>
						<tr v-for="hotel in hotels" :key="hotel.id">
							<td v-for="col in columns" :key="col.field">
								<span v-if="col.type === 'datetime'">{{ formatDate(hotel[col.field]) }}</span>
								<span v-else-if="col.type === 'chips'">
									<span :class="getChipClass(col.color, hotel[col.field])">{{ hotel[col.field] }}</span>
								</span>
								<span v-else>{{ hotel[col.field] }}</span>
							</td>
							<td>
							<!-- Action Buttons -->
								<a :href="`/hotel/ratePlan/${hotel.id}`" class="text-info me-2"><i class="fa fa-home"></i></a>
								<a v-if="canUpdate" :href="`/hotel/view/${hotel.id}`" class="text-primary me-2"><i class="fas fa-edit"></i></a>
								<button v-if="canUpdate" @click="toggleHotelStatus(hotel)" class="btn btn-sm btn-link">
									<i :class="hotel.status === 1 ? 'fas fa-ban text-warning' : 'fas fa-check text-success'"></i>
								</button>
							</td>
						</tr>
					</tbody>
				</table>

				<!-- Pagination -->
				<nav class="mt-3">
					<ul class="pagination">
						<li class="page-item" :class="{ disabled: page === 1 }">
							<a class="page-link" href="#" @click.prevent="page--">Previous</a>
						</li>
						<li class="page-item" v-for="p in totalPages" :key="p" :class="{ active: p === page }">
							<a class="page-link" href="#" @click.prevent="page = p">{{ p }}</a>
						</li>
						<li class="page-item" :class="{ disabled: page === totalPages }">
							<a class="page-link" href="#" @click.prevent="page++">Next</a>
						</li>
					</ul>
				</nav>
			</div>
		</div>
	</div>
</template>

<script setup>
	import { ref, computed, onMounted, watch } from 'vue';
	import axios from 'axios';

	// Reactive state
	const hotels = ref([]);
	const search = ref('');
	const status = ref('');
	const featured = ref('');
	const perPage = ref(10);
	const propertyType = ref('');
	const page = ref(1);
	const totalPages = ref(1);
	const successMessage = ref('');
	const propertyTypes = ref([]);


	// Example options (replace with API or props)
	const statuses = [
		{ value: 'all', title: 'All' },
		{ value: '1', title: 'Active Hotel' },
		{ value: '0', title: 'Inactive Hotel' },
	];

	const featuredStatuses = [
		{ value: 'all', title: 'All' },
		{ value: '1', title: 'Only Featured' },
		{ value: '0', title: 'Not Featured' },
	];

	const perPages = [
		{ value: 5, title: '5' },
		{ value: 10, title: '10' },
		{ value: 25, title: '25' },
		{ value: 50, title: '50' },
		{ value: 100, title: '100' },
	];


	// Permissions (pass as props or use Vuex)
	const canCreate = true;
	const canUpdate = true;

	// Table columns
	const columns = [
		{ field: 'id', title: 'ID' },
		{ field: 'propertyType', title: 'Property' },
		{ field: 'hotelName', title: 'Name', width: '30%' },
		{ field: 'contactNumber', title: 'Contact Number' },
		{ field: 'city', title: 'City' },
		{
			field: 'featured',
			title: 'Status',
			type: 'chips',
			color: {
				success: 'Featured',
			}
		},
	];

	// Fetch Hotels
	const fetchHotels = async () => {
		const params = {
			search: search.value,
			status: status.value,
			featured: featured.value,
			perPage: perPage.value,
			propertyType: propertyType.value,
			page: page.value,
		};

		const { data } = await axios.get('/api/hotels', { params });
		hotels.value = data.data;
		totalPages.value = data.last_page;
	};

	const resetFilter = () => {
		search.value = '';
		propertyType.value = 'all';
		status.value = '1';
		featured.value = 'all';
		perPage.value = 10;
		page.value = 1;
		fetchHotels();
	};

	const toggleHotelStatus = async (hotel) => {
		const route = hotel.status === 1
			? `/api/hotels/${hotel.id}/deactivate`
			: `/api/hotels/${hotel.id}/activate`;

		await axios.post(route);
		fetchHotels();
	};

	// Watchers
	watch([search, status, featured, perPage, propertyType, page], fetchHotels);

	// Utils
	const formatDate = (date) => new Date(date).toLocaleString();
	const getChipClass = (color, value) => {
		return value === color?.success ? 'badge badge-success' : 'badge badge-danger';
	};

	const fetchPropertyTypes = async () => {
		const { data } = await axios.get('/api/hotel-property-types');
		propertyTypes.value = [
			{ value: 'all', title: 'All Property Types' },
			...data.map(type => ({ value: type.id, title: type.propertyType }))
		];
	};

	onMounted(() => {
		fetchPropertyTypes();
		fetchHotels();
	});

</script>
