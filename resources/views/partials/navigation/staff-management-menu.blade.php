@if($user->hasPermissionTo('users list'))
@php
    $isStaffManagementActive = request()->is('admin/employees*') || request()->is('admin/role-permissions*');
@endphp
<li class="nav-item">
    <a class="nav-link {{ $isStaffManagementActive ? 'active' : '' }}" data-toggle="collapse" href="#adminMenu">
        <i data-feather="users"></i> Staff Management
    </a>
    <div id="adminMenu" class="collapse {{ $isStaffManagementActive ? 'show' : '' }}"" style="padding-left: 30px;">
        <a class="nav-link {{request()->is('admin/employees') ? 'active' : '' }}" href="{{route('admin.employees.index')}}">Employees</a>
        <a class="nav-link {{request()->is('admin/role-permissions/roles') ? 'active' : '' }}" href="/admin/role-permissions/roles">Roles & Permissions</a>
    </div>
</li>
<li class="nav-item">
    <a class="nav-link {{ $isStaffManagementActive ? 'active' : '' }}" data-toggle="collapse" href="#adminMenu">
        <i data-feather="users"></i> Customer Management
    </a>
    <div id="adminMenu" class="collapse {{ $isStaffManagementActive ? 'show' : '' }}"" style="padding-left: 30px;">
      <a class="nav-link {{request()->is('customers/*') ? 'active mm-active' : '' }}" href="/customers/list/3">Masaya Customer Users</a>
    </div>
</li>
 
@endif
