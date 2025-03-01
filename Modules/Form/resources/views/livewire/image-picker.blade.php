<div class="tw-flex tw-flex-col">
    <div>
        @if($label)
            <label>{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
        @endif

        <div class="tw-rounded-md d-flex tw-gap-2" id="imageContainer-{{ $name }}">
            @foreach($images as $index => $image)
                <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                    <img src="{{ $image->temporaryUrl() }}"
                         class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                         @if(!$multiple) wire:click="$set('images', [])" @endif>
                    <button type="button"
                            class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                            wire:click="removeImage({{ $index }})">
                        &times;
                    </button>
                </div>
            @endforeach

            @if($multiple || empty($images))
                <label for="{{ $name }}" class="tw-border-2 tw-cursor-pointer tw-bg-gray-50 tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                    <input type="file" wire:model="images" id="{{ $name }}" class="d-none" accept="image/*" {{ $multiple ? 'multiple' : '' }}>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="tw-w-12 tw-h-12">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </label>
            @endif
        </div>
    </div>

    @error('images.*')
    <small style="color:red">{{ $message }}</small>
    @enderror
</div>
