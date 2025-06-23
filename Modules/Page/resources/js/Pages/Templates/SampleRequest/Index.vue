<script setup>
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import {computed, ref} from "vue";
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import {Head, usePage} from "@inertiajs/vue3";

const pageHeader = {
  title: "Sample Request",
  description: "<p>This should be a statement about why Barnet offeres samples, how they are good, how much you get and what to do with them.</p> " +
      "<p>International Customers: Some products are not available in all regions.</p>" +
      "<p>NOTE: Barnet agrees to offers samples for use in cosmetic and personal care formulations. We do not provide our ingredients for use in ingestible, injectables, or encapsulations. Barnet is pelased to offer samples for research and development purposed only and are happy to provide.  </p>"
}

const find = ref({
  product: null,
  formula: null,
})

const isEdit = ref(false)

const formulas = computed(()=>usePage().props.formulas);
const products = computed(()=>usePage().props.products);

const selected_products = [
  {label: 'Product Name', icon: '/assets/icons/ico_sample.svg'},
  {label: 'Product Name', icon: '/assets/icons/ico_sample.svg'},
  {label: 'Product Name', icon: '/assets/icons/ico_sample.svg'},
  {label: 'Product Name', icon: '/assets/icons/ico_sample.svg'},
  {label: 'Product Name', icon: '/assets/icons/ico_sample.svg'},
]

</script>

<template>
  <Head title="Sample Request" />
  <BarnetLayout>
    <div class="grid grid-cols-3 relative bg-barnet-accent-6">
      <div class="min-w-[18rem] max-w-[24rem] hidden lg:block p-10">
        <section class="space-y-6 text-white font-100">
          <h2 class="text-barnet-header leading-6 uppercase font-200"> {{ pageHeader.title }}</h2>
          <div class="text-barnet-description leading-5  tracking-tight italic space-y-4"
               v-html="pageHeader.description"></div>
        </section>
      </div>
      <div class="flex-grow  py-10 font-100">
        <div :class="{'bg-barnet-primary shadow-lg  p-6 ': !isEdit}" class="text-white">
          <div class="flex justify-between items-center">
            <div>
              <p class="leading-5 text-barnet-title tracking-tight italic">
                Ship To:
              </p>
              <p v-if="isEdit" class="leading-5 text-barnet-sm tracking-tight italic">
                All fields are required to complete your request.
              </p>
            </div>
            <BarnetButton v-if="!isEdit" @click="isEdit = !isEdit">Edit</BarnetButton>
          </div>
          <div v-if="!isEdit" class="space-y-4 mt-8">
           <div>
             <p class="text-barnet-description leading-5  tracking-tight italic">
               Mark James
             </p>
             <p class="text-barnet-description leading-5  tracking-tight italic">
               mjames@companyname.com
             </p>
             <p class="text-barnet-description leading-5  tracking-tight italic">
               W: 223-342-1515
             </p>
             <p class="text-barnet-description leading-5  tracking-tight italic">
               M: 234-232-2151
             </p>
           </div>
            <div>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                CompanyName:
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                342 West Gillford St.
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                Suite 2231
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                Boston, MA 43562
              </p>
            </div>
          </div>
          <div v-else class="space-y-12 mt-8">
            <div class="space-y-4">
              <input value="Mark" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              <input value="James" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              <input value="mjames@companyname.com" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
            </div>
            <div class="space-y-4">
              <p class="text-barnet-title leading-5  tracking-tight italic">
                CompanyName:
              </p>
              <input value="Company Name" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              <input value="342 West Gillford St." type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              <input value="Suite 2231" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              <input value="United States" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              <div class="grid grid-cols-2 gap-x-4">
                <input value="MA" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
                <input value="43562" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
              </div>
              <input value="223-342-1515" type="text" class="w-full rounded border border-barnet-accent-7 focus:outline-0 bg-transparent" placeholder="Select Product">
            </div>
          </div>
        </div>
        <div class="text-white mt-10 space-y-2">
         <div>
           <p class="leading-5  tracking-tight italic text-barnet-title">
             Additional Notes:
           </p>
           <p class="text-barnet-description leading-5  tracking-tight italic">
             Any special requests such as multiple samples of an item can be added in the notes area below.
           </p>
         </div>
          <textarea rows="4" class="w-full rounded bg-transparent border border-barnet-primary focus:outline-0 ">

          </textarea>
          <BarnetButton class="bg-white text-barnet-primary italic font-200 px-8" dark>Submit Request</BarnetButton>
        </div>
      </div>
      <div class="flex-grow bg-white ml-10 py-10 px-6 text-barnet-accent-1 space-y-12">
       <div>
         <p class="text-barnet-title leading-5  tracking-tight italic">
           Selected Samples (5)
         </p>
         <hr class="w-full border-t my-2 border-barnet-accent-7">
         <div class="mt-6">
           <ul class="space-y-3">
             <template v-for="item in selected_products" >
               <li class="flex group items-center justify-between cursor-pointer">
                <div class="flex space-x-4  items-center ">
                  <img :src="item.icon" class="w-6 h-6 object-cover" :alt="item.title">
                  <p class="text-barnet-title leading-5 tracking-tight italic">
                    {{item.label}}
                  </p>
                </div>
                 <div class="hidden group-hover:block" >
                   <i class="bi bi-x text-xl"></i>
                 </div>
               </li>
               <hr class="w-full">
             </template>
           </ul>
         </div>
       </div>
        <div class="space-y-2">
          <p class="text-barnet-title leading-5  tracking-tight italic">
            Quick Find
          </p>
          <BaseSelect
              searchable
              placeholder="Select Product"
              item-value="value"
              item-label="label"
              custom-class="!mb-0 !pb-0"
              :items="products"
              v-model="find.product"
             />

          <BaseSelect
              searchable
              placeholder="Select Formula"
              item-value="value"
              item-label="label"
              custom-class="!mb-0 !pb-0"
              :items="formulas"
              v-model="find.formula"
             />

        </div>
      </div>
    </div>
  </BarnetLayout>
</template>

<style scoped>

</style>
