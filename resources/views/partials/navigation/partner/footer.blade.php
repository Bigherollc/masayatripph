<div class="partner-footer-menu">
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link {{ Request::is('partner/restaurant') || Request::is('partner/dashboard') ? 'active' : '' }}"
            href="{{ route('partner.restaurant.index') }}">
                Restaurant
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('partner/vouchers') ? 'active' : '' }}"
            href="{{ route('partner.vouchers.index') }}">
                Vouchers
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('partner/restaurant/personnel') ? 'active' : '' }}"
            href="{{ route('partner.restaurant.personnel.index') }}">
                Personnel
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Request::is('partner/restaurant/qr') ? 'active' : '' }}"
            href="{{ route('partner.restaurant.qr') }}">
                QR Code
            </a>
        </li>
    </ul>
</div>

<style>
    @media (max-width: 768px) {
        .partner-footer-menu {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .partner-footer-menu ul {
            /* display: flex; */
            justify-content: space-around;
        }
        .partner-footer-menu ul li {
            flex: 1;
            text-align: center;
        }
    }
</style>