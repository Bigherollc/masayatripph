
<div class="tw-flex tw-flex-col">
    <div>
        @if(isset($label))
            <label>{{ $label }} {!! isset($required) ? '<span class="text-danger">*</span>' : '' !!}</label>
        @endif

        <div class="tw-rounded-md  d-flex flex-wrap  tw-gap-2" id="imageContainer-{{ $name }}">
            <!-- Images will be added here dynamically -->

            <label for="{{ $name }}" id="uploadBox-{{ $name }}"
                   class="tw-border-2 tw-cursor-pointer tw-bg-gray-50  tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                <input type="file" name="{{ $name }}{{ !empty($multiple) ? '[]' : '' }}" id="{{ $name }}" class="d-none"
                       accept="image/*" {{ !empty($multiple) ? 'multiple' : '' }}>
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
    document.getElementById("{{ $name }}").addEventListener("change", function (event) {
        const files = event.target.files;
        const imageContainer = document.getElementById("imageContainer-{{ $name }}");
        const uploadBox = document.getElementById("uploadBox-{{ $name }}");
        const isMultiple = @json(!empty($multiple));

        if (!isMultiple) {
            // Remove previous image if single upload
            imageContainer.querySelectorAll(".image-wrapper").forEach(wrapper => wrapper.remove());
            // Hide upload box
            uploadBox.style.display = "none";
        }

        for (const file of files) {
            const reader = new FileReader();
            reader.onload = function (e) {
                // Create image wrapper
                const wrapper = document.createElement("div");
                wrapper.className = "image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]";

                // Create image
                const img = document.createElement("img");
                img.src = e.target.result;
                img.className = "tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer";

                // If single upload, allow clicking the image to change it
                if (!isMultiple) {
                    img.onclick = function () {
                        document.getElementById("{{ $name }}").click();
                    };
                }

                // Create remove button
                const removeBtn = document.createElement("button");
                removeBtn.innerHTML = "&times;";
                removeBtn.className = "tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md";
                removeBtn.onclick = function () {
                    wrapper.remove();
                    if (!isMultiple) {
                        // Show upload box again when the image is removed
                        uploadBox.style.display = "flex";
                    }
                };

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                imageContainer.insertBefore(wrapper, uploadBox);
            };
            reader.readAsDataURL(file);
        }
    });
</script>
