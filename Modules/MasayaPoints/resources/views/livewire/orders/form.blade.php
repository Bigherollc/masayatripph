<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="col-md-12">
        <x-form.selectinput :options="$users" label="User" placeholder="Select User" name="user_id"/>
    </div>

    <div class="col-md-6">
        <x-form.textinput name="points" label="Points" placeholder="Enter points"/>
    </div>

    <div class="col-md-6">
        <x-form.textinput name="extra_points" label="Extra Points" placeholder="Enter extra points"/>
    </div>
    
    <div class="col-md-6">
        <x-form.selectinput :options="$currencies" label="Currency" placeholder="Select Currency" name="currency"/>
    </div>

    <div class="col-md-6">
        <x-form.textinput name="price" label="Price" placeholder="Enter price"/>
    </div>

    <div class="col-md-6">
        <x-form.textinput name="payment_method" label="Payment Method" placeholder="Enter payment method"/>
    </div>

    <div class="col-md-6">
        <x-form.selectinput :options="$statuses" label="Payment Status" placeholder="Select Payment Status" name="status"/>
    </div>
    
    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        @if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif
        <a href="{{route('admin.masaya-points.orders.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
