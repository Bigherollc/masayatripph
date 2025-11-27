@inject('vms', 'App\Services\VMSServices')
<div class="menu-overlay vh-100 d-none">
    <div class="row m-0 px-md-5 px-0 pt-md-3 pt-3">
        <div class="col mt-3 mb-4 pt-md-0 pt-2">
            <div class="nav-menu">
                <div id="nav-icon-overlay" class="open">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        <div class="col p-0">
            <a href="/">
                <div class="nav-logo">
                    <img src={{asset('images/logo-dh-dark.png')}} class="mx-auto nav-logo-overlay" />
                </div>
            </a>
        </div>
        <div class="col p-0 my-auto d-flex justify-content-end">
            {{-- <div class="text-center">
                <a class="button book-now-btn offers-btn hidden-xs" href="javascript:void(0);">
                    Offers
                </a>
            </div>
            <div class="text-center">
                <a class="button book-now-btn vouchers-btn hidden-xs" href="/vouchers.html">
                    Vouchers
                </a>
            </div>
            <div class="text-center">
                <a class="button book-now-btn hidden-xs open-searchbox-338" href="#">
                    Book now
                </a>
            </div> --}}
        </div>
    </div>
    <div class="row mt-md-5 mt-2 m-0">
        <div class="col-12 menu-content p-0">
            <div class="text-md-center mx-auto mb-3 d-md-none d-md-block" style="max-width:500px; padding-left:1.8rem;">
                @if (!Auth::guard('customer')->check())
                <button type="button" class="btn btn-signup rounded-pill text-white mx-1 py-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                <button type="button" class="btn btn-signup rounded-pill text-white mx-1 py-2" data-bs-toggle="modal" data-bs-target="#signUpModal">Signup</button>
                @else
                <a href="/cart" type="button" class="btn btn-signup rounded-circle text-white mx-1 py-1 px-2 position-relative">
                    <i class="bi bi-cart-fill fs-6"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $vms->count() ? $vms->count():"0" }}
                        <span class="visually-hidden"></span>
                    </span>
                </a>
                <a href="/cart" type="button" class="btn btn-signup rounded-circle text-white mx-1 py-1 px-2 position-relative">
                    <i class="bi bi-cart-fill fs-6"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $vms->count() ? $vms->count():"0" }}
                        <span class="visually-hidden"></span>
                    </span>
                </a>
                @endif
            </div>
            <div class="mx-auto menu-items">
                <ul class="text-md-center">
                    <li>
                        <a href="javascript:void(0);">STAY</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);">SPA</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">MEETINGS & EVENTS</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">WEDDINGS</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">DINING</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">OFFERS</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">DISCOVER</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">VOUCHERS</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">GALLERY</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">CONTACT US</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">ABOUT US</a>    
                    </li>
                    <li>
                        <a href="javascript:void(0);">CHRISTMAS</a>    
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<nav class="navbar bg-body-tertiary fixed-top ps-4 p-0 nav-down d-md-block d-none">
    <div class="container-fluid p-0 h-100">
        <div class="row d-flex justify-content-between h-100 w-100">
            <div class="col">
                <div class="nav-menu" style="padding-top:28px;">
                    <div id="nav-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="col">
                <a href="/">
                    <div class="nav-logo">
                        <img src={{asset('images/logo-dh.png')}} class="nav-logo-img mx-auto" />
                    </div>
                </a>
            </div>
            <div class="col">
                <div class="h-100 d-flex align-items-center justify-content-end">
                    @if (!Auth::guard('customer')->check())
                    <button type="button" class="btn btn-signup rounded-pill text-white mx-1 py-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                    <button type="button" class="btn btn-signup rounded-pill text-white mx-1 py-2" data-bs-toggle="modal" data-bs-target="#signUpModal">Signup</button>
                    @else
                    <a href="/cart" type="button" class="btn btn-signup rounded-circle text-white mx-1 py-1 px-2 position-relative">
                        <i class="bi bi-cart-fill fs-6"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $vms->count() ? $vms->count():"0" }}
                            <span class="visually-hidden"></span>
                        </span>
                    </a>
                    <div class="dropdown-center">
                        <a class="btn btn-signup rounded-circle text-white mx-1 py-1 px-2 position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-6"></i>
                        </a>
                        <ul class="dropdown-menu px-2 dropdown-menu-end">
                            <li><a href='/profile' class='btn btn-sm btn-signup w-100 mb-2'>Profile</a></li>
                            <li><a href='/profile#pills-voucher' id="show-voucher" class='btn btn-sm btn-signup w-100 mb-2'>My Vouchers</a></li>
                            <li><a href='/profile#pills-favorite' id="show-favorite" class='btn btn-sm btn-signup w-100 mb-2' >My Favorites</a></li>
                            <li><a href='/regularUser/logout' class='btn btn-sm btn-signup w-100 mb-2'>Sign out</a></li>
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- <div class="cta-container d-block h-100" style="">
            <a class="button book-now-btn offers-btn hidden-xs h-100" href="javascript:void(0);">
                Offers
            </a>

            <a class="button book-now-btn vouchers-btn hidden-xs h-100" href="/vouchers.html">
                Vouchers
            </a>
            <a class="button book-now-btn hidden-xs h-100" href="#">
                Book now
            </a>
        </div> --}}
    </div>
