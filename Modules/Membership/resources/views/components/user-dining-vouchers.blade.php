<div class="row">
    @if(count($data) > 0)
        @foreach($data as $voucher)
            <div class="col-md-3">
                <div style="overflow: hidden" class="card mb-4">
                    <img style="height: 10rem; width: 100%; object-fit: cover"
                         src="{{ $voucher->voucher_image }}" alt="">
                    <div class="card-body">
                        <div class="custom-font-h1 font-bold text-start">
                            <strong>{{ $voucher->restaurant_name ?? 'N/A' }} {{ $voucher->discount ?? '' }}</strong><br>
                        </div>
                        <div class="mt-2">
                            <p style="font-size: 14px" class="tw-line-clamp-2">
                               CODE: {{ $voucher->unique_identifier ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="row">
            <div class="col d-flex justify-content-center p-8 align-items-center">
                No dining vouchers available.
            </div>
        </div>
    @endif
</div>
