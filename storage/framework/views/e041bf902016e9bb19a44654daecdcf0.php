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
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $propertyTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $propertyType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($propertyType['id']); ?>"><?php echo e($propertyType['propertyType']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </select>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['propertyTypeId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>
                <div class="mb-3">
                    <label for="hotelName" class="form-label required">Hotel Name <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="hotelName" type="text" name="hotelName" class="form-control required-field"
                           id="hotelName" value="<?php echo e(old('hotelName')); ?>" required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['hotelName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                <div class="mb-3">
                    <label for="contactNumber" class="form-label required">Hotel Contact Number <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="contactNumber" type="text" name="contactNumber"
                           class="form-control required-field" id="contactNumber" value="<?php echo e(old('contactNumber')); ?>"
                           required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['contactNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                <div class="mb-3">
                    <label for="hotelEmail" class="form-label required">Hotel Email <span
                            class="text-danger">*</span></label>
                    <input wire:model.live="email" type="email" name="hotelEmail" class="form-control required-field"
                           id="hotelEmail" value="<?php echo e(old('hotelEmail')); ?>" required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label required">Description <span class="text-danger">*</span></label>
                    <textarea wire:model.live="description" name="description" id="description" cols="30" rows="10"
                              class="form-control required-field" required><?php echo e(old('description')); ?></textarea>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>

                <div class="mb-3">
                    <label for="minimumRate" class="form-label required">Minimum Rate <span class="text-danger">*</span></label>
                    <input wire:model.live="minimumRate" type="number" name="minimumRate"
                           class="form-control required-field" id="minimumRate" value="<?php echo e(old('minimumRate')); ?>"
                           required>
                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['minimumRate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:red"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                </div>


                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Featured Image<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex tw-gap-2" id="imageContainer-featured-image">
                                <!--[if BLOCK]><![endif]--><?php if(count($featured_image) < 1): ?>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $featured_image_url; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                            <img style="object-fit: cover" src="<?php echo e(\App\Services\StorageService::getTemporaryUrl($image->imagePath)); ?>"
                                                 class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                            >






                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $featured_image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        <?php
                                            $path = $image->getRealPath();

                                            $relativePath = strstr($path, "livewire-tmp");

                                            ?>
                                        <img style="object-fit: cover" src="<?php echo e(asset('storage/'.$relativePath)); ?>"
                                             class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                        >
                                        <button type="button"
                                                wire:key="new1-<?php echo e($index); ?>-<?php echo e(now()); ?>"
                                                class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                wire:click="removeFeaturedImage">
                                            &times;
                                        </button>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                                <!--[if BLOCK]><![endif]--><?php if(count($featured_image) < 1): ?>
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
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <div wire:loading wire:target="featured_image">Uploading...</div>
                            </div>
                        </div>

                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['featured_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small style="color:red"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>

                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Additional Images<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex flex-wrap tw-gap-2" id="imageContainer-featured-image">

                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $additional_images_url; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        <img style="object-fit: cover" src="<?php echo e(\App\Services\StorageService::getTemporaryUrl($image->imagePath)); ?>"
                                             class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                        >
                                        <button type="button"
                                                wire:key="<?php echo e($image->id); ?>-<?php echo e(now()); ?>"
                                                class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                wire:click="removeExistingAdditionalImages(<?php echo e($image->id); ?>)">
                                            &times;
                                        </button>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $additional_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        <?php
                                            $path = $image->getRealPath();

                                            $relativePath = strstr($path, "livewire-tmp");

                                        ?>
                                        <img style="object-fit: cover" src="<?php echo e(asset('storage/'.$relativePath)); ?>"
                                             class="tw-w-full tw-h-full tw-object-cover tw-rounded-md tw-border tw-cursor-pointer"
                                        >
                                        <button type="button"
                                                wire:key="new-<?php echo e($index); ?>-<?php echo e(now()); ?>"
                                                class="tw-absolute tw-opacity-90 hover:tw-opacity-100 tw-top-1 tw-right-1 tw-bg-red-500 tw-text-white tw-rounded-full tw-w-5 tw-h-5 tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-bold tw-shadow-md"
                                                wire:click="removeAdditionalImages(<?php echo e($index); ?>)">
                                            &times;
                                        </button>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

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

                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['additional_images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small style="color:red"><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $errors->get('additional_images.*'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $errorMessages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $errorMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <small style="color:red"><?php echo e($message); ?></small><br>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>


            </div>
            <div class="card-footer">
                <div class="mb-0 float-right">
                    <button  wire:loading.attr="disabled"  wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                            class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->startSection('customPageJS'); ?>
    <script>

    </script>
<?php $__env->stopSection(); ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/components/general.blade.php ENDPATH**/ ?>