@extends('hotels::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Tour Checkout')
{{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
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
    @vite(['resources/assets/sass/app.scss'], 'build-tours')
    @vite(['resources/assets/sass/app.scss'], 'build-checkout')

@endsection
@section('content')
    @php
        $translations = array_merge(
            config('tour.tour_translations')
                ? array_map(function ($key) {
                    return __($key);
                }, config('tour.tour_translations'))
                : [],
            [
                'checkout' => $masaya->translateVue('Checkout'),
                'non_cancelation' => $masaya->translateVue('Non-cancelation'),
                'non_cancelation_policy' => $masaya->translateVue(
                    'Vouchers are non-cancellable and non-refundable. Please ensure that all details are correct before completing your purchase.',
                ),
            ],
        );
        $trans = json_decode($transaction);

    @endphp
    <section class="trending pt-4 pb-0 bg-grey">
        <div class="container" id="app-tours">
            <div class="row">
                @php
                    $membershipDiscount = Auth::check() && Auth::user()->hasMembership() ? 10 : 0;
                @endphp

                <div class="col-lg-7 mb-4">
                    <tour-checkout
                        :transaction-id="{{ json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id)) }}"
                        :id="'{{ $id }}'" :authenticated="{{ auth()->check() ? 1 : 0 }}"
                        :translations="{{ json_encode($translations) }}"
                        :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                        :user="{{ json_encode(auth()->user()) }}">
                        <template #payment-option>
                            <div id="checkout-app">
                                <payment-checkout ref="paymentCheckout"
                                    :membership-discount="{{ json_encode($membershipDiscount) }}"
                                    :amount="{{ json_encode($trans->total_price) }}"
                                    :masaya-amount="{{ (int) $masayaPoints }}"
                                    :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                                    :order-id="{{ json_encode(\Illuminate\Support\Str::random(12)) }}"
                                    :merchant-order-id="{{ json_encode(now()) }}" :success-url="/membership/my - account"
                                    :transaction-id="{{ json_encode(\Illuminate\Support\Facades\Crypt::decryptString($trans->id)) }}"
                                    :payment-methods="{{ json_encode($payment_methods) }}"
                                    :membership-discount={{ $membershipDiscount }} booking-type="tour" />
                            </div>
                        </template>
                    </tour-checkout>
                </div>

                <div class="col-lg-5 mb-4 ps-ld-4">

                    <tour-checkout-detail :masayaPrice="{{ (int) $masayaPoints }}" :id="'{{ $id }}'"
                        :authenticated="{{ auth()->check() ? 1 : 0 }}" :translations="{{ json_encode($translations) }}"
                        :currency="{{ json_encode(session('currency') ?? 'PHP') }}"
                        :membership-discount="{{ $membershipDiscount }}" />

                </div>
            </div>
        </div>
    </section>

    @include('masayapoints::partials.insufficient')

@endsection


@section('customPageJS')
    {{ module_vite('build-tours', 'resources/assets/js/app.js') }}
    @vite(['resources/assets/js/app.js'], 'build-checkout')

@endsection
