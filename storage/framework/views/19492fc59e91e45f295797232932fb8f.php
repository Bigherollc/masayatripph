<?php
    $hasTourPermissions = $user && $user->hasPermissionTo('tours list');
    $isTourNavigationActive = request()->is('admin/tours*') || 
                request()->is('admin/tours/*') ||
                request()->is('travelPackageSales*') || 
                request()->is('voucherUserReview/tours*');
?>
<?php if($user && $user->hasAnyPermission(['tours list'])): ?>
    <li class="nav-item">
        <a class="nav-link <?php echo e($isTourNavigationActive ? 'active' : ''); ?>" data-toggle="collapse" href="#toursMenu">
            <i data-feather="map"></i> Tour
        </a>
        <div id="toursMenu" class="collapse <?php echo e($isTourNavigationActive ? 'show' : ''); ?>" style="padding-left: 30px;">
            
            <?php echo $__env->make('partials.navigation.tours.all-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <?php echo $__env->make('partials.navigation.tours.domestic-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <?php echo $__env->make('partials.navigation.tours.international-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <?php echo $__env->make('partials.navigation.tours.customized-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <?php echo $__env->make('partials.navigation.tours.voucher-sales-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php echo $__env->make('partials.navigation.tours.voucher-reviews-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
        </div>
    </li>
<?php endif; ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/tours/index.blade.php ENDPATH**/ ?>