<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-md-2">
        <x-form.selectinput :options="$title_options" name="title" label="Title" placeholder="Select title"/>
    </div>
    <div class="col-md-5">
        <x-form.textinput name="first_name" label="First Name" placeholder="Enter first name"/>
    </div>
    <div class="col-md-5">
        <x-form.textinput name="last_name" label="Last Name" placeholder="Enter last name"/>
    </div>

    <div class="col-md-6">
        <x-form.dateinput name="birthday" label="Birthday"/>
    </div>

    <div class="col-md-6">
        <x-form.selectinput :options="$plans" name="plan" label="Membership Plan" placeholder="Select plan"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="phone" label="Phone" placeholder="Enter phone number"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput name="email" label="Email" placeholder="Enter email"/>
    </div>

    <div class="col-md-6">
        <x-form.passwordinput name="password" label="Password" placeholder="Enter password"/>
    </div>
    <div class="col-md-6">
        <x-form.passwordinput name="password_confirmation" label="Confirm Password" placeholder="Confirm password"/>
    </div>

    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
{{--        @if(!$id)--}}
{{--            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>--}}
{{--        @endif--}}
        <a href="{{route('admin.membership.users.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
