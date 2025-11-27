<div class="tw-flex tw-flex-col">
    <div>
        <?php if(isset($label)): ?>
            <label><?php echo e($label); ?> <?php echo isset($required) ? '<span class="text-danger">*</span>' : ''; ?></label>
        <?php endif; ?>

        <div class="tw-rounded-md d-flex flex-wrap tw-gap-2" id="imageContainer-<?php echo e($name); ?>">
            <?php if(isset($urls)): ?>
                <?php $__currentLoopData = $urls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]" data-image-id="<?php echo e($url['id']); ?>">
                        <img src="<?php echo e(getImageResource($url['imagePath'])); ?>" class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer">
                        <button class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                onclick="removeImage(this, <?php echo e($url['id']); ?>, '<?php echo e($name); ?>')">
                            &times;
                        </button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            <label for="<?php echo e($name); ?>" id="uploadBox-<?php echo e($name); ?>"
                   class="tw-border-2 tw-cursor-pointer tw-bg-gray-50  tw-text-gray-300 tw-border-dashed tw-rounded-md tw-w-[8rem] tw-h-[8rem] d-flex justify-content-center align-items-center">
                <input type="file" name="<?php echo e($name); ?><?php echo e(!empty($multiple) ? '[]' : ''); ?>" id="<?php echo e($name); ?>" class="d-none"
                       accept="image/*" <?php echo e(!empty($multiple) ? 'multiple' : ''); ?>>

                <input type="hidden" name="remove_image" id="remove_<?php echo e($name); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="tw-w-12 tw-h-12">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
            </label>
        </div>

    </div>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<script>
    (function imageUploader(name) {
        const removedImages = [];
        const uploadedFiles = new Set();

        const fileInput = document.getElementById(name);
        const imageContainer = document.getElementById(`imageContainer-${name}`);
        const uploadBox = document.getElementById(`uploadBox-${name}`);
        const removeInput = document.getElementById(`remove_${name}`);
        const isMultiple = <?php echo json_encode(!empty($multiple), 15, 512) ?>;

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

            if (imageId) {
                removedImages.push(imageId);
                removeInput.value = JSON.stringify(removedImages);
            }

            if (!isMultiple) {
                uploadBox.style.display = "flex";
            }
        };

    })('<?php echo e($name); ?>');
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/components/form/file-picker.blade.php ENDPATH**/ ?>