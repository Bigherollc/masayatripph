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
  email: null,
  password: null,
}

const scrollToTop = () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
};
const form = useForm({
    ...DEFAULT_VALUE
});

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  });
};

</script>

<template>
  <Head title="Actives"/>
  <div
      style="background-image: url('/img/default/bg-sign-in.png'); background-repeat: no-repeat; background-attachment: fixed; background-size: cover"
      class="h-screen bg-gradient-to-tr font-sans  from-barnet-neutral-2 from-50% to-barnet-neutral-1 flex flex-col  font-200 ">
    <div class="flex-grow mt-32">
      <div class=" w-full min-h-[86vh] " >
        <div class="h-full flex max-w-7xl mx-auto lg:py-12">
          <div class="w-2/3">

          </div>
          <div class="w-[30rem]">
            <div
                class="bg-barnet-accent-6 shadow-xl p-6 text-white max-h-full overflow-y-auto custom-scroll">
              <div class="space-y-2">
                <img src="/assets/images/logo/logo-barnet.svg" class="w-full object-contain" alt="">
                <p class="uppercase text-2xl">
                  where science meets fashion
                </p>
              </div>
              <div class="mt-12 space-y-4">

                <BarnetInput
                    placeholder="Email"
                    v-model="form.email"
                    :error="form.errors.email"
                    @update:model-value="form.clearErrors('email')"
                />
                <BarnetInput
                    type="password"
                    placeholder="Password"
                    v-model="form.password"
                    :error="form.errors.password"
                    @update:model-value="form.clearErrors('last_name')"
                />


                <div class="pt-4 space-y-2">
                  <a href="/forgot-password" class="text-barnet-accent-5 font-300">Forgot Password?</a>
                  <button :disabled="form.processing" @click="submit"
                          :class="[{'animate-pulse' : form.processing},'' +
                           'rounded  bg-white font-300 disabled:opacity-50 hover:bg-barnet-accent-7 hover:text-white p-3 w-full text-barnet-primary hover:font-semibold']">
                    {{form.processing ? 'Please wait...' : 'Sign In'}}
                  </button>
                </div>
                <div class="pt-8 space-y-2">
                  <h2 class="text-white font-300 text-2xl">
                    New Customer?
                  </h2>
                  <a href="/register"
                          class="border uppercase block text-center rounded border-barnet-accent-9 p-3 w-full hover:bg-white hover:text-barnet-primary hover:font-semibold">
                    Request Access
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
