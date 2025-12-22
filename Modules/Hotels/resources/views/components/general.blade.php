<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>General Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="propertyTypeId" class="form-label required">Property Type <span
                            class="text-danger">*</span></label>
                    <select wire:model.live="propertyTypeId" name="propertyTypeId" id="propertyTypeId"
                        class="form-control required-field" required>
                        <option style="display: none" value="">Select property type</option>
                        @foreach ($propertyTypes as $propertyType)
                            <option value="{{ $propertyType['id'] }}">{{ $propertyType['propertyType'] }}</option>
                        @endforeach
                    </select>
                    @error('propertyTypeId')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="hotelName" class="form-label required">Hotel Name <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="hotelName" type="text" name="hotelName"
                        class="form-control required-field" id="hotelName" value="{{ old('hotelName') }}" required>
                    @error('hotelName')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input wire:model="slug" type="text" name="slug" class="form-control" id="slug"
                        value="{{ old('slug') }}">
                    @error('slug')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="contactNumber" class="form-label required">Hotel Contact Number <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="contactNumber" type="text" name="contactNumber"
                        class="form-control required-field" id="contactNumber" value="{{ old('contactNumber') }}"
                        required>
                    @error('contactNumber')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="hotelEmail" class="form-label required">Hotel Email <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="email" type="email" name="hotelEmail" class="form-control required-field"
                        id="hotelEmail" value="{{ old('hotelEmail') }}" required>
                    @error('email')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label required">Description <span
                            class="text-danger">*</span></label>
                    <div wire:ignore>
                        <div id="editor-description" style="height: 400px;">
                            {!! $description ?? '' !!}
                        </div>
                        <input type="hidden" name="description" id="description" wire:model="description">
                    </div>
                    @error('description')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="minimumRate" class="form-label required">Minimum Rate <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="minimumRate" type="number" name="minimumRate"
                        class="form-control required-field" id="minimumRate" value="{{ old('minimumRate') }}" required>
                    @error('minimumRate')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>


                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Featured Image<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex tw-gap-2" id="imageContainer-featured-image">
                                @if (count($featured_image) < 1)
                                    @foreach ($featured_image_url as $index => $image)
                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                            <img style="object-fit: cover"
                                                src="{{ \App\Services\StorageService::getTemporaryUrl($image->imagePath) }}"
                                                class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                            {{--                                            <button type="button" --}}
                                            {{--                                                    wire:key="new2-{{$image->id}}-{{now()}}" --}}
                                            {{--                                                    class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md" --}}
                                            {{--                                                    wire:click="removeExistingFeaturedImages({{$image->id}}"> --}}
                                            {{--                                                &times; --}}
                                            {{--                                            </button> --}}
                                        </div>
                                    @endforeach
                                @endif
                                @foreach ($featured_image as $index => $image)
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        @php
                                            $path = $image->getRealPath();

                                            $relativePath = strstr($path, 'livewire-tmp');

                                        @endphp
                                        <img style="object-fit: cover" src="{{ asset('storage/' . $relativePath) }}"
                                            class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                        <button type="button" wire:key="new1-{{ $index }}-{{ now() }}"
                                            class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                            wire:click="removeFeaturedImage">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach

                                @if (count($featured_image) < 1)
                                    <label for="featured_image"
                                        class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                                        <input type="file" wire:model="featured_image" id="featured_image"
                                            class="d-none" accept="image/*">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="tw-w-12 tw-h-12">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 4.5v15m7.5-7.5h-15" />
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

                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Additional Images<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex flex-wrap tw-gap-2" id="imageContainer-featured-image">

                                @foreach ($additional_images_url as $index => $image)
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        <img style="object-fit: cover"
                                            src="{{ \App\Services\StorageService::getTemporaryUrl($image->imagePath) }}"
                                            class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                        <button type="button" wire:key="{{ $image->id }}-{{ now() }}"
                                            class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                            wire:click="removeExistingAdditionalImages({{ $image->id }})">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach

                                @foreach ($additional_images as $index => $image)
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        @php
                                            $path = $image->getRealPath();

                                            $relativePath = strstr($path, 'livewire-tmp');

                                        @endphp
                                        <img style="object-fit: cover" src="{{ asset('storage/' . $relativePath) }}"
                                            class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                                        <button type="button"
                                            wire:key="new-{{ $index }}-{{ now() }}"
                                            class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                            wire:click="removeAdditionalImages({{ $index }})">
                                            &times;
                                        </button>
                                    </div>
                                @endforeach

                                <label for="additional_images"
                                    class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                                    <input type="file" wire:model="additional_images" multiple
                                        id="additional_images" class="d-none" accept="image/*">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="tw-w-12 tw-h-12">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </label>
                                <div wire:loading wire:target="additional_images">Uploading...</div>
                            </div>

                        </div>

                        @error('additional_images')
                            <small style="color:red">{{ $message }}</small>
                        @enderror

                        @foreach ($errors->get('additional_images.*') as $field => $errorMessages)
                            @foreach ($errorMessages as $message)
                                <small style="color:red">{{ $message }}</small><br>
                            @endforeach
                        @endforeach
                    </div>
                </div>


            </div>
            <div class="card-footer">
                <div class="mb-0 float-right">
                    <button wire:loading.attr="disabled" wire:click="next"
                        class="btn btn-success m-1"><span>Next</span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
