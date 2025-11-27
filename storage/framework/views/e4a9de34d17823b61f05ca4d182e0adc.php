<?php if($user && $user->hasAnyPermission(['community list'])): ?>

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#communityMenu">
        <i data-feather="tag"></i> Community
    </a>

    <div id="communityMenu"
        class="collapse <?php echo e(request()->is('admin/community*') || request()->is('community-category*') ? 'show' : ''); ?>"
        style="padding-left: 30px;">
        <?php if($user && $user->hasPermissionTo('community list')): ?>
        <a class="nav-link <?php echo e(request()->is('community*') ? 'active' : ''); ?>" href="/admin/community">
            Blogs
        </a>
        <?php endif; ?>

        <?php if($user && $user->hasPermissionTo('community list')): ?>
        <a class="nav-link <?php echo e(request()->is('admin/community-category*') ? 'active' : ''); ?>" href="/admin/community-category">
            Categories
        </a>
        <?php endif; ?>
        <?php if($user && $user->hasPermissionTo('community list')): ?>
        <a class="nav-link <?php echo e(request()->is('admin/community-point-summary*') ? 'active' : ''); ?>" href="/admin/community-point-summary">
            Transactions
        </a>
        <?php endif; ?>
    </div>
</li>
<?php endif; ?>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/community-menu.blade.php ENDPATH**/ ?>