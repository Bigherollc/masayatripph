<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h3 class="custom-font-h2 text-start">Applicable Products</h3>
                <div class="mt-2">
                    @foreach($product_list as $product)
                        <div>
                            <input type="checkbox" wire:model.live.debounce.300ms="filter_products" value="{{ $product['value'] }}">
                            <label>{{ $product['title'] }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <h3 class="custom-font-h2 text-start">Deals</h3>
                    <div class="mt-2">
                        @foreach($category_list as $category)
                            <div>
                                <input type="checkbox" wire:model.live.debounce.300ms="filter_categories" value="{{ $category['value'] }}">
                                <label>{{ $category['title'] }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9 px-4">
        <div class="row">
            @foreach($data as $item)
                <div class="col-md-4">
                    <div style="overflow: hidden" class="card mb-4">
                        <img style="height: 13rem; width: 100%; object-fit: cover"  src="{{ asset('storage/'.$item['image']) }}" alt="">
                        <div class="card-body">
                            <h3 class="custom-font-h2 text-start">{{ $item['name'] }}</h3>
                            <div class="mt-2">
                                <p style="font-size: 14px" class="tw-line-clamp-2">
                                    {{ $item['description'] }}
                                </p>
                            </div>
                            <div class="mt-3">
                                @if($item['button_label'] && $item['button_link'])
                                    <a href="{{ $item['button_link'] }}" style="background-color: #f614cd; border-color: #f614cd; text-transform: uppercase" class="btn btn-primary w-100">
                                        {{ $item['button_label'] }}
                                    </a>
                                @else
                                    <button style="background-color: #f614cd; border-color: #f614cd" class="btn btn-primary w-100">CLAIM COUPON</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $data->links() }} <!-- Pagination links -->
    </div>
</div>
