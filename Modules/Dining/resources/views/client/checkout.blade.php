@extends('hotels::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Voucher Checkout')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('customPageCSS')
    <style>
        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
         .cover-image-main {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }
    </style>
    @vite(['resources/assets/sass/app.scss'], 'build-dining')
@endsection
@section('content')

<section class="trending pt-4 pb-0 bg-grey">
    <div class="container">
        <nav aria-label="breadcrumb" class="d-block mt-4">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dining/restaurant/{{ $restaurant->id }}">{{ $restaurant->name }}</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page"> {{ $masaya->translate('Checkout') }}</li>
            </ul>
        </nav>
        <div id="dining-app">
            <checkout 
                :transaction="{{ json_encode($transaction) }}" 
                :payment_gateways="{{ json_encode($payment_gateways) }}"
                :user_voucher="{{ json_encode($user_voucher) }}"
                :voucher_restaurant="{{ json_encode($voucher_restaurant) }}"
                :restaurant="{{ json_encode($restaurant) }}"
                :profile="{{ json_encode($profile) }}"
                :masaya_points="{{ json_encode($masaya_points) }}"
            />
        </div>
    </div>
</section>

@include('masayapoints::partials.insufficient')

@endsection


@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-dining')
@endsection

