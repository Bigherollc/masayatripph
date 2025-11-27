<div class="">
    <style>
        /* Preference tab hover effects */
        .preference-tab-button {
            transition: color 150ms linear !important;
            background: #ffffff !important;
        }
        
        .preference-tab-button:hover {
            color: #F614CD !important;
        }
    </style>
    <div class="card-body">
        <div class="row">
            <div class="col d-flex ">
                <button wire:click="switchTab('language-region')" class="preference-tab-button pb-1 me-4 border-primary  {{$activeTab === 'language-region' ? 'border-bottom-2 ' : ''}}">Region and Language</button>
                <button wire:click="switchTab('currency')" class="preference-tab-button pb-1 border-primary  {{$activeTab === 'currency' ? 'border-bottom-2' : ''}}">Currency</button>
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
