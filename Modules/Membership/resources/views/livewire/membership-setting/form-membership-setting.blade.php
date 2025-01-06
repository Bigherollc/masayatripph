<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-md-12">
        <x-form.textinput name="buy_button_title" label="Membership Buy Button Title"
                          placeholder="Enter Membership Buy Button Title"/>
    </div>
    <div class="col-md-12">
        <x-form.textinput name="upgrade_button_title" label="Membership Upgrade Button Title"
                          placeholder="Enter Membership Upgrade Button Title"/>
    </div>
    <div class="col-md-12">
        <x-form.textinput name="renew_button_title" label="Membership Renew Button Title"
                          placeholder="Enter Membership Upgrade Button Title"/>
    </div>
    <div class="col-md-12">
        <x-form.textinput name="current_button_title" label="Current Membership Button Title"
                          placeholder="Enter Membership Upgrade Button Title"/>
    </div>

    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create">Save</button>
        <a href="{{route('admin.membership.settings.index')}}" class="btn btn-outline-primary"
           wire:click="cancel">Back</a>
    </div>
</div>
