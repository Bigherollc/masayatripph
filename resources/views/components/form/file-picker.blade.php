<div class="tw-flex tw-flex-col">
    <div>
        @if(isset($label))
            <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
        @endif

        <div class="tw-rounded-md d-flex flex-wrap tw-gap-2" id="imageContainer-{{ $name }}">
            @isset($urls)
                @foreach ($urls as $url)
                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]" data-image-id="{{ $url['id'] }}">
                        <img src="{{ getImageResource($url['imagePath']) }}" class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                        <button class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                onclick="removeImage(this, {{ $url['id'] }}, '{{ $name }}')">
                            &times;
                        </button>
                    </div>
                @endforeach
            @endisset

            <label for="{{ $name }}" id="uploadBox-{{ $name }}"
                   class="tw-border-2 tw-cursor-pointer tw-bg-gray-50  tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                <input type="file" name="{{ $name }}{{ !empty($multiple) ? '[]' : '' }}" id="{{ $name }}" class="d-none"
                       accept="image/*" {{ !empty($multiple) ? 'multiple' : '' }}>

                <input type="hidden" name="remove_{{$name}}" id="remove_{{ $name }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="tw-w-12 tw-h-12">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
            </label>
        </div>

    </div>
    @error($name) <small style="color:red">{{ $message }}</small> @enderror
</div>

<script>
    (function imageUploader(name) {
        const removedImages = [];
        const uploadedFiles = new Set();

        const fileInput = document.getElementById(name);
        const imageContainer = document.getElementById(`imageContainer-${name}`);
        const uploadBox = document.getElementById(`uploadBox-${name}`);
        const removeInput = document.getElementById(`remove_${name}`);
        const isMultiple = @json(!empty($multiple));

        fileInput.addEventListener("change", function (event) {
            const files = event.target.files;

            if (!isMultiple) {
                // Clear all existing images for single upload
                imageContainer.querySelectorAll(".image-wrapper").forEach(wrapper => wrapper.remove());
                uploadedFiles.clear();
                uploadBox.style.display = "none";
            }

            for (const file of files) {
                const fileKey = file.name + file.size + file.lastModified;

                if (uploadedFiles.has(fileKey)) continue; // Prevent duplicate uploads

                const reader = new FileReader();
                reader.onload = function (e) {
                    const wrapper = document.createElement("div");
                    wrapper.className = "image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]";

                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.className = "tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer";

                    const removeBtn = document.createElement("button");
                    removeBtn.innerHTML = "&times;";
                    removeBtn.className = "tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md";
                    removeBtn.onclick = function () {
                        wrapper.remove();
                        uploadedFiles.delete(fileKey);

                        if (!isMultiple) {
                            uploadBox.style.display = "flex";
                        }
                    };

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    imageContainer.insertBefore(wrapper, uploadBox);

                    uploadedFiles.add(fileKey);
                };
                reader.readAsDataURL(file);
            }
        });

        window.removeImage = function (button, imageId, inputName) {
            const wrapper = button.closest('.image-wrapper');
            wrapper.remove();

            // if (imageId) {
            //     removedImages.push(imageId);
            //     removeInput.value = JSON.stringify(removedImages);
            // }
            //
            // if (!isMultiple) {
            //     uploadBox.style.display = "flex";
            // }
        };

    })('{{ $name }}');
</script>
