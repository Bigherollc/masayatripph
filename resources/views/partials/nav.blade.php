@php
    $user = auth()->guard('admin')->user();
    $webUser = auth()->guard('web')->user();
    $partnerUser = auth()->guard('partner')->user();
    // $url = request()->path();
@endphp
<style>
    .sidebar {
        box-sizing: border-box;
        height: 100vh;
        width: 270px;
        padding: 6px 6px 60px 6px;
        background-color: #506ee4;
        position: fixed;
        top: 0;
        align-self: start;
        transition: .3s ease-in-out;
        overflow-x: hidden;
        text-wrap: nowrap overflow-y: scroll;
    }

    .sidebar .nav-link {
        color: #ffffff;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link:focus {
        background-color: #4462db;
    }

    .content {
        flex: 1;
        padding: 20px;
        background: #f8f9fa;
    }

    .sidebar .sidebar-header {
        padding: 1rem;
        font-size: 1.25rem;
        text-align: center;
    }

    .sidebar .sidebar-header img[alt="logo-small"] {
        width: auto;
        height: 34px;
    }

    .sidebar .nav-item {
        padding: .35em;
        text-decoration: none;
        color: var(--text-clr);
    }

    .sidebar .nav-link.active,
    .sidebar .nav-item.active {
        background-color: #4462db;
    }

    .sidebar .nav-item .nav-link {
        display: flex;
        align-items: center;
        gap: 1.7em;
        justify-content: start;
    }

    .sidebar .nav-item div.collapse[data-parent=".sidebar"] {
        /* max-height: 500px;
        overflow-y: auto; */
    }

    @media (max-width: 1024px) {
        .sidebar {
            display: none !important;
            /* Hide sidebar on small screens */
        }
    }
</style>
<nav class="sidebar d-flex flex-column">
    <div class="sidebar-header">
        <img src="{{ asset('images/masaya-favicon.png') }}" alt="logo-small" class="logo-sm">
    </div>
    <ul class="nav flex-column">
        @if (!$partnerUser)
            <li class="nav-item {{ request()->routeIs('dashboard.index') == 1 ? 'active' : '' }}">
                <a class="nav-link" href="/dashboard">
                    <i data-feather="monitor"></i> Dashboard
                </a>
            </li>
        @endif

        @if ($partnerUser && ($partnerUser->hasRole('Restaurant Manager') || $partnerUser->hasRole('Restaurant Staff')))
            {{-- Partner/Restaurant Manager only sees restaurant-related menus --}}
            {{-- @include('partials.navigation.partner.dining-menu') --}}
            @include('partials.navigation.partner.restaurant-manager-menu')
        @else
            {{-- Admin users see all menus --}}
            @include('partials.navigation.community-menu')
            @include('partials.navigation.contact-menu')
            @include('partials.navigation.dining-menu')
            @include('partials.navigation.hotel-menu')
            @include('partials.navigation.tours.index')
            @include('partials.navigation.restaurant-manager-menu')
            @include('partials.navigation.transportation-menu')
            @include('partials.navigation.visa-menu')
            @include('partials.navigation.coupon-management-menu')
            @include('partials.navigation.transaction-menu')
            @include('partials.navigation.staff-management-menu')
            @include('partials.navigation.membership-menu')
            @include('partials.navigation.masayapoints-menu')
            @include('partials.navigation.mailtemplates-menu')
            @include('partials.navigation.settings-menu')
        @endif
    </ul>
</nav>

@include('partials.navigation.topbar')

@if ($partnerUser && ($partnerUser->hasRole('Restaurant Manager') || $partnerUser->hasRole('Restaurant Staff')))
    @include('partials.navigation.partner.footer')
@endif
