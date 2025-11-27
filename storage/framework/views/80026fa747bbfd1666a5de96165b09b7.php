<div class="row">
    <div class="col-md-12">
        <?php if (isset($component)) { $__componentOriginale2292ab7fdadaf654ffd02b75be25be9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale2292ab7fdadaf654ffd02b75be25be9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.multi-select','data' => ['options' => $product_list,'name' => 'products','label' => 'Applicable in:','placeholder' => 'Enter usage limit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.multi-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product_list),'name' => 'products','label' => 'Applicable in:','placeholder' => 'Enter usage limit']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale2292ab7fdadaf654ffd02b75be25be9)): ?>
<?php $attributes = $__attributesOriginale2292ab7fdadaf654ffd02b75be25be9; ?>
<?php unset($__attributesOriginale2292ab7fdadaf654ffd02b75be25be9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale2292ab7fdadaf654ffd02b75be25be9)): ?>
<?php $component = $__componentOriginale2292ab7fdadaf654ffd02b75be25be9; ?>
<?php unset($__componentOriginale2292ab7fdadaf654ffd02b75be25be9); ?>
<?php endif; ?>
    </div>

    <div class="col-md-6">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['required' => true,'name' => 'name','label' => 'Name','placeholder' => 'Enter name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'name','label' => 'Name','placeholder' => 'Enter name']); ?>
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
        <?php if (isset($component)) { $__componentOriginal3c6230f07a6046bab9199ed5a2423827 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c6230f07a6046bab9199ed5a2423827 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.dateinput','data' => ['required' => true,'name' => 'expire_at','label' => 'Expiry Date','placeholder' => 'Enter expiry date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.dateinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'expire_at','label' => 'Expiry Date','placeholder' => 'Enter expiry date']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['required' => true,'options' => $type_list,'name' => 'type','label' => 'Type','placeholder' => 'Select type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($type_list),'name' => 'type','label' => 'Type','placeholder' => 'Select type']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['required' => true,'name' => 'value','label' => 'Value','placeholder' => 'Enter value']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'value','label' => 'Value','placeholder' => 'Enter value']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['name' => 'min_amount','label' => 'Minimum Amount','placeholder' => 'Enter minimum amount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'min_amount','label' => 'Minimum Amount','placeholder' => 'Enter minimum amount']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['name' => 'max_amount','label' => 'Maximum Amount','placeholder' => 'Enter maximum amount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'max_amount','label' => 'Maximum Amount','placeholder' => 'Enter maximum amount']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.numberinput','data' => ['name' => 'usage_limit','label' => 'Usage Limit','placeholder' => 'Enter usage limit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.numberinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'usage_limit','label' => 'Usage Limit','placeholder' => 'Enter usage limit']); ?>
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
        <?php if (isset($component)) { $__componentOriginala2260f4e77d900ebba8d918542557334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2260f4e77d900ebba8d918542557334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['required' => true,'options' => $category_list,'name' => 'category','label' => 'Category','placeholder' => 'Select category']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category_list),'name' => 'category','label' => 'Category','placeholder' => 'Select category']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['required' => true,'options' => $status_list,'name' => 'status','label' => 'Status','placeholder' => 'Select status']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($status_list),'name' => 'status','label' => 'Status','placeholder' => 'Select status']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'button_label','label' => 'Button Label','placeholder' => 'Enter button label']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'button_label','label' => 'Button Label','placeholder' => 'Enter button label']); ?>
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
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'button_link','label' => 'Button Link','placeholder' => 'Enter button link']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'button_link','label' => 'Button Link','placeholder' => 'Enter button link']); ?>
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
    <div class="col-md-12">
        <?php if (isset($component)) { $__componentOriginale254b58613a968ebfd5265d1465226c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale254b58613a968ebfd5265d1465226c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textareainput','data' => ['required' => true,'name' => 'description','label' => 'Description','placeholder' => 'Enter description']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textareainput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['required' => true,'name' => 'description','label' => 'Description','placeholder' => 'Enter description']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $attributes = $__attributesOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__attributesOriginale254b58613a968ebfd5265d1465226c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale254b58613a968ebfd5265d1465226c1)): ?>
<?php $component = $__componentOriginale254b58613a968ebfd5265d1465226c1; ?>
<?php unset($__componentOriginale254b58613a968ebfd5265d1465226c1); ?>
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
                                <img style="object-fit: cover" src="<?php echo e(\App\Services\StorageService::getTemporaryUrl($image)); ?>"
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
    </div>


    <div class="col-12 mt-4">
        <button class="btn btn-primary" wire:click="create"><?php echo e($id ? 'Update' : 'Create'); ?></button>
        <a href="<?php echo e(route('coupons.index')); ?>" class="btn btn-outline-primary" wire:click="cancel">Cancel</a>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Coupon/resources/views/livewire/admin/coupon/coupon-form.blade.php ENDPATH**/ ?>