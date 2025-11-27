<div>
    <p class="tw-text-3xl mb-2">Enter your mobile phone number</p>
    <p>This mobile phone number will be used as your sign-in ID.</p>
    <p>
        * If you were already an Asia Miles/Marco Polo Club member, simply  <button class="tw-text-[#f614cd]"  data-bs-toggle="modal" data-bs-target="#loginModal">
            sign in
        </button>
        in to unlock a world
        of Masaya member benefits and rewards.
    </p>
    <div class="mt-4">
        <div class="row">
            <div class="mb-3 col-md-3">
                <?php if (isset($component)) { $__componentOriginal092c82d2fd7c8975abbec03d3e17c0e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal092c82d2fd7c8975abbec03d3e17c0e3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.phonecodeinput','data' => ['options' => $countries,'wire:model' => 'code','placeholder' => '','name' => 'code']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.phonecodeinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($countries),'wire:model' => 'code','placeholder' => '','name' => 'code']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal092c82d2fd7c8975abbec03d3e17c0e3)): ?>
<?php $attributes = $__attributesOriginal092c82d2fd7c8975abbec03d3e17c0e3; ?>
<?php unset($__attributesOriginal092c82d2fd7c8975abbec03d3e17c0e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal092c82d2fd7c8975abbec03d3e17c0e3)): ?>
<?php $component = $__componentOriginal092c82d2fd7c8975abbec03d3e17c0e3; ?>
<?php unset($__componentOriginal092c82d2fd7c8975abbec03d3e17c0e3); ?>
<?php endif; ?>
            </div>
            <div class="mb-3 col-md-9">
                <?php if (isset($component)) { $__componentOriginal92388a0526f2eef15ddedcd046b79994 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92388a0526f2eef15ddedcd046b79994 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form.textinput','data' => ['wire:model' => 'phone','placeholder' => 'Mobile Number','name' => 'phone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.textinput'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'phone','placeholder' => 'Mobile Number','name' => 'phone']); ?>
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
        </div>
        <div class="mb-3">
            <a href="#" class="tw-text-[#f614cd]">
                I don't have a mobile phone number
            </a>
        </div>

        <div class="mb-3 mt-6">
            <button type="button"
                    wire:click="step(2)"
                    wire:loading.attr="disabled"
                    wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                    class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                Sign up now
            </button>
        </div>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/components/signup-step/step-1.blade.php ENDPATH**/ ?>