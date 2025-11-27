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
                'Amanpulo.jpg',
                'Bohol Beach Club.jpg',
                'Crimson Resort and Spa.webp',
                'Maribago Bluewater Beach Resort.jpg',
                'Miniloc Island Resort.jpg',
                'Nay Palad Hideaway.webp',
                'Plantation Bay Resort & Spa.jpg',
                'Shangri-La_s Boracay Resort and Spa.jpg',
                'Two Seasons Coron Island Resort & Spa.jpg',
            ];
        ?>
        <div class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="3000">
                        <div class="cover-image-main" style="background-image: url('<?php echo e(asset('images/community/ph/PH Article 2/' . $image)); ?>');">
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
                <div class="fs-1 fw-bold ">Must visit Dive Spots in the Philippines</div>
            </div>
        </div>
    </div>

    <section>
        <div class="container">
            <p class="text-dark custom-font-h6">
                A a diver's paradise, offering some of the most breathtaking underwater experiences in the world. With its diverse marine life and stunning coral reefs, here are the must-visit diving
                sites in the Philippines, along with the best times to visit, how to get there, and their location addresses. Discover these incredible spots with Masaya Trip Ph and immerse yourself in
                unforgettable underwater adventures!
            </p>

            <ol>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Tubbataha Reefs Natural Park
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: March to June</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Liveaboards depart from Puerto Princesa, Palawan.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Tubbataha Reefs Natural Park, Sulu Sea, Palawan, Philippines.Tubbataha is a UNESCO World Heritage site known for its pristine coral reefs and diverse marine
                        species. With over 600 species of fish and numerous shark species, this remote destination offers unparalleled diving experiences. The best time to dive here is during the
                        dry
                        season when visibility is excellent.

                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Apo Island
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: December to April</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Dumaguete and take a short boat ride from Malatapay.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Apo Island, Dauin, Negros Oriental, Philippines.Apo Island is famous for its vibrant coral gardens and conservation efforts. The island offers fantastic drift dives where
                        you
                        can encounter sea turtles and colorful fish. The dry season provides calm seas and excellent visibility for divers.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Malapascua Island
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: December to May</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Cebu, then take a bus and a short boat ride.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Malapascua Island, Daanbantayan, Cebu, Philippines.Renowned for being one of the best spots in the world to see thresher sharks, Malapascua Island offers unique diving
                        experiences. The Monad Shoal dive site is particularly popular for early morning dives where you can witness these magnificent creatures up close.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Puerto Galera
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: October to May</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Manila, then take a bus or van followed by a boat ride.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Puerto Galera, Oriental Mindoro, Philippines.Puerto Galera boasts over 40 dive sites suitable for all levels of divers. Notable spots include Canyons and Sabang Wreck,
                        where
                        you can explore vibrant marine life and stunning underwater landscapes.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Anilao
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: November to May</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Manila, then take a bus or van to Batangas followed by a short boat ride.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Anilao, Batangas, Philippines.Anilao is famous for its muck diving and rich biodiversity, making it ideal for macro photography enthusiasts. Dive sites like Twin Rocks
                        offer
                        encounters with unique critters such as seahorses and nudibranchs.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Balicasag Island
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: December to April</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Bohol, then take a boat from Panglao Island.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Balicasag Island, Panglao, Bohol, Philippines.Balicasag Island features stunning coral reefs teeming with marine life. The dive site Divers’ Heaven is perfect for spotting
                        jacks and barracuda, making it an excellent choice for both novice and experienced divers.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Coron
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: October to June</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Busuanga Airport, then take a short van ride.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Coron Bay, Coron, Palawan, Philippines.Coron is famous for its historical wreck dives from World War II, offering divers the chance to explore sunken ships amidst vibrant
                        coral
                        reefs. The clear waters provide excellent visibility, making it a top destination for wreck diving enthusiasts.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Siargao
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: November to April</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Siargao Airport via Manila or Cebu.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Siargao Island, Surigao del Norte, Philippines.While primarily known for surfing, Siargao also offers incredible diving opportunities at Nay Palad Hideaway. Explore vibrant
                        coral reefs and unique marine species in this tranquil setting.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Pescador Island
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: December to May</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Cebu then take a bus followed by a boat ride from Moalboal.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>:
                        Pescador Island, Moalboal, Cebu, Philippines.Pescador Island is renowned for its Sardine Run, where massive schools of sardines create an unforgettable underwater spectacle
                        year-round. Divers can also explore beautiful coral reefs and encounter diverse marine life.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark">
                            Sumilon Island
                        </b>

                    </div>
                    <p class="text-dark"><b class="theme">Best Time to Visit</b>: December to April</p>
                    <p class="text-dark"><b class="theme">How to Get There</b>: Fly into Dumaguete then take a boat ride from Oslob.</p>
                    <p class="text-dark"><b class="theme">Location Address</b>: Sumilon Island Marine Reserve, Oslob, Cebu, Philippines.Sumilon Island features stunning dive sites with
                        opportunities to see blacktip reef sharks and colorful fish species. Its beautiful beaches provide the perfect backdrop for relaxation after an exhilarating day of diving.

                    </p>
                </li>
            </ol>

            <p class="text-dark custom-font-h6 py-3">
                The Philippines is home to some of the most breathtaking diving sites in the world, each offering unique experiences that cater to all levels of divers. From vibrant coral reefs
                teeming with marine life to historical wreck dives, these top destinations promise unforgettable underwater adventures. Book your scuba diving or snorkeling experience now with
                Masaya
                Trip Ph and dive into the wonders of the Philippine seas!

            </p>
        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/community/articles/philippines/article2.blade.php ENDPATH**/ ?>