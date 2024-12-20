{{-- Desktop View --}}
@inject('vms', 'App\Services\VMSServices')
<nav class="navbar navbar-expand-lg shadow-sm navbar-dark pb-0 d-none d-lg-block" id="navBar">
  {{-- <nav class="navbar navbar-expand-lg shadow-sm navbar-dark pb-0 d-none d-lg-block" style="background-color: #03243b !important;"> --}}
  {{-- <div class="container-xxl"> --}}
      <div id="nav" class="collapse navbar-collapse">
          <div class="row w-100 m-0 p-0">
              {{-- <div class="col-12" style="background-color: #11344d !important;"> --}}
              <div class="col-12" id="tabs">
                <div class="container-xxl p-0 pb-1 m-0 mx-auto">
                  <ul class="navbar-nav d-flex justify-content-around" id="navItems">
                      <li class="nav-item"><a class="nav-link" href="/voucher/categories">All</a></li>
                      @foreach ($vms->categories() as $category)
                      <li class="nav-item"><a class="nav-link" href="/voucher/category/{{Crypt::encryptString($category['id'])}}">{{ $category['category'] }}</a></li>
                      @endforeach
                  </ul>
                </div>
              </div>
              <div class="col-12 order-md-first pb-2">
                <div class="container-xxl p-0 m-0 mx-auto">
                  <div class="row p-0 m-0  w-100">
                    <div class="col-2 p-0 m-0" style="max-height:40px;">
                      <a class="navbar-brand fw-bold nav-text" href="/">
                        <img class="img-fluid pe-1 rounded-circle" style="width:40px;" src="{{ $vms->settings() ? Storage::url($vms->settings()->logo) : "https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/logo-sm.png" }}"> OOZ Deals
                      </a>
                    </div>

                    <div class="col p-0 m-0">
                      <div class="search">
                        <form action="/search" method="POST" autocomplete="off">
                          @csrf
                            <i class="fa fa-search"></i>
                            <input type="text" name="keyword" class="form-control" placeholder="What are you looking for?">
                            <button class="btn btn-sm btn-primary">Search</button>
                        </form>
                      </div>
                    </div>

                    <div class="col-2 p-0 m-0">
                      <ul class="navbar-nav float-end">
                        <li class="nav-item pt-1 pe-1">
                          <a href="/cart" class="btn position-relative p-0 nav-text">
                              <i class="bi bi-cart3 h3"></i>
                              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                  {{ $vms->count() ? $vms->count():"0" }}
                                  <span class="visually-hidden">cart items</span>
                              </span>
                          </a>
                        </li>
                        <li class="dropdown-center">
                          <a class="active ps-3" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img class="img-fluid rounded-circle shadow-sm" style="width:35px;" src="https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/profile.png" /> 
                          </a>
                          <ul class="dropdown-menu px-2 dropdown-menu-end">
                            <li><a href='/profile' class='btn btn-sm btn-outline-success w-100 mb-2'>Profile</a></li>
                            {{-- <li>
                              <button class='btn btn-sm btn-outline-success w-100 mb-2' data-bs-toggle='modal' data-bs-target='#loginModal'>
                                Login
                              </button>
                            </li> --}}
                            <li><a href='/profile#nav-voucher' id="show-voucher" class='btn btn-sm btn-outline-success w-100 mb-2'>My Vouchers</a></li>
                            <li><a href='/profile#nav-favorite' id="show-favorite" class='btn btn-sm btn-outline-success w-100 mb-2' >My Favorites</a></li>
                            {{-- <li><a href='/regularUser/signup' class='btn btn-sm btn-outline-success w-100 mb-2'>Sign up</a></li> --}}
                            <li><a href='/regularUser/logout' class='btn btn-sm btn-outline-success w-100 mb-2'>Sign out</a></li>
                          </ul>
                        </li>
                      </ul>  
                    </div>

                  </div>
                </div>
              </div>
          </div>
      </div>
  {{-- </div> --}}
</nav>


{{-- Mobile View --}}
{{-- <nav class="navbar navbar-expand-lg shadow-sm navbar-dark d-block d-lg-none" style="background-color: #03243b !important;"> --}}
<nav class="navbar navbar-expand-lg shadow-sm navbar-dark d-block d-lg-none" id="navBar">
  <div class="container-xxl ">
    <a class="navbar-brand fw-bold" href="/">
      <img class="img-fluid pe-1 rounded-circle" style="width:40px;" src="{{ $vms->settings() ? Storage::url($vms->settings()->logo) : "https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/logo-sm.png"}}"> OOZ Deals
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tabs" aria-controls="tabs" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="tabs">
      <ul class="navbar-nav mx-auto text-center mb-2 mb-lg-0 custom-navbar" id="navItems">
        <li class="nav-item">
          <a class="text-decoration-none" href="/profile">
            <img class="img-fluid rounded-circle shadow-sm pb-1" style="width:40px;" src="https://ems-dev-test.s3.ap-southeast-1.amazonaws.com/vms/profile.png" /> 
            <br>
            Account
          </a>
        </li>
        <li class="nav-item"><a class="nav-link" href="/voucher/categories">All</a></li>
        @foreach ($vms->categories() as $category)
        <li class="nav-item"><a class="nav-link" href="/voucher/category/{{Crypt::encryptString($category['id'])}}">{{ $category['category'] }}</a></li>
        @endforeach
        <li class="nav-item"><a class="nav-link" href="/cart">Cart</a></li>
        {{-- <li class="nav-item"><a class="nav-link" href="/signup">Sign up</a></li> --}}
        <li class="nav-item"><a class="nav-link" href="/regularUser/logout">Sign out</a></li>
      </ul>
    </div>
  </div>
</nav>