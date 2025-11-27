<?php $__env->startSection('title', 'Masaya Trip - Membership'); ?>
<?php $__env->startSection('content'); ?>
    <div class="container tw-py-16 tw-flex tw-flex-col tw-space-y-12">
        <div>
            <p class="tw-text-3xl">Sign up to Masaya - <?php echo e($plan->name); ?></p>
        </div>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('membership::membership-signup', ['plan' => $plan]);

$__html = app('livewire')->mount($__name, $__params, 'lw-3007218653-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Membership/resources/views/frontend/sign-up.blade.php ENDPATH**/ ?>