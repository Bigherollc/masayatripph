<script setup>

import {computed, ref, watch, watchEffect} from "vue";
import PageWidget from "./Partials/PageWidget.vue";
import PageRow from "./Partials/PageRow.vue";
import {VueDraggableNext} from 'vue-draggable-next'
import {ConfirmMessage} from "@/Components/Message/useConfirmMessage.js";
import {usePage} from "@inertiajs/vue3";


const props = defineProps({
    modelValue: Array,
})

const emit = defineEmits(['update:modelValue'])
const widgetList = computed(() => usePage().props.widgets)

// const widgets = computed({
//     set: (val) => {
//         emit('update:modelValue', val);
//     },
//     get: () => props.modelValue,
// });

const widgets = ref([])

const rows = computed({
    set: (val) => {
        emit('update:modelValue', val);
    },
    get: () => props.modelValue,
});


const draggable = VueDraggableNext;

const content = ref(null);
const dragging = ref(false);
const enabled = ref(true);


const removeWidget = (widget, widget_index,row_index,col_index) => {
    ConfirmMessage().confirm(`<b class="text-primary-600">${widget.name}</b> widget will be removed. Continue?`)
        .then(() => {
            rows.value[row_index][col_index]?.widgets.splice(widget_index, 1)
        }).catch(() => {
    })
}
const removeRow = (index) => {
    ConfirmMessage().confirm(`This row widget will be removed. Continue?`)
        .then(() => {
            rows.value.splice(index, 1)
        }).catch(() => {
    })
}
const getSelectedWidget = (id) => {
    return widgetList.value.find(item => item.id === id);
}

const getSectionName = (id, section_id) => {
    const widget = getSelectedWidget(id);
    let section = widget.items;
    if (section.length && section.length > 1 && Array.isArray(section[1])) {
        section = section[1];
    }
    section = section?.find(item => item.id === section_id);
    return section?.title;
}
</script>

<template>
    <div class="space-y-2">
        <div v-if="rows.length" class="flex gap-2">
            <PageWidget  v-model="widgets" :row-model-value="rows"/>
            <PageRow v-model="rows"/>
            <!--      <button class="btn-action"><i class="bi bi-clock-history mr-2"></i>History</button>-->
            <!--      <button class="btn-action"><i class="bi bi-eye mr-2"></i>Live Editor</button>-->
        </div>
        <div class="border rounded p-6">
            <draggable
                :list="rows"
                :disabled="!enabled"
                class="space-y-2 list-group"
                ghost-class="ghost"
                @start="dragging = true"
                @end="dragging = false"
            >
                <transition-group>
                    <div
                        v-for="(row,index) in rows"
                        :key="index"
                        :style="row?.background_color?.code"
                        :class="['rounded hover:border border hover:bg-barnet-primary/10 hover:shadow hover:p-1 group cursor-grab group relative', { '!cursor-grabbing' : dragging }]">
                        <div class="text-right mb-1 hidden group-hover:block absolute right-0 -top-4">
                            <div class="space-x-1 flex">
                              <PageRow edit :model-index="index" v-model="rows"/>
                              <button @click="rows.splice(1,0,row)"
                                        class="bg-white border shadow-lg text-primary-700 h-8 aspect-square rounded-full">
                                    <i class="fa fa-copy" title="Duplicate"></i>
                                </button>
                                <button @click="removeRow(index)"
                                        class="text-red-500 bg-white border shadow-lg h-8 aspect-square rounded-full">
                                    <i class="fa fa-trash" title="Remove"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                         <div v-if="row.title" class="px-2 pt-1 hidden group-hover:flex">
                          <h3 class="text-barnet-accent-5 font-500">{{row.title}}</h3>
                         </div>
                          <div
                              :class="['grid gap-2 p-2  rounded',`grid-cols-${row?.columns?.reduce((total, col) => total + (col.span > 0 ? col.span : 0), 0)}`]"

                          >
                            <div v-for="(item,column_index) in row.columns"
                                 :class="['border border-barnet-accent-7/50 p-2 rounded bg-white hover:bg-primary-600/20',`col-span-${item.span}`]">
                              <div class="space-y-2">
                                <div
                                    v-for="(widget,widget_index) in item.widgets"
                                    :key="widget.name"
                                    :class="['rounded border bg-white p-2 group cursor-grab group relative', { '!cursor-grabbing' : dragging }]">

                                  <div class="flex justify-between">
                                    <div class="flex  gap-2 text-primary-500">
                                      <i class="bi bi-gear-fill "></i>
                                      <h2 class="font-semibold text-sm"> {{ widget.name }} {{
                                          widget.section ? `(${getSectionName(widget.id, widget.section)})` : null
                                        }}</h2>
                                    </div>
                                  </div>
                                  <div v-if="!widget?.main"
                                       :class="['items-center gap-2 text-sm hidden',{'group-hover:flex': !dragging}]">
                                    <PageWidget edit v-model="item.widgets" :widget-index="widget_index"/>
                                    <button @click="rows[index][column_index]?.widgets?.splice(1,0,widget)" class="text-primary-700">
                                      Duplicate
                                    </button>
                                    <button @click="removeWidget(widget,widget_index,index,column_index)" class="text-red-500">
                                      Delete
                                    </button>
                                  </div>
                                </div>
                                <div v-if="row?.columns?.reduce((total, col) => total + (col.span > 0 ? col.span : 0), 0) > 0" class="flex ">
                                  <PageWidget v-model="item.widgets"/>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                </transition-group>
            </draggable>
            <div v-if="!rows.length" class="flex justify-center items-center text-sm space-x-2">
                <span>Add a</span>
                <PageWidget v-model="widgets" :row-model-value="rows"/>
                <span>or</span>
                <PageRow v-model="rows"/>
                <span>to get started.</span>
            </div>
        </div>
    </div>
</template>

<style scoped>
.btn-action {
    @apply border rounded py-1 px-3 text-sm font-medium hover:bg-primary-600 hover:text-white
}

.ghost {
    background: #da0505;
}
</style>
