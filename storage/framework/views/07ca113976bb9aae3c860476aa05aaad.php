<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#diningMenu">
        <i data-feather="gift"></i> Dining
    </a>

    <div id="diningMenu"
        class="collapse <?php echo e(Request::is('admin/dining*') || Request::is('dining/myRestaurant*') ? 'show' : ''); ?>"
        style="padding-left: 30px;">

        <?php if($user && $user->hasPermissionTo('restaurant list')): ?>
            <a class="nav-link <?php echo e(Request::is('admin/dining/restaurant*') ? 'active' : ''); ?>"
                href="<?php echo e(route('admin.dining.restaurant.index')); ?>">
                Restaurant
            </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('dining voucher list')): ?>
            <a class="nav-link <?php echo e(Request::is('admin/dining/vouchers*') ? 'active' : ''); ?>"
                href="<?php echo e(route('admin.dining.vouchers.index')); ?>">
                Vouchers
            </a>
        <?php endif; ?>
    </div>
</li><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/dining-menu.blade.php ENDPATH**/ ?>