@inject('masaya', 'App\Services\MasayaServices')
@php
    // Custom helpers removed in favor of dynamic translation via MasayaServices
@endphp

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h3 class="custom-font-h2 text-start">{{ $masaya->translate('Applicable Products', 'coupon') }}</h3>
                <div class="mt-2">
                    @foreach ($product_list as $product)
                        <div>
                            <input type="checkbox" wire:model.live.debounce.300ms="filter_products"
                                value="{{ $product['value'] }}">
                            <label>{{ $masaya->translate($product['value'], 'coupon') }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <h3 class="custom-font-h2 text-start">{{ $masaya->translate('Deals', 'coupon') }}</h3>
                    <div class="mt-2">
                        @foreach ($category_list as $category)
                            <div>
                                <input type="checkbox" wire:model.live.debounce.300ms="filter_categories"
                                    value="{{ $category['value'] }}">
                                <label>{{ $masaya->translate($category['title'], 'coupon') }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9 px-4">
        @if (session('success'))
            <div class="col-12 mb-2">

                <div class="alert alert-success alert-dismissible fade p-2 show text-success" role="alert"
                    wire:poll.3s>
                    {{ session('success') }}
                </div>

            </div>
        @endif
        @if (count($data) > 0)
            <div class="row">
                @foreach ($data as $item)
                    <div class="col-md-4">
                        <div style="overflow: hidden" class="card mb-4">
                            <img style="height: 13rem; width: 100%; object-fit: cover"
                                src="{{ getImageResource($item['image']) }}" alt="">
                            <div class="card-body">
                                @php
                                    $translatedName = $masaya->translate($item['name'], 'coupon');
                                    $translatedDescription = $masaya->translate($item['description'], 'coupon');
                                @endphp
                                <h3 class="custom-font-h2 text-start">{{ $translatedName }}</h3>
                                <div class="mt-2">
                                    <p style="font-size: 14px" class="tw-line-clamp-2">
                                        {{ $translatedDescription }}
                                    </p>
                                </div>
                                <div class="mt-3">
                                    @if ($item['button_label'] && $item['button_link'])
                                        @php
                                            $translatedButtonLabel = $masaya->translate(
                                                $item['button_label'],
                                                'coupon',
                                            );
                                        @endphp
                                        <div>
                                            @if (Auth::check())
                                                <button wire:click="claim({{ $item['id'] }})"
                                                    style="background-color: #f614cd; border-color: #f614cd"
                                                    class="btn btn-primary w-100">
                                                    {{ $translatedButtonLabel }}
                                                </button>
                                            @else
                                                <button data-bs-toggle="modal" data-bs-target="#loginModal"
                                                    style="background-color: #f614cd; border-color: #f614cd"
                                                    class="btn btn-primary w-100">
                                                    {{ $translatedButtonLabel }}
                                                </button>
                                            @endif

                                        </div>
                                    @else
                                        <div>
                                            @if (Auth::check())
                                                <button wire:click="claim({{ $item['id'] }})"
                                                    style="background-color: #f614cd; border-color: #f614cd"
                                                    class="btn btn-primary w-100">
                                                    {{ $masaya->translate('Claim Coupon', 'coupon') }}
                                                </button>
                                            @else
                                                <button data-bs-toggle="modal" data-bs-target="#loginModal"
                                                    style="background-color: #f614cd; border-color: #f614cd"
                                                    class="btn btn-primary w-100">
                                                    {{ $masaya->translate('Claim Coupon', 'coupon') }}
                                                </button>
                                            @endif

                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="py-8">
                {{ $data->links() }}
            </div>
        @else
            <div class="row">
                <div class="col d-flex justify-content-center py-20 align-items-center">
                    {{ $masaya->translate('No coupons or deals available', 'coupon') }}
                </div>
            </div>
        @endif
    </div>
</div>
