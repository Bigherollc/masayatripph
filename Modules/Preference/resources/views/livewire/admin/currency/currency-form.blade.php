<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('error') }}
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <x-form.textinput name="name" label="Name" placeholder="Enter name"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="code" label="Code" placeholder="Enter code"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="symbol" label="Symbol" placeholder="Enter symbol"/>
    </div>    
    <div class="col-md-6">
        <div class="form-group">
            <label for="convert_rate">Convert Rate (1 USD = ?)</label>
            <div class="input-group">
                <input type="text" 
                       wire:model="convert_rate" 
                       class="form-control" 
                       placeholder="Enter convert rate" 
                       id="convert_rate">
                <div class="input-group-append">
                    <button class="btn btn-outline-primary" 
                            type="button" 
                            wire:click="fetchCurrencyRate"
                            wire:loading.attr="disabled">
                        <span wire:loading.remove>Fetch Rate</span>
                        <span wire:loading>Fetching...</span>
                    </button>
                </div>
            </div>
            @error('convert_rate')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="points_value" label="Points per currency" placeholder="Enter points per currency"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="currency_value" label="Currency per points" placeholder="Enter currency per points"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="currency_ratio" label="Currency Ratio" placeholder="Enter currency ratio"/>
    </div>

    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        <a href="{{route('preference.currencies.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
