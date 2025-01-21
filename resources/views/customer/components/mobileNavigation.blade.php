<style>
    .close_button {
        font-size: 28px
    }

    .active {
        right: 0 !important;
        transition-duration: 300ms;
    }

    #responsive-menu1 li {
        list-style-type: none;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 40px;
        width: 100%;
    }

    li i {
        color: #F614CD !important;
        width: 20px;
        text-align: center;
    }

    #masaya_list {
        width: 100%;
        margin-left: 120px;
        max-height: 0px; 
        transition-duration: 600ms; 
        white-space:nowrap;
    }

    #masaya_list.masaya_show {
        transition-duration: 600ms !important;
        max-height: 200px !important;
        padding-top: 10px;
      
    }

    #masaya_list li {
        width: 100%;
    }

    .icon_rotate {
        transform: rotate(180deg);
        transition-duration: 300ms !important;
    }

    .mobile-nav-menu {
        transition-duration: 300ms;
        position: fixed;
        top: 0;
        right: -100%;
        width: 100vw;
        height: 100%;
        background: white;
        z-index: 120;
        min-height: 100vh;
        overflow-y: auto
    }

    .xmark-icon {
        padding-top: 25px;
        width: 100%;
        text-align: right;
        padding-right: 25px;
        cursor: pointer;
    }

    .navigation-list {
        flex-direction: column;
        display: flex;
        width: 100%;
        height: 100%;
       
    }
    .sign-in-button {
      padding: 10px 0px
    }
    .login {
        display: flex;
        gap: 12px;
        width: 100%;
        padding: 10px 20px; 
    }
    .sign-in-button button {
 width: 100%; 
        background: #F614CD; 
        padding: 12px 0px; 
        color:white; 
        border-radius: 3px; 
        font-weight: 500;
        font-size: 16px; 
        filter: drop-shadow(0 4px 3px rgb(0 0 0 / 0.07)) drop-shadow(0 2px 2px rgb(0 0 0 / 0.06));
    }
    .block-one {
        display: flex;
        justify-content: space-between;
        width: 100%;
    }
    .block-one p {
        margin: 0px
    }
    .masaya_menu {
        display: flex; 
        align-items: center; 
        gap: 38px; 
        width: 100%;
    }
    .category {
        font-size: 12px;
        line-height: 14px;
        font-weight: 600;
        color: rgb(112, 112, 112);
        margin: 0px;
        padding: 12px 16px;
    }
    .user {
        position: sticky; 
        top: 0; 
        background-color: white; 
        z-index: 99; 
        width: 100%;
    }
    .user div {
        width: 100%; 
        justify-content: space-between;
        padding: 20px 20px 10px 20px; 
    }

    i {
        color: #F614CD;
    }
 

</style>

<div class="slicknav_menu mobile-nav-menu" id="mobile_nav">
    @if (!Auth::user())
        <div class="xmark-icon"><i class="fa-solid fa-xmark close_button"></i></div>
    @endif
    
    <div style="" class="sign-in-button">
        
        @if (Auth::user())
        <div class="user"> 
            <div class="d-flex">
                <a>{{ Auth::user()->firstName }} {{ Auth::user()->lastName }} </a>
                <i class="fa-solid fa-xmark close_button" style="padding-right: 4px;"></i>
            </div>
            <hr class="my-2">

        </div>
        @else
        <div class="login">
            <button style="color:rgb(112, 112, 112); background-color: white">
                <a href="/register" style="color:rgb(112, 112, 112); background-color: white">Sign up</a>
               </button>
            <button button data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
        </div>
            
         
        @endif
        <div id="responsive-menu1">
            <li>
             <i class="fa-solid fa-language"></i>
             <div class="block-one">
                <div style="position: relative; width: 100%">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#languageSelector" style=" z-index: 0">{{ $masaya->translate('Language') }}</a>
                </div>
                <div
                    class="d-flex align-items-center gap-1">
                    @if (empty(Session::get('language')))
                        <img src="{{ asset('assets/blade-flags/resources/svg/language-en.svg') }}" height="14"
                            style="object-fit: cover; width: 20px" alt="selected language" />
                    @else
                        <img src="{{ asset('assets/blade-flags/resources/svg/language-' . Session::get('language') . '.svg') }}"
                            height="14" style="object-fit: cover; width: 20px" alt="selected language" />
                    @endif
                   
                </div>
             </div>
         </li>
             <li>
             <i class="fa-solid fa-coins"></i>
             <div class="block-one">
                <a href="#" data-bs-toggle="modal" data-bs-target="#currencySelector">{{ $masaya->translate('Currency') }}</a>
                <div
                    class="d-flex align-items-center gap-1">
                    @if (empty(Session::get('currency')))
                        <p class="mb-0">PHP</p>
                    @else
                        <p class="mb-0">{{ Session::get('currency') }}</p>
                    @endif
                   
                </div>
             </div>
        
             </li>
        </div>
        
