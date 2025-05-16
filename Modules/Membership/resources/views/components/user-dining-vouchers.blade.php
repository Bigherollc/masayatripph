<div class="row">
    @if(count($data) > 0)
        @foreach($data as $voucher)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border rounded p-3" style="border-radius: 12px;">
                    <div class="d-flex">
                        {{-- Left Column: QR & Links --}}
                        <div class="me-4" style="min-width: 180px; max-width: 200px;">
                            <div class="text-left">
                                <div class="ml-2" style="border: 4px solid #1abc9c; border-radius: 8px; padding: 1px 8px; display: inline-block; width: 140px;">
                                    <img src="data:image/png;base64,{{ base64_encode(QrCode::format('png')->size(140)->generate($voucher->unique_identifier)) }}"
                                         alt="QR Code"
                                         style="width: 140px; height: 140px; object-fit: contain;">
                                </div>

                                <a href="{{ $voucher->url ?? '#' }}" class="btn btn-success btn-sm my-2 ml-2" target="_blank"
                                   style="width: 140px; font-weight: 600;">
                                    SCAN ME
                                </a>

                                {{-- QR Short & Full URLs aligned with QR image --}}
                                <div class="text-muted small" style="width: 170px; margin: 0 auto;">
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-link me-1 text-success"></i>
                                        <span>{{ $voucher->short_url ?? 'qr.link/' . substr($voucher->unique_identifier, 0, 6) }}</span>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="fa fa-globe me-1 text-success"></i>
                                        <span>{{ $voucher->full_url ?? 'https://qr.io/' . substr($voucher->unique_identifier, 0, 8) }}</span>
                                    </div>
                                </div>

                                <a href="#" class="btn btn-outline-primary btn-sm mt-2 ml-2" style="width: 140px;">
                                    <i class="fa fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>

                        {{-- Right Column: Voucher Info --}}
                        <div class="flex-grow-1 d-flex flex-column justify-content-start ps-2">
                            <div class="mb-3">
                                <strong style="font-size: 1.1rem;">{{ $voucher->restaurant_name ?? 'Restaurant N/A' }}</strong><br>
                                <span class="text-muted" style="font-size: 1rem;">{{ $voucher->discount ?? 'Discount' }}</span>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                <div><i class="fa fa-link me-2 text-primary"></i>Website URL</div>
                                <div><i class="fa fa-chart-bar me-2 text-primary"></i>{{ rand(1, 5) }} Scans</div>
                                <div><i class="fa fa-edit me-2 text-primary"></i>Edit Content</div>
                                <div><i class="fa fa-archive me-2 text-primary"></i>Archive</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12 d-flex justify-content-center align-items-center p-5">
            No dining vouchers available.
        </div>
    @endif
</div>
