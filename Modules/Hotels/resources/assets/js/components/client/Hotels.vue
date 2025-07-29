<template>
  <div>
    <Search :translations="props.translations" />

    <div class="row container mx-auto py-4" style="z-index: 1">
      <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3">
        <Filter :translations="props.translations" :current-language="props.currentLanguage" />
      </div>

      <!-- Loading State -->
      <div class="col-sm-12 col-lg-9 p-2" v-if="loading">
        <div class="w-100 h-100 d-flex justify-content-center mt-5">
          <div class="d-flex flex-column text-center align-items-center">
            <div class="spinner-border theme" role="status" style="width: 3rem; height: 3rem">
              <span class="visually-hidden">{{ props.translations.loading || 'Loading...' }}</span>
            </div>
            <div class="fs-5 lh-1 theme my-3">{{ props.translations.searching_hotels_please_wait || 'Searching hotels, please wait ....' }}</div>
          </div>
        </div>
      </div>

      <div class="col-sm-12 col-lg-9 p-2" v-else>
        <Listings :translations="props.translations" />
      </div>
    </div>
  </div>
</template>

<script setup>
  import { onMounted, defineProps } from 'vue';
  import Search from './ui/search';
  import Filter from './ui/filter';
  import Listings from './ui/listings';
  import useState from '../../store/useState';
  import { useStore } from 'vuex';

  const store = useStore();

  const props = defineProps({
    destination: {
      type: String
    },
    dates: {
      type: Array,
    },
    adults: {
      type: Number
    },
    children: {
      type: Number
    },
    rooms: {
      type: Number
    },
    currentLanguage: {
      type: String,
      default: 'en'
    },
    translations: {
      type: Object,
      default: () => ({})
    },
  });

  const {
    loading,
    searchHotels
  } = useState();

  onMounted(() => {
    const mapping = {
      destination: 'destination',
      dates: 'dates',
      adults: 'adults',
      children: 'childrens',
      rooms: 'rooms',
    };

    Object.entries(mapping).forEach(([propKey, storeKey]) => {
      let value = props[propKey];

      if (value !== undefined && value !== null && value !== '') {
        // Convert date strings into Date objects if propKey is `dates`
        if (propKey === 'dates' && Array.isArray(value)) {
          value = value.map(date => new Date(date));
        }

        // Convert numeric string values
        if (['adults', 'children', 'rooms'].includes(propKey)) {
          value = Number(value);
        }

        store.commit('client/SET_STATE', {
          filters: {
            ...store.state.client.filters,
            [storeKey]: value
          }
        });
      }
    });

    searchHotels();
  });
</script>
