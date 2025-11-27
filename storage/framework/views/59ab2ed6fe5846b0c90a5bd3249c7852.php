<?php $__env->startSection('title', 'Community Blog'); ?>

<?php $__env->startSection('customPageCSS'); ?>
<link rel="stylesheet" href="<?php echo e(asset('customer/css/community.css')); ?>">
<style>
    .modal-backdrop {
        position: relative;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('community::community-blog', []);

$__html = app('livewire')->mount($__name, $__params, 'lw-4074346372-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('customer.components.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/community/index.blade.php ENDPATH**/ ?>