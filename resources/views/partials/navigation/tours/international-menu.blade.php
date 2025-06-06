

<a class="nav-link" data-toggle="collapse" href="#toursInternationalMenu">International</a>
<div id="toursInternationalMenu" data-parent="#toursMenu" class="collapse {{ request()->is('admin/tours/international*') ? 'show' : '' }}" style="padding-left: 30px;">
    <a class="nav-link" data-toggle="collapse" href="#toursInternationalFullMenu">Full</a>
    <div 
        id="toursInternationalFullMenu" 
        data-parent="#toursInternationalMenu" 
        class="collapse {{ request()->is('admin/tours/international/full*') ? 'show' : '' }}" style="padding-left: 30px;">
        <a class="nav-link {{ request()->is('admin/tours/international/full/git') ? 'active' : '' }}" href="/admin/tours/international/full/git">GIT</a>
        <a class="nav-link {{ request()->is('admin/tours/international/full/fit') ? 'active' : '' }}" href="/admin/tours/international/full/fit">FIT</a>
    </div>
    <a class="nav-link" data-toggle="collapse" href="#toursInternationalLandMenu">Land</a>
    <div 
        id="toursInternationalLandMenu" 
        data-parent="#toursInternationalLandMenu" class="collapse {{ request()->is('admin/tours/international/land*') ? 'show' : '' }}" 
        style="padding-left: 30px;">
        <a class="nav-link {{ request()->is('admin/tours/international/land/git') ? 'active' : '' }}" href="/admin/tours/international/land/git">GIT</a>
        <a class="nav-link {{ request()->is('admin/tours/international/land/fit') ? 'active' : '' }}" href="/admin/tours/international/land/fit">FIT</a>
    </div>
    <a class="nav-link {{ request()->is('admin/tours/international/tours/ind') ? 'active' : '' }}" href="/admin/tours/international/tours/ind">Tours</a>
</div>