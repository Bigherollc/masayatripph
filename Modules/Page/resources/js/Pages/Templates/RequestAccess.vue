<script setup>
import {Head, useForm, usePage} from "@inertiajs/vue3";
import TopNav from "../../Component/Global/Navigator/TopNav.vue";
import Footer from "../../Component/Global/Navigator/Footer.vue";
import BarnetInput from "../../Component/Common/Form/BarnetInput.vue";
import {computed, ref} from "vue";
import BarnetTextarea from "../../Component/Common/Form/BarnetTextarea.vue";
import BarnetSelect from "../../Component/Common/Form/BarnetSelect.vue";


const countries = computed(()=>usePage().props.countries)
const DEFAULT_VALUE = {
  first_name: null,
  last_name: null,
  email: null,
  channeldrilldown1: ['channeldrilldown1'],
  channeldrilldown2: ['channeldrilldown2'],
  channeldrilldown3: ['channeldrilldown3'],
  landingpage:['landingpage'],
  landingpagegroup: ['landingpagegroup'],
  channel: ['channel'],
}
const DEFAULT_COMPANY = {
  name: null,
  address: null,
  address_line_2: null,
  state: null,
  postal_code: null,
  city: null,
  country: null,
  work_phone: null,
  mobile_phone: null,
  about_us: null,
  note: null,
  role: null,

}
const scrollToTop = () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
};
const form = useForm({
  newsletter: null,
  request_access: true,
  ...DEFAULT_VALUE, ...{company: DEFAULT_COMPANY}
});

const submit = () => {
  checkError();
  form.post(route("user.request-access"),{
    onSuccess:()=>{
      form.reset();
      step.value = 0;
    },
    onFinish:()=>{
      checkError();
    }
  });
};


const step = ref(0);
const handleNextStep = () => {
  form.hasErrors = false;
  validateEmptyField();
  if (!form.hasErrors) {
    step.value++;
    scrollToTop();
  }

}
const handleBackStep = () => {
  step.value--;
  scrollToTop();

}

const validateEmptyField = () => {
  Object.keys(DEFAULT_VALUE).forEach(item => {
    if (!form[item]) {
      form.errors[item] = 'This is a required field. ';
      form.hasErrors = true;
    }
  })
}

const checkError = () =>{
  if(form.hasErrors){
    Object.keys(DEFAULT_VALUE).forEach(item =>{
      if (form.errors.hasOwnProperty(item)) {
        step.value = 0;
        return;
      }
    })
  }
  return;
}

const about_us = [
  "Sales Person",
  "UL Prospector",
  "Tradeshow",
  "eNewsletter",
  "Web Search",
  "Other",
]

</script>

