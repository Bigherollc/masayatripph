@forelse ($transportations as $transportation)
    @php
        $image =
            $transportation->voucher->voucherImage->where('isPrimary', 1)->first() ??
            $transportation->voucher->voucherImage->first();
        $imagePath = $image ? getImageResource($image->imagePath) : asset('images/no-image-available.png');
    @endphp
    <div class="col-md-6 col-xl-4 p-2">
        <div class="trend-item rounded border box-shadow h-100">
            <a href="{{ route('customer.transportation.show', $transportation->id) }}"
                class="text-decoration-none text-dark">
                <div class="trend-image position-relative">
                    <div class="card-bg-img" style="background-image: url('{{ $imagePath }}')"></div>
                    <div class="color-overlay"></div>
                    <div class="position-absolute top-0 end-0 m-2">
                        <div class="rounded bg-theme text-white custom-sm-card">
                            {{ $transportation->transportationCategory->name ?? 'Transport' }}
                        </div>
                    </div>
                </div>

                <div class="trend-content p-3 position-relative">
                    <div class="d-flex mb-1">
                        <div class="text-truncate w-100 fs-5 fw-bold theme">
                            {{ $transportation->startingPoint }} <i class="fa fa-arrow-right mx-1 text-muted"
                                style="font-size: 14px;"></i> {{ $transportation->endPoint }}
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <small class="theme text-truncate">
                            <span class="material-icons-outlined text-sm align-bottom"></span>
                            {{ $transportation->voucher->voucherName }}
                        </small>
                    </div>
                    <div class="mb-2">
                        <div class="custom-sm-card d-inline-block">
                            No of seats: {{ $transportation->voucher->quantity }}
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-1 mt-3">
                        <small style="font-size:12px">From</small>
                        <div class="tooltip-main">
                            <div class="fs-6 lh-1 fw-bold text-dark">
                                {{ app('App\Services\MasayaServices')->convert($transportation->voucher->price)->format() }}
                                <span class="text-muted fw-normal" style="font-size: 12px;"> /
                                    pax</span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
@empty
    <div class="col-12 text-center py-5">
        <h4 class="text-muted text-center w-100">No transportation options found.</h4>
    </div>
@endforelse
