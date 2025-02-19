<template>
    <div>
        <input v-model="searchQuery" @input="fetchRestaurants" placeholder="Search restaurants...">

        <select v-model="selectedLocation" @change="fetchRestaurants">
            <option value="">Select Location</option>
            <option value="Singapore">Singapore</option>
            <option value="Bangkok">Bangkok</option>
        </select>

        <select v-model="selectedDate" @change="fetchRestaurants">
            <option value="">Select Time</option>
            <option value="MORNING">Morning</option>
            <option value="LUNCH">Lunch</option>
            <option value="DINNER">Dinner</option>
        </select>

        <div>
            <label><input type="checkbox" value="Buffet" v-model="selectedCuisine" @change="fetchRestaurants"> Buffet</label>
            <label><input type="checkbox" value="Chinese" v-model="selectedCuisine" @change="fetchRestaurants"> Chinese</label>
            <label><input type="checkbox" value="Hotpot" v-model="selectedCuisine" @change="fetchRestaurants"> Hotpot</label>
        </div>

        <select v-model="selectedDiscount" @change="fetchRestaurants">
            <option value="">Select Discount</option>
            <option value="10">10%+</option>
            <option value="20">20%+</option>
            <option value="50">50%+</option>
        </select>

        <ul>
            <li v-for="restaurant in restaurants" :key="restaurant.id">
                {{ restaurant.name }} - {{ restaurant.discount_percentage }}% off
            </li>
        </ul>
    </div>
</template>

<script>
    import axios from "axios";

    export default {
    data() {
        return {
        searchQuery: "",
        selectedLocation: "",
        selectedDate: "",
        selectedCuisine: [],
        selectedDiscount: null,
        restaurants: []
        };
    },
    methods: {
        async fetchRestaurants() {
        try {
            const response = await axios.get("/api/dining/restaurants", {
            params: {
                search: this.searchQuery,
                location: this.selectedLocation,
                date: this.selectedDate,
                cuisine: this.selectedCuisine,
                discount: this.selectedDiscount,
            }
            });

            this.restaurants = response.data;
        } catch (error) {
            console.error("Error fetching restaurants:", error);
        }
        }
    },
    mounted() {
        this.fetchRestaurants();
    }
    };
</script>

<style scoped>
    input, select {
        display: block;
        margin-bottom: 10px;
    }
</style>
