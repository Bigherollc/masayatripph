<template>
    <Sortable
        ref="manager"
        :list="items"
        item-key="id"
        class="menu-wrapper"
        :options="{
            animation: 150,
            forceFallback: true,
            placeholder: 'sortable-placeholder',
            handle: '.p-accordion-header',
        }"
        @start="onDragStart"
        @end="onDragEnd"
    >
        <template #item="{ element }">
            <div
                :key="`menu-element-${element.id}`"
                :data-id="element.id"
                :data-depth="element.depth"
                :class="`menu-element-wrapper rounded menu-element-depth-${element.depth} ${element.dragging ? 'sortable-placeholder': ''}`"
                @mousemove="onDragMove"
            >
                <Accordion class="menu-element">
                    <AccordionTab>
                        <template #header>
                            <div class="w-full flex justify-between">
                                <div class="flex-grow flex items-center">{{ element.label }}</div>
                                <div class="capitalize flex items-center">
                                    <div class="text-sm font-normal">{{ getTypeName(element) }}</div>
                                </div>
                            </div>
                        </template>
                        
                        <MenuElement :value="element" />
                    </AccordionTab>
                </Accordion>
                <ul class="menu-element-transport"></ul>
            </div>
        </template>
    </Sortable>
</template>

<style>
.sortable-placeholder {
	border: 1px dashed #c3c4c7;
}
</style>

<style lang="scss" scoped>
$depths: 5;

@for $i from 0 through $depths {
    .menu-element-depth-#{$i} {
        margin-left: (30px * $i);

        @for $j from 0 through $depths {
            & .menu-element-transport .menu-element-depth-#{$j} {
                margin-left: (30px * ($j - $i));
            }
        }
    }
}
</style>

<script setup>
import { computed, onBeforeMount, ref, toValue } from "vue";
import $ from "jquery";
import { Sortable } from "sortablejs-vue3";
import { useMenu } from "../API/useMenu";

const {
    updateMenuElementDepth,
    updateMenuElementDragMode,
    sortMenuElements,
} = useMenu();
let depthPerLevel = 30;
let initialClientX;
let dragging = false;
let activeui;
const manager = ref();
const items = computed(() => useMenu().elements);

onBeforeMount(() => {
    $.fn.extend({
        depth: function () {
            const e = $(this);
            let margin = e.css("margin-left");

            return pxToDepth(margin && -1 != margin.indexOf("px") ? margin.slice(0, -2) : 0);
        },
        updateDepth: function (current, prev) {
            const e = $(this);
            const id = e.attr("data-id");

            prev = prev || e.depth();

            if (current < 0) current = 0;
            if (prev < 0) prev = 0;

            updateMenuElementDepth(id, current);

            return e.attr("data-depth", current);
        }
    });
});

function getTypeName(item) {
    if (item.type == "link") {
        return "Custom Link";
    } else if (item.type == "page") {
        return `${item.title} Page`;
    } else if (item.type == "post") {
        return `${item.title} Post`;
    }
}

function onDragStart(ui) {
    const id = $(ui.item).attr("data-id");

    updateMenuElementDragMode(id, true);

    activeui = ui;
    initialClientX = ui.originalEvent.clientX;

    $(ui.item).addClass("sortable-placeholder").find(".menu-element").css("opacity", 0);
    $(ui.clone).css("opacity", 1);

    const originalDepth = $(ui.item).depth();

    updateCurrentDepth(ui, originalDepth);

    let transport = $(ui.item).children(".menu-element-transport");
    let children = $();
    let next = $(ui.item).next();

    do {
        if (next.depth() > originalDepth) {
            children = children.add(next);
            next = next.next();
        } else {
            next = null;
        }
    } while (next && next.length > 0);

    transport.append(children);

    dragging = true;
}

function onDragMove(ev) {
    if (dragging) {
        const parent = $(ev.target).parents(".menu-element-wrapper");
        const origin = parent.parent().offset().left;
        let distance;
        let maxDepth = 0;

        if (initialClientX > ev.clientX) {
            distance = ev.clientX - origin - (initialClientX - ev.clientX);
        } else {
            distance = ev.clientX - initialClientX;
        }

        let depth = pxToDepth(distance);
        
        if (parent.prev().length > 0) {
            maxDepth = parseInt(parent.prev().attr("data-depth")) + 1;
        }

        if (depth > maxDepth) {
            depth = maxDepth;
        }

        updateCurrentDepth(activeui, depth);
    }
}

function onDragEnd(ui) {
    const sortable = toValue(manager).sortable;
    const id = $(ui.item).attr("data-id");

    updateMenuElementDragMode(id, false);

    activeui = ui;
    dragging = false;

    let transport = $(ui.item).children(".menu-element-transport");
    
    $(ui.item).after(transport.children());
    $(ui.item).removeClass("sortable-placeholder").find(".menu-element").css("opacity", 1);

    sortMenuElements(sortable.toArray());
}

function updateCurrentDepth(ui, depth) {
    let originalDepth = $(ui.item).depth();
    let transport = $(ui.item).children(".menu-element-transport");

    if (depth > originalDepth) {
        transport.children().each(function () {
            const e = $(this);
            const currentDepth = parseInt(e.attr("data-depth"));

            e.updateDepth(currentDepth + (depth - originalDepth), currentDepth);
        });
    } else if (depth < originalDepth) {
        transport.children().each(function () {
            const e = $(this);
            const currentDepth = parseInt(e.attr("data-depth"));

            e.updateDepth(currentDepth - (originalDepth - depth), currentDepth);
        });
    }

    $(ui.item).updateDepth(depth);
}

function pxToDepth(px) {
    return Math.floor(px / depthPerLevel);
}
</script>