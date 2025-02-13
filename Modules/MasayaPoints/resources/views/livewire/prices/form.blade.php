<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <x-form.textinput name="from_points" label="From Points" placeholder="Enter from points"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="to_points" label="To Points" placeholder="Enter to points"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="increment_points_by" label="Increment Points By" placeholder="Enter increments points by"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="extra_points_granted" label="Extra Points Granted (Percentage %)" placeholder="Enter extra points granted"/>
    </div>
    
    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        @if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif
        <a href="{{route('admin.masaya-points.prices.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
