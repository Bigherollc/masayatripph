<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <x-form.selectinput required :options="$merchants" name="merchant" label="Merchant"
                                    placeholder="Select Merchant"/>
            </div>

            <div class="col-md-6">
                <x-form.textinput required name="package_name" label="Package Name" placeholder="Enter Package Name"/>
            </div>
            <div class="col-md-6">
                <x-form.numberinput required name="quantity" label="Quantity" placeholder="Enter Quantity"/>
            </div>
            <div class="col-md-6">
                <x-form.numberinput required name="pax" label="No. of Pax" placeholder="Enter No. of Pax"/>
            </div>
            <div class="col-md-6">
                <x-form.dateinput required name="validFrom" label="Valid From" placeholder="Enter Valid From"/>
            </div>
            <div class="col-md-6">
                <x-form.dateinput required name="validTo" label="Valid Until" placeholder="Enter Valid Until"/>
            </div>

            <div class="col-md-6">
                <x-form.selectinput required :options="$tour_types" name="tour_type" label="Tour Type" placeholder="Select Tour Type"/>
            </div>
            <div class="col-md-6">
                <x-form.selectinput required :options="$tour_categories" name="tour_category" label="Tour Category" placeholder="Select Tour Category"/>
            </div>


            <div class="col-md-6">
                <x-form.numberinput required name="price" label="Price" placeholder="Enter Price"/>
            </div>
            <div class="col-md-6">
                <x-form.numberinput required name="masaya_points" label="Masaya Points (Price)"
                                    placeholder="Enter Masaya Points (Price)"/>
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
                                            <img style="object-fit: cover"
                                                 src="{{ \App\Services\StorageService::getTemporaryUrl($image->imagePath)  }}"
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

                        {{-- Featured image errors --}}
                        @error('featured_image')
                            <small style="color:red">{{ $message }}</small>
                        @enderror
                        @error('featured_image.*')
                            <small style="color:red">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Additional Images<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex flex-wrap tw-gap-2" id="imageContainer-featured-image">

                                @foreach($additional_images_url as $index => $image)
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        <img style="object-fit: cover"
                                             src="{{ \App\Services\StorageService::getTemporaryUrl($image->imagePath)  }}"
                                             class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                        >
                                        <button type="button"
                                                wire:key="{{$image->id}}-{{now()}}"
                                                class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                wire:click="removeExistingAdditionalImages({{$image->id}})">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach

                                @foreach($additional_images as $index => $image)
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        @php
                                            $path = $image->getRealPath();

                                            $relativePath = strstr($path, "livewire-tmp");

                                        @endphp
                                        <img style="object-fit: cover" src="{{ asset('storage/'.$relativePath) }}"
                                             class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                        >
                                        <button type="button"
                                                wire:key="new-{{$index}}-{{now()}}"
                                                class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                wire:click="removeAdditionalImages({{$index}})">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach

                                <label for="additional_images"
                                       class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                                    <input type="file" wire:model="additional_images" multiple id="additional_images"
                                           class="d-none"
                                           accept="image/*">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor" class="tw-w-12 tw-h-12">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 4.5v15m7.5-7.5h-15"/>
                                    </svg>
                                </label>
                                <div wire:loading wire:target="additional_images">Uploading...</div>
                            </div>

                        </div>

                        {{-- Additional image errors --}}
                        @error('additional_images')
                            <small style="color:red">{{ $message }}</small>
                        @enderror
                        @error('additional_images.*')
                            <small style="color:red">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="col-md-12 pb-3">
                <x-form.tinymce
                    wire:model.lazy="description"
                    id="description"
                    :value="$description"
                    label="Description"
                    required/>
            </div>
            <div class="col-md-12 pb-3">
                <x-form.tinymce
                    wire:model.lazy="itinerary"
                    id="itinerary"
                    :value="$itinerary"
                    label="Itinerary"
                    required/>
            </div>
        </div>
    </div>
    <div class="card-footer w-100">
        <div class="mb-0 text-right">
            <button wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                    class="fa fa-arrow-right ml-2"></i></button>
        </div>
    </div>
</div>
<style>
    trix-editor {
        max-height: 300px;
        overflow-y: scroll;
    }

    trix-editor > ul {
        list-style: circle;
    }
</style>