<hr class="my-2">
    <ul id="responsive-menu1" class="navigation-list">
        <div class="category">Discover</div>
        <li>
            <i class="fa-solid fa-house"></i>
            <a href="/">{{ $masaya->translate('Home') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-hotel"></i>
            <a href="/listHotel">{{ $masaya->translate('Hotel') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-location-dot"></i>
            <a href="/listDestination">{{ $masaya->translate('Destination') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-map"></i>
            <a href="/listTour">{{ $masaya->translate('Tours') }}</a>
        </li>
        <li>
            <i class="fa-brands fa-cc-visa"></i>
            <a href="/listVisa">{{ $masaya->translate('Visa') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-utensils"></i>
            <a href="/listDining">{{ $masaya->translate('Dining') }}</a>
        </li>
        <li class="flex-column gap-0">
            <div class="d-flex masaya_menu" id="masaya_menu"
                style="">
                <img src="{{ asset('images/masaya-favicon.png') }}" class="img-fluid" alt="image"
                    style="height: 20px">
                <a href="#" class="dropdown-toggle d-flex gap-1 align-items-center">
                    Masaya Plus
                    <i class="icon-arrow-down" aria-hidden="true" style="transition-duration: 300ms;"></i>
                </a>
            </div>
            <ul class="text-center overflow-hidden" id="masaya_list">
                <li><a href="/eSim">{{ $masaya->translate('eSim') }}</a></li>
                <li><a href="/insurances">{{ $masaya->translate('Insurances') }}</a></li>
                <li style=" padding-bottom: 0px !important"><a
                        href="/listTransportation">{{ $masaya->translate('Car Rentals') }}</a></li>
            </ul>
        </li>
        <li>
            <i class="fa-solid fa-user-group"></i>
            <a href="/community">{{ $masaya->translate('Community') }}</a>
        </li>
        <li>
            <i class="fa-solid fa-user"></i>
            <a href="/membership">{{ $masaya->translate('Membership') }}</a>
        </li>
      
    </ul>
    @if (Auth::user())
             <hr class="my-2">
    <ul id="responsive-menu1" class="navigation-list">
        <div class="category">My account</div>
         <li>
            <i class="fa-solid fa-star"></i>
            <div class="block-one">
                <a href="/profile#containerMasayaPoints" class="">Masaya Points</a>
                <p class="">0</p>
            </div>
            
        </li>
         <li>
            <i class="fa-solid fa-medal"></i>
             <div class="block-one">
               <a href="#" class="">Epic Points</a>
                <p  class="">0</p>
            </div>
        </li>
        <li>
            <i class="fa-solid fa-circle-user"></i>
            <a href="/membership/my-account" class="">Account Overview</a>
        </li>
        <li>
            <i class="fa-solid fa-file-invoice"></i>
            <a href="/listBooking" class="">Latest transactions</a>
        </li>
     

    </ul>
    <hr class="my-2">
      <div id="responsive-menu1">
         <li>
            <i class="fa-solid fa-right-from-bracket"></i>
            <a href="/me/logout" class="">Sign out</a></li>
    </div>
    @endif
   
</div>