</nav>
<nav class="navbar-mobile bg-body-tertiary fixed-top ps-4 p-0 nav-down d-md-none d-block">
    <div class="container-fluid p-0 h-100">
        <div class="row d-flex justify-content-between h-100 w-100">
            <div class="col">
                <div class="nav-menu" style="padding-top:28px;">
                    <div id="nav-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="col">
                <a href="/">
                    <div class="nav-logo">
                        <img src={{asset('images/logo-dh.png')}} class="nav-logo-img mx-auto" />
                    </div>
                </a>
            </div>
            <div class="col">

            </div>
        </div>


        {{-- <div class="cta-container d-block h-100" style="">
            <a class="button book-now-btn offers-btn hidden-xs h-100" href="javascript:void(0);">
                Offers
            </a>

            <a class="button book-now-btn vouchers-btn hidden-xs h-100" href="/vouchers.html">
                Vouchers
            </a>
            <a class="button book-now-btn hidden-xs h-100" href="#">
                Book now
            </a>
        </div> --}}
    </div>
</nav>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body">

                @if(session('loginSuccess'))
                    <div class="alert alert-success" role="alert">
                        <div class="flex">
                            <div>
                                <p class="font-bold">{{ session('loginSuccess') }}</p>
                            </div>
                        </div>
                    </div>
                @elseif(session('loginError'))
                    <div class="alert alert-danger" role="alert">
                        <div class="flex">
                            <span>Could not submit. Please check the following error(s):</span>
                            <ul>
                                    <li>{{ session('loginError') }}</li>
                            </ul>
                        </div>
                    </div>
                @else
                @endif

                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; right: -15px; top: 10; cursor: pointer; font-size: 20px; color: #fff;"></button> --}}
                <div class="login-bg rounded-4 p-5">
                    <h2 class="modal-title fw-bold" id="">Log in</h2>
                    <p class="text-muted lh-sm" style="font-size:0.9em;">Get a VMS account and find your joy - wherever you are or wherever you're going</p>
                    <form action="/regularUser/login" method="POST" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group input-search-group border-0 shadow-sm mb-0">
                                <input type="text" id="" class="form-control border-0 search-input ps-2 p-0 bg-transparent" value="+63" disabled readonly style="max-width:40px !important;">
                                <input type="text" id="mobileNumber" name="mobileNumber" class="form-control border-0 search-input ps-2 p-0" placeholder="Phone number">
                                <span class="input-group-text bg-transparent border-0 text-body-secondary"><i class="bi bi-telephone"></i></span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2">LOGIN</button>
                    </form>
                    <p class="text-muted lh-sm mt-3" style="font-size:0.75em;">By signing up or logging in, you acknowledge and agree to VMS's and 
                        <a href="javascript:void(0);" class="text-decoration-underline text-muted">General Term of Use</a> and 
                        <a href="javascript:void(0);" class="text-decoration-underline text-muted">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sign Up Modal -->
<div class="modal fade" id="signUpModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body">

                 {{-- RESPONSE MESSAGE STARTS HERE --}}
                 @if(session('success'))
                 <div class="alert alert-success" role="alert">
                     <div class="flex">
                         <div>
                             <p class="font-bold">{{ session('success') }}</p>
                         </div>
                     </div>
                 </div>
                 @elseif(session('error'))
                     <div class="alert alert-danger" role="alert">
                         <div class="flex">
                             <span>Could not submit. Please check the following error(s):</span>
                             <ul>
                                 @foreach (session('error') as $error)
                                     <li>{{ $error }}</li>
                                 @endforeach
                             </ul>
                         </div>
                     </div>
                 @else
                 @endif
                {{-- ENDS HERE --}}

                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; right: -15px; top: 10; cursor: pointer; font-size: 20px; color: #fff;"></button> --}}
                <div class="login-bg rounded-4 p-5">
                    <h2 class="modal-title fw-bold" id="">Signup</h2>
                    <p class="text-muted lh-sm" style="font-size:0.9em;">Get a VMS account and find your joy - wherever you are or wherever you're going</p>
                    <form action="/regularUser/signup" method="POST" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group input-search-group border-0 shadow-sm mb-0">
                                <input type="text" id="" class="form-control border-0 search-input ps-2 p-0 bg-transparent" value="+63" disabled readonly style="max-width:40px !important;">
                                <input type="text" id="mobileNumber" name="mobileNumber" class="form-control border-0 search-input ps-2 p-0" placeholder="Phone number">
                                <span class="input-group-text bg-transparent border-0 text-body-secondary"><i class="bi bi-telephone"></i></span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2">SIGNUP</button>
                    </form>
                    <p class="text-muted lh-sm mt-3" style="font-size:0.75em;">By signing up or logging in, you acknowledge and agree to VMS's and 
                        <a href="javascript:void(0);" class="text-decoration-underline text-muted">General Term of Use</a> and 
                        <a href="javascript:void(0);" class="text-decoration-underline text-muted">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>