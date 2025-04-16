<template>
  <Dialog
    v-model:visible="localVisible"
    @update:visible="emit('update:visible', $event)"
    header="Export Financial Report"
    :style="{ width: '30rem' }"
    modal
    class="p-fluid"
  >
    <div class="grid">
      <!-- Report Type -->
      <div class="col-12 md:col-6">
        <Dropdown
          v-model="reportType"
          :options="reportOptions"
          optionLabel="label"
          optionValue="value"
          placeholder="Select Report Type"
          class="w-full"
        />
      </div>

      <!-- Granularity -->
      <div class="col-12 md:col-6">
        <Dropdown
          v-model="granularity"
          :options="granularityOptions"
          optionLabel="label"
          optionValue="value"
          placeholder="Granularity"
          class="w-full"
        />
      </div>

      <!-- Date Range -->
      <div class="col-12">
        <Calendar
          v-model="exportDateRange"
          selectionMode="range"
          showIcon
          class="w-full"
          :view="calendarView"
          :dateFormat="calendarDateFormat"
          :placeholder="calendarPlaceholder"
          :maxDate="maxSelectableDate"
        />
      </div>

      <!-- Export Button -->
      <div class="col-12 flex justify-content-end">
        <Button
          label="Export"
          icon="pi pi-chevron-down"
          @click="toggleExportMenu"
          class="p-button-info"
          :disabled="!canExport"
        />
        <Menu ref="exportMenu" :model="exportItems" :popup="true" />
      </div>
      <div class="col-12 flex justify-content-end">
        <small v-if="!canExport" class="text-danger">
          Please select a valid {{ granularity }} range before exporting.
        </small>
      </div>
    </div>
  </Dialog>
</template>

<script setup>
  import { ref, computed, watch } from 'vue'
  import { useStore } from 'vuex'

  // PrimeVue Components
  import Dialog from 'primevue/dialog'
  import Dropdown from 'primevue/dropdown'
  import Calendar from 'primevue/calendar'
  import Menu from 'primevue/menu'

  // Vuex
  const store = useStore();

  // Visibility for dialog (can be toggled externally too)
  const props = defineProps({
    visible: Boolean
  });
  const emit = defineEmits(['update:visible']);

  const today = new Date()

  // Proxy the prop into a writable ref
  const localVisible = computed({
    get: () => props.visible,
    set: (val) => emit('update:visible', val)
  });

  // Vuex state bindings
  const reportType = computed({
    get: () => store.state.reportType,
    set: value => store.commit('SET_STATE', { reportType: value })
  })

  const granularity = computed({
    get: () => store.state.granularity,
    set: value => store.commit('SET_STATE', { granularity: value })
  })

  const calendarPlaceholder = computed(() => {
    switch (granularity.value) {
      case 'monthly':
        return 'Select month'
      case 'yearly':
        return 'Select year'
      default:
        return 'Select date range'
    }
  })

  const calendarView = computed(() => {
    if (granularity.value === 'monthly') return 'month'
    if (granularity.value === 'yearly') return 'year'
    return 'date' // daily (default)
  })

  const calendarDateFormat = computed(() => {
    if (granularity.value === 'monthly') return 'MM yy'
    if (granularity.value === 'yearly') return 'yy'
    return 'yy-mm-dd'
  })

  const exportDateRange = computed({
    get: () => store.state.exportDateRange,
    set: value => store.commit('SET_STATE', { exportDateRange: value })
  })

  const maxSelectableDate = computed(() => {
    if (granularity.value === 'monthly') {
      // Lock to the end of the current month
      return new Date(today.getFullYear(), today.getMonth() + 1, 0)
    }

    if (granularity.value === 'yearly') {
      // Lock to December 31st of current year
      return new Date(today.getFullYear(), 11, 31)
    }

    // Default: no restriction (daily)
    return today
  })

  const canExport = computed(() => {
    const range = exportDateRange.value

    // Needs at least one date
    if (!range || range.length === 0 || !range[0]) return false

    const [start, end] = range

    // If only one date is selected → wait for the second
    if (!end) return false

    const now = new Date()

    if (granularity.value === 'daily') {
      return start <= now && end <= now
    }

    if (granularity.value === 'monthly') {
      const startYear = start.getFullYear()
      const endYear = end.getFullYear()
      const startMonth = start.getMonth()
      const endMonth = end.getMonth()
      const nowYear = now.getFullYear()
      const nowMonth = now.getMonth()

      const isStartValid = startYear < nowYear || (startYear === nowYear && startMonth <= nowMonth)
      const isEndValid = endYear < nowYear || (endYear === nowYear && endMonth <= nowMonth)

      return isStartValid && isEndValid
    }

    if (granularity.value === 'yearly') {
      const startYear = start.getFullYear()
      const endYear = end.getFullYear()
      const nowYear = now.getFullYear()

      return startYear <= nowYear && endYear <= nowYear
    }

    return false
  })

  // Export menu
  const exportMenu = ref()
  const toggleExportMenu = (event) => {
    exportMenu.value.toggle(event)
  }

  const exportItems = [
    {
      label: 'Export Excel',
      icon: 'pi pi-file-excel',
      command: () => {
        store.dispatch('exportFile', 'excel')
        emit('update:visible', false)
      }
    },
    {
      label: 'Export CSV',
      icon: 'pi pi-file',
      command: () => {
        store.dispatch('exportFile', 'csv')
        emit('update:visible', false)
      }
    }
  ]

  // Dropdown options
  const reportOptions = [
    { label: 'Booking Financial Report', value: 'booking' },
    { label: 'Masaya Financial Report', value: 'masaya' }
  ]

  const granularityOptions = [
    { label: 'Daily', value: 'daily' },
    { label: 'Monthly', value: 'monthly' },
    { label: 'Yearly', value: 'yearly' }
  ]

  watch(() => props.visible, (newVal) => {
      if (!newVal) {
        exportDateRange.value = []
      }
    }
  )

  watch(granularity, () => {
    store.commit('SET_STATE', { exportDateRange: [] })
  })
</script>
