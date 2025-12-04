@extends('masayapoints::layouts.master')
@section('title', 'Masaya Trip - Membership')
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

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }

        .two-line {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-size: 14px;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build-checkout')
    @vite(['resources/assets/sass/app.scss'], 'build-checkout')
@endsection
@section('content')
    <div class="container py-8">
        <div id="checkout-app">
            <div class="">
                <div class="row">
                    <div class="col-md-7">
                        @if (isset($cancellationPolicy))
                            <div class="alert alert-light text-dark">
                                <h5 class="font-weight-bold text-dark">Cancellation Policy</h5>
                                <p class="text-dark">
                                    {{ $cancellationPolicy->cancellationFee == 0 ? 'Free Cancellation' : $cancellationPolicy->cancellationFee . '% Cancellation Fee' }}
                                </p>
                                <p class="text-dark">
                                    {{ $cancellationPolicy->daysToCancel > 0 ? 'Cancellation is allowed ' . $cancellationPolicy->daysToCancel . ' days prior to your booked date.' : 'Cancellation is allowed until check-in.' }}
                                </p>
                                <div class="mt-2 text-dark">
                                    {!! $cancellationPolicy->policy !!}
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-5">
                        <checkout :amount="{{ 1000 }}" :masaya-amount="{{ 1750 }}"
                            :currency="{{ json_encode('PHP') }}"
                            :order-id="{{ json_encode(\Illuminate\Support\Str::random(12)) }}"
                            :merchant-order-id="{{ json_encode(now()) }}" :transaction-id="{{ json_encode('3') }}"
                            :coupons="{{ json_encode(\Modules\Coupon\Models\Coupon::all()) }}" />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-checkout')
@endsection
