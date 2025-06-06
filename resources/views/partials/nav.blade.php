<style>
    .sidebar {
        box-sizing: border-box;
        height: 100vh;
        width: 270px;
        padding: 6px;
        background-color: #506ee4;
        position: fixed;
        top: 0;
        align-self: start;
        transition: .3s ease-in-out;
        overflow-x: hidden;
        text-wrap: nowrap overflow-y: scroll;
    }

    .sidebar::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari */
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
        /* Hide track */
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
        max-height: 500px;
        overflow-y: auto;
    }
</style>
<nav class="sidebar d-flex flex-column">
    <div class="sidebar-header">
        <img src="{{asset('images/masaya-favicon.png')}}" alt="logo-small" class="logo-sm">
    </div>
    <ul class="nav flex-column">
        <li class="nav-item {{ request()->routeIs('dashboard.index') == 1 ? 'active' : '' }}">
            <a class="nav-link" href="/dashboard">
                <i data-feather="monitor"></i> Dashboard
            </a>
        </li>

        @if(auth()->user()->hasAnyPermission(['hotel management list', 'hotel user list', 'hotel booking list']))
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#hotelMenu">
                <i data-feather="layers"></i> Hotel Management
            </a>
            <div id="hotelMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                    <a class="nav-link" href="/hotel">Hotel Management</a>
                    
                    @if (empty($hotelSubCategory) || !$hotelSubCategory)
                        <a class="nav-link" href="/hotelUserReview">Hotel User Reviews</a>
                    @endif
                                        
                @else                    
                    <a class="nav-link" href="/myHotel">Hotel Management</a>
                    <a class="nav-link" href="/hotel/ratePlan">Rate Plans</a>
                    <a class="nav-link" href="/hotel/roomType/">Room Types</a>
                    <a class="nav-link" href="/hotel/room/">Room Rates</a>
                    <a class="nav-link" href="/hotel/discount/">Discount Rate Plans</a>
                    <a class="nav-link" href="/hotelUserReview">User Reviews</a>
                    <a class="nav-link" href="/hotel/bookings/">Bookings</a>                
                @endif

                @if (!empty($hotelSubCategory) && $hotelSubCategory && auth()->user()->hasRole(['Super Admin', 'Admin']) && $hotel)
                    <a class="nav-link" href="/myHotel">Hotel Management</a>
                    <a class="nav-link" href="/hotel/ratePlan">Rate Plans</a>
                    <a class="nav-link" href="/hotel/roomType/">Room Types</a>
                    <a class="nav-link" href="/hotel/room/">Room Rates</a>
                    <a class="nav-link" href="/hotel/discount/">Discount Rate Plans</a>
                    <a class="nav-link" href="/hotelUserReview">User Reviews</a>
                    <a class="nav-link" href="/hotel/bookings/">Bookings</a>
                    <a class="nav-link" href="/hotel/contract/">Contract</a>
                @else
                    <a class="nav-link" href="/hotel/bookings">Bookings</a>                    
                @endif
            </div>
        </li>
        @endif

        @if(auth()->user()->hasPermissionTo('tours list'))
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#toursMenu">
                <i data-feather="map"></i> Tour Packages Management
            </a>
            <div id="toursMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="/admin/tours">All</a>
                <a class="nav-link" href="#">Domestic</a>
                <a class="nav-link" href="#">International</a>
                <a class="nav-link" href="#">Customized</a>
                <a class="nav-link" href="#">Tour Voucher Sales</a>
                <a class="nav-link" href="#">Voucher User Reviews</a>
            </div>
        </li>
        @endif
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#diningMenu">
                <i data-feather="gift"></i> Dining
            </a>
            <div id="diningMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Restaurant</a>
                <a class="nav-link" href="#">Vouchers</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#transportationMenu">
                <i data-feather="truck"></i> Transportation
            </a>
            <div id="transportationMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Transportation Category</a>
                <a class="nav-link" href="#">Vouchers</a>
                <a class="nav-link" href="#">Voucher User Reviews</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#visaMenu">
                <i data-feather="globe"></i>Visa
            </a>
            <div id="visaMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Visa Type</a>
                <a class="nav-link" href="#">Application Type</a>
                <a class="nav-link" href="#">FAQ</a>
                <a class="nav-link" href="#">Vouchers</a>
                <a class="nav-link" href="#">Voucher User Reviews</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#couponManagementMenu">
                <i data-feather="tag"></i> Coupon Management
            </a>
            <div id="couponManagementMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Coupons</a>
                <a class="nav-link" href="#">Coupon Category</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#transactionsMenu">
                <i data-feather="activity"></i> Transactions
            </a>
            <div id="transactionsMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Hotel</a>
                <a class="nav-link" href="#">Tour</a>
                <a class="nav-link" href="#">Dining</a>
                <a class="nav-link" href="#">Transportation</a>
                <a class="nav-link" href="#">Visa</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#adminMenu">
                <i data-feather="users"></i> Admin
            </a>
            <div id="adminMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Employees</a>
            </div>
        </li>

        <li class="nav-item" data-toggle="collapse" href="#membershipMenu">
            <a class="nav-link" href="#">
                <i data-feather="credit-card"></i> Membership
            </a>
            <div id="membershipMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Membership Plans</a>
                <a class="nav-link" href="#">Membership Privilleges</a>
                <a class="nav-link" href="#">Membership Users</a>
                <a class="nav-link" href="#">Membership Settings</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#"><i data-feather="shield"></i> Roles & Permissions</a>
        </li>

        <li class="nav-item" data-toggle="collapse" href="#masayaPointsMenu">
            <a class="nav-link" href="#">
                <i data-feather="credit-card"></i> Masaya Points
            </a>
            <div id="masayaPointsMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Orders</a>
                <a class="nav-link" href="#">Transactions</a>
                <a class="nav-link" href="#">Prices</a>
                <a class="nav-link" href="#">Marketing & Settings</a>
            </div>
        </li>

        <li class="nav-item" data-toggle="collapse" href="#settingsMenu">
            <a class="nav-link" href="#">
                <i data-feather="settings"></i> Settings
            </a>
            <div id="settingsMenu" data-parent=".sidebar" class="collapse" style="padding-left: 30px;">
                <a class="nav-link" href="#">Banners</a>
                <a class="nav-link" href="#">Facilities</a>
                <a class="nav-link" href="#">Amenities</a>
                <a class="nav-link" href="#">Property Types</a>
                <a class="nav-link" href="#">Voucher Claim Status</a>
                <a class="nav-link" href="#">User Types</a>
                <a class="nav-link" href="#">User Permissions</a>
                <a class="nav-link" href="#">Action History</a>
                <a class="nav-link" href="#">Room Action History</a>
                <a class="nav-link" href="#">Transaction Action History</a>
                <a class="nav-link" href="#">Payment Gateways</a>
                <a class="nav-link" href="#">Currency List</a>
                <a class="nav-link" href="#">Language Settings</a>
                <a class="nav-link" href="#">General Settings</a>
                <a class="nav-link" href="#">Email Settings</a>
                <a class="nav-link" href="#">Brevo Settings</a>
                <a class="nav-link" href="#">Storage Settings</a>
                <a class="nav-link" href="#">Footer Settings</a>
                <a class="nav-link" href="#">Social Login Settings</a>

            </div>
        </li>
    </ul>
</nav>