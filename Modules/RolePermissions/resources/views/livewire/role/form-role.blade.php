<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-md-12">
        <x-form.textinput name="name" label="Name" placeholder="Enter name"/>
    </div>
    <div class="col-md-12">
        <x-form.textareainput name="description" label="Description" placeholder="Enter description"/>
    </div>    
    <div class="col-md-12">
        <x-form.textinput name="guard_name" label="Guard Name" placeholder="Enter guard name"/>
    </div>
    <div class="col-md-12 mb-2">
        <div class="custom-control custom-switch">
            <input class="custom-control-input" type="checkbox" id="is-default" value="{{ $is_default }}" @if($is_default) checked @endif>
            <label class="custom-control-label" for="is_default">
                Default
            </label>
        </div>
    </div>
    <div class="col-md-12 mt-2">
        <hr>
        <div class="mb-2">
            <div class="row">
                <div class="col-4">
                    <h4>Permissions</h4>
                </div>
                <div class="col-4">
                    <div class="custom-control custom-switch" style="margin: 10px 0">
                        <input class="custom-control-input" type="checkbox" value="0" id="select-all-permissions">
                        <label class="custom-control-label" for="select-all-permissions">
                            Select All
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($permission_list as $module)
                <div class="col-12 mb-2">
                    <h4 class="text-capitalize">{{ $module['module'] }}</h4>
                </div>
                @foreach($module['permissions'] as $permission)
                    <div class="col-4 mb-2">
                        <div class="custom-control custom-switch">
                            <input wire:model="permissions" class="custom-control-input" type="checkbox" value="{{$permission->id}}" id="{{'permission-'.$permission->id}}">
                            <label class="custom-control-label" for="{{'permission-'.$permission->id}}">
                                {{$permission->name}}
                            </label>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        {{--@if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif--}}
        <a href="{{route('role-permissions.roles.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
