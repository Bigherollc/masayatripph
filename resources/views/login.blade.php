@extends('layout')

@section('customBodyClass')
    account-body accountbg
@endsection

@section('content')
    <!-- Log In page -->
    <div class="container">
        <div class="row vh-100 ">
            <div class="col-12 align-self-center">
                <div class="auth-page">
                    <div class="card auth-card shadow-lg">
                        <div class="card-body">
                            <div class="px-3">
                                <div class="auth-logo-box">
                                    <a href="#" class="logo logo-admin"><img src={{asset('images/masaya-favicon.png')}} height="55" alt="logo" class="auth-logo"></a>
                                </div><!--end auth-logo-box-->
                                <div class="text-center auth-logo-text">
                                    <h4 class="mt-0 mb-3 mt-5">Reggie App Admin</h4>
                                    <p class="text-muted">Sign in to continue to Admin Dashboard</p>  
                                </div> <!--end auth-logo-text-->  
                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4" :status="session('status')" />

                                <!-- Validation Errors -->
                                <x-auth-validation-errors class="mb-4" :errors="$errors" />
                                <form class="form-horizontal auth-form my-4" method="POST" action="{{ route('adminLogin') }}">
                                    @if(session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                {{ session('error') }}                                
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    @csrf

                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <div class="input-group mb-3">
                                            <span class="auth-form-icon">
                                                <i class="dripicons-user"></i> 
                                            </span>                                                                                                              
                                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" value="{{ old('email') }}">
                                        </div>                               
                                    </div><!--end form-group--> 
                                    <div class="form-group">
                                        <label for="userpassword">Password</label>                                            
                                        <div class="input-group mb-3"> 
                                            <span class="auth-form-icon">
                                                <i class="dripicons-lock"></i> 
                                            </span>                                                       
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                                        </div>  
                                        @if(@isset(session('error')['password']))
                                            <small class="text-danger mb-4">
                                                @foreach (session('error')['password'] as $error)
                                                    {{ $error }}<br/>
                                                @endforeach
                                            </small>
                                        @endif                             
                                    </div><!--end form-group--> 
                                    <div class="form-group mb-0 row">
                                        <div class="col-12 mt-2">
                                            <button class="btn btn-gradient-success btn-round btn-block waves-effect waves-light" type="submit">Log In <i class="fas fa-sign-in-alt ml-1"></i></a>
                                        </div><!--end col--> 
                                    </div> <!--end form-group-->                           
                                </form><!--end form-->
                            </div><!--end /div-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div><!--end auth-page-->
            </div><!--end col-->           
        </div><!--end row-->
    </div><!--end container-->
    <!-- End Log In page -->
@endsection