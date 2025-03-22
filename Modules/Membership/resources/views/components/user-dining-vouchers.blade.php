@php
    $vouchers = [
        [
            'image' => 'uploads/coupons/PRIwUHy56WIqglI4w79X645oTGJHIt8VxdV18ZY4.jpg',
            'name' => 'Bistro 50% off',
            'description' => 'CODE: BIS72sfYx'
        ],
        [
            'image' => 'uploads/coupons/lqMxcVfTqtYUWHEuMT9sZVesN6any2fl6fHGm7sX.jpg',
            'name' => 'Vikings 3000 off',
            'description' => 'CODE: VIKek24sDx'
        ]
    ];
@endphp

<div class="row">
    @if(count($vouchers) > 0)
        @foreach($vouchers as $voucher)
            <div class="col-md-3">
                <div style="overflow: hidden" class="card mb-4">
                    <img style="height: 10rem; width: 100%; object-fit: cover"
                         src="{{ asset('storage-setting/'.$voucher['image']) }}" alt="">
                    <div class="card-body">
                        <div class="custom-font-h1 font-bold text-start"><strong>{{ $voucher['name'] }}</strong></div>
                        <div class="mt-2">
                            <p style="font-size: 14px" class="tw-line-clamp-2">
                                {{ $voucher['description'] }}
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
