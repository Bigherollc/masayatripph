@extends('regularUser/layout')
@section('title', 'OOZ Deals | Register')

@section('content')
    @include('regularUser/components.login')
    @include('regularUser/components.navBarGuest')

    <div class="container-xxl my-3">
        <div class="row" style="margin-top:5%;">
            <div class="col-11 col-md-7 mx-auto px-0">
                <div class="card border-0 shadow-sm">
                   <div class="card-body mx-auto" style="max-width:500px;">
                        <div class="text-center mx-auto p-0 mb-2"  style="width:100px;">
                            <img class="img-fluid rounded-circle p-1 border border-3" src="{{asset('images/masaya-favicon.png')}}" />
                        </div>
                        <h1 class="fw-bold text-center mb-3">VMS OTP</h1>
                        <form action="otpLogin" method="POST">
                        @csrf
                        @if(Session::has('error'))
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> &nbsp;{{ Session::get('error') }}
                        </div>
                         @endif
                        @if(session('baseUrl'))
                        <input type="hidden" class="form-control mb-1" name="baseUrl" id="baseUrl" value="{{  session('baseUrl') }}">
                        @else
                        <input type="hidden" class="form-control mb-1" name="baseUrl" id="baseUrl" value="{{ $baseUrl }}">
                        @endif

                        @if(session('tid'))
                        <input type="hidden" class="form-control mb-1" name="tid" id="tid" value="{{  session('tid') }}">
                        @else
                        <input type="hidden" class="form-control mb-1" name="tid" id="tid" value="{{ $tid }}">
                        @endif

                        @if(session('mobileNumber'))
                        <input type="hidden" class="form-control mb-1" name="mobileNumber" id="mobileNumber" value="{{  session('mobileNumber') }}">
                        @else
                        <input type="hidden" class="form-control mb-1" name="mobileNumber" id="mobileNumber" value="{{ $mobileNumber }}">
                        @endif

                        <div class="mb-3">
                                <input type="text" class="form-control mb-3 col-md-8 mx-auto text-center" name="otp" id="otp" aria-describedby="otp" placeholder="One Time PIN (OTP)" onfocus="this.placeholder = ''" onblur="this.placeholder = 'One Time PIN (OTP)'" required>
                                <button type="submit" class="btn col-md-8 font-weight-bold btn-success w-100 txt">Submit</button>
                        </div>
                        <div class="form-group text-center">
                            <h6 class="font-weight-bold mb-4 text-black">A One Time Pin (OTP) will be sent to your mobile number. Please enter the <br> 6-digit code below then click submit. If you did not receive the OTP, please click RESEND OTP button. Note that the code expires in 5 minutes.<br>
                               The One Time Pin will expire after 5 minutes. 
                            </h6>
                        </div>
                     
                </form>
                <form action="/regularUser/login" method="POST">
                    @csrf
                     @if(session('mobileNumber'))
                        <input type="hidden" class="form-control mb-1" name="mobileNumber" id="username" value="{{  session('mobileNumber') }}">
                        @else
                        <input type="hidden" class="form-control mb-1" name="mobileNumber" id="username" value="{{ $mobileNumber }}">
                        @endif


                <div class=" d-block mt-2">
                    <div>
                        <button type="submit" class="btn btn-warning col-md-8 font-weight-bold w-100 txt">Resend OTP</button>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection