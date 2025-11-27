<?php $__env->startSection('customPageCSS'); ?>
    <style>

        .form-control:focus {
            border-color: rgba(246, 20, 205, 0.44) !important;
            box-shadow: none;
        }
        .alert {
            margin-bottom: 10px;
            border-radius: 0px;
            color: #033a13 !important;
            padding: 0;
        }
    </style>
<?php $__env->stopSection(); ?>

<div class="row">
    <div class="col-12">
        <!--[if BLOCK]><![endif]--><?php if(session('success')): ?>
            <div style="color: #026e22 !important" class="alert alert-success alert-dismissible p-3 fade show" role="alert" wire:poll.3s>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>

    <div class="col-6 mb-8">
        <div class="fs-5  text-dark">
            Personal and account information
        </div>
        <p style="max-width: 40rem">Keep us posted by managing your profile here.</p>
    </div>
    <!--[if BLOCK]><![endif]--><?php if(! count(auth()->user()->membership_plan)): ?>
    <div class="col-6 mb-8">
        <div class="col-md-6">
            <button wire:confirm="Are you sure you want to upgrade to member?" wire:click="updateMembership" class="nir-btn w-100" id="btnUpdateMembership">Upgrade to Member</button>
        </div>
    </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    
    <div class="col-md-12 pb-2">
        <?php if (isset($component)) { $__componentOriginal5c0cd50ce0b147697e5a096e5207d2ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c0cd50ce0b147697e5a096e5207d2ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.toggleinput','data' => ['name' => 'otp','label' => 'OTP Auth','wire:model.live' => 'otp']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.toggleinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'otp','label' => 'OTP Auth','wire:model.live' => 'otp']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5c0cd50ce0b147697e5a096e5207d2ed)): ?>
<?php $attributes = $__attributesOriginal5c0cd50ce0b147697e5a096e5207d2ed; ?>
<?php unset($__attributesOriginal5c0cd50ce0b147697e5a096e5207d2ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5c0cd50ce0b147697e5a096e5207d2ed)): ?>
<?php $component = $__componentOriginal5c0cd50ce0b147697e5a096e5207d2ed; ?>
<?php unset($__componentOriginal5c0cd50ce0b147697e5a096e5207d2ed); ?>
<?php endif; ?>
    </div>

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['wire:model.live' => 'firstName','name' => 'firstName','label' => 'First Name','placeholder' => 'Enter first name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.live' => 'firstName','name' => 'firstName','label' => 'First Name','placeholder' => 'Enter first name']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'lastName','label' => 'Last Name','placeholder' => 'Enter last name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'lastName','label' => 'Last Name','placeholder' => 'Enter last name']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal3c6230f07a6046bab9199ed5a2423827 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c6230f07a6046bab9199ed5a2423827 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.dateinput','data' => ['name' => 'birthday','label' => 'Birthday','placeholder' => 'Enter birthday']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.dateinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'birthday','label' => 'Birthday','placeholder' => 'Enter birthday']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'passport','label' => 'Passport Number','placeholder' => 'Enter passport number']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'passport','label' => 'Passport Number','placeholder' => 'Enter passport number']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'email','label' => 'Email Address','placeholder' => 'Enter email address']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'email','label' => 'Email Address','placeholder' => 'Enter email address']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'mobileNumber','label' => 'Mobile Number','placeholder' => 'Enter mobile number']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'mobileNumber','label' => 'Mobile Number','placeholder' => 'Enter mobile number']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['name' => 'city','label' => 'City','placeholder' => 'Enter city']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'city','label' => 'City','placeholder' => 'Enter city']); ?>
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

    <div class="col-md-6 pb-2">
        <?php if (isset($component)) { $__componentOriginala2260f4e77d900ebba8d918542557334 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2260f4e77d900ebba8d918542557334 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.selectinput','data' => ['options' => $countries,'selected' => $country,'name' => 'country','label' => 'Country','placeholder' => 'Select country']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.selectinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($countries),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($country),'name' => 'country','label' => 'Country','placeholder' => 'Select country']); ?>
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

    <div class="col mt-4">
        <div class="col-md-4 float-end">
            <button wire:click="submit" class="nir-btn w-100" id="btnUpdateProfile">Update Profile</button>
        </div>
    </div>

</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/livewire/membership-profile/form-membership-profile.blade.php ENDPATH**/ ?>