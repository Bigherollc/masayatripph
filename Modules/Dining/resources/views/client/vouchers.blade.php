@extends('masayapoints::layouts.master')
@section('title', 'Masaya Trip - Reserve')
@section('customPageCSS')
    <style>
        .btn:focus {
            outline: none !important;
            box-shadow: none !important;
        }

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

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }
    </style>

    @vite(['resources/assets/sass/app.scss'], 'build-dining')
@endsection

@section('content')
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
                            Coupons and Deals
                        </div>
                        <div class="text-white">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium animi blanditiis culpa
                            dicta dolore ducimus.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="dining-app">
        <vouchers :user="{{ auth()->user() }}" :vouchers="{{ $vouchers }}"></vouchers>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-dining')
@endsection
