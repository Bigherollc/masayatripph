@extends('membership::layouts.master')
@section('title', 'Masaya Trip - My Account')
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
                transform: translateY(-8px);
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
                transform: translateY(-8px);
            }
        }


        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }

        .headerBg {
            position: relative;
            background-image: url({{ asset('images/header/header1.png') }});
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }


        .nav-tabs > li.nav-item button {
            border-radius: 10px;
            padding: 15px;
            margin: 0;
            line-height: inherit;
            border: 0 !important;
            display: inline-block;
            width: 100%;
        }

        .nav-tabs > li.nav-item button {
            text-transform: uppercase;
            font-weight: 500;
        }

        .nav-tabs > li.nav-item button.active {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }


        .nav-tabs > li.nav-item button.active:hover {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }

        .nav-tabs > li.nav-item button:hover {
            color: #f614cd !important;
            background: #ffffff;
            text-decoration: underline;
        }

        .nav-tabs > li.nav-item button i {
            color: inherit !important;
        }

        .nav-tabs > li.nav-item button.active i {
            color: #f614cd;
        }


        .nav-tabs > li.nav-item button:hover i {
            color: #f614cd;
        }

    </style>
    @vite('resources/assets/sass/app.scss', 'build-masaya-points')
    @vite('resources/assets/sass/app.scss', 'build-bookings')

