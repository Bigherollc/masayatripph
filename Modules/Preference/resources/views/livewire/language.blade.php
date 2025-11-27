<div>
    <div class="fs-6">
        Choose region and language
    </div>
    <div class="row mt-4">
        @foreach($languages as $language)
            <a style="text-decoration: none !important; line-height: 1.5" href="/set-locale/{{$language['locale']}}" class="col-md-3 p-1">
                <div class="tw-rounded p-2
                    {{ session()->get('locale') === $language['locale'] || session()->get('language') === $language['locale'] ? 'tw-text-white tw-bg-[#f614cd]' : '' }}">
                    <span class="mb-0">{{ $language['country']['name'] }}</span><br>
                    <small class=" {{ session()->get('locale') === $language['locale'] ? 'tw-text-white' : '' }}">
                        {{ $language['name'] }}
                    </small>
                </div>
            </a>
        @endforeach
    </div>
</div>
