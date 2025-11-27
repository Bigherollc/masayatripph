<div>
    <div class="fs-6">
        Choose currency
    </div>
    <div class="row mt-4">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a style="text-decoration: none !important; line-height: 1.5" href="/set-currency/<?php echo e($currency['code']); ?>" class="col-md-4 mb-3 p-1">
                <div class="tw-cursor-pointer tw-rounded p-2
                    <?php echo e(session()->get('currency') === $currency['code'] ? 'tw-text-white tw-bg-[#f614cd]' : ''); ?>">
                    <span class="mb-0"><?php echo e($currency['name']); ?></span><br>
                    <small class=" <?php echo e(session()->get('currency') === $currency['code'] ? 'tw-text-white' : ''); ?>">
                        <?php echo e($currency['code']); ?>

                    </small>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
</div>

<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Preference/resources/views/livewire/currency.blade.php ENDPATH**/ ?>