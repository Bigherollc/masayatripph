<script setup>

import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import {Head, Link} from "@inertiajs/vue3";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import {computed} from "vue";

defineProps({
    data: Object,
    related_data: Array,
})
const cardHeaderIcon = [
    {icon: '/assets/icons/icon_pdf.svg', title: 'One-Sheet\n(PDF)'},
    {icon: '/assets/icons/icon_pdf_sheet.svg', title: 'Safety Data Sheet\n(PDF)'},
    {icon: '/assets/icons/icon_pdf_specification.svg', title: 'Specifications\n(PDF)'},
]

const keyAttributes = [
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
    {icon: '/assets/icons/icon_sustainable.svg', title: 'Sustainable By Barnet'},
]

const globalCompliance = [
    {label: 'Australia', text: 'Exempt'},
    {label: 'Canada', text: 'Exempt'},
    {label: 'China', text: 'Listed IECIC'},
    {label: 'EU', text: '<1 MT Exempt'},
]

const formulas = [
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Bois Gel',
        description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Barsolve LP-7',
        description: 'Get a wave of hydration with Acqua Rush Emulsion! This formula gives you instant and lasting moisturization to plump and revitalize even the driest of skin. The active ingredients focus not only on instantly supplying key moisture elements but also stimulating the skin to moisturize itself for sustained moisture. Keep your skin healthy and hydrated around the clock with the Acqua Rush Emulsion!'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'NET-APS',
        description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Behenyl Alcohol 65',
        description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Bois Gel',
        description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'NET-APS',
        description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Behenyl Alcohol 65',
        description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Bois Gel',
        description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'NET-APS',
        description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
    },
    {
        icon: '/assets/icons/icon_pdf_sheet.svg',
        title: 'Behenyl Alcohol 65',
        description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
    }
]

const related_concepts = [
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
];

const pageStyle = computed(()=>{
  if(page.value.bg_image_url){
    return {
      backgroundImage: `url(${page.value.bg_image_url})`,
      backgroundRepeat: 'no-repeat',
      backgroundSize: 'cover'
    };
  }
  return page.value.bg_color
})
</script>