<template>
  <Head title="Actives"/>
  <div
      style="background-image: url('/img/default/bg-sign-in.png'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover"
      class="min-h-screen bg-gradient-to-tr font-sans  from-barnet-neutral-2 from-50% to-barnet-neutral-1 flex flex-col  font-200 ">
    <TopNav/>
    <div class="flex-grow mt-32">
      <div class=" w-full min-h-[86vh] " >
        <div class="h-full flex max-w-6xl mx-auto lg:py-12">
          <div class="w-2/3">

          </div>
          <div class="w-[30rem]">
            <div
                class="bg-barnet-accent-6 shadow-xl p-6 text-white space-y-4 max-h-full overflow-y-auto custom-scroll">
              <div class="space-y-2">
                <h2 class="text-3xl">REQUEST ACCESS</h2>
              </div>
              <div v-if="step === 0" class="space-y-4">
                <p>Please fill in the form below to request access to the Barnet website including
                  information about our
                  products, concepts, starting formulas and technical literature. fields are marked
                  with an
                  asterisk.</p>
                <BarnetInput
                    placeholder="First Name *"
                    v-model="form.first_name"
                    :error="form.errors.first_name"
                    @update:model-value="form.clearErrors('first_name')"
                />
                <BarnetInput
                    placeholder="Last Name *"
                    v-model="form.last_name"
                    :error="form.errors.last_name"
                    @update:model-value="form.clearErrors('last_name')"
                />

                <div>
                  <BarnetInput
                      placeholder="Work Email Address *"
                      v-model="form.email"
                      hint="This Email will be used to login."
                      :error="form.errors.email"
                      @update:model-value="form.clearErrors('email')"
                  />

                </div>
                <div class="pt-4">
                  <button @click="handleNextStep"
                          class="border  rounded border-barnet-accent-9 p-3 w-full hover:bg-white hover:text-barnet-primary hover:font-semibold">
                    Continue
                  </button>
                </div>
              </div>
              <div v-if="step === 1" class="space-y-4">
                <BarnetInput
                    placeholder="Company Name *"
                    v-model="form.company.name"
                    :error="form.errors['company.name']"
                    @update:model-value="form.clearErrors('company.name')"
                />
                <div class="grid grid-cols-2 gap-4">
                  <BarnetInput
                      placeholder="Address *"
                      v-model="form.company.address"
                      :error="form.errors['company.address']"
                      @update:model-value="form.clearErrors('company.address')"
                  />
                  <BarnetInput
                      placeholder="Address Line 2 *"
                      v-model="form.company.address_line_2"
                      :error="form.errors['company.address_line_2']"
                      @update:model-value="form.clearErrors('company.address_line_2')"
                  />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <BarnetSelect
                      placeholder="Country *"
                      v-model="form.company.country"
                      :error="form.errors['company.country']"
                      :items="countries"
                      @update:model-value="form.clearErrors('company.country')"
                  />
                  <BarnetInput
                      placeholder="City"
                      v-model="form.company.city"
                      :error="form.errors['company.city']"
                      @update:model-value="form.clearErrors('company.city')"
                  />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <BarnetInput
                      placeholder="State/Province *"
                      v-model="form.company.state"
                      :error="form.errors['company.state']"
                      @update:model-value="form.clearErrors('company.state')"
                  />
                  <BarnetInput
                      placeholder="Postal Code *"
                      v-model="form.company.postal_code"
                      :error="form.errors['company.postal_code']"
                      @update:model-value="form.clearErrors('company.postal_code')"
                  />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <BarnetInput
                      placeholder="Best Contact Phone *"
                      v-model="form.company.work_phone"
                      :error="form.errors['company.work_phone']"
                      @update:model-value="form.clearErrors('company.work_phone')"
                  />
                  <BarnetInput
                      placeholder="Mobile Phone *"
                      v-model="form.company.mobile_phone"
                      :error="form.errors['company.mobile_phone']"
                      @update:model-value="form.clearErrors('company.mobile_phone')"
                  />

                    <!--                  HIDDEN FIELDS-->
                  <BarnetInput
                      placeholder="Channel"
                      hidden
                      v-model="form.channel"
                  />
                  <BarnetInput
                      placeholder="Channel Drilldown 1"
                      hidden
                      v-model="form.channeldrilldown1"
                  />
                  <BarnetInput
                      placeholder="Channel Drilldown 2"
                      hidden
                      v-model="form.channeldrilldown2"
                  />
                  <BarnetInput
                      placeholder="Channel Drilldown 3"
                      hidden
                      v-model="form.channeldrilldown3"
                  />
                  <BarnetInput
                      placeholder="Landing Page"
                      hidden
                      v-model="form.landingpage"
                  />
                  <BarnetInput
                      placeholder="Landing Page Group"
                      hidden
                      v-model="form.landingpagegroup"
                  />
                </div>
                <BarnetInput
                    placeholder="Job Title/Role *"
                    v-model="form.company.role"
                    :error="form.errors['company.role']"
                    @update:model-value="form.clearErrors('company.role')"
                />
                <BarnetSelect
                    custom-class="text-white"
                    placeholder="Select"
                    :items="about_us"
                    label="How do you hear about us?"
                    v-model="form.company.about_us"
                    :error="form.errors['company.about_us']"
                    @update:model-value="form.clearErrors('company.about_us')"
                />
                <BarnetTextarea
                    rows="3"
                    custom-class="text-white"
                    label="Are you working on a specific project? How can we help?"
                    v-model="form.company.note"
                    :error="form.errors['company.note']"
                    @update:model-value="form.clearErrors('company.note')"
                />
                <div class="space-y-4">
                  <div class="flex gap-2">
                    <input v-model="form.newsletter" type="checkbox"
                           class="mt-1 focus:outline-none focus:ring-0 accent-barnet-accent-1"/>
                    <p>Sign up for our eNewsletters to receive updates on product launches, concepts, fomulas and
                      more!</p>
                  </div>
                  <div>
                    <p>
                      By signing up as a customer and providing us certain information, you are agreeing to our</p>
                  </div>
                </div>
                <div class="py-6 space-y-2">
                  <button :disabled="form.processing" @click="handleBackStep"
                          class="border disabled:opacity-25 disabled:pointer-events-none border-barnet-accent-9 rounded p-3 w-full hover:bg-white hover:text-barnet-primary hover:font-semibold">
                    Back
                  </button>
                  <button :disabled="form.processing || form.hasErrors " @click="submit"
                          class="border disabled:opacity-25 disabled:pointer-events-none border-barnet-accent-9 rounded p-3 w-full hover:bg-white hover:text-barnet-primary hover:font-semibold">
                    {{form.processing ? 'Please wait...' : 'Submit Request'}}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <Footer/>
  </div>
</template>

<style scoped>
/* Initial state: scrollbar hidden */
.custom-scroll::-webkit-scrollbar {
  width: 0;
  height: 0;
}

/* On hover: show scrollbar */
.custom-scroll:hover::-webkit-scrollbar {
  width: 8px;
  height: 5px;
}

/* Track */
.custom-scroll::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px #fbfbfc;
  border-radius: 8px;
}

/* Handle */
.custom-scroll::-webkit-scrollbar-thumb {
  background: rgba(129, 128, 126, 0.1);
  border-radius: 5px;
}

/* Handle on hover */
.custom-scroll::-webkit-scrollbar-thumb:hover {
  background: rgba(129, 128, 126, 0.2); /* Slightly darker on hover for visibility */
}
</style>
