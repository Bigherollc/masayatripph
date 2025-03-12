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
        .nav-tabs > li.nav-item button {
            color: #f693e4 !important;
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
            <div style="width: 100%; height: 100%; max-width: unset;align-items: start; justify-content: end"
                 class=" hero-content tw-flex tw-items-end py-8">
                <div class="container">
                    <div class="fs-1 text-white ">
                        {{config('app.name')}} Gift Voucher
                    </div>
                    <div class="text-white">
                        Give an easy, fun, and meaningful gift that can be used for various {{config('app.name')}}
                        products.
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="container pb-8">
        <div class="row pt-8">
            <div class="col gvov2-usp-header">
                <h2>Why Choose {{config('app.name')}} Gift Voucher?</h2>
                <div class="gvov2-usp-header__content">
                    <p>- Because it’s fun and easy. For you and for them. -</p>
                </div>
            </div>
        </div>
        @php
            $details = [
                [
                   'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2020/02/10/1581324655800-53efa78d8ef57ba4b140fbc4551be472.svg?tr=q-75',
                   'title' => 'A Practical Gift',
                   'description' => 'Give your loved ones extra discounts for various products like Flight, Hotel, Flight + Hotel, and Xperience (exclude movies).'
                ],
                 [
                   'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2020/02/10/1581334282482-9c31ef4fc7cd12ae24b71f0802f502b0.svg?tr=q-75',
                   'title' => 'Customizable Amount',
                   'description' => 'Pick your desired voucher value, from anywhere between PHP300 to PHP10,000.'
                ],
                 [
                   'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2020/02/10/1581334289461-0443325fb1db4f051f4b241f6fe67c3d.svg?tr=q-75',
                   'title' => 'Easy Delivery',
                   'description' => 'Send your gift voucher via email for quick delivery, or print it yourself to give in person.'
                ]
            ]
        @endphp
        <div class="row gvov2-usp__container">
            @foreach($details as $detail)
                <div class="col-md-4 mb-4">
                    <div class="gvov2-usp-item">
                        <img src="{{$detail['image']}}">
                        <h4>{{$detail['title']}}</h4>
                        <p>{{$detail['description']}}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row gvov2-teaser">
            <div class="col text-center ">
                <div class="tw-mx-auto position-relative">
                    <img style="object-fit: cover; width: 100%; height: 400px;" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                         alt="epic rewards banner" class="reward-banner">
                    <div style="background-image: linear-gradient(rgba(104, 113, 118, 0.6), rgba(104, 113, 118, 0.6))" class="position-absolute text-white top-0 right-0 left-0 w-100  h-100 d-flex justify-content-center align-items-center">
                        <div class="gvov2-teaser__content">
                            <h2 class="gvov2-teaser__title">{{config('app.name')}} Gift Voucher for Business</h2>
                            <p>Reward your customers and employees with a simple yet meaningful gift they’ll love.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-center">
                <h2 class="tvlkgvo-contentUse-title"> Using {{config('app.name')}} Gift Voucher</h2>
            </div>
            @php
                $links = [
                    ['link'=> '/gift-voucher#important-information', 'label' => 'Important Information'],
                    ['link'=> '/gift-voucher#how-to-use', 'label' => 'How to use'],
                ];
                $vouchers = [
                    ['title' => 'Voucher Expires','description' => 'Within 1 year'],
                    ['title' => 'Voucher Is Valid For','description' => 'Flight, Hotel, Flight + Hotel, and Xperience'],
                    ['title' => 'Voucher Is Limited For','description' => 'One-time usage only'],
                ];
            @endphp
            <div class="col-12">
                <div class="row d-flex justify-content-center">
                    <ul class="nav nav-tabs d-flex flex-row justify-content-center" id="myTab" role="tablist">
                        @foreach($links as $index => $link)
                            <li class="nav-item col-4" role="presentation">
                                <button class="nav-link {{$index === 0 ? 'active' : ''}}" id="{{\Illuminate\Support\Str::slug($link['label'])}}-tab" data-bs-toggle="tab" data-bs-target="#{{\Illuminate\Support\Str::slug($link['label'])}}" type="button" role="tab" aria-controls="{{\Illuminate\Support\Str::slug($link['label'])}}" style="text-transform: none; font-family: 'Godwit', sans-serif !important; font-weight: 700; font-stretch: normal;" aria-selected="true">
                                    <span class="fs-6">{{$link['label']}}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="tab-content " id="myTabContent">
                    <div class="tab-pane show active" id="important-information" role="tabpanel" aria-labelledby="important-information">
                        <div class="p-3 tw-rounded">
                            <div class="row">
                                @foreach($vouchers as $voucher)
                                    <div class="col-md-4 tw-px-4">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-3 d-flex  align-items-stretch">
                                                    <div style="overflow: hidden" class="p-3 bg-secondary  d-flex justify-content-center align-items-center tw-bg-[#F8F9FA]">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" width="40" height="40">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="col-9 d-flex align-items-stretch">
                                                    <div class="p-4">
                                                        <p class="fw-bold">{{$voucher['title']}}</p>
                                                        <p>{{$voucher['title']}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row py-8 tw-px-8">
                                <div class="col">
                                    <ol class="simple-text">
                                        <li class="mb-1 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> {{ config('app.name') }} Gift Voucher ("Voucher") is an electronic voucher in the form of a unique electronic code with a certain nominal value issued by {{ config('app.name') }}.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Vouchers are issued in local currency and can be used for transactions on the {{ config('app.name') }} platform within the specified territory.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Valid for booking Flight, Hotel, Flight + Hotel, and Xperience products.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> {{ config('app.name') }} reserves the right to change the products eligible for Voucher redemption.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Users must be logged in to redeem the Voucher.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Voucher code must be entered during the order process to apply the discount.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Each Voucher code can be used only once and requires a transaction value higher than its nominal value.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> If the transaction value is lower than the Voucher's nominal value, the remaining balance is non-refundable.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Multiple Voucher codes can be used in one booking or separate bookings.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Vouchers can be combined with other promotions.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Vouchers cannot be used for add-ons (e.g., insurance, extra baggage), reschedule fees, installment fees, or other extra charges.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Valid for all available payment methods.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Each Voucher is valid from its issuance date until its expiration date, with a maximum validity of one year.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Expired Vouchers cannot be extended or renewed.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Used Vouchers are non-refundable and non-reschedulable, except for involuntary cases (e.g., airline flight cancellations).</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Vouchers cannot be exchanged for cash.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Users earn {{ config('app.name') }} Points based on the discounted price unless combined with other promos.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> {{ config('app.name') }} reserves the right to modify the terms and conditions of the Voucher.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> {{ config('app.name') }} is not liable for any claims, losses, or damages due to user negligence or misconduct.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Unauthorized selling/buying of Vouchers outside {{ config('app.name') }} or authorized partners is considered user negligence.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> {{ config('app.name') }} has the right to reject or cancel bookings using the Voucher at its sole discretion.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Reasons for rejection or cancellation may include but are not limited to:
                                            <div class="px-8">
                                                <ol class="row">
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Violation of terms and conditions.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Trade/economic sanctions, embargoes, or regulatory prohibitions.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Fraud, theft, or suspicion of criminal activity.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Suspicious ordering or unavailability of services.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Providing inaccurate or misleading information.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Credit card transaction issues.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Inappropriate behavior, threats, or communication issues.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> History of violating {{ config('app.name') }} terms.</li>
                                                    <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Being on government or international watch lists.</li>
                                                </ol>
                                            </div>
                                        </li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Users removed from {{ config('app.name') }} platform ("Removed Users") may not use the platform under another name or account.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> {{ config('app.name') }} may cancel or reject reservations in case of a "Real Mistake," such as an incorrect price listing.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> Refunds will be provided without additional charges in the event of a Real Mistake.</li>
                                        <li class="tw-mb-2 inline-block simple-text-p"><i class="fa fa-check pe-4"></i> More details can be found at <a style="color: #f693e4" href="https://www.{{ config('app.name') }}.com/en-id/help/gift-voucher">{{ config('app.name') }} Gift Voucher Help Page</a>.</li>
                                    </ol>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="how-to-use" role="tabpanel" aria-labelledby="how-to-use">
                        @php
                            $steps = [
                                [
                                'number' => 1,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397591305-8986f63abf91418491f723940bb9229e.png?tr=q-75,w-386',
                                'title' => 'Choose Product',
                                'description' => 'Log in/register on Masaya Trip Inc. site or App and choose a product.'
                                ],
                                [
                                'number' => 2,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397594597-17eb2c9749b0b357315016a8849adef7.png?tr=q-75,w-386',
                                'title' => 'Complete Details',
                                'description' => 'Fill in the booking form, review and make sure your details are correct.'
                                ],
                                [
                                'number' => 3,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397597664-a84b7710110945abbe687dce81c0c7ed.png?tr=q-75,w-386',
                                'title' => 'Proceed to Payment',
                                'description' => 'Continue to payment page and choose the payment method you prefer..'
                                ],      
                                [
                                'number' => 4,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397600898-813db6b7f7e22faa5a5ad354f28c8e09.png?tr=q-75,w-386',
                                'title' => 'Enter Gift Voucher Code',
                                'description' => 'After selecting payment method, enter and apply the gift voucher code on “Coupon” section.'
                                ],
                                [
                                'number' => 5,
                                'image' => 'https://ik.imagekit.io/tvlk/image/imageResource/2019/02/05/1549397604776-ce246a5731eda7d189615b62122a2543.png?tr=q-75,w-386',
                                'title' => 'Complete Payment',
                                'description' => 'Click/tap Pay to complete your transaction.'
                                ]
                            ]
                        @endphp
                        <div>
                            @foreach($steps as $step)
                                <div class="featureStep">
                                    <div class="row flex">
                                        <div class="col-5">
                                            <img src="{{$step['image']}}" class="img-fluid" style="width:100%">
                                        </div>

                                        <div class="col-6">
                                            <div class="featureStep-content align-left" style="margin-left: 88px;" data-step="{{$step['number']}}">
                                                <h3 class="fw-bold mt-0">{{$step['title']}}</h3>
                                                <p class="fw-medium">{{$step['description']}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection
