@extends('regularUser/layoutTemplate')
@section('title', 'Diamond Hotel Manila | Template Signup')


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
                        <h2 class="modal-title fw-bold" id="">Be a member</h2>
                        <p class="text-muted lh-sm mb-0" style="font-size:0.9em;">Get a VMS account and find your joy - wherever you are or wherever you're going</p>
                        <form>
                            <div class="mb-3 pt-2">
                                <div class="form-floating my-2">
                                    <input type="text" class="form-control" id="floatingInputMobileNo" placeholder="" value="+639170000000">
                                    <label for="floatingInputMobileNo">Mobile no.</label>
                                </div>
                                {{-- <div class="form-floating my-2">
                                    <input type="email" class="form-control" id="floatingInputEmail" placeholder="">
                                    <label for="floatingInputEmail">Email address</label>
                                </div>
                                <div class="form-floating my-2">
                                    <input type="text" class="form-control" id="floatingInputFN" placeholder="">
                                    <label for="floatingInputFN">First name</label>
                                </div>
                                <div class="form-floating my-2">
                                    <input type="text" class="form-control" id="floatingInputLN" placeholder="">
                                    <label for="floatingInputLN">Last name</label>
                                </div>

                                <div class="form-floating my-2">
                                    <input type="date" class="form-control" id="floatingInputMobileNo" placeholder="" >
                                    <label for="floatingInputMobileNo">Birthdate</label>
                                </div>
                                <div class="form-floating">
                                    <select class="form-select" id="floatingCountry" >
                                      <option selected>select country</option>
                                      <option value="1">Philippines</option>
                                      <option value="2">Singapore</option>
                                      <option value="3">Japan</option>
                                    </select>
                                    <label for="floatingCountry">Country</label>
                                </div>
                                <div class="form-floating my-2">
                                    <input type="text" class="form-control" id="floatingInputCity" placeholder="" >
                                    <label for="floatingInputCity">City</label>
                                </div>
                                <div class="form-floating my-2">
                                    <input type="password" class="form-control" id="floatingInputPassword" placeholder="">
                                    <label for="floatingInputPassword">Password</label>
                                </div>
                                <div class="form-floating my-2">
                                    <input type="password" class="form-control" id="floatingInputPasswordConfirm" placeholder="">
                                    <label for="floatingInputPasswordConfirm">Retype password</label>
                                </div> --}}
                            </div>
                            <button type="submit" class="btn btn-search w-100 text-white fw-bold mt-2">REGISTER</button>
                        </form>
                        <a href="javascript:void(0);" >
                            <p class=" text-muted text-center mt-2 mx-auto" style="font-size:0.8em;">Already a member? <span class="text-decoration-underline">Login here</span></p>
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

