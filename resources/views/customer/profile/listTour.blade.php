<div id="#containerTour" class="d-none">
    <x-custom-accordion booking="tourBooking" successBooking="tourSuccessBooking" cancelledBooking="tourCancelledBooking">
        <x-slot name="slotBooking">
            <div class="row mt-3 g-3">
                {{-- Ongoing --}}
                @foreach ($tours as $tour)
                    @if ($tour['transaction_deal']['transaction']['transactionStatusId'] == $paid)
                        <div class="col-md-6 col-xl-4 px-1">
                            <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                                <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}" aria-label="Upcoming Image">
                                    <div class="trend-image position-relative">
                                        @if (count($tour['travel_package']['voucher']['voucher_image']) > 0)
                                            <div class="card-bg-img" style="background-image: url('{{ Storage::url($tour['travel_package']['voucher']['voucher_image'][0]['imagePath']) }}')"></div>
                                        @else
                                            <div class="card-bg-img" style="background-image: url('/images/masaya-favicon.png')"></div>
                                        @endif
                                        <div class="color-overlay"></div>
                                    </div>
                                </a>
                                <div class="trend-content p-3 pt-4 position-relative pb-8 mb-10">
                                    <div class="trend-meta bg-primary white px-3 py-2 rounded">
                                        <small style="font-weight: 550">{{ $masaya->translate('Upcoming') }}</small>
                                    </div>

                                    <small class="theme one-truncated">
                                        {{ $tour['travel_package']['voucher']['city'] }}, {{ $tour['travel_package']['voucher']['country'] }}
                                    </small>
                                    <div class=" d-flex">
                                        <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}" class="text-truncate w-100 fs-5"
                                            style="font-weight:550;">{{ $tour['travel_package']['voucher']['voucherName'] }}
                                        </a>
                                    </div>

                                    <div class="my-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="height: 1.2rem">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>

                                            <div class="custom-font-h6"><b class="theme ">{{ date('M d, Y', strtotime($tour['transaction_deal']['transaction']['orderDate'])) }}</b></div>

                                        </div>
                                        <div class="d-flex">
                                            <div class="custom-sm-card mt-2">
                                                Valid until {{ date('M d, Y', strtotime($tour['travel_package']['voucher']['validUntil'])) }}
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                    <div class="custom-font-h2 fw-bold text-dark">{{ $masaya->convert($tour['transaction_deal']['transaction']['amountPaid']) }}</div>
                                    <small class="custom-font-h6">{{ $tour['count'] }} {{ $tour['count'] > 1 ? 'Vouchers' : 'Voucher' }}</small>
                                    <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}"
                                        class="nir-btn-black justify-content-center custom-font-h6 rounded text-white w-100 mt-2">
                                        View Voucher Details
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endif
                @endforeach


            </div>
        </x-slot>
        <x-slot name="slotSuccess">
            <div class="row mt-3 g-3">
                {{-- Success --}}
                @foreach ($tours as $tour)
                    @if ($tour['transaction_deal']['transaction']['transactionStatusId'] == $used)
                        <div class="col-md-6 col-xl-4 px-1">
                            <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                                <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}" aria-label="Completed Image">
                                    <div class="trend-image position-relative">
                                        @if (count($tour['travel_package']['voucher']['voucher_image']) > 0)
                                            <div class="card-bg-img" style="background-image: url('{{ Storage::url($tour['travel_package']['voucher']['voucher_image'][0]['imagePath']) }}')"></div>
                                        @else
                                            <div class="card-bg-img" style="background-image: url('/images/masaya-favicon.png')"></div>
                                        @endif
                                        <div class="color-overlay"></div>
                                    </div>
                                </a>
                                <div class="trend-content p-3 pt-4 position-relative pb-8 mb-10">
                                    <div class="trend-meta bg-success white px-3 py-2 rounded">
                                        <small style="font-weight: 550">{{ $masaya->translate('Completed') }}</small>
                                    </div>

                                    <small class="theme one-truncated">
                                        {{ $tour['travel_package']['voucher']['city'] }}, {{ $tour['travel_package']['voucher']['country'] }}
                                    </small>

                                    <div class=" d-flex">
                                        <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}" class="text-truncate w-100 fs-5"
                                            style="font-weight:550;">{{ $tour['travel_package']['voucher']['voucherName'] }} </a>
                                    </div>

                                    <div class="d-flex mb-4">
                                        <div class="custom-sm-card mt-2">
                                            Redeemed at {{ date('M d, Y', strtotime($tour['consumedAt'])) }}
                                        </div>
                                    </div>

                                </div>
                                <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                    <div class="custom-font-h2 fw-bold text-dark">{{ $masaya->convert($tour['transaction_deal']['transaction']['amountPaid']) }}</div>
                                    <small class="custom-font-h6">{{ $tour['count'] }} {{ $tour['count'] > 1 ? 'Vouchers' : 'Voucher' }}</small>
                                    <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}"
                                        class="nir-btn-black justify-content-center custom-font-h6 rounded text-white w-100 mt-2">
                                        View Voucher Details
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </x-slot>
        <x-slot name="slotCancelled">
            <div class="row mt-3 g-3">

                {{-- Cancelled --}}
                @foreach ($tours as $tour)
                    @if ($tour['transaction_deal']['transaction']['transactionStatusId'] == $cancelled)
                        <div class="col-md-6 col-xl-4 px-1">
                            <div class="trend-item rounded border box-shadow bg-white h-100 position-relative">
                                <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}" aria-label="Cancelled Image">
                                    <div class="trend-image position-relative">
                                        @if (count($tour['travel_package']['voucher']['voucher_image']) > 0)
                                            <div class="card-bg-img" style="background-image: url('{{ Storage::url($tour['travel_package']['voucher']['voucher_image'][0]['imagePath']) }}')"></div>
                                        @else
                                            <div class="card-bg-img" style="background-image: url('/images/masaya-favicon.png')"></div>
                                        @endif
                                        <div class="color-overlay"></div>
                                    </div>
                                </a>
                                <div class="trend-content p-3 pt-4 position-relative pb-8 mb-10">
                                    <div class="trend-meta bg-danger white px-3 py-2 rounded">
                                        <small style="font-weight: 550">{{ $masaya->translate('Cancelled') }}</small>
                                    </div>

                                    <small class="theme one-truncated">
                                        {{ $tour['travel_package']['voucher']['city'] }}, {{ $tour['travel_package']['voucher']['country'] }}
                                    </small>

                                    <div class=" d-flex">
                                        <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}" class="text-truncate w-100 fs-5"
                                            style="font-weight:550;">{{ $tour['travel_package']['voucher']['voucherName'] }} </a>
                                    </div>

                                    <div class="d-flex mb-4">
                                        <div class="custom-sm-card mt-2">
                                            Cancelled at {{ date('M d, Y', strtotime($tour['transaction_deal']['transaction']['cancelledDate'])) }}
                                        </div>
                                    </div>

                                </div>
                                <div class="position-absolute bottom-0 start-0 p-3 w-100">
                                    <div class="custom-font-h2 fw-bold text-dark">{{ $masaya->convert($tour['transaction_deal']['transaction']['amountPaid']) }}</div>
                                    <small class="custom-font-h6">{{ $tour['count'] }} {{ $tour['count'] > 1 ? 'Vouchers' : 'Voucher' }}</small>
                                    <a href="/tourBookingDetail/{{ Crypt::encryptString($tour['transaction_deal']['transaction']['id']) }}"
                                        class="nir-btn-black justify-content-center custom-font-h6 rounded text-white w-100 mt-2">
                                        View Voucher Details
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endif
                @endforeach

            </div>
        </x-slot>
    </x-custom-accordion>
</div>
