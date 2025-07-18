<template>

  <div class="grid gap-2 h-20" :class="`grid-cols-${totalColumns}`">
    <div
        v-for="(column, index) in visibleColumns"
        :key="index"
        :class="[
        ' bg-white border border-gray-300 p-2 item-center',
        column.highlighted ? '!bg-blue-300' : '',
        `col-span-${column.span}`,
      ]"
        @mousedown="startSelection(column.originalIndex)"
        @mousemove="dragSelection(column.originalIndex)"
        @mouseup="endSelection"
    >
      <div class="h-full flex justify-center items-center">
        Column {{ index + 1 }}
      </div>
    </div>
  </div>
</template>

<script setup>
import {ref, computed, onMounted, watch} from 'vue';

const props = defineProps({
  gridColumns: Number,
  modelValue: Object,
})

const emit = defineEmits(['update:modelValue']);

const internalValue = computed({
  set: (val) => {
    emit('update:modelValue', val);
  },
  get: () => props.modelValue,
});


const columns = ref([]);

let isSelecting = false;
let startIndex = null;

const totalColumns = computed(() => columns.value.reduce((total, col) => total + (col.span > 0 ? col.span : 0), 0));

onMounted(() => {
  loadColumns()
})

watch(() => props.gridColumns, () => {
  loadColumns()
})
watch(() => columns.value, () => {
  internalValue.value = columns.value.filter(col => col.span > 0).map(col => ({span: col.span, widgets: []}));
}, {deep: true})


const loadColumns = () => {
  columns.value = [];
  for (let i = 0; i < props.gridColumns; i++) {
    columns.value.push(
        {span: 1, highlighted: false, originalIndex: i}
    )
  }

}
const startSelection = (index) => {
  isSelecting = false;
  isSelecting = true;
  startIndex = index;
  resetHighlights();
  highlightRange(startIndex, index);
};

const dragSelection = (index) => {
  if (!isSelecting) return;
  resetHighlights();
  highlightRange(startIndex, index);
};

const endSelection = () => {
  if (!isSelecting) return;
  isSelecting = false;
  if (startIndex === getHighlightedRange().end) {
    resetHighlights();
    return;
  }
  ;
  mergeColumns(startIndex, getHighlightedRange().end);
};

const resetHighlights = () => {
  columns.value.forEach((col) => (col.highlighted = false));
};

const highlightRange = (start, end) => {
  const [min, max] = [Math.min(start, end), Math.max(start, end)];
  for (let i = min; i <= max; i++) {
    columns.value[i].highlighted = true;
  }
};

const getHighlightedRange = () => {
  let start = null;
  let end = null;
  columns.value.forEach((col, index) => {
    if (col.highlighted) {
      if (start === null) start = index;
      end = index;
    }
  });
  return {start, end};
};

const mergeColumns = (start, end) => {
  const span = end - start + 1;
  columns.value[start].span = span;
  for (let i = start + 1; i <= end; i++) {
    columns.value[i].span = 0; // mark merged columns
  }
  resetHighlights();
};

const visibleColumns = computed(() => {
  return columns.value.filter(col => col.span > 0);
});
</script>

<style scoped>
.grid {
  display: grid;
}
</style>
