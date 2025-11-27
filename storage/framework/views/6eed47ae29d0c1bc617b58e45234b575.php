<?php if($user && ($user->hasRole('Super Admin') || $user->hasPermissionTo('membership plans list'))): ?>
    <?php
        $isMembershipActive = request()->is('admin/membership/plan*') ||
                            request()->is('admin/membership/privileges*') ||
                            request()->is('admin/membership/users*') ||
                            request()->is('admin/membership/settings*');
    ?>
    <li class="nav-item">
        <a class="nav-link <?php echo e($isMembershipActive ? 'active' : ''); ?>" data-toggle="collapse" href="#membershipMenu">
            <i data-feather="credit-card"></i> Membership
        </a>
        <div id="membershipMenu" class="collapse <?php echo e($isMembershipActive ? 'show' : ''); ?>" style="padding-left: 30px;">
            <a class="nav-link <?php echo e(request()->is('admin/membership/plan*') ? 'active' : ''); ?>" href="/admin/membership/plan">Membership Plans</a>
            <a class="nav-link <?php echo e(request()->is('admin/membership/privileges*') ? 'active' : ''); ?>" href="/admin/membership/privileges">Membership Privileges</a>
            <a class="nav-link <?php echo e(request()->is('admin/membership/users*') ? 'active' : ''); ?>" href="/admin/membership/users">Membership Users</a>
            <a class="nav-link <?php echo e(request()->is('admin/membership/settings*') ? 'active' : ''); ?>" href="/admin/membership/settings">Membership Settings</a>
        </div>
    </li>
<?php endif; ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/membership-menu.blade.php ENDPATH**/ ?>