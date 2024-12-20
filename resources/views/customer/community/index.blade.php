@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Community')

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
    </style>
@endsection

@section('content')

    <section class="pt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="d-flex flex-column align-items-center align-items-lg-start col-lg-5 col-xl-7 gap-3">
                    <span class="subtext text-lg-start text-center">Unlock Amazing Adventures</span>
                    <h2 class="text-lg-start text-center">Book Exciting Tours & Experiences</h2>
                    <p class="text-lg-start text-center">
                        Explore the best attractions and local activities at your destination. From city tours to adventure trips, choose from a wide variety of tickets for
                        guided tours and self-paced exploration that make your trip memorable.</p>
                    <a href="#articles" class="d-inline-flex nir-btn-black px-5">Explore</a>
                </div>
                <div class="col-lg-7 col-xl-5 d-flex justify-content-center overflow-hidden pt-lg-0 pt-5">
                    <div id="shuffle-grid" class="grid-container"></div>
                </div>
            </div>
        </div>
    </section>
    <section id="articles">
        <div class="container">
            <div class="row g-3">
                <x-article-card articleID="ph-1" image="{{ asset('images/community/ph/beach.jpg') }}" title="Top 10 Best Destinations in the Philippines "
                    description=" The Philippines is a breathtaking archipelago that boasts some of the most stunning landscapes and vibrant cultures in the world. With over 7,000+ islands to explore, it’s a
                            paradise for travelers seeking adventure, relaxation, and unforgettable experiences. Here’s a guide to the top destinations in the Philippines that you simply cannot miss."
                    style="col-lg-7" />

                <x-article-card articleID="ph-2" image="{{ asset('images/community/ph/mandarin.jpg') }}" title="Must visit Dive Spots in the Philippines "
                    description="A a diver's paradise, offering some of the most breathtaking underwater experiences in the world. With its diverse marine life and stunning coral reefs, here are the must-visit diving sites in the Philippines, along with the best times to visit, how to get there, and their location addresses. Discover these incredible spots with Masaya Trip Ph and immerse yourself in unforgettable underwater adventures!"
                    style="col-lg-5" />

                <x-article-card articleID="ph-3" image="{{ asset('images/community/ph/henann2.jpg') }}" title="Top 10 Most Beautiful Beach Resorts in the Philippines "
                    description="The Philippines is a tropical paradise known for its stunning beaches and luxurious resorts. Here’s a guide to the 10 Most Beautiful Beach Resorts in the Philippines, featuring top destinations like Bohol, Boracay, Siargao, and Nay Palad Hideaway."
                    style="col-12" />


                <x-article-card articleID="bali-1" image="{{ asset('images/community/idn/beachView.webp') }}" title="Best of Bali"
                    description='Bali, often referred to as the "Island of the Gods," is a tropical paradise known for its stunning landscapes, rich culture, and vibrant lifestyle. Whether you’re seeking adventure, relaxation, or spiritual enlightenment, Bali has something for everyone. Here’s a comprehensive guide to the best of Bali, including the best time to visit and top destinations on the island.'
                    style="col-lg-5" />



                <x-article-card articleID="bali-2" image="{{ asset('images/community/idn/muliaCourt.webp') }}" title="Best Bali Cafés to Check Out"
                    description="Bali, frequently referred to as the Island of Gods, apart from its stunning landscapes, is getting acknowledged for its thriving gastronomy. Bali has developed into a food paradise, with a wide variety of visually pleasing cafés serving both local specialties and foreign fare. If you don’t know which cafés to try, scroll through our list of five of the island's greatest cafés, each of which provides a distinctive eating experience."
                    style="col-lg-7" />

                <x-article-card articleID="china-1" image="{{ asset('images/community/china/China Article 1/Shanghai Skyline 2.jpg') }}" title="Best IG-Worthy Spots in China"
                    description="China is a vast country filled with stunning landscapes, rich history, and vibrant culture. Here’s a detailed guide to the best IG-worthy spots and things to do in China, focusing on top destinations like Zhangjiajie, Chongqing, Xi'an (Terracotta Warriors), Shanghai, and Xiamen. Each section includes highlights, best times to visit, how to get there, and estimated costs for a 5-day, 4-night tour."
                    style="col-lg-7" />
                <x-article-card articleID="china-2" image="{{ asset('images/community/china/China Article 2/Fall.jpg') }}" title="China's Best IG-Worthy Spots: A Seasonal Guide"
                    description="China is a treasure trove of stunning landscapes and cultural landmarks, making it a perfect destination for Instagram enthusiasts. Here’s a comprehensive guide to the best IG-worthy spots and things to do in China, organized by season, including top destinations near Manila, how to get there, the best time to visit, and estimated costs for a 5-day, 4-night tour featuring Zhangjiajie, Chongqing, Harbin, Shanghai, and Xiamen."
                    style="col-lg-5" />
            </div>
        </div>
    </section>


@endsection

@section('customPageJS')

    <script>
        const images = [
            "{{ asset('images/community/idn/beachView.webp') }}",
            "{{ asset('images/community/ph/beach.jpg') }}",
            "{{ asset('images/community/idn/muliaCourt.webp') }}",
            "{{ asset('images/community/ph/henann1.jpg') }}",
            "{{ asset('images/community/idn/oceanPool.webp') }}",
            "{{ asset('images/community/ph/henann2.jpg') }}",
            "{{ asset('images/community/idn/pool.jpg') }}",
            "{{ asset('images/community/ph/boholShores.jpg') }}",
            "{{ asset('images/community/ph/mandarin.jpg') }}"
        ];

        const gridContainer = document.getElementById("shuffle-grid");

        // Initialize positions in a 3x3 grid
        const positions = [{
                x: 10,
                y: 10
            }, {
                x: 120,
                y: 10
            }, {
                x: 230,
                y: 10
            },
            {
                x: 10,
                y: 120
            }, {
                x: 120,
                y: 120
            }, {
                x: 230,
                y: 120
            },
            {
                x: 10,
                y: 230
            }, {
                x: 120,
                y: 230
            }, {
                x: 230,
                y: 230
            }
        ];

        // Shuffle function
        function shuffle(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
        }

        // Function to create and position grid items
        function createGrid() {
            images.forEach((src, index) => {
                const div = document.createElement("div");
                div.className = "grid-item";
                div.style.backgroundImage = `url(${src})`;
                div.style.transform = `translate(${positions[index].x}%, ${positions[index].y}%)`;
                gridContainer.appendChild(div);
            });
        }

        // Function to animate shuffling
        function animateShuffle() {
            const gridItems = document.querySelectorAll('.grid-item');
            shuffle(positions);

            gridItems.forEach((item, index) => {
                const {
                    x,
                    y
                } = positions[index];
                item.style.transform = `translate(${x}%, ${y}%)`;
            });
        }

        // Initial load and setInterval to shuffle images every 3 seconds
        createGrid();
        setInterval(animateShuffle, 3000);
    </script>


@endsection
