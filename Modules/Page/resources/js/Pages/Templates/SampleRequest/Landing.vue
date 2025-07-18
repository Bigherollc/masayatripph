<script setup>
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";

const pageHeader = {
    title: "Actives",
    description: "Globally sourced and meticulously tested active ingredients for personal care products."
}

const accordionItems = [
    {
        label: 'System Type', items: [
            {label: 'Emulsifiers (8)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
            {label: 'Emulsifiers (8)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
        ]
    },
    {
        label: 'Architecture', items: [
            {label: 'Creams (4)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
            {label: 'Emulsifiers (8)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
            {label: 'Emulsifiers (8)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
        ]
    },
    {
        label: 'Free-of Claims', items: [
            {label: 'Creams (4)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
            {label: 'Emulsifiers (8)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
            {label: 'Emulsifiers (8)', value: ''},
            {label: 'Solubilizers (12)', value: ''},
            {label: 'Dispersers (12)', value: ''},
            {label: 'Delivery & Deposition Vehicles (12)', value: ''},
        ]
    }
]

const slides = [
    {
        image: '/assets/Images/video_thumbnail.png',
        content: ` <div class="h-full w-full flex flex-col justify-between p-12">
            <div>
                <h1 class="text-barnet-sub-title">Cleansing Oil Essence</h1>
                <p class="text-barnet-description max-w-[25rem]">Lorem ipsum dolor sit amet, consectetur adipiscing
                    elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
            </div>
            <div>
                <BarnetButton  class="font-300">
                    Learn More
                </BarnetButton>
            </div>
        </div>`
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/video_thumbnail.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/video_thumbnail.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/video_thumbnail.png'
    },
];

const featuredActiveConcepts = [
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png',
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

const featuredActives = [
    {
        title: 'Bois Gel',
        description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
    },
    {
        title: 'Barsolve LP-7',
        description: 'Get a wave of hydration with Acqua Rush Emulsion! This formula gives you instant and lasting moisturization to plump and revitalize even the driest of skin. The active ingredients focus not only on instantly supplying key moisture elements but also stimulating the skin to moisturize itself for sustained moisture. Keep your skin healthy and hydrated around the clock with the Acqua Rush Emulsion!'
    },
    {
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        title: 'NET-APS',
        description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
    },
    {
        title: 'Behenyl Alcohol 65',
        description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
    },
    {
        title: 'Bois Gel',
        description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
    },
    {
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        title: 'NET-APS',
        description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
    },
    {
        title: 'Behenyl Alcohol 65',
        description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
    },
    {
        title: 'Bois Gel',
        description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
    },
    {
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        title: 'Barsolve LP-7',
        description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
    },
    {
        title: 'NET-APS',
        description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
    },
    {
        title: 'Behenyl Alcohol 65',
        description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
    }
]

</script>

<template>
<IndexPageLayout
    :page-header="pageHeader"
    :accordion-items="accordionItems"
>
    <section class="mb-8">
        <div>
            <BarnetCarousel auto-slide :slides-per-view="1" :slides="slides" :auto-slide-interval="5000"/>
        </div>
        <hr class="border-t border-white border-opacity-25">
    </section>
    <section class="lg:mt-[3rem] mb-[7rem] space-y-6">
        <div class="mb-16">
            <h1 class="text-barnet-sub-title text-white font-200">Featured Active Concepts</h1>
        </div>
        <div class=" lg:border border-white border-opacity-25 lg:h-[18rem] ">
            <div class="col-span-2 lg:relative ">
                <div class="w-full flex justify-center lg:absolute lg:-mt-[3rem]">
                    <BarnetCarousel auto-slide :slides-per-view-md="3" :slides-per-view-sm="2" :slides-per-view="3"  :slides="featuredActiveConcepts"/>
                </div>
            </div>
        </div>
    </section>
    <div class="flex justify-between items-center text-white mb-4">
        <h2 class="text-barnet-sub-title">Featured Actives</h2>
    </div>
    <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
        <section class="space-y-2 mt-10">
            <div class="px-6 pt-10">
                <BarnetList :items="featuredActives"/>
            </div>
        </section>
    </div>
    <div class="mt-16 text-center">
        <BarnetButton class="font-300">
            See All Actives
        </BarnetButton>
    </div>

</IndexPageLayout>
</template>

<style scoped>

</style>
