<template>
    <div class="relative flex flex-col justify-center gap-4">
        <div v-if="modelValue || preview" class="absolute top-0 right-0 z-10">
            <Button
                icon="pi pi-trash"
                size="small"
                class="rounded -mt-2 !py-1 !shadow-none bg-transparent !text-red-500 hover:!bg-red-50"
                @click="onClear"
            >
            </Button>
        </div>
        <div v-if="type == 'icon'" class="flex justify-center">
            <font-awesome-icon
                v-if="modelValue && typeof modelValue === 'object'"
                :icon="[modelValue.prefix, modelValue.iconName]"
                class="text-6xl"
            >
            </font-awesome-icon>
            <div v-else class="text-6xl">
                &nbsp;
            </div>
        </div>
        <div v-else class="flex justify-center">
            <Image
                :src="preview"
                imageClass="w-14 h-14"
            >
            </Image>
        </div>
        <div class="flex flex-col gap-1">
            <input
                ref="iFileSelector"
                type="file"
                accept="image/*"
                class="hidden"
                @change="onSelectFile"
            />
            <Button
                label="Select"
                size="small"
                class="rounded !py-1"
                @click="toggle"
            >
            </Button>
            <Button
                label="Upload"
                size="small"
                class="rounded !py-1"
                @click="onUpload"
            >
            </Button>
        </div>
        <OverlayPanel
            ref="opIcons"
            class="w-1/4 h-96 overflow-auto"
        >
            <div class="flex flex-wrap gap-3">
                <div
                    v-for="icon in icons"
                    v-ripple
                    class="p-ripple cursor-pointer w-10 flex justify-center"
                    @click="onSelect(icon)"
                >
                    <font-awesome-icon
                        :icon="[icon.prefix, icon.iconName]"
                        class="text-3xl"
                    >
                    </font-awesome-icon>
                </div>
            </div>
            <VirtualScroller
                v-if="false"
                :items="items"
                :itemSize="50"
                :loading="loading"
                lazy
                class="w-full h-full"
                @lazy-load="onLazyLoad"
            >
                <template #item="{ item, optioins }">
                    <div
                        v-ripple
                        class="p-ripple cursor-pointer w-10 flex justify-center"
                        @click="handleSelect(icon)"
                    >
                        <font-awesome-icon
                            :icon="[item.prefix, item.iconName]"
                            class="text-3xl"
                        >
                        </font-awesome-icon>
                    </div>
                </template>
            </VirtualScroller>
        </OverlayPanel>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, toValue } from "vue";
import { fas } from "@fortawesome/free-solid-svg-icons";

const props = defineProps({
    modelValue: {
        type: [Object, String],
        default: { prefix: "fas", iconName: "cube" },
    },
});
const emit = defineEmits([
    "update:modelValue",
]);

const loading = ref(false);
const opIcons = ref(null);
const iFileSelector = ref(null);
const selectedFile = ref(null);
const preview = ref(null);
const icon = ref(null);
const items = ref([]);
const type = ref("icon");
const icons = computed(() => {
    return Object
        .values(fas)
        .reduce((acc, value) => {
            if (!acc.includes(value)) {
                acc.push({
                    prefix: value.prefix,
                    iconName: value.iconName,
                });
            }

            return acc;
        }, []);
});

onMounted(() => {
    if (typeof props.modelValue === "string" && props.modelValue) {
        preview.value = props.modelValue;
        type.value = "custom";
    } else {
        icon.value = props.modelValue;
        type.value = "icon";
    }
    
    emit("update:modelValue", icon.value);
});

function onLazyLoad(ev) {
    loading.value = true;

    const { first, last } = ev;
    const nItems = [...toValue(items)];

    for (let i = first; i < last; i++) {
        nItems[i] = toValue(icons[i]);
    }

    items.value = nItems;
    loading.value = false;
}

function onSelect(item) {
    icon.value = item;
    type.value = "icon";
    opIcons.value.hide();
    emit("update:modelValue", item);
}

function onClear() {
    preview.value = null;
    type.value = "icon";
    emit("update:modelValue", null);
}

function onUpload() {
    toValue(iFileSelector).value = null;
    toValue(iFileSelector).click();
}

function onSelectFile(ev) {
    const { target } = ev;
    const { files } = target;
    const file = files[0];
    const reader = new FileReader();

    reader.addEventListener("load", () => {
        preview.value = reader.result;
        type.value = "custom";
        emit("update:modelValue", file);
    });

    reader.readAsDataURL(file);
    selectedFile.value = file;
}

function toggle(ev) {
    opIcons.value.toggle(ev);
}
</script>