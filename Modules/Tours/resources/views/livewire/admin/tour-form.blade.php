<div class="row">
    <div class="col">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            @foreach($tabs as $tab)
                <li class="nav-item" role="presentation">
                    <button wire:click="setTab('{{ $tab['value'] }}')"
                            class="nav-link  {{$tab['index'] <= $higherActiveTab ? '' : 'text-gray'}}  {{ $activeTab === $tab['value'] ? 'active show' : '' }}"
                            id="pills-{{ $tab['value'] }}-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-{{ $tab['value'] }}"
                            type="button"
                            {{ $tab['index'] <= $higherActiveTab ? '' : 'disabled'}}
                            role="tab"
                            aria-controls="pills-{{ $tab['value'] }}-tab"
                            aria-selected="{{ $activeTab === $tab['value'] ? true : false }}">
                        {{ $tab['title'] }}
                    </button>
                </li>
            @endforeach

        </ul>


     <div>
         <div class="tab-content" id="pills-tabContent">
             @foreach($tabs as $tab)
                 <div class="tab-pane fade {{ $activeTab === $tab['value']? 'active show' : '' }}"
                      id="pills-{{$tab['value']}}"
                      role="tabpanel" aria-labelledby="pills-{{$tab['value']}}-tab">
                     @include('tours::components.'.$tab['value'])

                 </div>
             @endforeach
         </div>
     </div>
    </div>
</div>
