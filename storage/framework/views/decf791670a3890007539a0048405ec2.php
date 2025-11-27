<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginala2260f4e77d900ebba8d918542557334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2260f4e77d900ebba8d918542557334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['required' => true,'options' => $merchants,'name' => 'merchant','label' => 'Merchant','placeholder' => 'Select Merchant']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($merchants),'name' => 'merchant','label' => 'Merchant','placeholder' => 'Select Merchant']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2260f4e77d900ebba8d918542557334)): ?>
<?php $attributes = $__attributesOriginala2260f4e77d900ebba8d918542557334; ?>
<?php unset($__attributesOriginala2260f4e77d900ebba8d918542557334); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2260f4e77d900ebba8d918542557334)): ?>
<?php $component = $__componentOriginala2260f4e77d900ebba8d918542557334; ?>
<?php unset($__componentOriginala2260f4e77d900ebba8d918542557334); ?>
<?php endif; ?>
            </div>

            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['required' => true,'name' => 'package_name','label' => 'Package Name','placeholder' => 'Enter Package Name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'package_name','label' => 'Package Name','placeholder' => 'Enter Package Name']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92388a0526f2eef15ddedcd046b79994)): ?>
<?php $attributes = $__attributesOriginal92388a0526f2eef15ddedcd046b79994; ?>
<?php unset($__attributesOriginal92388a0526f2eef15ddedcd046b79994); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92388a0526f2eef15ddedcd046b79994)): ?>
<?php $component = $__componentOriginal92388a0526f2eef15ddedcd046b79994; ?>
<?php unset($__componentOriginal92388a0526f2eef15ddedcd046b79994); ?>
<?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['required' => true,'name' => 'quantity','label' => 'Quantity','placeholder' => 'Enter Quantity']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'quantity','label' => 'Quantity','placeholder' => 'Enter Quantity']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $attributes = $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $component = $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['required' => true,'name' => 'pax','label' => 'No. of Pax','placeholder' => 'Enter No. of Pax']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'pax','label' => 'No. of Pax','placeholder' => 'Enter No. of Pax']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $attributes = $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $component = $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal3c6230f07a6046bab9199ed5a2423827 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c6230f07a6046bab9199ed5a2423827 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.dateinput','data' => ['required' => true,'name' => 'validFrom','label' => 'Valid From','placeholder' => 'Enter Valid From']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.dateinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'validFrom','label' => 'Valid From','placeholder' => 'Enter Valid From']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c6230f07a6046bab9199ed5a2423827)): ?>
<?php $attributes = $__attributesOriginal3c6230f07a6046bab9199ed5a2423827; ?>
<?php unset($__attributesOriginal3c6230f07a6046bab9199ed5a2423827); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c6230f07a6046bab9199ed5a2423827)): ?>
<?php $component = $__componentOriginal3c6230f07a6046bab9199ed5a2423827; ?>
<?php unset($__componentOriginal3c6230f07a6046bab9199ed5a2423827); ?>
<?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal3c6230f07a6046bab9199ed5a2423827 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c6230f07a6046bab9199ed5a2423827 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.dateinput','data' => ['required' => true,'name' => 'validTo','label' => 'Valid Until','placeholder' => 'Enter Valid Until']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.dateinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'validTo','label' => 'Valid Until','placeholder' => 'Enter Valid Until']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c6230f07a6046bab9199ed5a2423827)): ?>
<?php $attributes = $__attributesOriginal3c6230f07a6046bab9199ed5a2423827; ?>
<?php unset($__attributesOriginal3c6230f07a6046bab9199ed5a2423827); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c6230f07a6046bab9199ed5a2423827)): ?>
<?php $component = $__componentOriginal3c6230f07a6046bab9199ed5a2423827; ?>
<?php unset($__componentOriginal3c6230f07a6046bab9199ed5a2423827); ?>
<?php endif; ?>
            </div>

            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginala2260f4e77d900ebba8d918542557334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2260f4e77d900ebba8d918542557334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['required' => true,'options' => $tour_types,'name' => 'tour_type','label' => 'Tour Type','placeholder' => 'Select Tour Type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tour_types),'name' => 'tour_type','label' => 'Tour Type','placeholder' => 'Select Tour Type']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2260f4e77d900ebba8d918542557334)): ?>
<?php $attributes = $__attributesOriginala2260f4e77d900ebba8d918542557334; ?>
<?php unset($__attributesOriginala2260f4e77d900ebba8d918542557334); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2260f4e77d900ebba8d918542557334)): ?>
<?php $component = $__componentOriginala2260f4e77d900ebba8d918542557334; ?>
<?php unset($__componentOriginala2260f4e77d900ebba8d918542557334); ?>
<?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginala2260f4e77d900ebba8d918542557334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2260f4e77d900ebba8d918542557334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['required' => true,'options' => $tour_categories,'name' => 'tour_category','label' => 'Tour Category','placeholder' => 'Select Tour Category']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tour_categories),'name' => 'tour_category','label' => 'Tour Category','placeholder' => 'Select Tour Category']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2260f4e77d900ebba8d918542557334)): ?>
<?php $attributes = $__attributesOriginala2260f4e77d900ebba8d918542557334; ?>
<?php unset($__attributesOriginala2260f4e77d900ebba8d918542557334); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2260f4e77d900ebba8d918542557334)): ?>
<?php $component = $__componentOriginala2260f4e77d900ebba8d918542557334; ?>
<?php unset($__componentOriginala2260f4e77d900ebba8d918542557334); ?>
<?php endif; ?>
            </div>


            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['required' => true,'name' => 'price','label' => 'Price','placeholder' => 'Enter Price']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'price','label' => 'Price','placeholder' => 'Enter Price']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $attributes = $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $component = $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
            </div>
            <div class="col-md-6">
                <?php if (isset($component)) { $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['required' => true,'name' => 'masaya_points','label' => 'Masaya Points (Price)','placeholder' => 'Enter Masaya Points (Price)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'masaya_points','label' => 'Masaya Points (Price)','placeholder' => 'Enter Masaya Points (Price)']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $attributes = $__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__attributesOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1)): ?>
<?php $component = $__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1; ?>
<?php unset($__componentOriginal301ecb20ece9ad6745a852fca4b8dcb1); ?>
<?php endif; ?>
            </div>
            <div class="col-md-12">
                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Featured Image<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex tw-gap-2" id="imageContainer-featured-image">
                                <!--[if BLOCK]><![endif]--><?php if(count($featured_image) < 1): ?>
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $featured_image_url; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                            <img style="object-fit: cover"
                                                 src="<?php echo e(\App\Services\StorageService::getTemporaryUrl($image->imagePath)); ?>"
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
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['featured_image.*'];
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
            </div>
            <div class="col-md-12">
                <div class="mb-3">
                    <div class="tw-flex tw-flex-col">
                        <div>
                            <label>Additional Images<span class="text-danger">*</span></label>

                            <div class="tw-rounded-md d-flex flex-wrap tw-gap-2" id="imageContainer-featured-image">

                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $additional_images_url; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="image-wrapper tw-relative tw-w-[8rem] tw-h-[8rem]">
                                        <img style="object-fit: cover"
                                             src="<?php echo e(\App\Services\StorageService::getTemporaryUrl($image->imagePath)); ?>"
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
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['additional_images.*'];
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
            </div>
            <div class="col-md-12 pb-3">
                <?php if (isset($component)) { $__componentOriginal1b776ad14c191b4564d070552894406f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b776ad14c191b4564d070552894406f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.tinymce','data' => ['wire:model.lazy' => 'description','id' => 'description','value' => $description,'label' => 'Description','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.tinymce'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.lazy' => 'description','id' => 'description','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($description),'label' => 'Description','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $attributes = $__attributesOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__attributesOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $component = $__componentOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__componentOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
            </div>
            <div class="col-md-12 pb-3">
                <?php if (isset($component)) { $__componentOriginal1b776ad14c191b4564d070552894406f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b776ad14c191b4564d070552894406f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.tinymce','data' => ['wire:model.lazy' => 'itinerary','id' => 'itinerary','value' => $itinerary,'label' => 'Itinerary','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.tinymce'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.lazy' => 'itinerary','id' => 'itinerary','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($itinerary),'label' => 'Itinerary','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $attributes = $__attributesOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__attributesOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b776ad14c191b4564d070552894406f)): ?>
<?php $component = $__componentOriginal1b776ad14c191b4564d070552894406f; ?>
<?php unset($__componentOriginal1b776ad14c191b4564d070552894406f); ?>
<?php endif; ?>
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
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Tours/resources/views/components/general.blade.php ENDPATH**/ ?>