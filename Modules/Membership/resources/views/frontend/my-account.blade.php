@extends('membership::layouts.master')
@section('title', 'Masaya Trip - My Account')
@section('customPageCSS')
    <style>
        .headerBg {
            position: relative;
            background-image: url({{ asset('images/header/header1.png') }});
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }

        video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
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
    <div class="container mb-11">
        <div class="row">
            <div class="col-md-8">
                <div class="headerBg tw-h-[450px] tw-opacity-50">

                </div>
                <div class="tw-absolute   tw-w-full tw-text-4xl  tw-top-0 tw-text-slate-900 tw-pt-32 tw-py-4 tw-px-16">
                    <p>Welcome to {{config('app.name')}},</p>
                    <p>{{auth()->user()->title}} {{auth()->user()->firstName}}</p>
                    <p class="tw-text-base">Have a wonderful day! </p>
                </div>
            </div>
            <div class="col-md-4 tw-relative">
                <div
                    class="md:tw-absolute md:tw-w-[500px] tw-rounded  tw-top-0 tw-bg-[#F8F9FA] tw-right-0 tw-text-slate-600 tw-p-12">
                    <div>
                        <p class="tw-text-2xl tw-text-slate-900">{{auth()->user()->lastName}} {{auth()->user()->firstName}}</p>
                        <div class="d-flex align-items-center gx-2">
                            @if(isset(auth()->user()->membership_plan) && count(auth()->user()->membership_plan))
                                {{--                            <img style="height: 20px" src="{{asset('assets/images/plans/'.strtolower(auth()->user()->membership_plan[0]->name).'.png')}}" class="tw-mr-2">--}}
                                <span class="tw-mr-2">{{ ucfirst(strtolower(auth()->user()->membership_plan[0]->name))}} member</span>  |
                            @endif
                            <span class="tw-ml-2">{{auth()->user()->membership_number}}</span>
                        </div>

                    </div>
                    <div class="tw-grid tw-grid-cols-2 mt-4">
                        <div>
                            <p class="tw-text-slate-900  tw-text-xl">Masaya Points</p>
                            <p class="tw-text-2xl tw-font-semibold tw-text-slate-900">{{ number_format($masaya_points->available_points ?? 0) }}</p>
                        </div>
                        <div>
                            <p class="tw-text-slate-900 tw-text-xl">Epic Points</p>
                            <p class="tw-text-2xl tw-font-semibold tw-text-slate-900">0</p>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="my-4 tw-grid tw-grid-cols-2">
                        {{--                        <a href="/membership/my-account#bookings" class="tw-text-pink-400 tw-underline">Latest transaction </a>--}}
                        <a href="/membership/my-account#masaya-points" class="tw-text-pink-400 tw-underline">Buy Masaya Points </a>
                        <a href="#" class="tw-text-pink-400 tw-underline">Buy Epic Points </a>
                    </div>
                    <div class="tw-bg-pink-100 tw-p-4 tw-text-slate-600 ">
                        <p class="tw-text-xl tw-text-pink-400">Your "Year in Review" is ready!</p>
                        <p>Explore your travel achievements now.</p>
                        <div class="mt-4 tw-flex">
                            <a href="#" class="tw-text-pink-400 tw-underline">View now </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tw-h-100 tw-relative">


        </div>
        @php
            $links = [
                ['link'=> '/membership/my-account#profile', 'label' => 'Profile', 'icon' => 'fa fa-user-circle'],
                ['link'=> '/membership/my-account#masaya-points', 'label' => 'Masaya Points', 'icon' => 'fa fa-star'],
                ['link'=> '/membership/my-account#bookings', 'label' => 'Bookings', 'icon' => 'fa fa-building'],
                ['link'=> '/membership/my-account#membership', 'label' => 'Membership', 'icon' => 'fa fa-credit-card'],
            ]
        @endphp
        <div class="row tw-pt-32">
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
                            <purchase :user="{{ json_encode(auth()->user()) }}"/>
                        </div>
                    </div>

                    <div class="tab-pane" id="bookings" role="tabpanel" aria-labelledby="bookings">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-bookings">
                                <bookings />
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="membership" role="tabpanel" aria-labelledby="bookings">
                        <div class="tw-bg-[#F8F9FA] p-5 tw-rounded">
                            <div id="app-bookings">
                                <x-membership::membership-details :plans="$plans" :bg_color="$bg_color"/>
                            </div>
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

@endsection
