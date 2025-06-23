<script setup>

import BarnetButton from "../../Common/Form/BarnetButton.vue";
import {Link} from "@inertiajs/vue3"
</script>

<template>
    <footer>
        <div class="bg-gradient-to-r from-barnet-accent-1 to-barnet-accent-2 p-12 text-barnet-description text-white">
            <div class="container mx-auto grid lg:grid-cols-3 gap-8">
                <div class="col-span-2">
                    <img class="h-6 w-auto" src="/assets/images/logo/logo-barnet.svg" alt="Your Company"/>
                    <div class="mt-8 px max-w-[34rem]">
                        <p class="italic leading-5">
                            Summary version of about us ipsum dolor sit amet, consectetur adipiscing elit. Aenean
                            euismod bibendum laoreet. Proin gravida dolor sit amet lacus accumsan et viverra justo
                            commodo. </p>
                    </div>
                    <div class="mt-6">
                        <Link href="/about-us">
                            <BarnetButton>About Us</BarnetButton>
                        </Link>
                    </div>
                </div>
                <div>
                    <div class="max-w-[16rem] lg:border-l-2 border-barnet-accent-3 lg:pl-8 pt-2 pb-8">
                        <p class="text-barnet-description leading-5 italic">
                            Barnet Products LLC.
                            920 Sylvan Avenue
                            Suite 210
                            Englewood Cliffs, NJ 07632
                            201-346-4620
                        </p>
                    </div>
                    <div class="mt-6 lg:px-8">
                        <Link href="/contact-us"><BarnetButton>Contact Us</BarnetButton></Link>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-barnet-accent-2 text-white text-barnet-sm italic">
            <div class="container mx-auto py-4">
                Copyright 2021 Barnet Products, LLC Terms of Use Privacy Policy
            </div>
        </div>
    </footer>
</template>

<style scoped>

</style>
