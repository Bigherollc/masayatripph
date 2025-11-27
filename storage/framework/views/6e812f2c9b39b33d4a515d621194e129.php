<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Article'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <style>
        /* Your existing CSS here */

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

        /* New Styles for Article Details */
        .article-header {
            position: relative;
            height: 400px; /* Adjust height as needed */
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            padding: 30px;
        }

        .article-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: white;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .article-meta .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .article-meta .meta-item i {
            font-size: 1.1rem;
        }

        .article-tags {
            display: flex;
            gap: 10px;
        }

        .article-tags span {
            background-color: #f614cd;
            color: #fff;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        .article-content {
            padding: 40px 0;
        }

        .article-content p {
            line-height: 1.8;
            font-size: 1rem;
            color: #444;
            margin-bottom: 20px;
        }

        .article-content ol {
            padding-left: 20px;
        }

        .article-content li {
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .author-box {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px;
            background-color: #f9f9f9;
            border-radius: 10px;
            margin-top: 40px;
        }

        .author-box img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }

        .author-box-content h5 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .author-box-content p {
            margin-bottom: 0;
            font-size: 0.9rem;
            color: #666;
        }

        .author-box-content .bio {
            margin-top: 10px;
            line-height: 1.5;
        }

    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="article-header" style="background-image: url('<?php echo e(asset('images/community/ph/PH Article 1/Batanes.jpg')); ?>');">
        <div class="position-absolute container bottom-0 text-white mb-3">
             <a href="/community#articles" class="text-white pb-2" style="z-index: 2; position: relative;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 15.75 3 12m0 0 3.75-3.75M3 12h18" />
                </svg>
                Back
            </a>
            <h1 class="article-title">Top 10 Best Destinations in the Philippines</h1>
            <div class="article-meta">
                <div class="meta-item">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=2788&auto=format&fit=crop" alt="Author" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    <span>By Jane Doe</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-calendar-alt"></i>
                    <span>Published: September 25, 2025</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-clock"></i>
                    <span>4 min read</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-tags"></i>
                    <div class="article-tags">
                        <span>Culture</span>
                        <span>Adventure</span>
                    </div>
                </div>
            </div>
            <div class="article-meta mt-2">
                <div class="meta-item">
                    <i class="fa fa-globe"></i>
                    <span>Country: Philippines</span>
                </div>
                <div class="meta-item">
                    <i class="fa fa-map-marker-alt"></i>
                    <span>State: Luzon</span>
                </div>
            </div>
        </div>
    </div>


    <section class="article-content">
        <div class="container">
            <p>
                The Philippines is a breathtaking archipelago that boasts some of the most stunning landscapes and vibrant cultures in the world. With over 7,000+ islands to explore, it’s a
                paradise for travelers seeking adventure, relaxation, and unforgettable experiences. Here’s a guide to the top destinations in the Philippines that you simply cannot miss.
            </p>

            <ol>
                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark"><span class="theme">Palawan</span>: The Last Ecological Frontier</b>
                    </div>
                    <p>Palawan is often hailed as the most beautiful island in the world, featuring pristine beaches, crystal-clear waters, and lush jungles. El Nido and Coron are must-visit spots for
                        their enchanting lagoons and world-class diving sites. Explore the Puerto Princesa Subterranean River, a UNESCO World Heritage Site, and immerse yourself in the
                        biodiversity of this tropical paradise.
                    </p>
                </li>

                <li>
                    <div class="pb-2 pt-4">
                        <b class="text-dark"><span class="theme">Leyte & Samar</span>: Off-the-Beaten-Path Gems</b>
                    </div>
                    <p>
                        These islands are known for their stunning natural beauty including rock formations, caves, and vast coral gardens. Leyte’s historical significance during World War II adds
                        depth to your visit while Samar offers pristine beaches perfect for relaxation.
                    </p>
                </li>
            </ol>
            <p class="text-dark py-4">
                The Philippines is a treasure trove of breathtaking destinations that cater to every type of traveler—from adventure seekers to beach bums and culture enthusiasts. With its rich
                biodiversity, vibrant cultures, and stunning landscapes, each destination offers unique experiences that will leave you enchanted. So pack your bags and get ready to explore this
                tropical paradise, check out our deals today and get an exciting deals when you sign up as a member.
            </p>

            <div class="author-box">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=2788&auto=format&fit=crop" alt="Author Image">
                <div class="author-box-content">
                    <h5>About the Author</h5>
                    <p>Jane Doe</p>
                    <p class="bio">Jane is a travel enthusiast and writer with a passion for exploring the world's most beautiful and unique destinations. Her love for adventure and rich cultural experiences fuels her writing.</p>
                </div>
            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/community/articles/philippines/article1.blade.php ENDPATH**/ ?>