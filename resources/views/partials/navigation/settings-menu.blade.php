@if (auth()->guard('admin')->user()->hasAnyPermission([
    'general setting create',
    'general setting read',
    'general setting update',
    'general setting delete',
]))
    @php
        $isGeneralSettingsActive = request()->is('banners*') ||
            request()->is('facilities*') ||
            request()->is('amenities*') ||
            request()->is('propertyType*') ||
            request()->is('voucherClaimStatus*') ||
            request()->is('userType*') ||
            request()->is('userPermission*') ||
            request()->is('actionHistory*') ||
            request()->is('payment-gateway') ||
            request()->is('preference/currencies*') ||
            request()->is('preference/languages*') ||
            request()->is('general-setting*') ||
            request()->is('email-setting*') ||
            request()->is('brevo-setting*') ||
            request()->is('storage-settings*') ||
            request()->is('footer-setting*') ||
            request()->is('social-login-setting*') ||
            request()->is('email-templates*');
    @endphp

    <li class="nav-item">
        <a class="nav-link {{ $isGeneralSettingsActive ? 'active' : '' }}" data-toggle="collapse" href="#settingsMenu">
            <i data-feather="settings"></i> General Settings
        </a>
        <div id="settingsMenu" class="collapse {{ $isGeneralSettingsActive ? 'show' : '' }}" style="padding-left: 30px;">
            <a class="nav-link {{ request()->is('banners*') ? 'active' : '' }}" href="/banners">Banners</a>
            <a class="nav-link {{ request()->is('facilities*') ? 'active' : '' }}" href="/facilities">Facilities</a>
            <a class="nav-link {{ request()->is('amenities*') ? 'active' : '' }}" href="/amenities">Amenities</a>
            <a class="nav-link {{ request()->is('propertyType*') ? 'active' : '' }}" href="/propertyType">Property Types</a>
            <a class="nav-link {{ request()->is('voucherClaimStatus*') ? 'active' : '' }}" href="/voucherClaimStatus">Voucher Claim Status</a>
            <a class="nav-link {{ request()->is('userType*') ? 'active' : '' }}" href="/userType">User Types</a>
            <a class="nav-link {{ request()->is('userPermission*') ? 'active' : '' }}" href="/userPermission">User Permissions</a>

            {{-- Super Admin / Admin only --}}
            <a class="nav-link {{ request()->is('actionHistory') ? 'active' : '' }}" href="/actionHistory">Action History</a>
            <a class="nav-link {{ request()->is('actionHistory/room*') ? 'active' : '' }}" href="/actionHistory/room">Room Action History</a>
            <a class="nav-link {{ request()->is('actionHistory/transaction*') ? 'active' : '' }}" href="/actionHistory/transaction">Transaction Action History</a>
            <a class="nav-link {{ request()->is('payment-gateway') ? 'active' : '' }}" href="/payment-gateway">Payment Gateways</a>
            <a class="nav-link {{ request()->is('preference/currencies*') ? 'active' : '' }}" href="/preference/currencies">Currency List</a>
            <a class="nav-link {{ request()->is('preference/languages*') ? 'active' : '' }}" href="/preference/languages">Language Settings</a>
            <a class="nav-link {{ request()->is('general-setting*') ? 'active' : '' }}" href="/general-setting">General Settings</a>
            <a class="nav-link {{ request()->is('email-setting*') ? 'active' : '' }}" href="/email-setting">Email Settings</a>
            <a class="nav-link {{ request()->is('brevo-setting*') ? 'active' : '' }}" href="/brevo-setting">Brevo Settings</a>
            <a class="nav-link {{ request()->is('storage-settings*') ? 'active' : '' }}" href="/storage-settings">Storage Settings</a>
            <a class="nav-link {{ request()->is('footer-setting*') ? 'active' : '' }}" href="/footer-setting">Footer Settings</a>
            <a class="nav-link {{ request()->is('social-login-setting*') ? 'active' : '' }}" href="/social-login-setting">Social Login Settings</a>
            <a class="nav-link {{ request()->is('email-templates*') ? 'active' : '' }}" href="/email-templates">Email Templates</a>
        </div>
    </li>
@endif
