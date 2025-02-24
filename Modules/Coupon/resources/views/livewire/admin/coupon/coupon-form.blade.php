<div class="row">
    <div class="col-md-12">
        <x-form.multi-select :options="$product_list" name="products" label="Applicable in:" placeholder="Enter usage limit"/>
    </div>

    <div class="col-md-6">
        <x-form.textinput required name="name" label="Name" placeholder="Enter name"/>
    </div>
    <div class="col-md-6">
        <x-form.dateinput required name="expire_at" label="Expiry Date" placeholder="Enter expiry date"/>
    </div>
    <div class="col-md-6">
        <x-form.selectinput required :options="$type_list" name="type" label="Type" placeholder="Select type"/>
    </div>
    <div class="col-md-6">
        <x-form.numberinput required name="value" label="Value" placeholder="Enter value"/>
    </div>
    <div class="col-md-6">
        <x-form.numberinput  name="min_amount" label="Minimum Amount" placeholder="Enter minimum amount"/>
    </div>
    <div class="col-md-6">
        <x-form.numberinput  name="max_amount" label="Maximum Amount" placeholder="Enter maximum amount"/>
    </div>
    <div class="col-md-6">
        <x-form.numberinput name="usage_limit" label="Usage Limit" placeholder="Enter usage limit"/>
    </div>
    <div class="col-md-6">
        <x-form.selectinput required :options="$category_list" name="category" label="Category" placeholder="Select category"/>
    </div>
    <div class="col-md-6">
        <x-form.selectinput required :options="$status_list" name="status" label="Status" placeholder="Select status"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput  name="button_label" label="Button Label" placeholder="Enter button label"/>
    </div>
    <div class="col-md-6">
        <x-form.textinput  name="button_link" label="Button Link" placeholder="Enter button link"/>
    </div>
    <div class="col-md-12">
        <x-form.textareainput required  name="description" label="Description" placeholder="Enter description"/>
    </div>

    <div class="col-md-12">
        <x-form.uploadinput  required name="image" :image="$image" :path="$image_url" label="Image"/>
    </div>


    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        <a href="{{route('coupons.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
