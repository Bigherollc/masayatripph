<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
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
        <x-form.textinput name="convert_rate" label="Convert Rate (1 USD = ?)" placeholder="Enter convert rate"/>
    </div>

    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        <a href="{{route('preference.currencies.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
