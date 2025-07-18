<template>
    <Listbox class="z-50" v-model="selectedItem">
        <div class="relative mt-1">
            <ListboxButton
                class="relative italic font-300 text-white bg-transparent w-full cursor-default rounded-lg py-2 pl-3 pr-10 text-left  focus:outline-none focus-visible:border-indigo-500 focus-visible:ring-2 focus-visible:ring-white/75 focus-visible:ring-offset-2 focus-visible:ring-offset-orange-300 text-barnet-sub-title"
            >
                <span class="block truncate">{{ selectedItem }}</span>
                <span
                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2"
                >
            <ChevronDownIcon
                class="h-8 w-8 text-white"
                aria-hidden="true"
            />
          </span>
            </ListboxButton>

            <transition
                leave-active-class="transition duration-100 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <ListboxOptions
                    class="absolute mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black/5 focus:outline-none sm:text-sm"
                >
                    <ListboxOption
                        v-slot="{ active, selected }"
                        v-for="item in items"
                        :key="item?.label"
                        :value="item?.label"
                        as="template"
                    >
                        <li
                            :class="[
                              active ? 'bg-primary-200 text-primary-600' : 'text-gray-900',
                              'relative cursor-default select-none py-2 pl-10 pr-4',
                            ]"
                        >
                                <span
                                    :class="[
                                    selected ? 'font-medium' : 'font-normal',
                                    'block truncate',
                                  ]"
                                >{{ item?.label }}</span
                                >
                            <span
                                v-if="selected"
                                class="absolute inset-y-0 left-0 flex items-center pl-3 text-primary-600"
                            >
                  <CheckIcon class="h-5 w-5" aria-hidden="true"/>
                </span>
                        </li>
                    </ListboxOption>
                </ListboxOptions>
            </transition>
        </div>
    </Listbox>
</template>

<script setup>
import {ref} from 'vue'
import {
    Listbox,
    ListboxButton,
    ListboxOptions,
    ListboxOption,
} from '@headlessui/vue'
import {CheckIcon, ChevronDownIcon} from '@heroicons/vue/20/solid'

const props = defineProps({
    items: Array
})
const selectedItem = ref(props.items[0]?.label)
</script>