@endsection
@section('content')
    <div class="hero">
        <div class="hero-video" style="z-index: 1 !important;">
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
            <div style="width: 100%; height: 100%; max-width: unset;align-items: start"
                 class=" hero-content tw-flex  tw-py-10">
                <div class="container">
                    <div class="fs-1 text-white ">
                        Hello, {{auth()->user()->title}} {{auth()->user()->firstName}}
                    </div>
                    <div class="fs-1 text-white ">
                        Welcome to {{config('app.name')}}
                    </div>
                    <div class="text-white">
                        Have a wonderful day!
                    </div>
                </div>
            </div>
        </div>
        @if(isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan))
        <div  style="z-index: 2 !important;" class="md:tw-relative container tw-shadow">
            <div class="tw-bg-pink-50 md:tw-absolute tw-flex tw-p-8  md:tw-p-16 -tw-top-[25rem] tw-right-16 md:tw-w-[500px] tw-rounded  tw-flex-col tw-bg-[#F8F9FA]  tw-text-slate-600 ">
                <div >
                    <p class="tw-text-2xl tw-text-slate-900">{{auth()->user()->lastName}}, {{auth()->user()->firstName}}</p>
                    <div class="d-flex align-items-center gx-2">
                        @if(isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan))
                            {{--                            <img style="height: 20px" src="{{asset('assets/images/plans/'.strtolower(auth()->user()->membership_plan[0]->name).'.png')}}" class="tw-mr-2">--}}
                            <span class="tw-mr-2">{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display)) }} </span>  |
                        @endif
                        <span class="tw-ml-2">{{auth()->user()->membership_number}}</span>
                    </div>

                </div>
                <div class="tw-grid tw-grid-cols-2 mt-2">
                    <div>
                        <p class="tw-text-slate-900  tw-text-xl">Masaya Points</p>
                        <p class="tw-text-2xl tw-font-semibold tw-text-slate-900">{{ number_format($masaya_points->available_points ?? 0) }}</p>
                    </div>
                    {{-- <div>
                        <p class="tw-text-slate-900 tw-text-xl">Epic Points</p>
                        <p class="tw-text-2xl tw-font-semibold tw-text-slate-900">0</p>
                    </div> --}}
                </div>
                <hr class="my-1">
                <div class="my-3 tw-grid tw-grid-cols-2">
                    {{--                        <a href="/membership/my-account#bookings" class="tw-text-pink-400 tw-underline">Latest transaction </a>--}}
                    <a href="/membership/my-account#masaya-points" class="tw-text-pink-400 tw-underline">Buy Masaya Points </a>
                    {{--<a href="#" class="tw-text-pink-400 tw-underline">Buy Epic Points </a>--}}
                </div>
                <div class="tw-bg-pink-100 tw-p-4 tw-text-slate-600 ">
                    <p class="tw-text-xl tw-text-pink-400">Your "Year in Review" is ready!</p>
                    <p>Explore your travel achievements now.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
    <div class="container py-8 mb-11 mt-8">


        @php

            $links = [
                ['link'=> '/membership/my-account#profile', 'label' => 'Profile', 'icon' => 'fa fa-user-circle'],
                ['link'=> '/membership/my-account#masaya-points', 'label' => 'Masaya Points', 'icon' => 'fa fa-star'],
                ['link'=> '/membership/my-account#bookings', 'label' => 'Bookings', 'icon' => 'fa fa-building'],
                ['link'=> '/membership/my-account#membership', 'label' => 'Membership', 'icon' => 'fa fa-credit-card'],
                ['link'=> '/membership/my-account#coupons', 'label' => 'Coupons', 'icon' => 'fa fa-tag'],
                ['link'=> '/membership/my-account#dining-voucher', 'label' => 'Dining Vouchers', 'icon' => 'fa fa-gift'],
            ];

            if(! count(auth()->user()->membership_plan)) {
                $links = array_filter($links, function($obj) {
                    return $obj['label'] !== 'Masaya Points';
                });
            }

        @endphp
        <div class="row tw-pt-4">
            <div class="col-md-12">
                <ul class="nav nav-tabs d-flex " id="myTab" role="tablist">
                    @foreach($links as $index => $link)
                        <li class="nav-item me-4" role="presentation">
                            <button class="nav-link fst-normal {{$index === 0 ? 'active' : ''}}" id="{{\Illuminate\Support\Str::slug($link['label'])}}-tab" data-bs-toggle="tab" data-bs-target="#{{\Illuminate\Support\Str::slug($link['label'])}}" type="button" role="tab" aria-controls="{{\Illuminate\Support\Str::slug($link['label'])}}" aria-selected="true">
                                <i class="{{$link['icon']}} me-2"></i>{{$link['label']}}
                            </button>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content " id="myTabContent">
                    <div class="tab-pane show active" id="profile" role="tabpanel" aria-labelledby="profile">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <livewire:membership::form-membership-profile wire:key="profile-{{\Illuminate\Support\Str::uuid()}}"/>
                            <hr class="mt-8 mb-8">
                            <livewire:membership::form-membership-password wire:key="profile-{{\Illuminate\Support\Str::uuid()}}"/>
                        </div>
                    </div>
                    <div class="tab-pane" id="masaya-points" role="tabpanel" aria-labelledby="masaya-points">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded" id="app-masaya-points">
                            <purchase :user="{{ json_encode(auth()->user()) }}" :currency="{{session('currency') ?? 'PHP'}}"/>
                        </div>
                    </div>

                    <div class="tab-pane" id="bookings" role="tabpanel" aria-labelledby="bookings">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-bookings">
                                <bookings :translations="{{ json_encode([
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
                                ]) }}" />
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="membership" role="tabpanel" aria-labelledby="bookings">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-membership">
                                <x-membership::membership-details :plans="$plans" :bg_color="$bg_color"/>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="coupons" role="tabpanel" aria-labelledby="coupons">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">

                            <x-membership::user-coupons :data="auth()->user()->coupons"/>
                        </div>
                    </div>
                    <div class="tab-pane" id="dining-vouchers" role="tabpanel" aria-labelledby="dining-vouchers">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <x-membership::user-dining-vouchers :data="auth()->user()->diningVouchers"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--        <div class="row tw-pt-16 gx-4">--}}
        {{--            <div class="col-md-8 tw-bg-[#F8F9FA] ">--}}
        {{--                <div class=" tw-p-8">--}}
        {{--                    <p class="tw-text-xl">--}}
        {{--                        If you have existing bookings with us--}}
        {{--                    </p>--}}
        {{--                    <p>--}}
        {{--                        Enjoy priority online check-in and earn Asia Miles and Status Points for this trip. Link your booking with the "Add a booking" function by entering your booking reference or e-ticket number.--}}
        {{--                    </p>--}}
        {{--                    <div class="tw-my-4">--}}
        {{--                        <a href="/listBooking" class="tw-text-pink-400 tw-underline">Latest transaction </a>--}}
        {{--                    </div>--}}
        {{--                    <div>--}}
        {{--                        <small>For redemption hotels, cars and experiences, you'll be able to find these on the Asia Miles Manage redemption booking page.</small>--}}
        {{--                    </div>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--            <div class="col-md-4  ">--}}
        {{--                <div  class="tw-bg-[#F8F9FA] h-100 tw-h-100 tw-p-8 d-flex flex-column align-content-around">--}}
        {{--                    <div>--}}
        {{--                        <p class="tw-text-xl">--}}
        {{--                            Don't have a booking yet?--}}
        {{--                        </p>--}}
        {{--                        <p>--}}
        {{--                            Book a trip and start planning your next getaway with us now.--}}
        {{--                        </p>--}}
        {{--                    </div>--}}
        {{--                    <div class="tw-mt-16">--}}
        {{--                        <a href="/listBooking" class="tw-text-pink-400 tw-underline">Latest transaction </a>--}}
        {{--                    </div>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </div>--}}
        {{--        <div class="fs-3 tw-mt-16">Benefits & rewards</div>--}}
        {{--        <div class="row  tw-bg-[#F8F9FA]">--}}
        {{--            <div class="col-md-8">--}}
        {{--                <div class="tw-p-8">--}}
        {{--                    <div class="mt-4">--}}
        {{--                        <div class="d-flex justify-content-between tw-bg-red-500 w-100">--}}
        {{--                            <div>--}}
        {{--                                <p class="tw-text-slate-900 tw-text-xl">Masaya Points</p>--}}
        {{--                                <p class="tw-text-2xl tw-font-semibold tw-text-slate-900">0</p>--}}
        {{--                            </div>--}}
        {{--                        </div>--}}
        {{--                        <a href="#" class="tw-text-pink-400 tw-underline">View now </a>--}}
        {{--                    </div>--}}
        {{--                    <hr class="my-3">--}}
        {{--                    <div class="tw-grid tw-grid-cols-2 mt-4">--}}
        {{--                        <div>--}}
        {{--                            <p class="tw-text-slate-900 tw-text-xl">Epic Points</p>--}}
        {{--                            <p class="tw-text-2xl tw-font-semibold tw-text-slate-900">0</p>--}}
        {{--                        </div>--}}
        {{--                    </div>--}}
        {{--                    <hr class="my-3">--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </div>--}}
    </div>
@endsection
@section('customPageJS')
    @vite('resources/assets/js/app.js', 'build-masaya-points')
    @vite('resources/assets/js/app.js', 'build-bookings')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            // Check if there is a hash in the URL
            const hash = window.location.hash;
            if (hash) {
                const triggerEl = document.querySelector(`#myTab button[data-bs-target="${hash}"]`);
                if (triggerEl) {
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        });

        $(document).ready(function() {
            // Bind to the hashchange event
            $(window).on('hashchange', function() {
                // Get the current hash
                var hash = window.location.hash;
                if (hash) {
                    const triggerEl = document.querySelector(`#myTab button[data-bs-target="${hash}"]`);
                    if (triggerEl) {
                        const tab = new bootstrap.Tab(triggerEl);
                        tab.show();
                    }
                }
            });
        });

    </script>
    <script>
        function confirmChangePlan(event, action) {
            event.preventDefault();

            let confirmAction = confirm("{{ __('messages.confirm_change_plan') }}".replace(':action', action));
            if (confirmAction) {
                window.location.href = event.currentTarget.href; // Proceed if confirmed
            }
        }
        function confirmBuyPlan(event, action) {
            event.preventDefault();

            let confirmAction = confirm("{{ __('messages.confirm_buy_plan') }}".replace(':action', action));
            if (confirmAction) {
                window.location.href = event.currentTarget.href; // Proceed if confirmed
            }
        }
    </script>

@endsection
