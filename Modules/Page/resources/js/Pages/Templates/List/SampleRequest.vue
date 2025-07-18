<script setup>
import {computed, onMounted, ref, watch} from "vue";
import {Head, router, useForm, usePage} from '@inertiajs/vue3'
import BaseSelect from "@/Components/Forms/BaseSelect.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import BarnetSelect from "../../../Component/Common/Form/BarnetSelect.vue";
import {useCrud} from "@/Composables/useCrud.js";

const page = computed(() => usePage().props.page)
const formulas = ref([])
const products = ref([])
const countries = ref([])
const user = computed(() => usePage().props.auth?.user)
const sample_cart = computed(() => usePage().props.sample_cart);

const {submitForm} = useCrud()

const form = useForm({
  first_name: user.value.first_name ?? null,
  last_name: user.value.last_name ?? null,
  email: user.value.email ?? null,
  phone_optional: user.value.work_phone ?? null,
  phone: user.value.mobile_phone ?? null,
  job_title: user.value.job_title ?? null,
  note: user.value.note ?? null,
  company_name: user.value?.company?.name ?? null,
  address: user.value?.company?.address ?? null,
  address_line_2: user.value?.company?.address_line_2 ?? null,
  province: user.value?.company?.state ?? null,
  postal_code: user.value?.company?.postal_code ?? null,
  city: user.value?.company?.city ?? null,
  country: user.value?.company?.country ?? null,
  sample_info: user.value?.sample_info ?? null,
})


const defaultPageHeader = {
  text: "SAMPLE REQUEST",
  description: "Barnet supplies ingredients for use in formulations for the cosmetics and personal care industries. We are pleased to provide samples for research and development purposes for topical applications only. Our ingredients may not be used for ingestibles, injectables or encapsulations.\n" +
      "\n" +
      "Please review your mailing address before submitting\n" +
      "\n" +
      "International Customers: Some products are not available in all regions."
}
const pageHeader = computed(() => {
  if (page.value.title) {
    return {
      text: page.value.title,
      description: page.value.short_description
    }
  }
})

const pageStyle = computed(() => {
  if (page.value?.bg_image_url) {
    return {
      backgroundImage: `url(${page.value.bg_image_url})`,
      backgroundRepeat: 'no-repeat',
      backgroundSize: 'cover'
    };
  }
  return page.value?.bg_color
})

const isEdit = ref(false)
const find = ref({
  product: null,
  formula: null,
})
const selectedSamples = ref([])

watch(() => find.value.product, (val) => {
  if (val) {
    const selectedProduct = getSampleData('product', val)
    handleSubmitSampleCart({type: 'product', ...selectedProduct})
  }
});

watch(() => find.value.formula, (val) => {
  if (val) {
    const selectedFormula = getSampleData('formula', val)
    handleSubmitSampleCart({type: 'formula', ...selectedFormula})
  }

});

const getSampleData = (type, id) => {
  if (type === 'product') {
    return products.value.find(item => item.value == id);
  }
  if (type === 'formula') {
    return formulas.value.find(item => item.value == id);
  }
}

const handleSubmitSampleCart = async (data) => {
  if (!selectedSamples.value.some(item => item.value == data.value && item.type == data.type)) {
    selectedSamples.value.push(data);
    if (!user.value) {
      localStorage.setItem('selectedSamples', JSON.stringify(selectedSamples.value));
    }
    // try {
    //   await axios.post('/sample-cart', data);
    // } catch (error) {
    //   selectedSamples.value = selectedSamples.value.filter(item => !(item.value === data.value && item.type === data.type));
    //   if (!user.value) {
    //     localStorage.setItem('selectedSamples', JSON.stringify(selectedSamples.value));
    //   }
    // }
  }
};

const handleRemoveToCart = (item, index) => {
  selectedSamples.value.splice(index, 1);
  // if (item.id) {
  //   axios.delete(`/sample-cart/${item.id}`);
  // }
  if (!user.value) {
    localStorage.setItem('selectedSamples', JSON.stringify(selectedSamples.value));
  }
}

const handleSubmitRequest = () => {
  form.sample_info = selectedSamples.value.map(item => item.label)
  submitForm(form, 'sample-request.list.store', null,true,true)
  //isEdit.value = false;
}

const getData = () => {
  axios.get('/sample-request-data')
      .then(res => {
        countries.value = res.data?.countries;
        formulas.value = res.data?.formulas;
        products.value = res.data?.products;
      })
}

onMounted(async () => {
  getData();
  if (user.value) {
    await sample_cart.value.some((item) => {
      let type = item.sample_type === "Modules\\Product\\Models\\Product" ? 'product' : 'formula';
      const data = getSampleData(type, item.sample_id);
      if (data) {
        selectedSamples.value.push({
          id: item.id,
          type: type,
          value: item.sample_id,
          label: data.label ?? 'label'
        })
      }

    })
  } else {
    selectedSamples.value = JSON.parse(localStorage.getItem('selectedSamples') ?? '[]')
  }

})
const mappedCountries = computed(() => {
  return countries.value?.map(item => ({
        label: item.label,
        value: item.label
      })
  )
})


</script>

