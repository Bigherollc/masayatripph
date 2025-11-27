<div class="row">
    <div class="col">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            @foreach($tabs as $tab)
                <li class="nav-item" role="presentation">
                    <button 
                        wire:click="setTab('{{ $tab['value'] }}')"
                        class="nav-link {{ $activeTab === $tab['value'] ? 'active show' : '' }}"
                        type="button"
                        role="tab"
                        aria-controls="pills-{{ $tab['value'] }}-tab"
                        aria-selected="{{ $activeTab === $tab['value'] ? 'true' : 'false' }}">
                        {{ $tab['title'] }}
                    </button>
                </li>
            @endforeach

        </ul>


        <div class="tab-content" id="pills-tabContent">
            @foreach($tabs as $tab)
                <div class="tab-pane fade {{ $activeTab === $tab['value']? 'active show' : '' }}">
                    @include('hotels::components.'.$tab['value'])
                </div>
            @endforeach
        </div>
    </div>
</div>
