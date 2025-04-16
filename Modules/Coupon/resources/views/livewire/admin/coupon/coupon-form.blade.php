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
    <div class="mb-3">
        <div class="tw-flex tw-flex-col">
            <div>
                <label>Featured Image<span class="text-danger">*</span></label>

                <div class="tw-rounded-md d-flex tw-gap-2" id="imageContainer-featured-image">
                    @if(count($featured_image) < 1)
                        @foreach($featured_image_url as $index => $image)
                            <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                <img style="object-fit: cover" src="{{ \App\Services\StorageService::getTemporaryUrl($image)  }}"
                                     class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                >
                            </div>
                        @endforeach
                    @endif
                    @foreach($featured_image as $index => $image)
                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                            @php
                                $path = $image->getRealPath();

                                $relativePath = strstr($path, "livewire-tmp");

                            @endphp
                            <img style="object-fit: cover" src="{{ asset('storage/'.$relativePath) }}"
                                 class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                            >
                            <button type="button"
                                    wire:key="new1-{{$index}}-{{now()}}"
                                    class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                    wire:click="removeFeaturedImage">
                                &times;
                            </button>
                        </div>
                    @endforeach

                    @if(count($featured_image) < 1)
                        <label for="featured_image"
                               class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                            <input type="file" wire:model="featured_image" id="featured_image"
                                   class="d-none"
                                   accept="image/*">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor" class="tw-w-12 tw-h-12">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                        </label>
                    @endif
                    <div wire:loading wire:target="featured_image">Uploading...</div>
                </div>
            </div>

            @error('featured_image')
            <small style="color:red">{{ $message }}</small>
            @enderror
        </div>
    </div>
    </div>


    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create">{{$id ? 'Update' : 'Create'}}</button>
        <a href="{{route('coupons.index')}}" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
