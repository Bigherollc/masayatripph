<script setup>

import BarnetButton from "../Component/Common/Form/BarnetButton.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);

</script>

<template>

    <section v-if="visible" :class="[fieldValue.class]">
        <div class="bg-gradient-to-r from-barnet-accent-2 to-barnet-accent-2/60">
            <div class="text-white py-8 px-12  font-100 grid grid-cols-3">
                <div class="space-y-4">
                    <h2 class="text-barnet-sub-title leading-6  font-200 text-barnet-accent-11"> Sign In for
                        Details </h2>
                    <p class="text-barnet-description leading-5  tracking-tight italic ">
                        Registered users get access to full product information and related resources:
                    </p>
                    <ul class="list-disc ml-6 text-barnet-description leading-6  tracking-tight italic font-100">
                        <li>Specifications & Data Sheets</li>
                        <li>Videos & Presentations</li>
                        <li>Starter Formula</li>
                    </ul>
                 <div class=",y-2">
                   <a href="/login">
                     <BarnetButton>Sign In</BarnetButton>
                   </a>
                 </div>
                </div>
                <div class="col-span-2 h-full px-6 py-6">
<!--                    <img src="/assets/Images/bg_formula_detail.png" >-->
                    <div class="border-l-2 border-barnet-accent-11 h-full px-6 py-2 space-y-4">
                        <h2 class="text-barnet-title leading-6  font-100 text-white"> New Costumer ?</h2>
                    <div class="my-2">
                      <a href="/register">
                        <BarnetButton class="bg-white ">
                          <span class="text-barnet-accent-1 font-300">Request Access</span>
                        </BarnetButton>
                      </a>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.details {
    background-image: url("/assets/images/bg_formula_detail.png");
    background-repeat: no-repeat;
    background-size: cover;
}

</style>
