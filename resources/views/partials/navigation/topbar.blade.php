<div class="topbar">
    <!-- Navbar -->
    <nav id="topnav" class="navbar-custom d-flex justify-content-between">
        {{-- <li class="d-flex justify-content-center align-items-center">
            <button class="button-menu-mobile nav-link" onClick="toggleSubMenu(this)">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu align-self-center"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>
        </li> --}}
        <ul class="mb-0 list-unstyled topbar-nav d-flex">
            <li class="hide-phone app-search">
                {{-- <form role="search" class="">
                    <input type="text" id="AllCompo" placeholder="Search..." class="form-control">
                    <a class="d-flex justify-content-center align-items-center" href=""><i class="fas fa-search"></i></a>
                </form> --}}
            </li>
        </ul>
        <ul class="float-right mb-0 list-unstyled topbar-nav ">
            <li class="dropdown">
                <a class="nav-link d-flex align-items-center dropdown-toggle waves-effect waves-light nav-user"
                    data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <img src="{{ asset('images/masaya-favicon.png') }}" alt="profile-user" class="rounded-circle" />
                    <span class="ml-2 nav-user-name">
                        @if (auth()->guard('partner')->check())
                            {{ auth()->guard('partner')->user()->firstName }}
                        @elseif(auth()->guard('web')->check())
                            {{ auth()->guard('web')->user()->firstName }}
                        @elseif(auth()->guard('admin')->check())
                            {{ auth()->guard('admin')->user()->firstName }}
                        @else
                            Guest
                        @endif
                        <i class="mdi mdi-chevron-down"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @if (auth()->guard('partner')->check())
                        <a href="/partner/profile" class="dropdown-item" type="submit"><i
                                class="mr-2 dripicons-user text-muted"></i>Profile</a>
                    @elseif(auth()->guard('admin')->check() && auth()->guard('admin')->user()->role_name != 'Hotel Manager')
                        <a href="/admin/employee/profile" class="dropdown-item" type="submit"><i
                                class="mr-2 dripicons-user text-muted"></i>Employee Profile</a>
                    @else
                        <a href="/user/profile" class="dropdown-item" type="submit"><i
                                class="mr-2 dripicons-user text-muted"></i> Profile</a>
                    @endif

                    @php
                        // Determine the correct logout route based on user type
                        $logoutRoute = 'logout'; // Default admin logout

                        // Check partner guard first for restaurant managers
                        if (auth()->guard('partner')->check()) {
                            $logoutRoute = 'partner.logout';
                        }
                        // Check web guard for other web users
                        elseif (auth()->guard('web')->check()) {
                            $user = auth()->guard('web')->user();
                            if ($user->hasRole('Restaurant Manager')) {
                                $logoutRoute = 'partner.logout';
                            }
                        }
                        // Then check admin guard for employees
                        elseif (auth()->guard('admin')->check()) {
                            // Use default logout for admin employees
                        }
                    @endphp

                    <form method="POST" action="{{ route($logoutRoute) }}">
                        @csrf
                        <button class="dropdown-item" type="submit"><i class="mr-2 dripicons-exit text-muted"></i>
                            Logout</button>
                    </form>
                </div>
            </li>

        </ul><!--end topbar-nav-->
    </nav>
    <!-- end navbar-->
</div>
