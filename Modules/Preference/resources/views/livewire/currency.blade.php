<div>
    <div class="fs-6">
        Choose currency
    </div>
    <div class="row mt-4">
        @foreach($currencies as $currency)
            <a style="text-decoration: none !important; line-height: 1.5" href="/set-currency/{{$currency['code']}}" class="col-md-4 mb-3 p-1">
                <div class="tw-cursor-pointer tw-rounded p-2
                    {{ session()->get('currency') === $currency['code'] ? 'tw-text-white tw-bg-[#f614cd]' : '' }}">
                    <span class="mb-0">{{ $currency['name'] }}</span><br>
                    <small class=" {{ session()->get('currency') === $currency['code'] ? 'tw-text-white' : '' }}">
                        {{ $currency['code'] }}
                    </small>
                </div>
            </a>
        @endforeach
    </div>
</div>

