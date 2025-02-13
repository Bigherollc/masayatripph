@if (Auth::user()->isSuperAdmin())
<a href="#masaya-points" class="nav-link" data-toggle="tooltip-custom" data-placement="right"  data-trigger="hover" title="" data-original-title="Masaya Points">
    <i data-feather="star" class="align-self-center menu-icon icon-dual"></i>
</a>
@endif