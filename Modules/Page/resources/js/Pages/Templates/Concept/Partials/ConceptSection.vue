              <script setup>

defineProps({
    imageLeft: Boolean,
    data:Object
})
</script>

<template>
    <section :dir="imageLeft ? 'rtl' : 'ltr'"  class="grid grid-cols-2 mt-20 text-white font-100 border border-white p-8 reverse">
        <div>
            <div :class="[{'pl-6' : imageLeft}]" class="space-y-4 text-left" >
                <h2 class="text-barnet-header leading-6 uppercase font-200"> {{data.title}}</h2>
                <p class="text-barnet-description leading-5 font-300 text-black tracking-tight  max-w-3xl" v-html="data.text">  </p>
                <div class="pt-4">
                    <p class="text-barnet-description leading-5 tracking-tight " v-html="data.content"></p>
                </div>
            </div>
        </div>
        <div class="relative min-h-[250px]">
            <div class="h-[398px] w-full absolute left-0 top-[-5rem]">
                <img :src="data.image_url" class="h-full w-full object-cover">
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
