@if($user && $user->hasAnyPermission(['community list']))

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#communityMenu">
        <i data-feather="tag"></i> Community
    </a>

    <div id="communityMenu"
        class="collapse {{ request()->is('admin/community*') || request()->is('community-category*') ? 'show' : '' }}"
        style="padding-left: 30px;">
        @if($user && $user->hasPermissionTo('community list'))
        <a class="nav-link {{ request()->is('community*') ? 'active' : '' }}" href="/admin/community">
            Blogs
        </a>
        @endif

        @if($user && $user->hasPermissionTo('community list'))
        <a class="nav-link {{ request()->is('admin/community-category*') ? 'active' : '' }}" href="/admin/community-category">
            Categories
        </a>
        @endif
        @if($user && $user->hasPermissionTo('community list'))
        <a class="nav-link {{ request()->is('admin/community-point-summary*') ? 'active' : '' }}" href="/admin/community-point-summary">
            Transactions
        </a>
        @endif
    </div>
</li>
@endif
