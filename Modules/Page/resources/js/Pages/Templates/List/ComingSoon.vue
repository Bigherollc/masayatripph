<script setup>
import {computed} from "vue";
import {Head, usePage} from "@inertiajs/vue3";


const page = computed(() => usePage().props.page)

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

const social_icons = [
    {icon: '/assets/icons/facebook-svgrepo-com.svg', link: ''},
    {icon: '/assets/icons/twitter-154-svgrepo-com.svg', link: ''},
    {icon: '/assets/icons/instagram-svgrepo-com.svg', link: ''},
    {icon: '/assets/icons/linkedin-161-svgrepo-com.svg', link: ''},
    {icon: '/assets/icons/github-alt-svgrepo-com.svg', link: ''},
];
</script>

<template>
    <Head :title="page.title ?? 'Coming Soon'"/>
    <div class="flex flex-col h-[70vh] ">
        <div class="flex-grow flex justify-end ">
            <div class="w-1/3 text-white space-y-16">
                <img class="h-10 w-auto" src="/assets/images/logo/logo-barnet.svg"/>
                <h2 class="text-5xl font-semibold ">
                    {{page.title ?? 'Coming Soon'}}
                </h2>
                <p class="font-300">
                    {{page.short_description ?? "We're working hard behind the scenes to bring you an exciting new experience. Stay tuned for updates and get ready for something amazing!"}}
                </p>
            </div>
        </div>
        <div class="flex justify-end ">
            <div class="w-1/3 text-white space-y-4">
                <ul class="social flex gap-6 text-white justify-end">
                    <li v-for="icon in social_icons" :key="icon">
                        <a :href="icon.link">
                            <img  :src="icon.icon">
                        </a>
                    </li>
                </ul>
              <div class="text-right">
                  <p class="font-300 text-sm">
                      {{'© Copyright | All Rights Reserved'}}
                  </p>
              </div>

            </div>
        </div>
    </div>

</template>

<style scoped>
.social img{
    @apply h-6 w-6
}
</style>
