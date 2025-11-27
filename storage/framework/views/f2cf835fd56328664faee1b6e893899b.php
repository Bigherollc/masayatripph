<?php if($user && $user->hasPermissionTo('users list')): ?>
<?php
    $isStaffManagementActive = request()->is('admin/employees*') || request()->is('admin/role-permissions*');
?>
<li class="nav-item">
    <a class="nav-link <?php echo e($isStaffManagementActive ? 'active' : ''); ?>" data-toggle="collapse" href="#adminMenu">
        <i data-feather="users"></i> Staff Management
    </a>
    <div id="adminMenu" class="collapse <?php echo e($isStaffManagementActive ? 'show' : ''); ?>"" style="padding-left: 30px;">
        <a class="nav-link <?php echo e(request()->is('admin/employees') ? 'active' : ''); ?>" href="<?php echo e(route('admin.employees.index')); ?>">Employees</a>
        <a class="nav-link <?php echo e(request()->is('admin/role-permissions/roles') ? 'active' : ''); ?>" href="/admin/role-permissions/roles">Roles & Permissions</a>
    </div>
</li>
<?php endif; ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/partials/navigation/staff-management-menu.blade.php ENDPATH**/ ?>