@extends('regularUser/layout')
@section('title', 'OOZ Deals | Change Password')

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
                        <h2 class="fw-bold text-center mb-3">Change Password</h2>
                        <form>
                            <div class="alert alert-success text-center" role="alert">
                                <p class="h3 fw-bold">
                                    <i class="bi bi-key"></i> Successs
                                </p>
                                <p class="mb-1">
                                   Password successfully changed.
                                </p>
                            </div>

                            <div class="alert alert-danger text-center" role="alert">
                                <p class="h5 fw-bold">
                                    <i class="bi bi-key"></i> Failed
                                </p>
                                <p class="mb-1">
                                    Password did not matched.
                                </p>
                            </div>

                            <div class="mb-3">
                                <label for="registerPassword" class="form-label mb-0 fw-bold">Password</label>
                                <input type="password" class="form-control" id="registerPassword" aria-describedby="passwordHelp" required>
                                <div id="passwordHelp" class="form-text">
                                    Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="registerPasswordConfirm" class="form-label mb-0 fw-bold">Confirm Password</label>
                                <input type="password" class="form-control" id="registerPasswordConfirm" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Change Password</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection