@if(auth()->user()->hasAnyPermission([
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

    <div id="visaMenu" data-parent=".sidebar"
        class="collapse {{ request()->is('visaType*') || request()->is('visaApplicantType*') || request()->is('visaFAQ*') || request()->is('visa*') || request()->is('voucherUserReview/visa') ? 'show' : '' }}"
        style="padding-left: 30px;">

        @can('visa type list')
        <a class="nav-link {{ request()->is('visaType*') ? 'active' : '' }}" href="/visaType">
            Visa Type
        </a>
        @endcan

        @can('application type list')
        <a class="nav-link {{ request()->is('visaApplicantType*') ? 'active' : '' }}" href="/visaApplicantType">
            Applicant Type
        </a>
        @endcan

        @can('faq list')
        <a class="nav-link {{ request()->is('visaFAQ*') ? 'active' : '' }}" href="/visaFAQ">
            FAQ
        </a>
        @endcan

        @can('visa voucher list')
        <a class="nav-link {{ request()->is('visa') || request()->is('visa/*') ? 'active' : '' }}" href="/visa">
            Vouchers
        </a>
        @endcan

        @can('visa voucher user reviews list')
        <a class="nav-link {{ request()->is('voucherUserReview/visa') ? 'active' : '' }}"
            href="/voucherUserReview/visa">
            Voucher User Reviews
        </a>
        @endcan
    </div>
</li>
@endif