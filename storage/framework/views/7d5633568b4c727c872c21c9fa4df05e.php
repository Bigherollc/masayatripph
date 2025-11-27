<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#restaurantManagerMenu">
        <i data-feather="user-check"></i> Restaurant Management
        <?php if(Auth::guard('admin')->check()): ?>
            <?php
                $inactiveCount = \Modules\RestaurantManagers\Models\RestaurantManager::where('is_active', false)->count();
            ?>
            <?php if($inactiveCount > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo e($inactiveCount); ?></span>
            <?php endif; ?>
        <?php endif; ?>
    </a>

    <div id="restaurantManagerMenu"
        class="collapse <?php echo e(Request::is('admin/restaurant-managers*') || Request::is('admin/user-restaurant*') ? 'show' : ''); ?>"
        style="padding-left: 30px;">

        <?php if($user && $user->hasPermissionTo('restaurant managers list')): ?>
            <a class="nav-link <?php echo e(Request::is('admin/restaurant-managers') || Request::is('admin/restaurant-managers/*') ? 'active' : ''); ?>" 
                href="/admin/restaurant-managers">
                Personnel
            </a>
        <?php endif; ?>

        
    </div>
</li><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/restaurant-manager-menu.blade.php ENDPATH**/ ?>