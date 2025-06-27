@extends('customer.components.layout')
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

        .hero {
            height: 45vh;
            margin-bottom: unset;
        }

    </style>
@endsection
@section('content')
    {{-- <x-language-prompt /> --}}

    @if(\Illuminate\Support\Facades\Auth::check())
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
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium animi blanditiis culpa
                            dicta dolore ducimus.
                        </div>
                        <div class="text-white">
                            Lets get going
                        </div>
                    </div>
                </div>
            </div>
            @if(count(auth()->user()->membership_plan))
            <div class="md:tw-relative container tw-shadow">
                <div
                    class="tw-bg-[#F8F9FA] md:tw-absolute tw-flex tw-py-10 tw-pl-4 md:tw-pl-20 md:tw-pr-12 -tw-top-20 -tw-left-20">

                        <img
                            src="{{asset('assets/images/plans/'.strtolower(trim(auth()->user()->membership_plan[0]->name)).'.png')}}"
                            style="height: 60px">


                    <div class="tw-ml-4">

                            <p class="tw-text-2xl">{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->name))}}
                                Member</p>

                        <p class="">Your membership number: {{auth()->user()->membership_number}}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @else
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
                <div style="width: 100%; height: 100%; max-width: unset;align-items: start; justify-content: end"
                     class=" hero-content tw-flex tw-items-end tw-py-10">
                    <div class="container">
                        <div class="fs-1 text-white ">
                            Membership
                        </div>
                        <div class="text-white">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium animi blanditiis culpa
                            dicta dolore ducimus.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endif

    <div
        class="container {{\Illuminate\Support\Facades\Auth::check() ? 'tw-pt-32' : 'tw-pt-12'}} tw-flex tw-flex-col tw-space-y-4">
        <div class="fs-2 ">
            Experience Exceptional Travel with {{config('app.name')}}
        </div>
        <div class="tw-max-6xl">
            Masaya Trip is an innovative online travel agency dedicated to providing exceptional tour experiences. We
            specialize in creating personalized itineraries that ensure each traveler enjoys a unique adventure tailored
            to their interests and preferences. Our team is passionate about travel and committed to delivering
            memorable experiences for every customer.
        </div>


        <div>
            <span class="tw-text-cyan-400 tw-from-cyan-400 tw-to-cyan-600"></span>
            <span class="tw-text-gray-300 tw-from-gray-300 tw-to-gray-500"></span>
            <span class="tw-text-yellow-500 tw-from-yellow-500 tw-to-yellow-700"></span>
            <span class="tw-text-gray-600 tw-from-gray-600 tw-to-gray-900"></span>
            <span class="tw-text-teal-300 tw-from-teal-300 tw-to-teal-500"></span>
        </div>

    </div>
    @if(\Illuminate\Support\Facades\Auth::check())
        <div class="container tw-mt-36">
            <div class="row">
                <div class="col-md-6 tw-py-4 mt-2">
                    <p class="tw-text-2xl">Update your details</p>
                    <p>We just need to verify your mobile phone number and email address so we can provide a truly
                        personalised experience.</p>
                    <div class="tw-pt-16 tw-flex">
                        <a href="/membership/my-account"
                           class="hover:tw-underline tw-bg-pink-500 tw-text-white hover:tw-text-white tw-py-5 tw-px-8 tw-block">
                            Profile Overview
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg', false) }}"
                         alt="epic rewards banner" class="reward-banner">
                </div>
            </div>
        </div>
        <div class="container tw-mt-36">
            <div class="row">
                <div class="col-md-6">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg', false) }}"
                         alt="epic rewards banner" class="reward-banner">
                </div>
                <div class="col-md-6 tw-py-4 mt-2">
                    <p class="tw-text-2xl">Manage your bookings</p>
                    <p>From now on, you can sign in with your Cathay account to manage all your bookings in one place
                        and
                        enjoy priority online check-in up to 48 hours in advance.</p>
                    <p>Link up your booking now to start managing your booking online as a Cathay member.</p>
                    <div class="tw-pt-16 tw-flex">
                        <a href="/membership/my-account"
                           class="tw-bg-pink-500 hover:tw-underline tw-text-white hover:tw-text-white tw-py-5 tw-px-8 tw-block">
                            Manage bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36">
            <div class="col-md-12 tw-p-12 tw-bg-pink-50">
                <div>
                    <p class="tw-text-2xl mb-2">Experience Exceptional Travel with Masaya Trip</p>
                    <p>Masaya Trip is an innovative online travel agency dedicated to providing exceptional tour
                        experiences. We specialize in creating personalized itineraries that ensure each traveler enjoys
                        a unique adventure tailored to their interests and preferences. Our team is passionate about
                        travel and committed to delivering memorable experiences for every customer.
                    </p>
                </div>
                <div class="tw-mt-8">
                    <p class="tw-text-2xl mb-2">Membership Benefits</p>
                    <p>Joining the Masaya Membership Program unlocks a world of exclusive benefits designed to enhance
                        your travel experience:</p>
                    <ol>
                        <li>1. Tailored Itineraries Just for You
                            Enjoy access to customized itineraries that reflect your personal travel style. Whether you
                            seek cultural immersion, adventure, or relaxation, our expert team will craft a journey that
                            resonates with your desires.
                        </li>
                        <li>2. Exclusive Discounts and Offers
                            As a member, you will receive special discounts on tours, accommodations, and activities,
                            allowing you to explore at a more affordable price.

                        </li>
                        <li>3. Members-Only Earning Program
                            <ul>
                                <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Buy-In for Points: Earn
                                    points with every booking you make through Masaya Trip. The more you travel, the
                                    more points you accumulate!
                                </li>
                                <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Redeem Exclusive Deals:
                                    Use your points to unlock special deals and discounts available only to members.
                                    Enjoy unique experiences at no extra cost!
                                </li>
                            </ul>
                        </li>
                        <li>4. Level Up Your Membership Tier
                            <ul>
                                <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>As you earn points, you
                                    can level up to higher membership tiers that offer even more benefits and
                                    privileges.
                                </li>
                                <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Each tier comes with its
                                    own set of exclusive rewards, including additional discounts, priority access to new
                                    tours, and personalized concierge services.
                                </li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <div>
                    <p>SOMETHING WE CAN CONSIDER ON THE LATER PART
                    </p>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36 tw-mb-96">
            <div class="row">
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg', false) }}"
                         alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2">How It Work</p>
                        <ol class="list-disc">
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Sign Up: Join the Masaya
                                Membership Program by filling out a simple registration form.
                            </li>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Personalize Your Experience:
                                Share your travel preferences and interests with our team.
                            </li>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Earn Points: Start earning
                                points with every booking and enjoy exclusive deals as you accumulate rewards.
                            </li>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Level Up: Reach new
                                membership tiers for enhanced benefits as you earn more points.
                            </li>
                            <li><i style="font-size: 8px" class="fa fa-circle tw-mr-4"></i>Explore: Embark on your
                                unique adventure with confidence, knowing you have support every step of the way.
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg', false) }}"
                         alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2">Join Us Today!</p>
                        <p>
                            Embark on an unforgettable journey with Masaya Trip. Join our membership program today and
                            unlock exclusive benefits that will transform your travel experience. Discover the beauty of
                            incredible destinations through personalized adventures that create lasting memories!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="container">
            <div class="row tw-pt-24">
                @foreach($plans as $plan)
                    <div class="col-md-3 ">
                        <a href="/membership/sign-up?plan={{$plan->slug }}">
                            <div
                                style="height: 340px"
                                class="tw-flex tw-flex-col tw-justify-content-center tw-rounded tw-px-6 tw-overflow-hidden  text-center">
                                <h4 class="text-center">{{$plan['name']}}</h4>
                                <div style="border-radius: 10px"
                                     class="tw-w-100 tw-h-[150px] tw-flex tw-items-end tw-justify-end  tw-bg-gradient-to-br {{ array_key_exists(trim($plan['name']),$bg_color) ? $bg_color[trim($plan['name'])] : 'tw-from-teal-400 tw-to-teal-600'}} tw-p-2">
                                    <div class="tw-mr-2">
                                        <img src="{{ asset('images/masaya-logo.png') }}" class="footer-logo" alt="image"
                                             style="height: 2.5rem">
                                    </div>
                                </div>
                                @if($plan['description'])
                                    <div class="tw-mt-10 tw-h-100 tw-w-100">
                                        <div
                                            class="d-flex justify-content-center align-bottom align-content-end align-items-end">
                                            <p class="text-center  tw-text-4xl {{array_key_exists(trim($plan['name']),$bg_color) ? str_replace('tw-from','tw-text',$bg_color[trim($plan['name'])]) : ''}}">{{$plan['description']}}</p>
                                            <span style="margin-bottom: 10px; margin-left: 5px">Php</span>
                                        </div>
                                        <p class="text-center ">Minimum spend</p>
                                    </div>
                                @endif
                            </div>
                        </a>
                        <div style="" class="md:tw-mt-10 text-left text-black">
                            @foreach($plan['privileges'] as $feature)
                                <div class="d-flex mb-3">
                                    @if($feature['icon'])
                                        <span style="font-size: 22px;margin-right: 15px; margin-top: 4px"
                                              class="{{$feature['icon']}} mr-2"></span>
                                    @else
                                        <span style="font-size: 6px;margin-right: 25px; margin-top: 8px"
                                              class="fa fa-circle mr-2"></span>
                                    @endif
                                    <p style="font-size: 15px">{{$feature['name']}}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                @endforeach
            </div>
        </div>
    @endif
    <div class="tw-pt-36"></div>
@endsection
