@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', __('messages.masaya_trip_membership'))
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
            height: auto;
            min-height: 45vh;
            margin-bottom: unset;
        }
    </style>
@endsection
@section('content')
    {{-- <x-language-prompt /> --}}

    @if (\Illuminate\Support\Facades\Auth::check())
        <div class="hero">
            <div class="hero-video">
                @if (!empty($banners) && count($banners))
                    @if ($banners[0]['banner'] == 'video')
                        <video autoplay muted loop id="vid" poster="{{ asset('images/template/sample-banner.webp') }}">
                            <source src="{{ getImageResource($banners[0]['path']) }}" type="video/mp4">
                        </video>
                    @else
                        <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach ($banners as $index => $banner)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="5000">
                                        <div class="hero-carousel lazy-bg" data-bg="{{ getImageResource($banner['path']) }}"
                                            style="{{ $index === 0 ? 'background-image: url(\'' . getImageResource($banner['path']) . '\');' : '' }}"
                                            loading="lazy">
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
                            {{ __('messages.hello', ['title' => auth()->user()->title, 'firstName' => auth()->user()->firstName]) }}
                        </div>
                        <div class="fs-1 text-white ">
                            {{ __('messages.welcome_to', ['app' => config('app.name')]) }}
                        </div>
                        <div class="text-white">
                            {{ __('messages.membership_welcome_description') }}
                        </div>
                        <div class="text-white">
                            {{ __('messages.lets_get_going') }}
                        </div>
                    </div>
                </div>
            </div>
            @if (count(auth()->user()->membership_plan))
                <div class="container tw-shadow tw-mt-4">
                    <div class="tw-bg-[#F8F9FA] tw-flex tw-py-10 tw-pl-4 md:tw-pl-20 md:tw-pr-12">

                        <img src="{{ asset('assets/images/plans/' . strtolower(trim(auth()->user()->membership_plan[0]->name)) . '.png') }}"
                            style="height: 60px">


                        <div class="tw-ml-4">

                            <p class="tw-text-2xl">{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->name)) }}
                                {{ __('messages.member') }}</p>

                            <p class="">{{ __('messages.your_membership_number') }}:
                                {{ auth()->user()->membership_number }}</p>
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
                        <video autoplay muted loop id="vid"
                            poster="{{ asset('images/template/sample-banner.webp') }}">
                            <source src="{{ getImageResource($banners[0]['path']) }}" type="video/mp4">
                        </video>
                    @else
                        <div id="heroCarousel" class="carousel slide w-100 carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach ($banners as $index => $banner)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="5000">
                                        <div class="hero-carousel lazy-bg"
                                            data-bg="{{ getImageResource($banner['path']) }}"
                                            style="{{ $index === 0 ? 'background-image: url(\'' . getImageResource($banner['path']) . '\');' : '' }}"
                                            loading="lazy">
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
                            {{ __('messages.membership') }}
                        </div>
                        <div class="text-white">
                            {{ __('messages.membership_page_description') }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endif

    <div class="container tw-pt-12 tw-flex tw-flex-col tw-space-y-4">
        <div class="fs-2 ">
            {{ __('messages.experience_exceptional_travel') }}
        </div>
        <div class="tw-max-6xl">
            {{ __('messages.masaya_trip_description') }}
        </div>


        <div>
            <span class="tw-text-cyan-400 tw-from-cyan-400 tw-to-cyan-600"></span>
            <span class="tw-text-gray-300 tw-from-gray-300 tw-to-gray-500"></span>
            <span class="tw-text-yellow-500 tw-from-yellow-500 tw-to-yellow-700"></span>
            <span class="tw-text-gray-600 tw-from-gray-600 tw-to-gray-900"></span>
            <span class="tw-text-teal-300 tw-from-teal-300 tw-to-teal-500"></span>
        </div>

    </div>
    @if (\Illuminate\Support\Facades\Auth::check())
        <div class="container tw-mt-36">
            <div class="row">
                <div class="col-md-6 tw-py-4 mt-2">
                    <p class="tw-text-2xl">{{ __('messages.update_your_details') }}</p>
                    <p>{{ __('messages.verify_contact_info') }}</p>
                    <div class="tw-pt-16 tw-flex">
                        <a href="/membership/my-account"
                            class="hover:tw-underline tw-bg-pink-500 tw-text-white hover:tw-text-white tw-py-5 tw-px-8 tw-block">
                            {{ __('messages.profile_overview') }}
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                        alt="epic rewards banner" class="reward-banner">
                </div>
            </div>
        </div>
        <div class="container tw-mt-36">
            <div class="row">
                <div class="col-md-6">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                        alt="epic rewards banner" class="reward-banner">
                </div>
                <div class="col-md-6 tw-py-4 mt-2">
                    <p class="tw-text-2xl">{{ __('messages.manage_your_bookings') }}</p>
                    <p>{{ __('messages.manage_bookings_description') }}</p>
                    <p>{{ __('messages.link_booking_description') }}</p>
                    <div class="tw-pt-16 tw-flex">
                        <a href="/membership/my-account"
                            class="tw-bg-pink-500 hover:tw-underline tw-text-white hover:tw-text-white tw-py-5 tw-px-8 tw-block">
                            {{ __('messages.manage_bookings') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36">
            <div class="col-md-12 tw-p-12 tw-bg-pink-50">
                <div>
                    <p class="tw-text-2xl mb-2">{{ __('messages.experience_exceptional_travel') }}</p>
                    <p>{{ __('messages.masaya_trip_description') }}
                    </p>
                </div>
                <div class="tw-mt-8">
                    <p class="tw-text-2xl mb-2">{{ __('messages.membership_benefits') }}</p>
                    <p>{{ __('messages.membership_benefits_intro') }}</p>
                    <ol>
                        <li>1. {{ __('messages.tailored_itineraries_title') }}
                            {{ __('messages.tailored_itineraries_description') }}
                        </li>
                        <li>2. {{ __('messages.exclusive_discounts_title') }}
                            {{ __('messages.exclusive_discounts_description') }}

                        </li>
                        <li>3. {{ __('messages.members_only_earning_title') }}
                            <ul>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ __('messages.buy_in_for_points_title') }}:
                                    {{ __('messages.buy_in_for_points_description') }}
                                </li>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ __('messages.redeem_exclusive_deals_title') }}:
                                    {{ __('messages.redeem_exclusive_deals_description') }}
                                </li>
                            </ul>
                        </li>
                        <li>4. {{ __('messages.level_up_membership_title') }}
                            <ul>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ __('messages.level_up_description') }}
                                </li>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ __('messages.tier_rewards_description') }}
                                </li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <div>
                    <p>{{ __('messages.future_consideration_note') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36 tw-mb-96">
            <div class="row">
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                        alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2">{{ __('messages.how_it_works') }}</p>
                        <ol class="list-disc">
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ __('messages.sign_up_step') }}:
                                {{ __('messages.sign_up_description') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ __('messages.personalize_step') }}:
                                {{ __('messages.personalize_description') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ __('messages.earn_points_step') }}:
                                {{ __('messages.earn_points_description') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ __('messages.level_up_step') }}:
                                {{ __('messages.level_up_step_description') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ __('messages.explore_step') }}:
                                {{ __('messages.explore_description') }}
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                        alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2">{{ __('messages.join_us_today') }}</p>
                        <p>
                            {{ __('messages.join_us_description') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="container">
            <div class="row tw-pt-19">
                <div class="col-md-6 mx-auto">
                    <!-- <a href="/membership/sign-up?plan=bronze"> -->
                    <a href="/register">
                        <div class="card ">
                            <div class="card-body">
                                <div class="tw-flex tw-justify-center tw-rounded tw-overflow-hidden tw-p-6"
                                    style="height: 595 px;">
                                    <img src="{{ asset('/assets/images/cards/join.jpeg') }}"
                                        class="tw-w-full tw-h-full tw-object-cover" alt="Join us">
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-6">
                            <button type="button"
                                class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                                {{ __('messages.click_to_become_member') }}
                            </button>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="container tw-pt-36">
            <div class="col-md-12 tw-p-12 tw-bg-pink-50">
                <div>
                    <p class="tw-text-2xl mb-2">
                        {{ $masaya->translate('Experience Exceptional Travel with Masaya Trip', 'membership') }}</p>
                    <p>{{ $masaya->translate("Join today to unlock a world of travel benefits, personalized itineraries, and unforgettable experiences. Whether you're a frequent traveler or planning your dream getaway, our membership offers exclusive discounts, priority access, and special perks tailored to your travel preferences. Join Masaya Trip today and start creating lifelong memories", 'membership') }}
                    </p>
                </div>
                <div class="tw-mt-8">
                    <p class="tw-text-2xl mb-2">{{ $masaya->translate('Membership Benefits', 'membership') }}</p>
                    <p>{{ $masaya->translate('Joining the Masaya Membership Program unlocks a world of exclusive benefits designed to enhance your travel experience:', 'membership') }}
                    </p>
                    <ol>
                        <li>1. {{ $masaya->translate('Tailored Itineraries Just for You', 'membership') }}
                            {{ $masaya->translate('Enjoy access to customized itineraries that reflect your personal travel style. Whether you seek cultural immersion, adventure, or relaxation, our expert team will craft a journey that resonates with your desires.', 'membership') }}
                        </li>
                        <li>2. {{ $masaya->translate('Exclusive Discounts and Offers', 'membership') }}
                            {{ $masaya->translate('As a member, you will receive special discounts on tours, accommodations, and activities, allowing you to explore at a more affordable price.', 'membership') }}

                        </li>
                        <li>3. {{ $masaya->translate('Members-Only Earning Program', 'membership') }}
                            <ul>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Buy-In for Points: Earn points with every booking you make through Masaya Trip. The more you travel, the more points you accumulate!', 'membership') }}
                                </li>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Redeem Exclusive Deals: Use your points to unlock special deals and discounts available only to members. Enjoy unique experiences at no extra cost!', 'membership') }}
                                </li>
                            </ul>
                        </li>
                        <li>4. {{ $masaya->translate('Level Up Your Membership Tier', 'membership') }}
                            <ul>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('As you earn points, you can level up to higher membership tiers that offer even more benefits and privileges.', 'membership') }}
                                </li>
                                <li><i style="font-size: 8px"
                                        class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Each tier comes with its own set of exclusive rewards, including additional discounts, priority access to new tours, and personalized concierge services.', 'membership') }}
                                </li>
                            </ul>
                        </li>
                    </ol>
                </div>
                <div>
                    <p>{{ $masaya->translate('SOMETHING WE CAN CONSIDER ON THE LATER PART', 'membership') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="container tw-mt-36 tw-mb-96">
            <div class="row">
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                        alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2">{{ $masaya->translate('How It Work', 'membership') }}</p>
                        <ol class="list-disc">
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Sign Up: Join the Masaya Membership Program by filling out a simple registration form.', 'membership') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Personalize Your Experience: Share your travel preferences and interests with our team.', 'membership') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Earn Points: Start earning points with every booking and enjoy exclusive deals as you accumulate rewards.', 'membership') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Level Up: Reach new membership tiers for enhanced benefits as you earn more points.', 'membership') }}
                            </li>
                            <li><i style="font-size: 8px"
                                    class="fa fa-circle tw-mr-4"></i>{{ $masaya->translate('Explore: Embark on your unique adventure with confidence, knowing you have support every step of the way.', 'membership') }}
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6 w-relative">
                    <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                        alt="epic rewards banner" class="reward-banner">
                    <div class="tw-absolute tw-bg-pink-50 tw-p-8 tw-max-w-lg tw-top-48">
                        <p class="tw-text-xl tw-text-black mb-2">{{ $masaya->translate('Join Us Today!', 'membership') }}
                        </p>
                        <p>
                            {{ $masaya->translate('Embark on an unforgettable journey with Masaya Trip. Join our membership program today and unlock exclusive benefits that will transform your travel experience. Discover the beauty of incredible destinations through personalized adventures that create lasting memories!', 'membership') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- <div class="tw-pt-36"></div> --}}


@endsection
