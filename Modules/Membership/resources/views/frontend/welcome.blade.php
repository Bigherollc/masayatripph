@extends('membership::layouts.master')
@section('title', 'Masaya Trip - Membership')
@section('customPageCSS')
    <style>
        .hero {
            position: relative;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 60px;

        }

        .hero-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .hero-video {
            position: relative;
            height: 70vh;
            /* Full viewport height */
            width: 100%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-video video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .hero-carousel {
            height: 70vh;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }


        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 5;
            max-width: 720px;
        }


        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }


        @media (min-width: 992px) {

            .hero {
                position: relative;
                height: 70vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                margin-bottom: 120px;

            }

        }


        .hotel-custom-dropdown input {
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .hotel-custom-dropdown input:focus {
            border: 0px solid;
            outline: none;

        }



        .destination-card-content h1 {
            font-size: 42px;
        }


        @media (max-width: 768px) {
            .destination-card {
                height: 20rem;
            }

            .destination-description {
                bottom: 5%;
            }


        }

        @media (max-width: 425px) {

            .destination-card-content h1 {
                font-size: 32px;
            }

        }



        .destination-card:hover .destination-description {
            bottom: 5%;
        }

        .destination-card:hover .destination-backdrop {
            backdrop-filter: blur(5px);
        }


        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00;
        }


        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }


        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }
        .hero{
            height: 45vh;
            margin-bottom: unset;
        }

    </style>
@endsection
@section('content')
    {{-- <x-language-prompt /> --}}

    <div class="hero">
        <div class="hero-video">
            @if (!empty($banners) && count($banners))
                @if ($banners[0]['banner'] == 'video')
                    <video autoplay muted loop id="vid">
                        <source src="{{ Storage::url($banners[0]['path']) }}" type="video/mp4">
                    </video>
                @else
                    <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($banners as $banner)
                                <div class="carousel-item " data-bs-interval="5000">
                                    <div class="hero-carousel"
                                         style="background-image: url('https://images.squarespace-cdn.com/content/v1/569e766e69492e9dd5373ef6/1462270073092-BDJLTMJTG5ULR05OUJMI/paris-alexander--web_25.jpg?format=1500w');">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <video autoplay muted loop id="vid">
                    <source src="{{ asset('customer/images/tour.mp4') }}" type="video/mp4">
                </video>

            @endif

            <div class="hero-gradient"></div>
            <div style="width: 100%; height: 100%; max-width: unset;align-items: start; justify-content: end" class=" hero-content tw-flex tw-items-end tw-py-10">
                <div class="container">
                    <div class="fs-1 text-white ">
                        Hello, {{auth()->user()->title}} {{auth()->user()->firstName}}
                    </div>
                    <div class="fs-1 text-white ">
                        Welcome to {{config('app.name')}}
                    </div>
                    <div class="text-white">
                        It's great to have you on board.
                    </div>
                    <div class="text-white">
                        Lets get going
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="container tw-py-12 tw-flex tw-flex-col tw-space-y-4">
        <div class="fs-2 ">
            Experience Exceptional Travel with Masaya Trip
        </div>
        <div class="tw-max-6xl">
            Masaya Trip is an innovative online travel agency dedicated to providing exceptional tour experiences. We specialize in creating personalized itineraries that ensure each traveler enjoys a unique adventure tailored to their interests and preferences. Our team is passionate about travel and committed to delivering memorable experiences for every customer.
        </div>
    </div>
    <div class="container tw-py-12 tw-flex tw-flex-col tw-space-y-4">
        <div class="fs-2 ">
            Membership Benefits
        </div>
        <div class="tw-max-6xl">
            Joining the Masaya Membership Program unlocks a world of exclusive benefits designed to enhance your travel experience:
        </div>
        <div class="prose">
            <ol>
                <li>Tailored Itineraries Just for You
                    Enjoy access to customized itineraries that reflect your personal travel style. Whether you seek cultural immersion, adventure, or relaxation, our expert team will craft a journey that resonates with your desires.
                </li>
                <li>Exclusive Discounts and Offers
                    As a member, you will receive special discounts on tours, accommodations, and activities, allowing you to explore at a more affordable price.
                </li>
                <li>Members-Only Earning Program
                    <ul>
                        <li>Buy-In for Points: Earn points with every booking you make through Masaya Trip. The more you travel, the more points you accumulate!
                        </li>
                        <l>Redeem Exclusive Deals: Use your points to unlock special deals and discounts available only to members. Enjoy unique experiences at no extra cost!
                        </l>
                    </ul>
                </li>
                <li>Level Up Your Membership Tier
                    <ul>
                        <li>As you earn points, you can level up to higher membership tiers that offer even more benefits and privileges.</li>
                        <li>Each tier comes with its own set of exclusive rewards, including additional discounts, priority access to new tours, and personalized concierge services.</li>
                    </ul>
                </li>
                <li></li>
                <li></li>
            </ol>
        </div>
    </div>
@endsection
