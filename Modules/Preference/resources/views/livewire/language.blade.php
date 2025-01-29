<div>
    <div class="page-title-box">
        <h4 class="page-title">Choose region and language</h4>
    </div>
    <div class="row mt-4">
        @foreach($languages as $language)
            <a href="/set-locale/{{$language['locale']}}" class="col-md-2 p-2 block">
                <div class="hover:tw-bg-[#506ee4]/80 tw-group hover:tw-text-white tw-cursor-pointer tw-rounded p-3
                    {{ session()->get('locale') === $language['locale'] ? 'tw-text-white tw-bg-[#506ee4]/90' : '' }}">
                    <p class="tw-text-lg">{{ $language['country']['name'] }}</p>
                    <p class="{{ session()->get('locale') === $language['locale'] ? 'tw-text-white' : 'tw-text-slate-500' }} group-hover:tw-text-white">
                        {{ $language['name'] }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</div>
