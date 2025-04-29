<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-6">
        <x-form.textinput name="first_name" label="First Name" placeholder="Enter first name"/>
    </div>
    <div class="col-6">
        <x-form.textinput name="last_name" label="Last Name" placeholder="Enter last name"/>
    </div>
    <div class="col-6">
        <x-form.textinput name="email" type="email" label="Email" placeholder="Enter email"/>
    </div>
    @if(! $id)
    <div class="col-6">
        <x-form.textinput name="password" type="password" label="Password" placeholder="Enter password"/>
    </div>
    @endif
    <div class="col-6">
        <x-form.textinput name="employee_id" type="text" label="Employee ID" placeholder="Enter employee id"/>
    </div>
    <div class="col-6">
        <x-form.textinput name="mobile_number" label="Mobile Numbers" placeholder="Enter mobile number"/>
    </div>
    <div class="col-6">
        <div class="form-group">
            <label>Role<span class="text-danger">*</span></label>
            <select
                wire:key="selectedRole-{{now()->timestamp}}"
                class="form-control px-2 pe-4 py-2 {{ $errors->has('selectedRole') ? 'border-danger' : '' }}"
                wire:model.live.debounce.300ms="selectedRole">
                <option value="" style="display: none">Select Role</option>
                @foreach($roles as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </select>
            @error('selectedRole')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <div class="col-6">
        <x-form.selectinput name="country_id" :options="$countries" label="Country" placeholder="Select country"/>
    </div>
    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        {{--@if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif--}}
        <a href="{{route('role-permissions.users.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
