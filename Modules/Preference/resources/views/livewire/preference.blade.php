<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col tw-flex tw-gap-x-6">
                        <button wire:click="switchTab('language-region')" class="h5 pb-3 tw-border-b-2 tw-border-b-2  {{$activeTab === 'language-region' ? 'tw-border-blue-500' : 'tw-border-white'}}">Region and Language</button>
                        <button wire:click="switchTab('currency')" class="h5 pb-3 tw-border-b-2  tw-border-b-2  {{$activeTab === 'currency' ? 'tw-border-blue-500' : 'tw-border-white'}}">Currency</button>
                    </div>
                </div>
                <div class="row mt-2">
                    @if($activeTab === 'language-region')
                        <div class="col">
                            <livewire:preference::language/>
                        </div>
                    @elseif($activeTab === 'currency')
                        <div class="col">
                            <livewire:preference::currency/>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
