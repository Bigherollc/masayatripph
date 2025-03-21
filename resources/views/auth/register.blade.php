@extends('customer.components.layout')
@section('title', 'Masaya Trip - Register')
@inject('masaya', 'App\Services\MasayaServices')
@section('content')

    <!-- Log In page -->
    <div class="container py-14 px-4">
        <div class="mx-7">

            <div class=" px-4">
                <div class="d-flex flex-column justify-content-center align-items-center mb-5">
                    <div class="fs-3 fw-bold text-center text-dark">Register</div>
                    <p>Sign up to book all your services.</p>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-light btn-md d-flex align-items-center shadow-sm border rounded-pill px-3 py-1" onclick="window.location.href='{{ route('auth.social.redirect', ['social' => 'google']) }}'">
                            <img src="https://img.icons8.com/color/24/000000/google-logo.png" alt="Google Logo" class="me-2">
                            <span class="">Register using Google</span>
                        </button>
                    </div>
                </div>
                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Registration Error' && session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5 pt-2 pb-2 theme rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger mb-5 pb-2 pt-2 px-2 rounded" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon"></i>
                            <small class="font-weight-bold mb-2">{{ $masaya->translate("Can't submit, please check the following error(s) first:") }}</small><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> <small class="text-danger">- {{ $error[0] }}</small></li><br>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
                {{-- ENDS HERE --}}
                <form action="/me/register" method="POST" id="signUp">
                    @csrf
                    <div class="row g-3">

                        {{-- First Name --}}
                        <div class="col-md-6 px-2">
                            <div class=" form-group">
                                <label for="firstName" class="mb-0 text-dark" style="font-size: 14px;">First
                                    Name <b class="text-danger">*</b></label>
                                <input type="text" name="firstName" class="form-control customInput" id="firstName" placeholder="First Name" value="{{ old('firstName') }}" required>
                            </div>
                            @error('firstName')
                            <small class="text-red-500">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 px-2">
                            {{-- Last Name --}}
                            <div class="form-group">
                                <label for="lastName" class="mb-0 text-dark" style="font-size: 14px;">Last
                                    Name <b class="text-danger">*</b></label>
                                <input type="text" name="lastName" class="form-control customInput" id="lastName" placeholder="Last Name" value="{{ old('lastName') }}" required>
                                @error('lastName')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-12 px-2">
                            {{-- Email --}}
                            <div class="form-group">
                                <label for="email" class="mb-0 text-dark" style="font-size: 14px;">Email
                                    Address <b class="text-danger">*</b></label>
                                <input type="email" name="email" class="form-control customInput" id="emailRegister" placeholder="Email Address" value="{{ old('email') }}" required>
                                @error('email')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>
                        <div class="col-md-6 px-2">
                            {{-- Password --}}
                            <div class="form-group">
                                <label for="password" class="mb-0 text-dark" style="font-size: 14px;">Password <b class="text-danger">*</b></label>
                                <input type="password" name="password" class="form-control customInput" id="passwordRegister" placeholder="Password" value="{{ old('password') }}">
                                @error('password')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            {{-- Re-enter Password --}}
                            <div class="form-group">
                                <label for="password_confirmation" class="mb-0 text-dark" style="font-size: 14px;">Re-enter Password <b class="text-danger">*</b></label>
                                <input type="password" name="password_confirmation" class="form-control customInput" id="password_confirmation" placeholder="Re-enter Password"
                                       value="{{ old('password_confirmation') }}">
                                @error('password_confirmation')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            {{-- Mobile --}}
                            <div class="form-group d-flex flex-column">
                                <label for="mobileNumber" class="mb-0 text-dark" style="font-size: 14px;">Mobile
                                    No. <b class="text-danger">*</b></label>
                                <input type="hidden" id="countryCode" name="countryCode" value="+63">
                                <input type="hidden" id="code" name="code" value="ph">
                                <input type="text" name="mobileNumber" class="form-control customInput" id="mobileNumber" placeholder="Mobile No." value="{{ old('mobileNumber') }}" required>
                                @error('mobileNumber')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            {{-- Birthday --}}
                            <div class="form-group">
                                <label for="birthday" class="mb-0 text-dark" style="font-size: 14px;">Birthday
                                    <b class="text-danger">*</b></label>
                                <input type="date" name="birthday" class="form-control customInput" id="birthday" placeholder="Birthday" value="{{ old('birthday') }}" required>
                                @error('birthday')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 px-2">
                            {{-- City --}}
                            <div class="form-group">
                                <label for="city" class="mb-0 text-dark" style="font-size: 14px;">City
                                    <b class="text-danger">*</b></label>
                                <input type="text" name="city" class="form-control customInput" id="city" placeholder="City" value="{{ old('city') }}" required>
                                @error('city')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 px-2">
                            {{-- Country --}}
                            <div class="form-group">
                                <label for="country" class="mb-0 text-dark" style="font-size: 14px;">Country <b class="text-danger">*</b></label>
                                <input type="text" list="ccountries" name="country" id="country" class="form-control customInput" id="country" placeholder="Country" value="{{ old('country') }}"
                                       required>
                                <datalist id="ccountries">
                                    @foreach ($masaya->countries() as $country)
                                        <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                                    @endforeach
                                </datalist>
                                @error('country')
                                <small class="text-red-500">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6 px-2 pt-4">
                            <div class="form-group mb-2 d-flex">
                                <input type="checkbox" class="custom-control-input" id="tncRegister" name="tnc" required>
                                <label class="custom-control-label mb-0 ms-1 lh-1" for="tnc" style="font-size: 14px;">I have read and
                                    accept the
                                    <a href="/terms-and-conditions" target="_blank" class="theme">Terms</a>
                                    and <a href="/privacy-policy" target="_blank" class="theme">Privacy Policy</a>?</label>
                            </div>
                            <small id="tncRegisterError" hidden style="color: red">You must agree to the terms and privacy policy to register.</small>
                        </div>
                        <div class="col-12 mt-5">
                            <div class="comment-btn mb-2 pb-2 border-b">
                                <button type="submit" class="nir-btn " >Register</button>
                            </div>
                        </div>
                    </div>


                </form>
            </div>

        </div>
    </div>
    <!--end container-->
    <!-- End Log In page -->
@endsection

@section('customPageCSS')
    <style>
        .text-red-500{
            color: red;
        }
    </style>
@endsection






