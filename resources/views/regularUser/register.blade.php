@extends('regularUser/layout')
@section('title', 'OOZ Deals | Register')

@section('content')
    @include('regularUser/components.login')
    @if (Auth::guard('customer')->check())
    @include('regularUser/components.navBar')
    @else
    @include('regularUser/components.navBarGuest')
    @endif

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-11 col-md-7 mx-auto px-0">
                <div class="card border-0 shadow-sm">
                    <div class="card-body mx-auto" style="max-width:500px;">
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

                        <div class="text-center mx-auto p-0 mb-2"  style="width:100px;">
                            @inject('vms', 'App\Services\VMSServices')
                            <img class="img-fluid rounded-circle p-1 border border-3" src="{{ $vms->settings() ? Storage::url($vms->settings()->logo) : asset('images/masaya-favicon.png') }}" />
                        </div>
                        <h1 class="fw-bold text-center mb-3">Sign up</h1>
                        <form action="/regularUser/signup" method="POST" enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            <div class="row">
                                <!-- <div class="col-6">
                                    <div class="mb-3">
                                        <label for="registerFirstName" class="form-label mb-0">First name</label>
                                        <input type="text" class="form-control" id="registerFirstName" aria-describedby="firstName" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="registerLastName" class="form-label mb-0">Last name</label>
                                        <input type="text" class="form-control" id="registerLastName" aria-describedby="lastName" required>
                                    </div>
                                </div>
                            </div> -->
                            <div class="mb-3">
                                <label for="registerNumber" class="form-label mb-0">Mobile Number</label>
                                <input type="text" name="mobileNumber" maxlength="11" class="form-control" id="mobileNumber" aria-describedby="numberHelp" required>
                                <div id="numberHelp" class="form-text">Mobile no. format 09XXXXXXXXX</div>
                            </div>
                          
                                <input type="hidden"  name="hotelId" class="form-control" id="registerEmail" value="{{ $hotelId }}"aria-describedby="email" required>
                         
                            <!-- <div class="mb-3">
                                <label for="registerEmail" class="form-label mb-0">Email address</label>
                                <input type="email" class="form-control" id="registerEmail" aria-describedby="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="registerPassword" class="form-label mb-0">Password</label>
                                <input type="password" class="form-control" id="registerPassword" aria-describedby="passwordHelp" required>
                                <div id="passwordHelp" class="form-text">
                                    Your password must be 8-20 characters long, contain letters and numbers, and must not contain spaces, special characters, or emoji.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="registerPasswordConfirm" class="form-label mb-0">Confirm Password</label>
                                <input type="password" class="form-control" id="registerPasswordConfirm" required>
                            </div> -->
                            <div class="mb-2 form-check">
                                <input type="checkbox" class="form-check-input" id="emailUpdate">
                                <label class="form-check-label" for="emailUpdate">
                                    Sign me up for email updates from OOZ Deals
                                </label>
                            </div>
                            <div class="mb-4 mb-lg-5 form-check">
                                <input type="checkbox" class="form-check-input" id="privacyNotice" required>
                                <label class="form-check-label" for="privacyNotice">
                                    I agree to the <a href="">Terms of Use</a> and <a href="">Privacy Notice</a>
                                </label>
                            </div>
                            
                            <button type="submit"  class="btn btn-primary w-100">Sign up</button>

                            <div class="text-center">
                                <a href="#" class="text-decoration-none text-center" data-bs-toggle='modal' data-bs-target='#loginModal'><small>Don't have an account yet?</small></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection