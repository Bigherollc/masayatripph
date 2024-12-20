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
             $images = ['Batanes.jpg', 'Bohol.jpg', 'Boracay.jpg', 'Camiguin.jpg', 'Camiguin.jpg', 'Davao.png', 'Leyte-Samar.png', 'Manila.jpg', 'Palawan.jpg', 'Siargao.jpg'];
         @endphp
         <div class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
             <div class="carousel-inner">
                 @foreach ($images as $index => $image)
                     <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="3000">
                         <div class="cover-image-main" style="background-image: url('{{ asset('images/community/ph/PH Article 1/' . $image) }}');">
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
                 <div class="fs-1 fw-bold ">Top 10 Best Destinations in the Philippines</div>
             </div>
         </div>
     </div>

     <section>
         <div class="container">
             <p class="text-dark custom-font-h6">
                 he Philippines is a breathtaking archipelago that boasts some of the most stunning landscapes and vibrant cultures in the world. With over 7,000+ islands to explore, it’s a
                 paradise for travelers seeking adventure, relaxation, and unforgettable experiences. Here’s a guide to the top destinations in the Philippines that you simply cannot miss.
             </p>

             <ol>
                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Palawan</span>: The Last Ecological Frontier</b>
                     </div>
                     <p class="custom-font-h6">Palawan is often hailed as the most beautiful island in the world, featuring pristine beaches, crystal-clear waters, and lush jungles. El Nido and
                         Coron
                         are must-visit spots for
                         their enchanting lagoons and world-class diving sites. Explore the Puerto Princesa Subterranean River, a UNESCO World Heritage Site, and immerse yourself in the
                         biodiversity of
                         this tropical paradise.
                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Boracay</span>: The Ultimate Beach Destination</b>
                     </div>
                     <p class="custom-font-h6">
                         Famed for its powdery white sands and vibrant nightlife, Boracay is a top choice for beach lovers. White Beach consistently ranks among the best beaches globally, offering
                         stunning sunsets and an array of water sports. After a six-month rehabilitation, Boracay has returned with sustainable tourism practices that enhance its natural beauty
                         while
                         ensuring a memorable experience for visitors.
                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Cebu</span>: A Gateway to Adventure</b>
                     </div>
                     <p class="custom-font-h6">
                         Cebu is not just about beautiful beaches; it’s also rich in history and culture. Visit historical landmarks like Magellan's Cross and indulge in thrilling activities such
                         as
                         canyoneering at Kawasan Falls or diving with whale sharks in Oslob. The island’s vibrant culinary scene also offers delicious local dishes that are sure to tantalize your
                         taste
                         buds.
                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Siargao</span>: Surfing Capital of the Philippines</b>
                     </div>
                     <p class="custom-font-h6">
                         Siargao is a surfer's paradise known for its iconic surf break, Cloud 9. Beyond surfing, this tropical haven offers stunning lagoons, rock pools, and unspoiled beaches.
                         Named
                         Best Island in Asia by Condé Nast Traveler, Siargao is perfect for both adventure seekers and those looking to unwind amidst nature's beauty.
                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Bohol</span>: Nature's Wonderland</b>
                     </div>
                     <p class="custom-font-h6">
                         Home to the famous Chocolate Hills, Bohol is a unique destination that offers diverse attractions from stunning landscapes to historical sites. Explore the Tarsier
                         Sanctuary,
                         relax on Panglao Island’s pristine beaches, or take a river cruise on the Loboc River while enjoying local delicacies.

                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Davao</span>: Nature Meets Culture</b>
                     </div>
                     <p class="custom-font-h6">
                         Davao is known for its rich biodiversity and cultural heritage. Visit Mount Apo, the highest peak in the Philippines, or explore the Philippine Eagle Center to see one of
                         the
                         world's largest birds of prey. Davao's vibrant markets and local cuisine make it an exciting stop for food lovers.

                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Batanes</span>: A Slice of Heaven</b>
                     </div>
                     <p class="custom-font-h6">
                         Batanes offers breathtaking landscapes characterized by rolling hills and dramatic cliffs overlooking the sea. Known for its unique culture and heritage, this remote
                         province
                         provides a tranquil escape where visitors can experience traditional Ivatan hospitality amidst stunning natural beauty.

                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Camiguin</span>: The Island Born of Fire</b>
                     </div>
                     <p class="custom-font-h6">
                         Camiguin is famous for its volcanic landscape featuring hot springs, waterfalls, and white sand beaches. Don’t miss the Sunken Cemetery and the breathtaking views from
                         Mount
                         Hibok-Hibok. This island is perfect for those seeking adventure coupled with relaxation.

                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Metro Manila</span>: The Heart of Culture</b>
                     </div>
                     <p class="custom-font-h6">
                         As the capital city, Metro Manila is a bustling metropolis filled with historical sites such as Intramuros, vibrant nightlife, and diverse culinary offerings. Experience
                         Filipino culture through local festivals and street food markets that showcase the country’s rich heritage.

                     </p>
                 </li>

                 <li>
                     <div class="pb-2 pt-4">
                         <b class="text-dark"><span class="theme">Leyte & Samar</span>: Off-the-Beaten-Path Gems</b>
                     </div>
                     <p class="custom-font-h6">
                         These islands are known for their stunning natural beauty including rock formations, caves, and vast coral gardens. Leyte’s historical significance during World War II adds
                         depth to your visit while Samar offers pristine beaches perfect for relaxation.

                     </p>
                 </li>
             </ol>
             <p class="text-dark py-4 custom-font-h6">
                 The Philippines is a treasure trove of breathtaking destinations that cater to every type of traveler—from adventure seekers to beach bums and culture enthusiasts. With its rich
                 biodiversity, vibrant cultures, and stunning landscapes, each destination offers unique experiences that will leave you enchanted. So pack your bags and get ready to explore this
                 tropical paradise, check out our deals today and get an exciting deals when you sign up as a member.

             </p>
         </div>
     </section>
 @endsection


 @section('customPageJS')
 @endsection