<template>
  <Head :title="pageHeader.title ?? defaultPageHeader.title"/>
  <div class="max-w-6xl mx-auto py-12">
    <div class="grid grid-cols-3 relative bg-barnet-accent-6">
      <div class="min-w-[18rem] max-w-[24rem] hidden lg:block p-10">
        <section class="space-y-6 text-white font-100">
          <h2 class="text-barnet-header leading-6 uppercase font-200"> {{ pageHeader.text }}</h2>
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
                {{ form.first_name }} {{ form.last_name }}
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.email }}
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.work_phone }}
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.mobile_phone }}
              </p>
            </div>
            <div>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.company_name }}
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.address }} {{ form.address_line_2 }}
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.city }}
              </p>
              <p class="text-barnet-description leading-5  tracking-tight italic">
                {{ form.country }}, {{ form.state }} {{ form.postal_code }}
              </p>
            </div>
          </div>
          <div v-else class="space-y-12 mt-8">
            <div class="space-y-4">
              <input v-model="form.first_name" placeholder="First Name *" type="text"
                     :class="[{'!border-red-500' : form.errors.first_name}]"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
              <input v-model="form.last_name" placeholder="Last Name *" type="text"
                     :class="[{'!border-red-500' : form.errors.last_name}]"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
              <input v-model="form.email" placeholder="Email *" type="text"
                     :class="[{'!border-red-500' : form.errors.email}]"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
            </div>
            <div class="space-y-4">
              <p class="text-barnet-title leading-5  tracking-tight italic">
                CompanyName:
              </p>
              <input v-model="form.company_name" :class="[{'!border-red-500' : form.errors['company_name']}]"
                     placeholder="Company Name *" type="text"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
              <input v-model="form.address" :class="[{'!border-red-500' : form.errors['company.address']}]"
                     placeholder="Address *" type="text"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent"
              >

              <BarnetSelect
                  custom-class="text-white"
                  placeholder="Country *"
                  :items="mappedCountries"
                  :class="[{'!border-red-500' : form.errors['company.name']}]"
                  v-model="form.country"
              />
              <input v-model="form.city" :class="[{'!border-red-500' : form.errors['city']}]"
                     placeholder="City *" type="text"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent"
              >
              <div class="grid grid-cols-2 gap-x-4">

                <input v-model="form.state" :class="[{'!border-red-500' : form.errors['state']}]"
                       placeholder="State/Province *" type="text"
                       class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent"
                >
                <input v-model="form.postal_code"
                       :class="[{'!border-red-500' : form.errors['postal_code']}]" placeholder="Postal Code *"
                       type="text"
                       class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent"
                >
              </div>
              <input v-model="form.phone" placeholder="Work Phone *"
                     :class="[{'!border-red-500' : form.errors.phone}]" type="text"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
              <input v-model="form.phone_optional" :class="[{'!border-red-500' : form.errors.phone_optional}]"
                     placeholder="Mobile Phone (Optional)" type="text"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
              <input v-model="form.job_title" placeholder="Job Title/Role *"
                     :class="[{'!border-red-500' : form.errors.job_title}]" type="text"
                     class="w-full rounded border border-barnet-accent-7 text-sm placeholder-white focus:outline-0 bg-transparent">
            </div>
          </div>
        </div>
        <div class="text-white mt-10 space-y-2">
          <div>
            <p class="leading-5  tracking-tight italic text-barnet-title">
              Additional Notes:
            </p>
            <p class="text-barnet-description leading-5  tracking-tight italic">
              Any special requests such as multiple samples of an item can be added in the notes area
              below.
            </p>
          </div>
          <textarea rows="4"
                    v-model="form.note"
                    class="w-full rounded bg-transparent border border-barnet-primary focus:outline-0 ">

          </textarea>
          <BarnetButton :disabled="form.processing" @click="handleSubmitRequest" class="bg-white disabled:opacity-50 text-barnet-primary italic font-200 px-8" dark>
            {{form.processing ? 'Please wait...' : 'Submit Request'}}
          </BarnetButton>
        </div>
      </div>
      <div class="flex-grow bg-white ml-10 py-10 px-6 text-barnet-accent-1 space-y-12">
        <div>
          <p class="text-barnet-title leading-5  tracking-tight italic">
            Selected Samples <span v-if="selectedSamples.length">({{ selectedSamples.length }})</span>
          </p>
          <hr class="w-full border-t my-2 border-barnet-accent-7 placeholder-white">
          <div class="mt-6">
            <ul class="space-y-3">
              <template v-for="(item,index) in selectedSamples">
                <li class="flex group items-center justify-between  relative">
                  <div class="flex space-x-4  items-center ">
                    <img src="/assets/icons/ico_sample.svg" class="w-6 h-6 object-contain opacity-p0" :alt="item.value">
                    <p class="text-barnet-title text-barnet-accent-7 leading-5 tracking-tight italic">
                      {{ item.label }}
                    </p>
                  </div>
                  <div class="hidden group-hover:block absolute cursor-pointer right-0">
                    <i class="bi bi-x text-xl " @click="handleRemoveToCart(item,index)"></i>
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
              :clear-on-select="1000"
              placeholder="Select Product"
              item-value="value"
              item-label="label"
              custom-class="!mb-0 !pb-0"
              :items="products"
              v-model="find.product"
          />

          <BaseSelect
              searchable
              :clear-on-select="1000"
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
  </div>
</template>

<style scoped>

</style>
