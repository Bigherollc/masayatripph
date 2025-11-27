@if($user && $user->hasAnyPermission(['contact list']))

<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#contact">
        <i data-feather="message-circle"></i> Contact
    </a>

    <div id="contact"
        class="collapse {{ request()->is('admin/contact*') ? 'show' : '' }}"
        style="padding-left: 30px;">
        @if($user && $user->hasPermissionTo('contact list'))
        <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="/admin/contact">
            Contact Enquiries
        </a>
        @endif
    </div>
</li>
@endif
