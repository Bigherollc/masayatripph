<?php if($user && $user->hasAnyPermission([
    'transportation category list',
    'transportation voucher list',
    'transportation voucher user reviews list'
])): ?>
<?php
    $isTransportationMenuActive = request()->is('transportationCategory*') ||
        request()->is('transportation*') ||
        request()->is('voucherUserReview*');   
?>
<li class="nav-item">
    <a class="nav-link <?php echo e($isTransportationMenuActive ? 'active' : ''); ?>" data-toggle="collapse" href="#transportationMenu">
        <i data-feather="truck"></i> Transportation
    </a>

    <div id="transportationMenu" class="collapse <?php echo e($isTransportationMenuActive ? 'show' : ''); ?>" style="padding-left: 30px;">

        <?php if($user && $user->hasPermissionTo('transportation category list')): ?>
            <a class="nav-link <?php echo e(request()->is('transportationCategory*') ? 'active' : ''); ?>" href="/transportationCategory">
                Transportation Category
            </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('transportation voucher list')): ?>
            <a class="nav-link <?php echo e(request()->is('transportation') || request()->is('transportation/*') ? 'active' : ''); ?>" href="/transportation">
                Vouchers
            </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('transportation voucher user reviews list')): ?>
            <a class="nav-link <?php echo e(request()->is('voucherUserReview/transportation') ? 'active' : ''); ?>" href="/voucherUserReview/transportation">
                Voucher User Reviews
            </a>
        <?php endif; ?>    
    </div>
</li>
<?php endif; ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/transportation-menu.blade.php ENDPATH**/ ?>