@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | Template OTP')


@section('customPageHeaderJS')

@endsection

@section('customPageCSS')

@endsection

@section('customBodyClass')
    body-bg
@endsection


@section('content')
    @include('regularUser/components.templateNavigation')

    <div class="container-fluid px-0 pt-md-4" style="margin-top:90px; min-height:70vh;">
        <div class="container-xl mx-auto mt-5 pt-5">
            {{-- OTP Page --}}
            <div class="h-100 w-100 d-block position-relative mx-auto mb-5 pb-3">
                <div class="card card-browse-OTP mx-auto rounded-4 shadow-sm">
                    <div class="card-body py-5 px-4">
                        <h2 class="modal-title fw-bold" id="">Enter Code</h2>
                        <p class="text-muted lh-sm mb-0" style="font-size:0.9em;">A verification code has been sent to</p>
                        <p class="lh-sm fw-medium" style="font-size:0.9em;">{{ session('mobileNumber') }}</p>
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
                                <div class="input-group input-search-group border-0 shadow-sm mb-0">
                                    {{-- <input type="text" id="" class="form-control border-0 search-input ps-2 p-0 bg-transparent" value="+63" disabled readonly style="max-width:40px !important;"> --}}
                                    <input type="number" id="otp" name="otp"  class="form-control border-0 search-input ps-2 p-0" placeholder="Enter verification code">
                                    <span class="input-group-text bg-transparent border-0 text-body-secondary"><i class="bi bi-phone"></i></span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2">LOGIN</button>
                        </form>
                        <a href="javascript:void(0);" >
                            <p class="text-decoration-underline text-muted text-center mt-2 mx-auto" style="font-size:0.8em;">RESEND SMS</p>
                        </a>
                        <p class="text-muted lh-sm mt-4 mb-0" style="font-size:0.75em;">By signing up or logging in, you acknowledge and agree to VMS's and 
                            <a href="javascript:void(0);" class="text-decoration-underline text-muted">General Term of Use</a> and 
                            <a href="javascript:void(0);" class="text-decoration-underline text-muted">Privacy Policy</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('regularUser/components.templateFooter')
@endsection


@section('customPageJS')
    <script>
        $(document).ready(function(){
            $('#nav-icon, #nav-icon-overlay').click(function(){
                if ($('#nav-icon-overlay').hasClass('.open') == 1) {
                    $('#nav-icon-overlay').toggleClass('open');
                }else{}
                $('#nav-icon').toggleClass('open');
                $('.menu-overlay').toggleClass('d-none');
            });
        });
    </script>
@endsection

