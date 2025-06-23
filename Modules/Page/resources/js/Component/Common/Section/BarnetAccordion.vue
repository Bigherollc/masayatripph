<script setup>
import {Disclosure, DisclosureButton, DisclosurePanel} from '@headlessui/vue'
import {MinusSmallIcon, PlusSmallIcon} from '@heroicons/vue/24/outline'
import BarnetCheckbox from "../Form/BarnetCheckbox.vue";
import {computed} from "vue";

const props = defineProps({
  items: Array,
  dark: Boolean,
  modelValue: Object,
})

const internalValue = computed({
  set: (val) => {
    emit('update:modelValue', val);
  },
  get: () => props.modelValue,
});
const isOpen = (accordion) => {
  if (internalValue.value) {
    const ids = accordion?.items?.map(item => item?.id?.toString());
    return ids.some(id => internalValue.value['filter'].includes(id));
  }
  return false;
}
</script>

<template>
  <section>
    <template v-for="accordion in items" :key="accordion.label">
      <div class="mx-auto max-w-4xl divide-y divide-gray-900/10 ">
        <dl class="space-y-6 divide-y divide-gray-900/10">

          <Disclosure as="div" class="pt-6" v-slot="{ open }" :defaultOpen="isOpen(accordion)">
            <dt>
              <DisclosureButton
                  class="flex w-full  items-center text-left text-barnet-accent-4">
                <span class="text-barnet-medium font-300 leading-5 uppercase">{{ accordion.label }}</span>
                <span class="ml-8 flex h-7 items-center">
                                  <PlusSmallIcon v-if="!open" class="h-6 w-6" aria-hidden="true"/>
                                  <MinusSmallIcon v-else class="h-6 w-6" aria-hidden="true"/>
                            </span>
              </DisclosureButton>
            </dt>
            <DisclosurePanel as="dd" class="mt-6 ">
              <div class="max-h-[15rem]  overflow-y-auto w-full accordion">
                <div class="item_direction pl-4">
                  <template v-for="item in accordion.items" :key="item.label">
                    <BarnetCheckbox v-model="internalValue['filter']" :dark="dark" :item="item"/>
                  </template>
                </div>
              </div>
            </DisclosurePanel>
          </Disclosure>
        </dl>
      </div>
    </template>
  </section>
</template>

<style scoped>
.accordion {
  direction: rtl;
}

.item_direction {
  direction: ltr;
}


/*SCROLL*/
/* width */
.accordion::-webkit-scrollbar {
  width: 4px;
  height: 5px;
}

/* Track */
.accordion::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px #fbfbfc;
  border-radius: 8px;
}

/* Handle */
.accordion::-webkit-scrollbar-thumb {
  background: rgba(14, 113, 96, 1);
  border-radius: 5px;
}

/* Handle on hover */
.accordion::-webkit-scrollbar-thumb:hover {
  background: rgba(14, 113, 96, 0.9);
}

/*END SCROLL*/

</style>
