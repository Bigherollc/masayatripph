<div class="row">
    <div class="col-md-12">
        <x-form.textinput required name="name" label="Name" placeholder="Enter name" />
    </div>
    <div class="col-md-6">
        <x-form.selectinput :options="$disks" required name="disk" label="Disk" placeholder="Select disk" />
    </div>
    <div class="col-md-6">
        <x-form.selectinput :options="$drivers" required name="driver" label="Driver" placeholder="Select driver" />
    </div>
    <div class="col-md-12">
        <x-form.textinput name="key" label="Key (optional for local storage)" placeholder="Enter key"/>
    </div>

    <div class="col-md-12">
        <x-form.textinput name="secret" label="Secret (optional for local storage)" placeholder="Enter secret"/>
    </div>

    <div class="col-md-6">
        <x-form.textinput  name="region" label="Region (optional)" placeholder="Enter region "/>
    </div>

    <div class="col-md-6">
        <x-form.textinput name="bucket" label="Bucket (optional for local storage)" placeholder="Enter bucket"/>
    </div>


    <div class="col-md-6">
        <x-form.textinput  name="root_path" label="Root Path (optional)" placeholder="Enter root path "/>
    </div>

    <div class="col-md-6">
        <x-form.textinput  name="endpoint" label="Endpoint (optional)" placeholder="Enter endpoint "/>
    </div>




    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="save">{{$id ? 'Update' : 'Create'}}</button>
        <button class="btn btn-outline-primary" wire:click="clear">Cancel</button>

    </div>
</div>
