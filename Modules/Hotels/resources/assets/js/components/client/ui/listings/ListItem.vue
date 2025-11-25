<template>
  <div class="col-md-4 col-xl-4 p-1">
    <div class="trend-item rounded border overflow-hidden box-shadow">
      <a :href="generateHotelUrl(hotel)">
        <div class="trend-image position-relative">
          <div class="card-bg-img" :style="{ backgroundImage: `url(${encodeURI(hotel.image)})` }"></div>
          <div class="color-overlay"></div>
        </div>
      </a>
      <div class="trend-content p-3 position-relative">
        <div class="d-flex flex-column">
          <small class="theme text-truncate"> {{ getLocalizedCity(hotel.city) }}, {{ getLocalizedCountry(hotel.country) }}</small>
          <a :href="generateHotelUrl(hotel)" class="text-truncate w-100 fs-5 fw-bold">{{ getLocalizedHotelName(hotel.name) }}</a>
        </div>
        <div class="tooltip-main d-flex align-items-center mb-1">
          <div class="rating">
            <span v-for="star in 5" :key="star" class="fa fa-star" :class="{ 'checked': star <= hotel.starRating }"></span>
          </div>
          <div class="tooltip-content-auto border">{{ getStarRatingText(hotel.starRating) }}</div>
        </div>
        <div class="d-flex flex-column gap-1">
          <small class="mt-3" style="font-size: 12px">{{ props.translations.from || 'From' }}</small>
          <div class="tooltip-main d-flex flex-column gap-1">
            <div class="fs-6 lh-1 fw-bold theme">{{ hotel.room.converted_price }} / {{ hotel.room.masayaPoints }}{{ props.translations.pts || 'pts' }}</div>
          </div>
          <small class="" style="font-size: 12px">{{ props.translations.per_night || 'Per Night' }}</small>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { defineProps } from 'vue';
  import useState from '../../../../store/useState';

  const props = defineProps({
    hotel: {
      type: Object,
      required: true,
    },
    translations: {
      type: Object,
      default: () => ({})
    }
  });

  const {
    destination,
    dates,
    adults,
    childrens,
    rooms,
  } = useState();

  // Helper function for star rating text
  const getStarRatingText = (rating) => {
    const template = props.translations.star_property || ':rating-star property.';
    return template.replace(':rating', rating);
  };

  // Helper function for localized country names
  const getLocalizedCountry = (country) => {
    if (!country || !props.translations) return country;
    
    const countryKey = country.toLowerCase().replace(/\s+/g, '_');
    return props.translations[countryKey] || country;
  };

  // Helper function for localized city names
  const getLocalizedCity = (city) => {
    if (!city || !props.translations) return city;
    
    const cityKey = city.toLowerCase().replace(/\s+/g, '_');
    return props.translations[cityKey] || city;
  };

  // Helper function for localized hotel names
  const getLocalizedHotelName = (hotelName) => {
    if (!hotelName || !props.translations) return hotelName;
    
    const hotelKey = hotelName.toLowerCase()
      .replace(/\s+/g, '_')
      .replace(/&/g, '')
      .replace(/[^a-z0-9_]/g, '');
    return props.translations[hotelKey] || hotelName;
  };

  // Helper function for hotel URLs
  const generateHotelUrl = (hotel) => `/hotels/${hotel.id}?destination=${encodeURIComponent(destination.value)}
    &startDate=${dates.value.length > 1 ? formatDate(dates.value[0]) : ''}
    &endDate=${dates.value.length === 2 ? formatDate(dates.value[1]) : ''}
    &adults=${adults.value}&children=${childrens.value}&rooms=${rooms.value}`;

  const formatDate = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0);
    return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as YYYY-MM-DD
  };
</script>
