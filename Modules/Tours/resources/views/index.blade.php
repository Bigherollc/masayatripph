@extends('tours::layouts.master')
@section('title', 'Masaya Trip - Tours')
@section('customPageCSS')
    @vite(['resources/assets/sass/app.scss', 'resources/assets/js/app.js'], 'build-tours')
    <style>
        .headerBg {
            position: relative;
            /* background-image: url({{ asset('images/header/header2.png') }}); */
            background-color: white;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* background-color: rgba(0, 0, 0, 0.3); */
            z-index: 1;
        }
    </style>
    {{ module_vite('build-tours', 'resources/assets/sass/app.scss') }}
@endsection
@section('content')
    <div id="app-tours">
        <tours
            :translations="{{ json_encode(
                array_merge(
                    config('tour.tour_translations')
                        ? array_map(function ($key) {
                            return __($key);
                        }, config('tour.tour_translations'))
                        : [],
                    [
                        // Country names
                        'indonesia' => __('messages.indonesia'),
                        'philippines' => __('messages.philippines'),
                        'singapore' => __('messages.singapore'),
                        'thailand' => __('messages.thailand'),
                        'malaysia' => __('messages.malaysia'),
                        'vietnam' => __('messages.vietnam'),
                        'singapore_city' => __('messages.singapore_city'),
            
                        // Major Southeast Asian cities
                        'manila' => __('messages.manila'),
                        'city_of_manila' => __('messages.city_of_manila'),
                        'cebu' => __('messages.cebu'),
                        'davao' => __('messages.davao'),
                        'boracay' => __('messages.boracay'),
                        'palawan' => __('messages.palawan'),
                        'baguio' => __('messages.baguio'),
                        'malay' => __('messages.malay'),
                        'bangkok' => __('messages.bangkok'),
                        'phuket' => __('messages.phuket'),
                        'chiang_mai' => __('messages.chiang_mai'),
                        'pattaya' => __('messages.pattaya'),
                        'jakarta' => __('messages.jakarta'),
                        'bali' => __('messages.bali'),
                        'yogyakarta' => __('messages.yogyakarta'),
                        'ubud' => __('messages.ubud'),
                        'kuala_lumpur' => __('messages.kuala_lumpur'),
                        'penang' => __('messages.penang'),
                        'langkawi' => __('messages.langkawi'),
                        'ho_chi_minh_city' => __('messages.ho_chi_minh_city'),
                        'hanoi' => __('messages.hanoi'),
                        'da_nang' => __('messages.da_nang'),
                        'hoi_an' => __('messages.hoi_an'),
                    ],
                ),
            ) }}" />
    </div>
@endsection
@section('customPageJS')
    {{ module_vite('build-tours', 'resources/assets/js/app.js') }}
@endsection
