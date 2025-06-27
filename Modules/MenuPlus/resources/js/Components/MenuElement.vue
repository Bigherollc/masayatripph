<template>
    <div class="flex flex-col gap-4">
        <div class="flex gap-4">
            <div class="w-4/5 flex flex-wrap">
                <InputField
                    v-if="data.type == 'link'"
                    label="URL"
                    class="w-1/2 p-2 text-sm"
                >
                    <InputText
                        v-model="data.url"
                        class="w-full"
                        placeholder="https://"
                    />
                </InputField>
                <InputField
                    label="Navigation Label"
                    class="w-1/2 p-2 text-sm"
                >
                    <InputText
                        v-model="data.label"
                        class="w-full"
                    />
                </InputField>
            
                <InputField
                    label="ID"
                    class="w-1/2 p-2 text-sm"
                >
                    <InputText
                        v-model="data.metadata.id"
                        class="w-full"
                    />
                </InputField>
                <InputField
                    label="Class"
                    class="w-1/2 p-2 text-sm"
                >
                    <InputText
                        v-model="data.metadata.class"
                        class="w-full"
                    />
                </InputField>
            </div>
            <div class="w-1/5 p-2">
                <InputField
                    label="Icon"
                    class="text-sm"
                >
                    <IconSelector
                        v-model="data.metadata.icon"
                    />
                </InputField>
            </div>
        </div>
        <div class="flex flex-col p-2 gap-3">
            <InputField
                label="Target Audience"
                class="text-sm"
            >
                <div class="flex gap-4">
                    <div
                        v-for="item in audiences"
                        class="flex items-center gap-2"
                    >
                        <RadioButton
                            v-model="data.metadata.target_audience"
                            name="audience"
                            :value="item.value"
                        />
                        <label>{{ item.label }}</label>
                    </div>
                </div>
            </InputField>
            <InputField
                v-if="data.metadata.target_audience == 'logged-in-users'"
                label="Target Role"
                class="text-sm"
            >
                <div class="flex flex-col gap-1">
                    <div
                        v-for="role in roles"
                        :key="role.id"
                        class="flex gap-2"
                    >
                        <Checkbox
                            v-model="data.metadata.roles"
                            :name="`role-${role.id}`"
                            :value="`${role.id}`"
                        />
                        <label :for="`role-${role.id}`">{{ role.name }}</label>
                    </div>
                </div>
            </InputField>
        </div>

        <div>
            <Button
                label="Remove"
                size="small"
                icon="pi pi-trash"
                class="!shadow-none bg-transparent !text-red-500 hover:!bg-red-50"
                @click="onRemove"
            />
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeMount, ref, toValue } from "vue";
import _ from "lodash";
import { useMenu } from "../API/useMenu";
import { useRole } from "../API/useRole";

const props = defineProps({
    value: Object,
});
const { removeMenuElement } = useMenu();
const { getRoles } = useRole();
const data = ref(props.value);
const roles = computed(() => useRole().roles);
const audiences = computed(() => [
    { label: "Logged In Users", value: "logged-in-users" },
    { label: "Logged Out Users", value: "logged-out-users" },
    { label: "Everyone", value: "everyone" },
]);

onBeforeMount(() => {
    const metadata = toValue(data).metadata;

    data.value.metadata = _.isEmpty(metadata) ? {} : metadata;
    getRoles();
});

function onRemove() {
    removeMenuElement(props.value);
}
</script>