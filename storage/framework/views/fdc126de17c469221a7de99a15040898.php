<?php if($user && $user->hasAnyPermission(['coupons list', 'coupon categories list'])): ?>

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#couponMenu">
        <i data-feather="tag"></i> Coupon Management
    </a>

    <div id="couponMenu"
        class="collapse <?php echo e(request()->is('coupons*') || request()->is('coupon/category*')  || request()->is('coupon-redemption') ? 'show' : ''); ?>"
        style="padding-left: 30px;">
        <?php if($user && $user->hasPermissionTo('coupons list')): ?>
        <a class="nav-link <?php echo e(request()->is('coupons*') ? 'active' : ''); ?>" href="/coupons">
            Coupons
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('coupon categories list')): ?>
        <a class="nav-link <?php echo e(request()->is('coupon/category*') ? 'active' : ''); ?>" href="/coupon/category">
            Coupon Category
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('coupons list')): ?>
            <a class="nav-link <?php echo e(request()->is('coupon-redemption') ? 'active' : ''); ?>" href="/coupon-redemption">
                Redemption History
            </a>
        <?php endif; ?>

    </div>
</li>
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/coupon-management-menu.blade.php ENDPATH**/ ?>