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


        .main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
            text-align: center;
            padding: 1rem;
        }

        .icon {
            width: 4rem;
            height: 4rem;
            color: #10b981;
        }

        .button {
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2.5rem;
            padding: 0 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #fff;
            background-color: #2563eb;
            border-radius: 0.375rem;
            text-decoration: none;
        }

        .button:hover {
            background-color: #1d4ed8;
        }

        .details {
            margin-top: 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            padding: 1rem;
            width: 100%;
            max-width: 24rem;
        }

        .details div {
            display: flex;
            justify-content: space-between;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .details div:first-child {
            margin-top: 0;
        }
    </style>
    @vite(['resources/assets/sass/app.scss'], 'build-dining')
@endsection
@section('head')
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-R0Z4FP89J5"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-R0Z4FP89J5');
    </script>

@endsection
@section('content')
    @php
        $transactionDate = \Carbon\Carbon::parse($transactionDetails->updated_at)->format('F d, Y h:i A');
        $amountPaid =
            strtolower($transactionDetails->paymentMethod) === 'masaya points'
                ? $transactionDetails->amountPaid . ' masaya points'
                : (strtolower($transactionDetails->currency) === 'php'
                    ? '₱' . number_format($transactionDetails->amountPaid, 2)
                    : $transactionDetails->currency . ' ' . number_format($transactionDetails->amountPaid, 2));
    @endphp
    <section class="trending pt-4 pb-0">
        <div class="container">
            <div id="dining-app">
                <div class="row">
                    <main class="main mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>
                        <h3 class="text-2xl font-semibold">{{ $masaya->translateVue('Payment Successful') }}</h3>
                        <p class="mt-2 text-gray-500">{{ $masaya->translateVue('Thank you') }}
                            {{ auth()->user()->firstName }} {{ $masaya->translateVue('for your purchase!') }}</p>
                        <div class="details">
                            <div>
                                <span>{{ $masaya->translateVue('Restaurant') }}:</span>
                                <span
                                    class="font-medium">{{ $transaction->userVouchers->first()->voucherRestaurant->restaurant->name }}</span>
                            </div>
                            <div>
                                <span>{{ $masaya->translateVue('Voucher') }}:</span>
                                <span
                                    class="font-medium">{{ $transaction->userVouchers->first()->voucherRestaurant->name }}</span>
                            </div>
                            <div>
                                <span>{{ $masaya->translateVue('Discount') }}:</span>
                                <span class="font-medium">{{ $transaction->userVouchers->first()->discount }}</span>
                            </div>
                            <div>
                                <span>{{ $masaya->translateVue('Amount Paid') }}:</span>
                                <span class="font-medium">{{ $amountPaid ?? '-' }}</span>
                            </div>
                            <div>
                                <span>{{ $masaya->translateVue('Date & Time') }}:</span>
                                <span class="font-medium">{{ $transactionDate }}</span>
                            </div>
                            <div>
                                <span>{{ $masaya->translateVue('Reference Number') }}:</span>
                                <span class="font-medium">{{ $transactionDetails->transactionNumber }}</span>
                            </div>
                        </div>
                        <a href="/membership/my-account#dining-vouchers"
                            class="button">{{ $masaya->translateVue('View Vouchers') }}</a>
                    </main>
                </div>
            </div>
        </div>
    </section>

    <!-- Event snippet for Purchase conversion page -->

    @if ($transaction->paymentMethod == 'card')
        <script>
            gtag('event', 'conversion', {
                'send_to': 'AW-17741535405/wSoYCOyr_8obEK2x6YtC',
                'value': {{ $transactionDetails->amountPaid }},
                'currency': '{{ $transactionDetails->currency }}',
                'transaction_id': '{{ $transactionDetails->transactionNumber }}'
            });
        </script>
    @endif
@endsection


@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-dining')
    <script></script>
@endsection
