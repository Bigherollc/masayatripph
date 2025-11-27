<div class="row">
    <div class="col-md-7">
        <div class="tw-flex tw-pr-8">
            <div class="tw-flex tw-flex-col" style="height: 100%">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = [1, 2, 3, 4, 5]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div
                        wire:click="step('<?php echo e($step); ?>')"
                        style="height: 46px"
                        class="tw-px-3 tw-py-1 tw-border-l-2 mb-2
                        <?php if($max >= $step): ?>
                        tw-cursor-pointer
                        hover:tw-bg-[#f614cd]/5
                        <?php endif; ?>
                        <?php if($signup_step == $step): ?>
                            tw-border-[#f614cd]
                            tw-text-gray-900
                        <?php else: ?>
                            tw-text-gray-300 tw-border-gray-300
                        <?php endif; ?>">
                        0<?php echo e($step); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
            <div style="width: 100%; height: 350px" class="tw-w-100">
                <img style="object-fit: cover" src="<?php echo e(asset('images/landingAssets/epicBanner.jpg')); ?>"
                     alt="epic rewards banner" class="reward-banner">
            </div>
        </div>
        <!--[if BLOCK]><![endif]--><?php if($signup_step > 1): ?>
            <div class="tw-mt-8">
                <button wire:click="back" class="tw-text-[#f614cd]">
                    <i class="fa fa-arrow-left"></i>
                    Back
                </button>
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
    <div class="col-md-5 pl-5 ">
        <div class="tw-ml-8">

            <!--[if BLOCK]><![endif]--><?php if($signup_step < 5): ?>
                <!--[if BLOCK]><![endif]--><?php if($signup_step === 1): ?>
                    <?php if (isset($component)) { $__componentOriginal685c15afe2436741f5d60d850b1934c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal685c15afe2436741f5d60d850b1934c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.signup-step.step-1','data' => ['countries' => $countries]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::signup-step.step-1'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['countries' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($countries)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal685c15afe2436741f5d60d850b1934c4)): ?>
<?php $attributes = $__attributesOriginal685c15afe2436741f5d60d850b1934c4; ?>
<?php unset($__attributesOriginal685c15afe2436741f5d60d850b1934c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal685c15afe2436741f5d60d850b1934c4)): ?>
<?php $component = $__componentOriginal685c15afe2436741f5d60d850b1934c4; ?>
<?php unset($__componentOriginal685c15afe2436741f5d60d850b1934c4); ?>
<?php endif; ?>
                <?php elseif($signup_step === 2): ?>
                    <?php if (isset($component)) { $__componentOriginal20beaef98de8eaf99989cf7c0cfb8c2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20beaef98de8eaf99989cf7c0cfb8c2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.signup-step.step-2','data' => ['titles' => $title_options]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::signup-step.step-2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titles' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title_options)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20beaef98de8eaf99989cf7c0cfb8c2b)): ?>
<?php $attributes = $__attributesOriginal20beaef98de8eaf99989cf7c0cfb8c2b; ?>
<?php unset($__attributesOriginal20beaef98de8eaf99989cf7c0cfb8c2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20beaef98de8eaf99989cf7c0cfb8c2b)): ?>
<?php $component = $__componentOriginal20beaef98de8eaf99989cf7c0cfb8c2b; ?>
<?php unset($__componentOriginal20beaef98de8eaf99989cf7c0cfb8c2b); ?>
<?php endif; ?>
                <?php elseif($signup_step === 3): ?>
                    <?php if (isset($component)) { $__componentOriginal82f83dc20269bce3b258090f4ccb81ff = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal82f83dc20269bce3b258090f4ccb81ff = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.signup-step.step-3','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::signup-step.step-3'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal82f83dc20269bce3b258090f4ccb81ff)): ?>
<?php $attributes = $__attributesOriginal82f83dc20269bce3b258090f4ccb81ff; ?>
<?php unset($__attributesOriginal82f83dc20269bce3b258090f4ccb81ff); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal82f83dc20269bce3b258090f4ccb81ff)): ?>
<?php $component = $__componentOriginal82f83dc20269bce3b258090f4ccb81ff; ?>
<?php unset($__componentOriginal82f83dc20269bce3b258090f4ccb81ff); ?>
<?php endif; ?>
                <?php elseif($signup_step === 4): ?>
                    <?php if (isset($component)) { $__componentOriginal19062af913c30488913d3b487c6b8514 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal19062af913c30488913d3b487c6b8514 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'membership::components.signup-step.step-4','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('membership::signup-step.step-4'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal19062af913c30488913d3b487c6b8514)): ?>
<?php $attributes = $__attributesOriginal19062af913c30488913d3b487c6b8514; ?>
<?php unset($__attributesOriginal19062af913c30488913d3b487c6b8514); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal19062af913c30488913d3b487c6b8514)): ?>
<?php $component = $__componentOriginal19062af913c30488913d3b487c6b8514; ?>
<?php unset($__componentOriginal19062af913c30488913d3b487c6b8514); ?>
<?php endif; ?>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                <div class="<?php echo e($signup_step !== 5 ? 'tw-hidden' : ''); ?>">
                    <div>
                        <p class="tw-text-3xl mb-2">Enter your verification code</p>
                        <p>
                            We've sent a sms one-time verification code to <?php echo e($code.ltrim($phone,"0")); ?>.
                        </p>
                        <div class="mt-4">
                            <div class="row">
                                <div class="mb-3 col-md-12 tw-flex tw-justify-content-between tw-gap-4">
                                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <input id="membership-otp-<?php echo e($index); ?>"
                                               type="text"
                                               maxlength="1"
                                               class="form-control otp-input"
                                               wire:model="otp.<?php echo e($index); ?>"
                                               required>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <div class="mb-3 col-md-12 tw-flex tw-justify-content-between tw-gap-4">
                                    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="text-danger"><?php echo e($message); ?></small>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                </div>
                                <div class="mb-3">
                                    <a href="#" class="tw-text-[#f614cd]">
                                        I didn't receive a code
                                    </a>
                                </div>
                            </div>
                            <div class="mb-3 mt-2">
                                <button type="button"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                                        wire:click="completeSighUp"
                                        class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5">
                                    Complete sign up
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

        </div>
    </div>
</div>
<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .hidden {
            display: none;
        }

        input::placeholder {

            opacity: 0.5;

        }

        input::-ms-input-placeholder {
            opacity: 0.5;
        }

        .otp-input {
            width: 40px;
            aspect-ratio: 1 / 1;
            text-align: center;
            margin-right: 10px;
            font-size: 1.5rem;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('customPageJS'); ?>
    <script>
        const otpInputs = document.querySelectorAll('.otp-input');

        otpInputs.forEach((element, index) => {
            element.addEventListener('input', function () {

                if (this.value.length === 1 && index < 5) {
                    otpInputs[index + 1].focus();
                }
                combineOtp();
            });


            element.addEventListener('paste', function (event) {
                const pastedData = event.clipboardData.getData('text').trim();

                // If pasted data length is 6, fill each input
                if (pastedData.length === 6) {
                    for (let i = 0; i < 6; i++) {
                        otpInputs[i].value = pastedData[i];
                    }
                    otpInputs[5].focus(); // Focus on the last input after pasting
                    combineOtp();
                }
                event.preventDefault();
            });
        });

        function combineOtp() {
            let otp = '';
            otpInputs.forEach(input => {
                otp += input.value;
            });
            window.Livewire.find('<?php echo e($_instance->getId()); ?>').
            set('otp', otp);
        }

    </script>
<?php $__env->stopSection(); ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/livewire/membership-signup/membership-signup.blade.php ENDPATH**/ ?>