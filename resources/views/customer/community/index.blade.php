@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', __('messages.masaya_trip_community'))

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
                    <span class="subtext text-lg-start text-center">{{ __('messages.unlock_amazing_adventures') }}</span>
                    <h2 class="text-lg-start text-center">{{ __('messages.book_exciting_tours_experiences') }}</h2>
                    <p class="text-lg-start text-center">
                        {{ __('messages.explore_best_attractions_description') }}</p>
                    <a href="#articles" class="d-inline-flex nir-btn-black px-5">{{ __('messages.explore') }}</a>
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
                <x-article-card articleID="ph-1" image="{{ asset('images/community/ph/beach.jpg') }}" title="{{ __('messages.article_ph_1_title') }}"
                    description="{{ __('messages.article_ph_1_description') }}"
                    style="col-lg-7" />

                <x-article-card articleID="ph-2" image="{{ asset('images/community/ph/mandarin.jpg') }}" title="{{ __('messages.article_ph_2_title') }}"
                    description="{{ __('messages.article_ph_2_description') }}"
                    style="col-lg-5" />

                <x-article-card articleID="ph-3" image="{{ asset('images/community/ph/henann2.jpg') }}" title="{{ __('messages.article_ph_3_title') }}"
                    description="{{ __('messages.article_ph_3_description') }}"
                    style="col-12" />


                <x-article-card articleID="bali-1" image="{{ asset('images/community/idn/beachView.webp') }}" title="{{ __('messages.article_bali_1_title') }}"
                    description="{{ __('messages.article_bali_1_description') }}"
                    style="col-lg-5" />



                <x-article-card articleID="bali-2" image="{{ asset('images/community/idn/muliaCourt.webp') }}" title="{{ __('messages.article_bali_2_title') }}"
                    description="{{ __('messages.article_bali_2_description') }}"
                    style="col-lg-7" />

                <x-article-card articleID="china-1" image="{{ asset('images/community/china/China Article 1/Shanghai Skyline 2.jpg') }}" title="{{ __('messages.article_china_1_title') }}"
                    description="{{ __('messages.article_china_1_description') }}"
                    style="col-lg-7" />
                <x-article-card articleID="china-2" image="{{ asset('images/community/china/China Article 2/Fall.jpg') }}" title="{{ __('messages.article_china_2_title') }}"
                    description="{{ __('messages.article_china_2_description') }}"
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
