@extends('hotels::layouts.master')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Voucher Checkout')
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
    @vite(['resources/assets/sass/app.scss'], 'build-checkout')
@endsection
@section('content')
    @php
        $translations = [
            'checkout' => $masaya->translateVue('Checkout'),
            'non_cancelation' => $masaya->translateVue('Non-cancelation'),
            'non_cancelation_policy'  =>  $masaya->translateVue('Vouchers are non-cancellable and non-refundable. Please ensure that all details are correct before completing your purchase.'),
        ];
        $trans = json_decode($transaction);
        $voucher = json_decode($voucher_restaurant);
    @endphp
    <section class="trending pt-4 pb-0 bg-grey">
        <div class="container">
            <div id="dining-app">
                <div class="row">
                    <div class="col-lg-7 mb-4" >
                        <checkout
                            :translations="{{ json_encode($translations) }}"
                            :transaction="{{ json_encode($transaction) }}"
                            currency="{{ $currency }}"

                            :authenticated="{{ auth()->check() ? 1 : 0 }}"
                            :payment_gateways="{{ $payment_gateways }}"
                            :auth="{{ json_encode($user) }}"
                        >
                            <template #payment-option>
                                <div id="checkout-app">
                                    <payment-checkout
                                        :masaya-purchase-ratio="{{ json_encode($masayaPurchaseRatio) }}"
                                        :amount="{{ json_encode($trans->totalPrice) }}"
                                        :masaya-amount="{{json_encode($masaya_points) }}"
                                        currency="{{ $currency }}"

                                        :order-id="{{ json_encode(\Illuminate\Support\Str::random(12)) }}"
                                        :merchant-order-id="{{ json_encode(now()) }}"
                                        :transaction-id="{{ json_encode($trans->id) }}"
                                        :payment-methods="{{ json_encode($payment_methods) }}"
                                        :membership-discount={{ $membershipDiscount }}
                                        booking-type="dining"
                                    />
                                </div>
                            </template>
                        </checkout>
                    </div>
                    <div class="col-lg-5 mb-4 ps-ld-4">
                        <checkout-detail
                            :membership-discount="{{ $membershipDiscount }}"
                            :transaction="{{ json_encode($transaction) }}"
                            :user_voucher="{{ json_encode($user_voucher) }}"
                            :voucher_restaurant="{{ json_encode($voucher_restaurant) }}"
                            :restaurant="{{ json_encode($restaurant) }}"
                            {{-- :restaurant_images="{{ json_encode($restaurant->restaurantImages()) }}" --}}
                            :restaurant_images="{{ json_encode($restaurant_images) }}"
                            :masaya_points="{{ json_encode($masaya_points) }}"
                            :translations="{{ json_encode($translations) }}"
                            currency="{{ $currency }}"

                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
@include('masayapoints::partials.insufficient')

@endsection


@section('customPageJS')
     @vite(['resources/assets/js/app.js'], 'build-dining')
     @vite(['resources/assets/js/app.js'], 'build-checkout')
    <script>
        window.addEventListener("load", (e) => {
            localStorage.removeItem('totalDiscount')
            localStorage.removeItem('totalVoucher')
        })

        window.addEventListener('DOMContentLoaded', function () {
            const content = document.getElementById('booking-content');
            const labelWrapper = document.getElementById('booking-toggle-label-wrapper');

            if (content.scrollHeight > content.clientHeight) {
                labelWrapper.classList.add('show');
            }
        });

        let hasAppliedDiscount = false;

        window.addEventListener('checkoutUpdated', function(event) {
            if (hasAppliedDiscount || event.detail.key !== 'totalDiscount') return;

                const element = document.getElementById("total_price");
                const masayaElement = document.getElementById("masaya_point");
                const masayaValue = parseFloat(localStorage.getItem('discountedMasaya'));
                console.log(masayaValue, 'masaya')

                const rawText = element.textContent || '';
                const numericValue = parseFloat(rawText.replace(/[^\d.-]/g, ''));

                const discount = parseFloat(localStorage.getItem('totalDiscount'));
                const currencyMatch = rawText.match(/[^0-9.,\s-]+/);
                const currencySymbol = currencyMatch ? currencyMatch[0] : '';

                if (!isNaN(discount)) {
                    element.textContent = currencySymbol + '' +(numericValue - discount).toFixed(2);
                    hasAppliedDiscount = true;
                }

                masayaElement.textContent = `${masayaValue} Masaya Points`;
        });
    </script>
@endsection