<template>
  <Head title="System"/>
    <BarnetLayout  :content-style="pageStyle">
        <div class="py-4">
            <div class="bg-white shadow-lg">
                <div class="grid grid-cols-2 items-center bg-barnet-accent-6 text-white px-6 py-2">
                    <div>
                        <h1 class="text-barnet-header leading- front-300">{{data.post_title}}</h1>
                        <p class="text-barnet-sm text-barnet-accent-light italic">LOREAL: CN34251</p>
                    </div>
                    <div class="italic text-barnet-sm space-y-1">
                        <p>INCI: Polyglyceryl-6 Polyricinoleate</p>
                        <p>Use Level: 0.10 - 6.00% | Oil Soluble | Preservative Free</p>
                    </div>
                </div>
                <div class="h-[250px]">
                    <img class="h-full w-full object-cover" :src="data.header_image_url ?? '/assets/Images/sample.png'">
                </div>
                <div class="lg:flex min-h-[32rem]">
                    <div class="lg:flex-1 p-8 font-300  text-barnet-description">
                        <section class="mt-6">
                            <p class="italic">
                                {{data.post_excerpt_full}}
                            </p>
                        </section>
                        <section class="mt-14">
                            <h2 class="text-barnet-sub-title">Properties</h2>
                            <p class="italic">
                                BarSperse-15 is an excellent dispersing aid of pigments and inorganic sunscreens that
                                can be used in a variety of applications such as lipsticks, foundations, mascaras and
                                many other anhydrous, W/O, and O/W formulations. It has excellent oxidation and
                                electrolyte stability, is almost odorless and imparts no color in formulations. In
                                hydrous and O/W bases utilizing BV-OSC adding BarSperse-15 can prevent
                                hydrolysis-induced degradation of BV-OSC.
                            </p>
                        </section>
                    </div>
                    <div class="p-4  lg:flex-1 ">
                        <div class="lg:relative">
                            <div class="lg:absolute lg:-mt-[13rem] w-full lg:w-[503px] right-0">
                                <div class="bg-white shadow-lg ">
                                    <div class="grid grid-cols-2 bg-barnet-accent-4 p-4 px-6 gap-y-6 text-white">
                                        <div v-for="item in cardHeaderIcon" class="flex items-center gap-4">
                                            <img class="object-contain w-[48px] h-[48px]" :src="item.icon"
                                                 :alt="item.title">
                                            <p>{{ item.title }}</p>
                                        </div>
                                    </div>
                                    <div class="p-6 font-300 italic space-y-4">
                                        <p class="text-barnet-description">Key Attributes & Certifications:</p>
                                        <div class="grid grid-cols-2 gap-3">
                                            <template v-for="item in keyAttributes" :key="item.title">
                                                <div class="flex items-center gap-3">
                                                    <img :src="item.icon" :alt="item.title">
                                                    <span class="text-barnet-accent-7 italic text-barnet-description">{{
                                                            item.title
                                                        }}</span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="p-6 font-300 italic space-y-4">
                                        <p class="text-barnet-description">Global Compliance:</p>
                                        <div class="grid grid-cols-4 gap-4 text-barnet-description">
                                            <template v-for="item in data.product_global_compliance" :key="item.t_label">
                                                <div class="space-y-2">
                                                    <div>{{ item.t_label }}</div>
                                                    <div>{{ item.t_text }}</div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center pt-6  font-300 italic gap-x-4">
                                    <img src="/assets/icons/icon_version.svg" alt="">
                                    <p class="text-barnet-description text-barnet-accent-7 ">Acid Free Version
                                        Available</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 font-300  text-barnet-description">
                    <section class="space-y-2">
                        <div class="flex justify-between items-center">
                            <h2 class="text-barnet-sub-title">Formulating with BarSperse-15</h2>
                            <Link class="text-barnet-description text-barnet-accent-7 italic">See Standalone Video
                            </Link>
                        </div>
                        <div class="w-full aspect-video bg-primary-600">

                        </div>
                    </section>
                    <section class="grid grid-cols-2 mt-24">
                        <div>
                            <h2 class="text-barnet-sub-title">Architecture/Technology</h2>
                            <p class="italic">
                                BarSperse-15 is a highly purified polyglyceryl fatty acid ester synthesized with
                                hexaglycerin and polymers of ricinoleic acid. It is an ethoxylate-free surfactant that
                                is plant-derived. BarSperse-15 is a nonionic surfactant containing many non-reactive
                                hydroxyl groups, therefore, it has a high affinity for inorganic pigments. See the
                                Detailed Presentation (PDF).
                            </p>
                        </div>
                        <div class="pl-20 space-y-4">
                            <div class="w-full h-[294px] bg-primary-500">

                            </div>
                            <p class="italic text-barnet-accent-7">BarSperse-15 Chemical Structure</p>
                        </div>
                    </section>
                </div>
                <section class="bg-barnet-accent-6 py-4 ">
                    <div class="flex flex-col lg:flex-row items-center gap-4 justify-center">
                       <div class="flex">
                           <img src="/assets/icons/icon_sample.svg" class="h-[46px] w-[46px]">
                           <p class="text-white italic ">
                               Samples available. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                           </p>
                       </div>
                        <button class="bg-white h-[36px] text-barnet-accent-7 font-300 px-4 rounded italic text-[12px]">
                            Request Sample
                        </button>
                    </div>
                </section>
                <div class="p-6 font-300  text-barnet-description">
                    <section class="space-y-2 mt-10">
                        <div class="flex justify-between items-center">
                            <h2 class="text-barnet-sub-title">Starter Formula with BarSperse-15</h2>
                        </div>
                        <div class="px-6 pt-10">
                            <BarnetList :items="formulas"/>
                        </div>
                    </section>
                </div>
            </div>
            <div class="mt-20 mb-36">
                <div
                    class="mx-auto min-w-[1140px] max-w-[1140px] border-2 border-white border-opacity-25  justify-center relative  min-h-[25rem]">
                    <div class="text-center p-6">
                        <h1 class="text-barnet-sub-title text-white font-200">Related Concepts</h1>
                    </div>
                    <div class="w-full flex justify-center absolute top-[4.5rem]">
                        <BarnetCarousel auto-slide :slides="related_concepts"/>
                    </div>
                </div>
            </div>
        </div>
    </BarnetLayout>
</template>

<style scoped>

</style>
