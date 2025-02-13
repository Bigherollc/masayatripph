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
        <x-form.textinput name="icon" label="Icon" placeholder="Add icon E. fa fa-user " link="https://fontawesome.com/v6/search?o=r&m=free"/>
    </div>
    <div class="col-md-12">
        <x-form.textareainput name="description" label="Description" placeholder="Enter description"/>
    </div>
    <div class="col">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        @if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif
        <a href="{{route('admin.membership.plans.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
