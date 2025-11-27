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
            $images = ['Amed 2.png', 'Bedugul.jpg', 'Canggu.png', 'Kuta.jpg', 'Mt. Batur.jpg', 'Nusa Dua.png', 'Seminyak.png', 'Tanah Lot Temple 2.jpg', 'Ubud.jpg', 'Uluwatu.jpg'];
        ?>
        <div class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($index === 0 ? 'active' : ''); ?>" data-bs-interval="3000">
                        <div class="cover-image-main" style="background-image: url('<?php echo e(asset('images/community/idn/Bali Article 1/' . $image)); ?>');">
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
                <div class="fs-1 fw-bold ">Best of Bali</div>
            </div>
        </div>
    </div>

    <section>
        <div class="container">
            <p class="text-dark custom-font-h6">
                Bali, often referred to as the "Island of the Gods," is a tropical paradise known for its stunning landscapes, rich culture, and vibrant lifestyle. Whether you’re seeking adventure,
                relaxation, or spiritual enlightenment, Bali has something for everyone. Here’s a comprehensive guide to the best of Bali, including the best time to visit and top destinations on the
                island.
            </p>
            <div class="py-3">
                <h5 class="text-dark">
                    Best Time to Visit <b class="theme">Bali</b>
                </h5>
                <p class="custom-font-h6 text-dark">
                    The ideal time to visit Bali is during the dry season, which runs from April to October. This period offers sunny days, low humidity, and minimal rainfall, making it perfect for
                    outdoor
                    activities like beach lounging, hiking, and exploring temples. The peak tourist months are July and August, so if you prefer fewer crowds, consider visiting in April, May, or
                    September.

                </p>
            </div>
            <div class="pt-3">
                <h5 class="text-dark">
                    Top Destinations in <b class="theme">Bali</b>
                </h5>
            </div>
            <ol>
                <li>
                    <div class="pb-2 pt-2">
                        <b class="theme">Ubud</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Central Bali</b>
                    <p class="custom-font-h6">
                        Amanpulo is a private island resort that epitomizes luxury and seclusion. With its pristine beaches and exclusive villas, it offers an unparalleled experience for those seeking
                        tranquility. Guests can enjoy water activities like snorkeling and diving in crystal-clear waters while being pampered by top-notch service.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Seminyak</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Southwest Bali</b>
                    <p class="custom-font-h6">
                        Seminyak is known for its upscale beach clubs, fine dining restaurants, and trendy boutiques. The beach here is perfect for sunbathing and surfing. Popular spots include Potato
                        Head
                        Beach Club and La Plancha, where you can enjoy stunning sunsets while sipping cocktails.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Tanah Lot Temple</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Tabanan Regency</b>
                    <p class="custom-font-h6">
                        One of Bali's most iconic landmarks, Tanah Lot Temple is perched on a rock formation in the sea. It’s particularly beautiful at sunset when the temple appears to float on the
                        water.
                        This Hindu temple is a must-visit for its breathtaking views and cultural significance.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Kuta Beach</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Southwest Bali</b>
                    <p class="custom-font-h6">
                        Kuta Beach is famous for its vibrant nightlife and surfing opportunities. It’s one of the most popular beaches in Bali, attracting both tourists and locals. The area features
                        numerous
                        bars, restaurants, and shops along the beachfront.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Mount Batur</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Kintamani</b>
                    <p class="custom-font-h6">
                        For adventure seekers, a sunrise hike up Mount Batur is a must-do experience. The trek begins early in the morning, rewarding climbers with breathtaking views of Lake Batur and
                        surrounding mountains at dawn. After your hike, relax in one of the nearby hot springs.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Nusa Dua</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Southeast Bali</b>
                    <p class="custom-font-h6">
                        Nusa Dua is known for its luxury resorts and pristine beaches. It’s an excellent destination for families and couples looking for relaxation and water sports activities like
                        snorkeling
                        and jet skiing. The area also features upscale shopping and dining options.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Uluwatu</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Bukit Peninsula</b>
                    <p class="custom-font-h6">
                        Uluwatu boasts stunning cliffside views and world-class surf breaks. Visit the Uluwatu Temple, perched high on a cliff overlooking the ocean, and enjoy traditional Kecak dance
                        performances at sunset. The beaches here are less crowded but equally beautiful.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Canggu</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Southwest Bali</b>
                    <p class="custom-font-h6">
                        Canggu is a trendy area popular among surfers and digital nomads. With its laid-back vibe, beach clubs like Finns Beach Club, rice field views, and hip cafes, Canggu offers a
                        unique
                        blend of relaxation and social life.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme"> Bedugul</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Central Bali</b>
                    <p class="custom-font-h6">
                        Bedugul is known for its cool climate and beautiful lakes. Visit Ulun Danu Beratan Temple, which appears to float on Lake Beratan during high water levels. The area also offers
                        stunning trekking opportunities through lush forests.

                    </p>
                </li>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="theme">Amed</b>
                    </div>
                    <b class="text-dark"><span class="theme">Location:</span> Northeast Bali</b>
                    <p class="custom-font-h6">
                        Amed is a tranquil fishing village known for its black sand beaches and excellent diving spots. It’s less commercialized than other areas of Bali, making it perfect for those
                        looking
                        to unwind amidst nature while enjoying snorkeling or diving experiences.

                    </p>
                </li>
            </ol>
            <p class="text-dark py-3 custom-font-h6">
                Bali offers a diverse range of experiences that cater to every type of traveler—from cultural exploration in Ubud to beach relaxation in Seminyak or Nusa Dua. With its stunning
                landscapes,
                rich traditions, and warm hospitality, it's no wonder that Bali remains one of the most sought-after travel destinations in the world. Plan your trip during the dry season to make the
                most of
                your visit to this enchanting island!

            </p>

        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/community/articles/indonesia/baliArticle1.blade.php ENDPATH**/ ?>