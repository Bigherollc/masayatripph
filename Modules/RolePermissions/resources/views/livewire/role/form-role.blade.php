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
    {{--<div class="col-md-12">
        <x-form.textareainput name="description" label="Description" placeholder="Enter description"/>
    </div>  
    <div class="col-md-12">
        <x-form.textinput name="guard_name" label="Guard Name" placeholder="Enter guard name"/>
    </div>--}}
    {{--<div class="col-md-12 mb-2">
        <div class="custom-control custom-switch">
            <input class="custom-control-input" type="checkbox" id="is-default" value="{{ $is_default }}" @if($is_default) checked @endif>
            <label class="custom-control-label" for="is_default">
                Default
            </label>
        </div>
    </div>--}}
    <div class="col-md-12 mt-2">
        <hr>
        <div class="mb-2">
            <div class="row">
                <div class="col-4">
                    <h4>Permissions</h4>
                </div>
                <div class="col-4">
                    <div class="custom-control custom-switch" style="margin: 10px 0">
                        <input 
                            wire:click="toggle"
                            class="custom-control-input sr-only peer" 
                            type="checkbox" 
                            id="select-all-permissions"
                            @checked($hasAllPermission)
                        >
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
                            <input 
                                wire:model="selectedPermissions" 
                                class="custom-control-input permissions_checkbox sr-only peer" 
                                type="checkbox" 
                                value="{{$permission}}" 
                                id="{{'permission-'.$permission}}"
                                @checked(in_array($permission, $selectedPermissions))
                            >
                            <label class="custom-control-label item" for="{{'permission-'.$permission}}">
                                {{$permission}}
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
        <a href="{{route('admin.role-permissions.roles.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // When "Select All" checkbox is clicked
        $('#select-all-permissions').click(function() {
            // Get all checkboxes except "Select All"
            var checkboxes = $('.permissions_checkbox');
            
            // Set all checkboxes to match "Select All" state
            checkboxes.prop('checked', $(this).prop('checked'));
        });
        
        // Optional: Uncheck "Select All" if any item checkbox is unchecked
        $('.permissions_checkbox').click(function() {
            if (!$(this).prop('checked')) {
                $('#select-all-permissions').prop('checked', false);
            }
        });
        
        // Optional: Check "Select All" if all checkboxes are checked
        $('.permissions_checkbox').click(function() {
            var allChecked = $('.permissions_checkbox').length === $('.permissions_checkbox:checked').length;
            $('#select-all-permissions').prop('checked', allChecked);
        });
    });
</script>
