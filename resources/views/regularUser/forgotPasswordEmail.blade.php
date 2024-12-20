@extends('regularUser/layout')
@section('title', 'OOZ Deals | Forgot Password')

@section('content')
    @include('regularUser/components.login')
    @include('regularUser/components.navBar')

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-11 col-md-7 mx-auto px-0">
                <div class="card border-0 shadow-sm">
                    <div class="card-body mx-auto pb-5" style="max-width:500px;">
                        <div class="text-center mx-auto p-0 mb-2"  style="width:100px;">
                            <img class="img-fluid rounded-circle p-1 border border-3" src="{{asset('images/masaya-favicon.png')}}" />
                        </div>
                        <h2 class="fw-bold text-center mb-3">Forgot Password</h2>
                        <form>
                            <div class="alert alert-success text-center" role="alert">
                                <p class="h3 fw-bold">
                                    <i class="bi bi-envelope-at"></i> Successs
                                </p>
                                <p class="mb-1">
                                    We've sent you an instruction via email to change your password. Kindly check your inbox. Thank you!
                                </p>
                            </div>

                            <div class="alert alert-danger text-center" role="alert">
                                <p class="h5 fw-bold">
                                    <i class="bi bi-envelope-at"></i> Email not Found
                                </p>
                                <p class="mb-1">
                                    Email requested does not exist or not registered
                                </p>
                            </div>

                            <div class="mb-3 text-center">
                                <p class="">Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</p>
                                <label for="registerEmail" class="form-label mb-0 fw-bold">Email address</label>
                                <input type="email" class="form-control" id="registerEmail" aria-describedby="email" required>
                            </div>    
                            <button type="submit" class="btn btn-primary w-100">Request Change Password</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection