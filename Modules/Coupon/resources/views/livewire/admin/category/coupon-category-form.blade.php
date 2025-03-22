<div class="row">

    <div class="col-md-12">
        <x-form.textinput required name="name" label="Name" placeholder="Enter name"/>
    </div>

    <div class="col-md-12">
        <x-form.textareainput  name="description" label="Description" placeholder="Enter description"/>
    </div>


    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        <a href="{{route('coupons.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
