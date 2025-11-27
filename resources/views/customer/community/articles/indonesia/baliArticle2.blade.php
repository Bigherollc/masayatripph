 {{-- <x-article-off-canvas articleID="bali2" title="Best Bali Cafés to Check Out"
     description="Bali, frequently referred to as the Island of Gods, apart from its stunning landscapes, is getting acknowledged for its thriving gastronomy. Bali has developed into a food paradise, with a wide variety of visually pleasing cafés serving both local specialties and foreign fare. If you don’t know which cafés to try, scroll through our list of five of the island's greatest cafés, each of which provides a distinctive eating experience.">
     <ol>
         <li>
             <div class="pb-2 pt-4">
                 <b class="theme"> Kynd Community</b>
             </div>
             <b class="text-dark"><span class="theme">Location:</span> 12x Jalan Raya Petitenget, Seminyak, Bali and 31 Jalan Nelayan, Canggu, Bali</b>
             <p class="custom-font-h6">
                 For those who enjoy vegan and plant-based cuisine, if you are in Bali, run to Kynd Community, located in Seminyak and Canggu. This stylish café designed with gorgeous pastel pink
                 interior
                 has a menu full of inventive, delectable meals. From rich pastries, gourmet burgers to filling breakfast bowls, Kynd provides a great gastronomic experience.

             </p>
         </li>

         <li>
             <div class="pb-2 pt-4">
                 <b class="theme">Revolver Espresso</b>
             </div>
             <b class="text-dark"><span class="theme">Location:</span> Jl. Kayu Aya No. 9X, Seminyak, Bali</b>
             <p class="custom-font-h6">
                 Revolver Espresso, known for its superb coffee and chic atmosphere, has established itself as a Bali institution. Located in the center of Seminyak, this modern café serves an array
                 of
                 distinctive coffee beverages, including inventive cold brews and traditional espresso. Enjoy a satisfying breakfast or lunch, like their well-known smashed avocado toast or a
                 substantial breakfast burrito, paired with your ideal cup.

             </p>
         </li>
         <li>
             <div class="pb-2 pt-4">
                 <b class="theme">Sisterfields</b>
             </div>
             <b class="text-dark"><span class="theme">Location:</span> Jl. Raya Seminyak No. 17, Seminyak, Bali</b>
             <p class="custom-font-h6">
                 A popular brunch place in Bali, Sisterfields has become known for its savory, nutritious, and fresh food. This well-known café in Seminyak has a laid-back, welcoming ambiance that is
                 ideal for a peaceful dinner. Enjoy one of their refreshing juices or smoothies and indulge in their distinctive meals, such as the acai bowl, eggs Benedict, or the popular
                 "Sisterfields Breakfast."

             </p>
         </li>
         <li>
             <div class="pb-2 pt-4">
                 <b class="theme">Alchemy</b>
             </div>
             <b class="text-dark"><span class="theme">Location:</span> Jl. Raya Ubud No. 35, Ubud, Bali</b>
             <p class="custom-font-h6">
                 Alchemy is a healthful café in Ubud that serves organic, vegan, and raw food. This calm café is the ideal spot to feed your body and spirit. You don't need to worry about the quality
                 of their ingredients; Alchemy sources fresh raw foods for their range of juices, smoothies, salads, and desserts on their menu.

             </p>
         </li>
         <li>
             <div class="pb-3 pt-4">
                 <b class="theme">Watercress</b>
             </div>
             <b class="text-dark"><span class="theme">Location:</span> Jl. Kayu Aya No. 10, Seminyak, Bali and Jl. Raya Ubud No. 10, Ubud, Bali</b>
             <p class="custom-font-h6">
                 A widely recognized chain of cafés in Bali, Watercress sells an extensive range of foreign delicacies. Watercress, which has sites in Seminyak and Ubud, is a fantastic place for a
                 quick lunch or a relaxed brunch. Their menu offers a variety of foods, including gourmet sandwiches, nutritious salads, and traditional breakfast selections.

             </p>
         </li>

     </ol>
 </x-article-off-canvas> --}}
 @extends('customer.components.layout')
 @inject('masaya', 'App\Services\MasayaServices')
 @section('title', 'Masaya Trip - Article')



 @section('customPageCSS')
     <style>
         .subtext {
             color: #f614cd;
             font-weight: 500;
             font-size: 0.875rem;
         }


         button:active {
             transform: scale(0.95);
         }

         /* Grid for shuffling images */
         .grid-container {
             position: relative;
             width: 500px;
             height: 500px;
             display: flex;
             flex-wrap: wrap;

         }

         .grid-item {
             position: absolute;
             /* Each image takes one-third of the grid */
             width: 147px;
             height: 147px;
             background-size: cover;
             background-position: center;
             transition: transform 1s ease;
             border-radius: 10px;
         }

         @media (max-width: 425px) {
             .grid-container {

                 width: 300px;
                 height: 300px;
             }

             .grid-item {
                 width: 85px;
                 height: 85px;
             }
         }

         .custom-font-h6 {
             font-weight: 400;
             font-size: 14px;
         }

         ol.custom-bullets {
             list-style-type: disc;
         }

         .cover-image-main {
             height: 20rem;
             background-repeat: no-repeat;
             background-position: center;
             background-size: cover;
         }

         .cover-image-main::before {
             content: '';
             position: absolute;
             top: 0;
             left: 0;
             width: 100%;
             height: 100%;
             background-color: rgba(0, 0, 0, 0.5);
             z-index: 1;
         }
     </style>
 @endsection


 @section('content')
     <div class="position-relative d-flex justify-content-center">
         @php
             $images = ['Amed 2.png', 'Bedugul.jpg', 'Canggu.png', 'Kuta.jpg', 'Mt. Batur.jpg', 'Nusa Dua.png', 'Seminyak.png', 'Tanah Lot Temple 2.jpg', 'Ubud.jpg', 'Uluwatu.jpg'];
         @endphp
         <div class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
             <div class="carousel-inner">
                 @foreach ($images as $index => $image)
                     <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="3000">
                         <div class="cover-image-main" style="background-image: url('{{ asset('images/community/idn/Bali Article 1/' . $image) }}');">
                         </div>
                     </div>
                 @endforeach
             </div>
         </div>
         <div class="position-absolute bottom-0 container text-white mb-3">
             <div class="header-content">
                 {{-- <p class="mb-0">{{ Request::get('destination') }}</p> --}}
                 <a href="/community#articles" class="text-white pb-2">
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                     </svg>

                     Back</a>
                 <div class="fs-1 fw-bold ">Best Bali Cafés to Check Out</div>
             </div>
         </div>
     </div>

     <section>
         <div class="container">
             <p class="text-dark custom-font-h6">
                 Bali, frequently referred to as the Island of Gods, apart from its stunning landscapes, is getting acknowledged for its thriving gastronomy. Bali has developed into a food paradise, with
                 a wide variety of visually pleasing cafés serving both local specialties and foreign fare. If you don’t know which cafés to try, scroll through our list of five of the island's greatest
                 cafés, each of which provides a distinctive eating experience.
             </p>
             <ol>
                 <li>
                     <div class="pb-2 pt-4">
                         <b class="theme"> Kynd Community</b>
                     </div>
                     <b class="text-dark"><span class="theme">Location:</span> 12x Jalan Raya Petitenget, Seminyak, Bali and 31 Jalan Nelayan, Canggu, Bali</b>
                     <p class="custom-font-h6">
                         For those who enjoy vegan and plant-based cuisine, if you are in Bali, run to Kynd Community, located in Seminyak and Canggu. This stylish café designed with gorgeous pastel pink
                         interior
                         has a menu full of inventive, delectable meals. From rich pastries, gourmet burgers to filling breakfast bowls, Kynd provides a great gastronomic experience.

                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="theme">Revolver Espresso</b>
                     </div>
                     <b class="text-dark"><span class="theme">Location:</span> Jl. Kayu Aya No. 9X, Seminyak, Bali</b>
                     <p class="custom-font-h6">
                         Revolver Espresso, known for its superb coffee and chic atmosphere, has established itself as a Bali institution. Located in the center of Seminyak, this modern café serves an
                         array
                         of
                         distinctive coffee beverages, including inventive cold brews and traditional espresso. Enjoy a satisfying breakfast or lunch, like their well-known smashed avocado toast or a
                         substantial breakfast burrito, paired with your ideal cup.

                     </p>
                 </li>
                 <li>
                     <div class="pb-2 pt-4">
                         <b class="theme">Sisterfields</b>
                     </div>
                     <b class="text-dark"><span class="theme">Location:</span> Jl. Raya Seminyak No. 17, Seminyak, Bali</b>
                     <p class="custom-font-h6">
                         A popular brunch place in Bali, Sisterfields has become known for its savory, nutritious, and fresh food. This well-known café in Seminyak has a laid-back, welcoming ambiance that
                         is
                         ideal for a peaceful dinner. Enjoy one of their refreshing juices or smoothies and indulge in their distinctive meals, such as the acai bowl, eggs Benedict, or the popular
                         "Sisterfields Breakfast."

                     </p>
                 </li>
                 <li>
                     <div class="pb-2 pt-4">
                         <b class="theme">Alchemy</b>
                     </div>
                     <b class="text-dark"><span class="theme">Location:</span> Jl. Raya Ubud No. 35, Ubud, Bali</b>
                     <p class="custom-font-h6">
                         Alchemy is a healthful café in Ubud that serves organic, vegan, and raw food. This calm café is the ideal spot to feed your body and spirit. You don't need to worry about the
                         quality
                         of their ingredients; Alchemy sources fresh raw foods for their range of juices, smoothies, salads, and desserts on their menu.

                     </p>
                 </li>
                 <li>
                     <div class="pb-3 pt-4">
                         <b class="theme">Watercress</b>
                     </div>
                     <b class="text-dark"><span class="theme">Location:</span> Jl. Kayu Aya No. 10, Seminyak, Bali and Jl. Raya Ubud No. 10, Ubud, Bali</b>
                     <p class="custom-font-h6">
                         A widely recognized chain of cafés in Bali, Watercress sells an extensive range of foreign delicacies. Watercress, which has sites in Seminyak and Ubud, is a fantastic place for a
                         quick lunch or a relaxed brunch. Their menu offers a variety of foods, including gourmet sandwiches, nutritious salads, and traditional breakfast selections.

                     </p>
                 </li>

             </ol>

         </div>
     </section>
 @endsection


 @section('customPageJS')
 @endsection
