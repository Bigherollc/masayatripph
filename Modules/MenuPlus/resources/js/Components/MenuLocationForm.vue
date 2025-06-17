<template>
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-3">
            <InputField
                label="Name"
                class="text-sm"
            >
                <InputText
                    v-model="data.name"
                    class="w-full"
                    @input="onNameInput"
                />
            </InputField>
            <InputField
                label="Code"
                class="text-sm"
            >
                <InputText
                    v-model="data.code"
                    class="w-full"
                />
            </InputField>
        </div>
        <div>
            <div
                v-if="editing"
                class="flex gap-1"
            >
                <Button
                    label="Update"
                    size="small"
                    :loading="processing"
                    @click="handleUpdate"
                >
                </Button>
                <Button
                    label="Cancel"
                    size="small"
                    class="!shadow-none bg-transparent !text-zinc-700 hover:!bg-primary-50"
                    @click="handleCancel"
                >
                </Button>
            </div>
            <Button
                v-else
                label="Add"
                size="small"
                :loading="processing"
                @click="handleAdd"
            >
            </Button>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, toValue, watch } from "vue";
import { useHelper } from "../API/useHelper";
import { useMenuLocation } from "../API/useMenuLocation";
import InputField from "../Components/InputField.vue";
import InputText from "primevue/inputtext";
import Button from "primevue/button";

const DEFAULT_DATA = {
    name: null,
    code: null,
};
const { slugify } = useHelper();
const {
    createMenuLocation,
    updateMenuLocation,
    clearMenuLocation,
} = useMenuLocation();
const processing = ref(false);
const data = ref({...DEFAULT_DATA});
const menuLocation = computed(() => useMenuLocation().menuLocation);
const editing = computed(() => !!toValue(menuLocation));

watch(editing, nValue => {
    if (nValue) {
        name.value = toValue(role).name;
    }
});

function handleAdd() {
    processing.value = true;
    createMenuLocation(data)
        .then(item => reset())
        .finally(() => processing.value = false);
}

async function handleUpdate() {
    processing.value = true;
    updateMenuLocation(data)
        .then(item => reset())
        .finally(() => processing.value = false);
}

function handleCancel() {
    reset();
}

function onNameInput() {
    data.value.code = slugify(data.value.name);
}

function reset() {
    data.value = {...DEFAULT_DATA};
    clearMenuLocation();
}
</script>
