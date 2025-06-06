

<a class="nav-link" data-toggle="collapse" href="#toursDomesticMenu">Domestic</a>
<div id="toursDomesticMenu" data-parent="#toursMenu" class="collapse {{ request()->is('admin/tours/domestic*') ? 'show' : '' }}" style="padding-left: 30px;">
    <a class="nav-link" data-toggle="collapse" href="#toursDomesticFullMenu">Full</a>
    <div 
        id="toursDomesticFullMenu" 
        data-parent="#toursDomesticMenu" 
        class="collapse {{ request()->is('admin/tours/domestic/full*') ? 'show' : '' }}" style="padding-left: 30px;">
        <a class="nav-link {{ request()->is('admin/tours/domestic/full/git') ? 'active' : '' }}" href="/admin/tours/domestic/full/git">GIT</a>
        <a class="nav-link {{ request()->is('admin/tours/domestic/full/fit') ? 'active' : '' }}" href="/admin/tours/domestic/full/fit">FIT</a>
    </div>
    <a class="nav-link" data-toggle="collapse" href="#toursDomesticLandMenu">Land</a>
    <div 
        id="toursDomesticLandMenu" 
        data-parent="#toursDomesticMenu" class="collapse {{ request()->is('admin/tours/domestic/land*') ? 'show' : '' }}" 
        style="padding-left: 30px;">
        <a class="nav-link {{ request()->is('admin/tours/domestic/land/git') ? 'active' : '' }}" href="/admin/tours/domestic/land/git">GIT</a>
        <a class="nav-link {{ request()->is('admin/tours/domestic/land/fit') ? 'active' : '' }}" href="/admin/tours/domestic/land/fit">FIT</a>
    </div>
    <a class="nav-link {{ request()->is('admin/tours/domestic/tours/ind') ? 'active' : '' }}" href="/admin/tours/domestic/tours/ind">Tours</a>
</div>