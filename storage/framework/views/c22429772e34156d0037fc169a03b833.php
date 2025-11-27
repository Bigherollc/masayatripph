 
 <?php $masaya = app('App\Services\MasayaServices'); ?>
 <?php $__env->startSection('title', 'Masaya Trip - Article'); ?>



 <?php $__env->startSection('customPageCSS'); ?>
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
 <?php $__env->stopSection(); ?>


 <?php $__env->startSection('content'); ?>
     <div class="position-relative d-flex justify-content-center">
         <?php
             $images = [
                 'Hongya Cave.jpg',
                 'Shanghai Skyline.jpg',
                 'Terracotta Warriors 2.jpeg',
                 'The Great Wall of China 3.png',
                 'The Great Wall of China.jpg',
                 'Yangshuo 2.jpg',
                 'Shanghai Skyline 2.jpg',
                 'Zhangjiajie National Forest Park 2.webp',
                 'Zhangjiajie National Forest Park.jpg',
             ];
         ?>
         <div class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
             <div class="carousel-inner">
                 <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="3000">
                         <div class="cover-image-main" style="background-image: url('<?php echo e(asset('images/community/china/China Article 1/' . $image)); ?>');">
                         </div>
                     </div>
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             </div>
         </div>
         <div class="position-absolute bottom-0 container text-white mb-3">
             <div class="header-content">
                 
                 <a href="/community#articles" class="text-white pb-2">
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                     </svg>

                     Back</a>
                 <div class="fs-1 fw-bold ">Best IG-Worthy Spots in China</div>
             </div>
         </div>
     </div>

     <section>
         <div class="container">
             <p class="text-dark custom-font-h6">
                 China is a vast country filled with stunning landscapes, rich history, and vibrant culture. Here’s a detailed guide to the best IG-worthy spots and things to do in China, focusing on top
                 destinations like Zhangjiajie, Chongqing, Xi'an (Terracotta Warriors), Shanghai, and Xiamen. Each section includes highlights, best times to visit, how to get there, and estimated costs
                 for a 5-day, 4-night tour.
             </p>
             <ol>
                 <li>
                     <div class="pb-2 pt-2">
                         <b class="text-dark fs-5">Zhangjiajie National Forest Park</b>
                     </div>
                     <b class="text-dark"><span class="theme">Highlights:</span></b>
                     <ol class="custom-bullets">
                         <li class="text-dark">Famous for its towering sandstone pillars that inspired the floating mountains in Avatar.</li>
                         <li class="text-dark">Explore the Glass Bridge, the longest and highest glass bridge in the world.</li>
                         <li class="text-dark">Hike through scenic trails like the Golden Whip Stream and enjoy breathtaking views from the Tianmen Mountain.</li>

                     </ol>

                     <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> April to October for pleasant weather.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">Location:</span> Zhangjiajie City, Hunan Province.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">How to Get There:</span> Fly from Manila to Zhangjiajie Hehua Airport (approximately 4 hours with a layover).</div>
                 </li>

                 <li>
                     <div class="pb-2 pt-2">
                         <b class="text-dark fs-5">The Great Wall of China</b>
                     </div>
                     <b class="text-dark"><span class="theme">Highlights:</span></b>
                     <ol class="custom-bullets">
                         <li class="text-dark">One of the most iconic structures globally, offering stunning views and numerous photo opportunities.</li>
                         <li class="text-dark">Visit popular sections like Badaling for accessibility or Mutianyu for fewer crowds and beautiful scenery.</li>
                         <li class="text-dark">Enjoy hiking along various parts of the wall, with options for both easy walks and challenging treks.</li>

                     </ol>

                     <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> April to June and September to October for mild weather.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">Location:</span> Various sections; popular ones include Badaling and Mutianyu.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">How to Get There:</span> Take a train or bus from Beijing to the chosen section of the Great Wall.</div>
                 </li>

                 <li>
                     <div class="pb-2 pt-2">
                         <b class="text-dark fs-5">Terracotta Warriors</b>
                     </div>
                     <b class="text-dark"><span class="theme">Highlights:</span></b>
                     <ol class="custom-bullets">
                         <li class="text-dark">A UNESCO World Heritage site featuring thousands of life-sized clay soldiers from the Qin Dynasty.</li>
                         <li class="text-dark">Explore the three main pits where the warriors are displayed, each revealing different aspects of this ancient army.</li>
                         <li class="text-dark">Visit the museum to learn about their history and significance in Chinese culture.</li>

                     </ol>

                     <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> March to May and September to November for comfortable temperatures.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">Location:</span> Xi'an, Shaanxi Province.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">How to Get There:</span> Fly from Manila to Xi'an Xianyang International Airport (approximately 4 hours with a layover).
                     </div>
                 </li>

                 <li>
                     <div class="pb-2 pt-2">
                         <b class="text-dark fs-5">Shanghai Skyline</b>
                     </div>
                     <b class="text-dark"><span class="theme">Highlights:</span></b>
                     <ol class="custom-bullets">
                         <li class="text-dark">The stunning skyline features modern skyscrapers like the Oriental Pearl Tower and Shanghai Tower.</li>
                         <li class="text-dark">Enjoy a stroll along the Bund for picturesque views of colonial architecture against the backdrop of modern buildings.</li>
                         <li class="text-dark">Take a river cruise on the Huangpu River for an unforgettable view of Shanghai at night.</li>

                     </ol>

                     <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> March to May and September to November for clear skies.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">Location:</span> Pudong District, Shanghai.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">How to Get There:</span> Fly from Manila to Shanghai Pudong International Airport (approximately 3 hours).</div>
                 </li>

                 <li>
                     <div class="pb-2 pt-2">
                         <b class="text-dark fs-5">Hongya Cave</b>
                     </div>
                     <b class="text-dark"><span class="theme">Highlights:</span></b>
                     <ol class="custom-bullets">
                         <li class="text-dark">A large-scale stilt house complex built along a cliff beside the Yangtze River, showcasing traditional architecture and local culture.</li>
                         <li class="text-dark">Explore shops, restaurants, and tea houses while enjoying beautiful views of the river and city lights at night.</li>
                         <li class="text-dark">The cave is particularly enchanting after dark when illuminated by colorful lights reminiscent of scenes from Spirited Away.</li>

                     </ol>

                     <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> All year round; best viewed at night for stunning visuals.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">Location:</span> Chongqing City, Chongqing Province.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">How to Get There:</span> Fly from Manila to Chongqing Jiangbei International Airport (approximately 4 hours with a layover).
                     </div>
                 </li>

                 <li>
                     <div class="pb-2 pt-2">
                         <b class="text-dark fs-5">Yangshuo</b>
                     </div>
                     <b class="text-dark"><span class="theme">Highlights:</span></b>
                     <ol class="custom-bullets">
                         <li class="text-dark">Known for its dramatic karst landscape along the Li River; perfect for outdoor activities like biking and hiking.</li>
                         <li class="text-dark">Take a bamboo raft ride on the Li River for breathtaking views of limestone peaks and lush greenery.</li>
                         <li class="text-dark">Explore local markets and enjoy authentic Chinese cuisine in this charming town.</li>

                     </ol>

                     <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> April to June and September to October for mild weather.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">Location:</span> Yangshuo County, Guangxi Province.</div>
                     <div class="py-1 text-dark"><span class="theme fw-bold">How to Get There:</span> Fly into Guilin Liangjiang International Airport, then take a bus or taxi.</div>
                 </li>
             </ol>
             <div class="border mt-3 p-3 rounded">
                 <h5 class="text-dark"><span class="theme"> Sample Itinerary:</span> 5 Days / 4 Nights Tour</h5>

                 <div class="py-1 text-dark "><span class="theme fw-bold fs-5">Day-1:</span> Departure from Manila to Zhangjiajie</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Morning:</span> Fly from Manila Ninoy Aquino International Airport (MNL) to Zhangjiajie Hehua Airport (DYG).</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Flight Duration:</span> Approximately 4 hours with a layover.</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Estimated Cost:</span> $300-$500 round trip.</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Afternoon:</span> Check into your hotel in Zhangjiajie.</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Evening:</span> Explore local cuisine and relax.</div>

                 <div class="py-1 text-dark "><span class="theme fw-bold fs-5">Day-2:</span> Zhangjiajie National Forest Park</div>
                 <b class="text-dark"><span class="">Highlights:</span></b>
                 <ol class="custom-bullets">
                     <li class="text-dark">Visit the stunning Zhangjiajie National Forest Park, known for its towering sandstone pillars.</li>
                     <li class="text-dark">Walk across the Glass Bridge, the longest and highest glass bridge in the world.</li>
                     <li class="text-dark">Hike through scenic trails like Golden Whip Stream.</li>
                 </ol>
                 <div class="py-1 text-dark"><span class="theme fw-bold">Best Time to Visit:</span> April to October for pleasant weather.</div>

                 <div class="py-1 text-dark "><span class="theme fw-bold fs-5">Day-3:</span> Travel to Xi'an</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Morning:</span> Fly from Zhangjiajie to Xi'an (approximately 1.5 hours).</div>
                 <b class="text-dark"><span class="">Highlights:</span></b>
                 <ol class="custom-bullets">
                     <li class="text-dark">Visit the Terracotta Warriors, a UNESCO World Heritage site featuring thousands of life-sized clay soldiers from the Qin Dynasty.</li>
                     <li class="text-dark">Explore the ancient city wall of Xi'an and stroll through the bustling Muslim Quarter.</li>
                     <li class="text-dark">Best Time to Visit: March to May and September to November for comfortable temperatures.</li>
                 </ol>

                 <div class="py-1 text-dark "><span class="theme fw-bold fs-5">Day-4:</span> Travel to Shanghai</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Morning:</span>
                     Fly from Xi'an Xianyang International Airport (XIY) to Shanghai Pudong International Airport (PVG) (approximately 2.5
                     hours).
                 </div>
                 <b class="text-dark"><span class="">Highlights:</span></b>
                 <ol class="custom-bullets">
                     <li class="text-dark">Explore the iconic Shanghai skyline along the Bund, featuring modern skyscrapers like the Oriental Pearl Tower and Shanghai Tower.</li>
                     <li class="text-dark">Enjoy a river cruise on the Huangpu River for stunning views of the city at night.</li>

                 </ol>
                 <div class="py-1 text-dark"><span class="fw-bold">Best Time to Visit:</span>
                     March to May and September to November for clear skies.
                 </div>
                 <div class="py-1 text-dark "><span class="theme fw-bold fs-5">Day-5:</span> Departure from Shanghai</div>
                 <div class="py-1 text-dark"><span class="fw-bold">Morning:</span>
                     Last-minute shopping or sightseeing in Shanghai.
                 </div>
                 <div class="py-1 text-dark"><span class="fw-bold">Afternoon:</span>
                     Depart from Shanghai Pudong International Airport (PVG) back to Manila.
                 </div>
                 <div class="py-1 text-dark"><span class="fw-bold">Flight Duration:</span>
                     Approximately 3 hours and 30 minutes.
                 </div>

                 <div class="py-1 text-dark mt-4"><span class="theme fw-bold fs-5 ">Estimated Costs Summary</span></div>
                 <div class="py-1 text-dark"><span class="fw-bold">Airfare (Round Trip)</span></div>
                 <ol class="custom-bullets">
                     <li class="py-1 text-dark">Manila to Zhangjiajie: $300-$500</li>
                     <li class="py-1 text-dark">Zhangjiajie to Xi'an: $100-$200</li>
                     <li class="py-1 text-dark">Xi'an to Shanghai: $100-$200</li>
                     <li class="py-1 text-dark">Shanghai back home: $200-$400</li>
                 </ol>
                 <div class="py-1 text-dark"><span class="fw-bold">Hotel Costs (4 Nights)</span></div>
                 <div class="py-1 text-dark"><span class="fw-bold">Estimated hotel costs range from:</span></div>
                 <ol class="custom-bullets">
                     <li class="py-1 text-dark">Zhangjiajie: $30-$150 per night</li>
                     <li class="py-1 text-dark">Xi'an: $30-$100 per night</li>
                     <li class="py-1 text-dark">Shanghai: $50-$200 per night</li>
                 </ol>
                 <div class="py-1 text-dark ">Total Estimated Hotel Cost for Tour:<span class="theme fw-bold fs-5"> $120 - $600</span></div>
                 <div class="py-1 text-dark ">Total Estimated Cost for Tour (excluding meals and activities)</div>
                 <div class="py-1 text-dark ">Total Cost Range:<span class="theme fw-bold fs-5"> $720 - $1600</span></div>
             </div>

             <p class="custom-font-h6 py-3">
                 This itinerary provides a well-rounded experience of China’s breathtaking landscapes and rich history, perfect for capturing Instagram-worthy moments. From the stunning pillars of
                 Zhangjiajie
                 and the historical significance of the Terracotta Warriors to the vibrant skyline of Shanghai, each destination offers unique experiences that are sure to leave lasting memories. Plan
                 your
                 adventure wisely, considering travel times, best seasons, and budget options for an unforgettable journey!
             </p>

         </div>
     </section>
 <?php $__env->stopSection(); ?>


 <?php $__env->startSection('customPageJS'); ?>
 <?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/community/articles/china/article1.blade.php ENDPATH**/ ?>