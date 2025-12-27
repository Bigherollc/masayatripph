@extends('customer.components.layout')
@inject('masaya', 'App\Services\MasayaServices')
@section('title', 'Masaya Trip - Payment Successful')
@section('customPageCSS')
    <style>
        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }

        .main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
            text-align: center;
            padding: 2rem 1rem;
        }

        .icon {
            width: 4rem;
            height: 4rem;
            color: #10b981;
            margin-bottom: 1rem;
        }

        .success-card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .qr-container {
            background: #f9fafb;
            border: 2px dashed #e5e7eb;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin: 1.5rem 0;
            display: inline-block;
        }

        .details {
            margin-top: 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: left;
        }

        .details-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .details-row:last-child {
            border-bottom: none;
        }

        .details-label {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .details-value {
            font-weight: 600;
            color: #111827;
        }

        .button {
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2.75rem;
            padding: 0 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #fff;
            background-color: #F614CD;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .button:hover {
            background-color: #d111ae;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(246, 20, 205, 0.3);
        }

        .voucher-code {
            background: #fef3c7;
            border: 2px solid #fbbf24;
            border-radius: 0.5rem;
            padding: 1rem;
            margin: 1rem 0;
            font-family: 'Courier New', monospace;
            font-size: 1.25rem;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .theme {
            color: #F614CD !important;
        }
    </style>
@endsection

@section('content')
    @php
        $deal = $transaction->transactionDeal->first();
        $detail = $deal->transactionTransportationDetails->first();
        $voucher = $detail->transportation->voucher;
        $transactionDate = \Carbon\Carbon::parse($transaction->updated_at)->format('F d, Y h:i A');
        $travelDate = \Carbon\Carbon::parse($detail->consumedAt)->format('F d, Y h:i A');

        // Generate QR Code URL using external API (like dining)
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($detail->voucherNo);
    @endphp

    <section class="trending pt-4 pb-5">
        <div class="container">
            <div class="row">
                <main class="main">
                    <div class="success-card">
                        <!-- Success Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>

                        <!-- Success Message -->
                        <h3 class="text-2xl font-semibold mb-2">Payment Successful!</h3>
                        <p class="text-gray-500 mb-3">Thank you {{ auth()->user()->firstName }} for your booking!</p>

                        <!-- Voucher Code -->
                        <div class="voucher-code">
                            {{ $detail->voucherNo }}
                        </div>
                        <p class="text-sm text-gray-600 mb-3">Please save this voucher code</p>

                        <!-- QR Code -->
                        <div class="qr-container">
                            <img src="{{ $qrCodeUrl }}" alt="QR Code" style="max-width: 200px; height: auto;" />
                        </div>
                        <p class="text-sm text-gray-600 mb-3">Present this QR code for your transportation service</p>

                        <!-- Booking Details -->
                        <div class="details">
                            <h5 class="mb-3 theme" style="font-size: 1.125rem; font-weight: 600;">Booking Details</h5>

                            <div class="details-row">
                                <span class="details-label">Transportation:</span>
                                <span class="details-value">{{ $voucher->voucherName ?? 'N/A' }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Voucher Code:</span>
                                <span class="details-value">{{ $detail->voucherNo }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Travel Date:</span>
                                <span class="details-value">{{ $travelDate }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Passengers:</span>
                                <span class="details-value">{{ $detail->count }} Pax</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Amount Paid:</span>
                                <span class="details-value">{{ $masaya->convert($transaction->totalPrice) }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Payment Method:</span>
                                <span class="details-value">{{ ucfirst($transaction->paymentMethod) }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Transaction Date:</span>
                                <span class="details-value">{{ $transactionDate }}</span>
                            </div>

                            <div class="details-row">
                                <span class="details-label">Reference Number:</span>
                                <span class="details-value">{{ $transaction->transactionNumber }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <a href="/membership/my-account#bookings" class="button">View My Bookings</a>
                    </div>
                </main>
            </div>
        </div>
    </section>

    <!-- Google Analytics Event -->
    @if ($transaction->paymentMethod == 'Credit Card' || $transaction->paymentMethod == 'card')
        <script>
            if (typeof gtag !== 'undefined') {
                gtag('event', 'conversion', {
                    'send_to': 'AW-17741535405/wSoYCOyr_8obEK2x6YtC',
                    'value': {{ $transaction->totalPrice }},
                    'currency': '{{ $transaction->currency }}',
                    'transaction_id': '{{ $transaction->transactionNumber }}'
                });
            }
        </script>
    @endif
@endsection
