@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Transportation Checkout')
@section('customPageCSS')
    <style>
        .bg-profile {
            position: relative;
            background-image: url({{ asset('images/header/profile.jpeg') }});
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            height: 3rem;
            width: 3rem;
        }

        .custom-font-h1 {
            font-weight: 600 !important;
            font-size: 32px;
            color: black !important;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 20px;
        }

        .custom-font-h3 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px !important;
        }

        .cover-image-main {
            height: 25rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            width: 100%;
        }

        @media (max-width: 768px) {
            .cover-image-main {
                height: 18rem;
            }
        }

        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }

        .theme {
            color: #F614CD !important;
        }

        .theme2 {
            text-align: right;
            font-weight: bold;
        }

        .bg-title {
            background-color: #F614CD;
        }

        .white {
            color: white;
        }

        /* PrimeVue overrides if needed */
        .p-stepper-header.p-highlight .p-stepper-number {
            background: #F614CD !important;
            color: white !important;
        }
    </style>
@endsection
@section('content')

    @php
        $translations = [
            'non_cancelation' => 'Non-cancellable',
            'non_cancelation_policy' => 'This booking is non-refundable and cannot be cancelled.',
        ];
        $trans = json_decode($transaction);
    @endphp

    <section class="trending pt-0">
        <div class="container" id="app">
            <div class="row">
                <div class="col-lg-8 col-xl-8">
                    <nav aria-label="breadcrumb" class="my-4">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a
                                    href="{{ route('customer.transportation.list') }}">{{ $masaya->translate('Transportation') }}</a>
                            </li>
                            <li class="breadcrumb-item active text-muted" aria-current="page">
                                Checkout
                            </li>
                        </ul>
                    </nav>

                    <transportation-checkout
                        :transaction-id="{{ json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id)) }}"
                        :id="'{{ $id }}'" :authenticated="{{ auth()->check() ? 1 : 0 }}"
                        :translations="{{ json_encode(json_encode($translations)) }}"
                        :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                        :user="{{ json_encode(auth()->user()) }}" :payment_gateways="{{ json_encode($payment_methods) }}"
                        :user_masaya_points="{{ (int) $masayaPoints }}" :masaya_points_payment="{{ (int) $masayaPoints }}"
                        :total_rooms="1" :total_adults="1" :total_children="0"
                        :room_type="{ type: 'Standard', adultMax: 10, childMax: 0 }">
                        <template #payment-option>
                            <div id="checkout-app">
                                <payment-checkout ref="paymentCheckout"
                                    :membership-discount="{{ json_encode($membershipDiscount) }}"
                                    :amount="{{ json_encode($trans->total_price) }}"
                                    :masaya-amount="{{ (int) $masayaPoints }}"
                                    :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                                    :order-id="{{ json_encode(\Illuminate\Support\Str::random(12)) }}"
                                    :merchant-order-id="{{ json_encode(now()) }}" :success-url="'/membership/my-account'"
                                    :transaction-id="{{ json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id)) }}"
                                    :payment-methods="{{ json_encode($payment_methods) }}"
                                    :membership-discount={{ $membershipDiscount }} booking-type="transportation" />
                            </div>
                        </template>
                    </transportation-checkout>

                </div>
                <div class="col-lg-4 col-xl-4 ms-auto">
                    <transportation-checkout-detail :id="'{{ $id }}'"
                        :authenticated="{{ auth()->check() ? 1 : 0 }}"
                        :translations="{{ json_encode(json_encode($translations)) }}"
                        :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                        :masaya-price="{{ (int) $masayaPoints }}">
                        <template #payment-option>
                            <div id="checkout-app-detail">
                                <payment-checkout ref="paymentCheckout"
                                    :membership-discount="{{ json_encode($membershipDiscount) }}"
                                    :amount="{{ json_encode($trans->total_price) }}"
                                    :masaya-amount="{{ (int) $masayaPoints }}"
                                    :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                                    :order-id="{{ json_encode(\Illuminate\Support\Str::random(12)) }}"
                                    :merchant-order-id="{{ json_encode(now()) }}" :success-url="'/membership/my-account'"
                                    :transaction-id="{{ json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id)) }}"
                                    :payment-methods="{{ json_encode($payment_methods) }}"
                                    :membership-discount={{ $membershipDiscount }} booking-type="transportation" />
                            </div>
                        </template>
                    </transportation-checkout-detail>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('customPageJS')
    {{-- Load the main App JS --}}
    @vite(['resources/js/app.js'], 'build-root')
@endsection
