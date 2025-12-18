@extends('customer.components.layout')
@section('title', 'Booking Confirmed')
@section('content')
    @inject('masaya', 'App\Services\MasayaServices')
    <div class="container mt-5 mb-5 pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-body text-center p-5">
                        <h2 class="text-success mb-2 custom-font-h1">Booking Confirmed!</h2>
                        <p class="lead text-muted mb-4">Thank you for your booking. Please screenshot or save your voucher.
                        </p>

                        <div class="my-4 p-3 bg-light rounded d-inline-block">
                            {{-- QR Code --}}
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($transaction->transactionNumber) !!}
                        </div>

                        <h4 class="mt-3">Transaction #: {{ $transaction->transactionNumber }}</h4>

                        @php
                            $deal = $transaction->transactionDeal->first();
                            $detail = $deal->transactionTransportationDetail;
                            $voucher = $detail->transportation->voucher;
                        @endphp

                        <div class="text-start mt-5 border rounded p-4">
                            <h5 class="mb-3 custom-font-h2 theme">Booking Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted custom-font-h6">Transportation</p>
                                    <p class="fw-bold">{{ $voucher->name ?? ($voucher->voucherName ?? 'N/A') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted custom-font-h6">Date</p>
                                    <p class="fw-bold">
                                        {{ \Carbon\Carbon::parse($detail->consumedAt)->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted custom-font-h6">Passengers</p>
                                    <p class="fw-bold">{{ $detail->count }} Pax</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1 text-muted custom-font-h6">Total Price</p>
                                    <p class="fw-bold custom-font-h2 text-dark">
                                        {{ $masaya->convert($transaction->totalPrice)->format() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('customer.transportation.list') }}"
                                class="nir-btn-black py-2 px-4 rounded">Back to Transportation</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
