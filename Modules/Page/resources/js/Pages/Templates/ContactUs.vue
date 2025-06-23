<script setup>
import {Head, useForm, usePage} from "@inertiajs/vue3";
import TopNav from "../../Component/Global/Navigator/TopNav.vue";
import Footer from "../../Component/Global/Navigator/Footer.vue";
import BarnetInput from "../../Component/Common/Form/BarnetInput.vue";
import {computed, ref} from "vue";
import BarnetTextarea from "../../Component/Common/Form/BarnetTextarea.vue";
import BarnetSelect from "../../Component/Common/Form/BarnetSelect.vue";
import dayjs from "dayjs";


const countries = computed(() => usePage().props.countries)
const DEFAULT_VALUE = {
  title: `Contact - ${dayjs(new Date()).format('MM/DD/YYYY')}`,
  name: null,
  email: null,
  message: null,
  department: null,
}

const form = useForm({
  ...DEFAULT_VALUE,
});

const submit = () => {
  form.post(route("contact-us.store"), {
    onSuccess: () => {
      form.reset();
    },
  });
};

const departments = [
  "Sales",
  "Marketing",
  "Customer Service",
  "Global Compliance & Regulatory Affairs",
  "Samples",
  "Global Innovation Center Lab"
];


</script>

<template>
  <Head title="Actives"/>
  <div
      style="background-image: url('/assets/images/bg-contact-us.png'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover"
      class="min-h-screen bg-gradient-to-tr font-sans  from-barnet-neutral-2 from-50% to-barnet-neutral-1 flex flex-col  font-200 ">
    <TopNav/>
    <div class="flex-grow mt-32">
      <div class=" w-full min-h-[81vh] ">
        <div class="h-full flex max-w-6xl mx-auto lg:py-12">
          <div class="w-2/3">

          </div>
          <div class="w-[30rem]">
            <div
                class="bg-barnet-accent-6 shadow-xl p-6 text-white space-y-4 max-h-full overflow-y-auto custom-scroll">
              <div class="space-y-2">
                <h2 class="text-3xl font-300 uppercase text-center">Contact Us</h2>
              </div>
              <div class="space-y-4 pt-6">

                <BarnetInput
                    placeholder="Name *"
                    v-model="form.name"
                    :error="form.errors.name"
                    @update:model-value="form.clearErrors('name')"
                />
                <BarnetInput
                    placeholder="Email *"
                    v-model="form.email"
                    :error="form.errors.email"
                    @update:model-value="form.clearErrors('email')"
                />

                <BarnetSelect
                    custom-class="text-white"
                    placeholder="Department *"
                    :items="departments"
                    v-model="form.department"
                    :error="form.errors['department']"
                    @update:model-value="form.clearErrors('department')"
                />
                <BarnetTextarea
                    rows="3"
                    custom-class="text-white"
                    placeholder="Your Message *"
                    v-model="form.message"
                    :error="form.errors['message']"
                    @update:model-value="form.clearErrors('message')"
                />

                <div class="py-4">
                  <a href="/privacy-policy" class="font-300 hover:underline">
                    By providing us information, you are agreeing to our Privacy Policy
                  </a>
                </div>

              </div>
              <div class="pt-4">
                <button @click="submit"
                        class="rounded bg-white font-300  hover:bg-barnet-accent-7 hover:text-white p-3 w-full text-barnet-primary hover:font-semibold">
                  Submit
                </button>
              </div>
            </div>
            <div class="bg-barnet-accent-2 text-white p-8">
              <p>Barnet Products LLC.</p>
              <p>
                920 Sylvan Avenue
              </p>
              <p>
                Suite 210
              </p>
              <p>
                Englewood Cliffs, NJ 07632
              </p>
              <p>
                201-346-4620</p>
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
