<template>
  <ExportModal v-model:visible="exportModalVisible" />
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <!-- Date Picker shown only if filter_by is 'custom' -->
    <div v-if="filter_by === 'custom'" class="pr-2">
      <DatePicker
        placeholder="Select date range"
        size="small"
        v-model="dateRange"
        :number-of-months="2"
        selection-mode="range"
      />
    </div>

    <!-- Filter Buttons -->
    <div class="d-flex gap-2 flex-wrap">
      <template v-for="filter in filters" :key="filter.value">
        <Button
          :severity="filter_by === filter.value ? 'info' : 'secondary'"
          @click="selectFilter(filter.value)"
          size="small"
          :label="filter.label"
          :variant="filter_by === filter.value ? '' : 'text'"
          :raised="filter_by === filter.value"
        />
      </template>
      <Button icon="pi pi-download" @click="exportModalVisible = true" severity="secondary" variant="text" />
    </div>
  </div>
</template>
  

<script setup>
  import { ref, computed } from 'vue';
  import { useStore } from 'vuex';
  import ExportModal from './ExportModal.vue'

  const store = useStore();
  const exportModalVisible = ref(false)

  const dateRange = computed({
    get: () => store.state.dateRange,
    set: value => store.commit('SET_STATE', { dateRange: value }),
  });    
  const filter_by = computed({
    get: () => store.state.filter_by,
    set: value => store.commit('SET_STATE', { filter_by: value })
  });
  const filters = computed(() => store.state.filters);

  const selectFilter = (value) => {
    filter_by.value = value
  }
</script>