<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
{{--    <div class="col-md-12">--}}
{{--       <div class="row mb-4">--}}
{{--          <div class="col-md-4">--}}
{{--              <x-form.uploadinput name="image" placeholder="Click to upload image"/>--}}
{{--          </div>--}}
{{--       </div>--}}
{{--    </div>--}}
    <div class="col-md-12">
        <x-form.textinput name="name" label="Name" placeholder="Enter name"/>
    </div>
    <div class="col-md-12">
        <x-form.textareainput name="description" label="Description" placeholder="Enter description"/>
    </div>    
    <div class="col-md-12">
        <x-form.numberinput name="annual_threshold" label="Annual Spend Amount" placeholder="Enter Annual Spend Amount"/>
    </div>
    <div class="col-md-12">
        <div class="form-check form-switch">
            <input wire:click="toggle" class="form-check-input" type="checkbox" @if($is_range) checked @endif>
            <label class="form-check-label" for="is_range">
                Enable Range
            </label>
        </div>
    </div>
    <div class="col-md-12">
        <x-form.numberinput name="to_annual_threshold" label="" placeholder="Enter Annual Spend Amount" :disabled="$is_range"/>
    </div>
    {{--<div class="col-md-12">
        <x-form.numberinput name="discount_rate" label="Discount Rate" placeholder="Enter discount rate"/>
    </div>
    <div class="col-md-12">
        <x-form.numberinput name="points_multiplier" label="Points Multiplier" placeholder="Enter points multiplier"/>
    </div>--}}
    <div class="col-md-12">
        <hr>
        <div class="mb-2">
            <h4>Privileges</h4>
        </div>
        <div class="row">
            @foreach($privilege_list as $privilege)
                <div class="col-12 mb-2">
                    <div class="form-check">
                        <input wire:model="privileges" class="form-check-input" type="checkbox" value="{{$privilege['id']}}" id="{{'privilege-'.$privilege['id']}}">
                        <label class="form-check-label" for="{{'privilege-'.$privilege['id']}}">
                            {{$privilege['name']}}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        @if(!$id)
            <button class="btn btn-outline-primary" wire:click="createAnother">Create & create another</button>
        @endif
        <a href="{{route('admin.membership.plans.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
