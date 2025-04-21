<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-md-12">
        @if($user_id)
            <label>Users</label>
            <h4>{{ $user->name }}</h4>
        @else
        <div class="form-group">
            <label>Users <span class="text-danger">*</span></label>
            <select
                wire:model="user_id"
                class="form-control px-2 pe-4 py-2 {{ $errors->has($user_id) ? 'border-danger' : '' }}"
                name="user_id"
                wire:model.live.debounce.300ms="{{ $user_id }}">
                <option value="" style="display: none">Select an option</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
            @error($user_id)
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        @endif
    </div>
    <input type="hidden" wire:model="action" value="create">
    <div class="col-md-12 mt-2">
        <h4>Roles</h4>
        <div class="row">
            @foreach($roles as $role)
                <div class="col-4 mb-2">
                    <div class="custom-control custom-switch">
                        <input 
                            wire:model="selectedRole" 
                            class="custom-control-input sr-only peer" 
                            type="checkbox" 
                            value="{{$role}}" 
                            id="{{'role-'.$role}}"
                            @checked(in_array($role, $selectedRole))
                        >
                        <label class="custom-control-label item" for="{{'role-'.$role}}">
                            {{$role}}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create">{{$user_id ? 'Update' : 'Create'}}</button>
        {{--@if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif--}}
        <a href="{{route('role-permissions.users.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
