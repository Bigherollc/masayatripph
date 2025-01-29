<div>
    <div class="page-title-box">
        <h4 class="page-title">Choose currency</h4>
    </div>
    <div class="row mt-4">
        @foreach($currencies as $currency)
            <div class="col-md-2 p-2">
                <div class="hover:tw-bg-[#506ee4]/90 hover:tw-text-white tw-cursor-pointer tw-rounded p-3">
                    <p class="tw-text-lg">{{$currency['name']}}</p>
                    <p class="tw-text-slate-500 hover:tw-text-white">{{$currency['code']}}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
