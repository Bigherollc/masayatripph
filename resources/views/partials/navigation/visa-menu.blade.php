@if($user && $user->hasAnyPermission([
    'visa type list',
    'application type list',
    'faq list',
    'visa voucher list',
    'visa voucher user reviews list'
]))
<li class="nav-item">
    <a class="nav-link" data-toggle="collapse" href="#visaMenu">
        <i data-feather="globe"></i> Visa
    </a>

    <div id="visaMenu"
        class="collapse {{ request()->is('visaType*') || request()->is('visaApplicantType*') || request()->is('visaFAQ*') || request()->is('visa*') || request()->is('voucherUserReview/visa') ? 'show' : '' }}"
        style="padding-left: 30px;">

        @if($user && $user->hasPermissionTo('visa type list'))
        <a class="nav-link {{ request()->is('visaType*') ? 'active' : '' }}" href="/visaType">
            Visa Type
        </a>
        @endif

        @if($user && $user->hasPermissionTo('application type list'))
        <a class="nav-link {{ request()->is('visaApplicantType*') ? 'active' : '' }}" href="/visaApplicantType">
            Applicant Type
        </a>
        @endif

        @if($user && $user->hasPermissionTo('faq list'))
        <a class="nav-link {{ request()->is('visaFAQ*') ? 'active' : '' }}" href="/visaFAQ">
            FAQ
        </a>
        @endif

        @if($user && $user->hasPermissionTo('visa voucher list'))
        <a class="nav-link {{ request()->is('visa') || request()->is('visa/*') ? 'active' : '' }}" href="/visa">
            Vouchers
        </a>
        @endif

        @if($user && $user->hasPermissionTo('visa voucher user reviews list'))
        <a class="nav-link {{ request()->is('voucherUserReview/visa') ? 'active' : '' }}"
            href="/voucherUserReview/visa">
            Voucher User Reviews
        </a>
        @endif
    </div>
</li>
@endif