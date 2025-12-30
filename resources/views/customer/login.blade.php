@inject('masaya', 'App\Services\MasayaServices')

<style>
    .customInput:focus {
        border: 1px solid #F614CD !important;
        outline: none;
    }

    .iti__country-list {
        display: flex;
        flex-direction: column;
        width: 280px;
        max-height: 500px;
        overflow-y: auto;
        font-size: 12px;
    }

    .iti__country-list .iti__country {
        display: flex;
        align-items: center;
        padding: 8px 10px;
    }

    .iti__country-list .iti__country:hover {
        background-color: #f1f1f1;
    }
</style>

@push('css')
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/tl_PH/sdk.js#xfbml=1&version=v22.0&appId=1047230347222219"></script>
@endpush

@php
    use Modules\GeneralSetting\Models\SocialLogin;

    // Fetch social login providers
    $socialLogins = SocialLogin::where('status', 1)->get();
@endphp
{{-- Register --}}
<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <div class="d-flex flex-column justify-content-center align-items-center mb-5">
                    <div class="fs-3 fw-bold text-center text-dark">{{ __('messages.register') }}</div>
                    <p>{{ __('messages.sign_up_to_book') }}</p>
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
                <form action="/me/register" method="POST" id="formRegister">
                    @csrf


                    <div class="row g-3">
                        {{-- First Name --}}
                        <div class="col-md-6 px-2">
                            <div class=" form-group">
                                <label for="firstName" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.first_name') }}
                                    <b class="text-danger">*</b></label>
                                <input type="text" name="firstName" class="form-control customInput" id="firstName" placeholder="{{ __('messages.first_name') }}" value="{{ old('firstName') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 px-2">
                            {{-- Last Name --}}
                            <div class="form-group">
                                <label for="lastName" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.last_name') }}
                                    <b class="text-danger">*</b></label>
                                <input type="text" name="lastName" class="form-control customInput" id="lastName" placeholder="{{ __('messages.last_name') }}" value="{{ old('lastName') }}" required>
                            </div>
                        </div>
                        <div class="col-12 px-2">
                            {{-- Birthday --}}
                            <div class="form-group">
                                <label for="birthday" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.birthday') }}
                                    <b class="text-danger">*</b></label>
                                <input type="date" name="birthday" class="form-control customInput" id="birthday" placeholder="{{ __('messages.birthday') }}" value="{{ old('birthday') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- City --}}
                            <div class="form-group">
                                <label for="city" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.city') }}
                                    <b class="text-danger">*</b></label>
                                <input type="text" name="city" class="form-control customInput" id="city" placeholder="{{ __('messages.city') }}" value="{{ old('city') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- Country --}}
                            <div class="form-group">
                                <label for="country" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.country') }} <b class="text-danger">*</b></label>
                                <input type="text" list="ccountries" name="country" id="country" class="form-control customInput" id="country" placeholder="{{ __('messages.country') }}" value="{{ old('country') }}"
                                    required>
                                <datalist id="ccountries">
                                    @foreach ($masaya->countries() as $country)
                                        <option value="{{ $country['name'] }}">{{ $country['name'] }}</option>
                                    @endforeach
                                </datalist>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- Email --}}
                            <div class="form-group">
                                <label for="email" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.email_address') }}
                                    <b class="text-danger">*</b></label>
                                <input type="email" name="email" class="form-control customInput" id="emailRegister" placeholder="{{ __('messages.email_address') }}" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- Mobile --}}
                            <div class="form-group d-flex flex-column">
                                <label for="mobileNumber" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.mobile_no') }}
                                    <b class="text-danger">*</b></label>
                                <input type="hidden" id="countryCode" name="countryCode" value="+63">
                                <input type="hidden" id="code" name="code" value="ph">
                                <input type="text" name="mobileNumber" class="form-control customInput" id="mobileNumber" placeholder="{{ __('messages.mobile_no') }}" value="{{ old('mobileNumber') }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- Password --}}
                            <div class="form-group">
                                <label for="password" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.password') }} <b class="text-danger">*</b></label>
                                <input type="password" name="password" class="form-control customInput" id="passwordRegister" placeholder="{{ __('messages.password') }}" value="{{ old('password') }}">
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- Re-enter Password --}}
                            <div class="form-group">
                                <label for="password_confirmation" class="mb-0 text-dark" style="font-size: 14px;">{{ __('messages.reenter_password') }} <b class="text-danger">*</b></label>
                                <input type="password" name="password_confirmation" class="form-control customInput" id="password_confirmation" placeholder="{{ __('messages.reenter_password') }}"
                                    value="{{ old('password_confirmation') }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-2 d-flex">
                                <input type="checkbox" class="custom-control-input" id="tncRegister" name="tnc" required>
                                <label class="custom-control-label mb-0 ms-1 lh-1" for="tnc" style="font-size: 14px;">{{ __('messages.read_accept_terms') }}
                                    <a href="/terms-and-conditions" target="_blank" class="theme">{{ __('messages.terms') }}</a>
                                    {{ __('messages.and') }} <a href="/privacy-policy" target="_blank" class="theme">{{ __('messages.privacy_policy') }}</a>?</label>
                            </div>
                            <small id="tncRegisterError" hidden style="color: red">{{ __('messages.tnc_required') }}</small>
                        </div>
                        <div class="col-12 mt-5">
                            <div class="comment-btn mb-2 pb-2 text-center border-b">
                                <button type="submit" class="nir-btn w-100" onclick="submitRegister()">{{ __('messages.register') }}</button>
                            </div>
                        </div>
                    </div>


                </form>
            </div>

        </div>
    </div>
</div>
{{-- Login --}}
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="d-flex justify-content-end p-3 ">


                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4">
                <div class="d-flex flex-column justify-content-center align-items-center mb-5">
                    <div class="fs-3 fw-bold text-center text-dark">{{ __('messages.login') }}</div>
                    <p>{{ __('messages.dont_have_account') }}
                        <a href="/register" class="theme fw-bold">{{ __('messages.sign_up_now') }}</a>
                    </p>
                    
                    
                    @foreach($socialLogins as $login)
                        <div class="d-flex align-items-center">
                            @if($login->status && $login->provider === 'google')
                                <a class="btn btn-light btn-md d-flex align-items-center shadow-sm border rounded-pill px-3 py-1" href="{{ route('auth.social.redirect', ['social' => 'google']) }}">
                                    <img src="https://img.icons8.com/color/24/000000/google-logo.png" alt="Google Logo" class="me-2">
                                    <span class="">{{ __('messages.sign_in_google') }}</span>
                                </a>
                            @endif
                            @if($login->status && $login->provider === 'facebook')
                                <a href="{{ route('auth.social.redirect', ['social' => 'facebook']) }}" class="btn btn-primary btn-md d-flex align-items-center rounded-pill px-3 py-1 tw-bg-blue">
                                    <img src="https://img.icons8.com/color/24/000000/facebook.png" alt="Facebook Logo" class="me-2" style="">
                                    <span class="tw-text-white">{{ __('messages.login_facebook') }}</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error' && session('response')['message'] != 'Registration Error')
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

                @error('login')
                    <div class="alert alert-danger show py-2 px-4 rounded" role="alert">
                        {{ $message }}
                    </div>
                @enderror
                
                {{-- ENDS HERE --}}
                <form action="/me/login" method="POST" id="formLogin">
                    @csrf
                    <!-- Store current URL for redirect after login -->
                    <input type="hidden" name="intended_url" value="{{ url()->full() }}">
                    
                    <div class="form-group mb-2">
                        <label for="email" class="text-dark mb-0"> {{ __('messages.email_label') }}</label>
                        <input type="email" name="email" class="form-control customInput" id="emailLogin" placeholder="{{ __('messages.email_address') }}"
                            value="{{ old('email') }}" required>

                    </div>
                    <div class="form-group mb-2">
                        <label for="password" class="text-dark mb-0">{{ __('messages.password') }}</label>
                        <input type="password" name="password" class="form-control customInput" id="passwordLogin" placeholder="{{ __('messages.password') }}"
                            value="{{ old('password') }}" required>
                    </div>
                    <div class="form-group mb-2">
                        <input type="checkbox" class="custom-control-input" id="exampleCheck">
                        <label class="custom-control-label mb-0" for="exampleCheck1">{{ __('messages.remember_me') }}</label>
                    </div>
                    <div class="comment-btn text-center mt-5">
                        <button type="submit" class="nir-btn w-100" onclick="submitLogin()">{{ __('messages.login') }}</button>
                    </div>
                    <div class="d-flex justify-content-center mt-2 pb-5">
                        <a href="#" style="font-size:14px" id="forgotPassword">{{ __('messages.forgot_password') }}
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>


<script>
    // Set the intended URL field to the current page when the login modal is opened
    document.addEventListener('DOMContentLoaded', function() {
        const loginModal = document.getElementById('loginModal');
        if (loginModal) {
            loginModal.addEventListener('show.bs.modal', function () {
                const intendedUrlField = document.querySelector('input[name="intended_url"]');
                if (intendedUrlField) {
                    intendedUrlField.value = window.location.href;
                }
            });
        }
    });

    // function submitRegister() {

    //     var tnc = document.getElementById('tncRegister').checked
    //     if (!tnc) {
    //         $('#tncRegisterError').attr('hidden', false)
    //     } else {
    //         $('#tncRegisterError').attr('hidden', true)
    //         document.getElementById('formRegister').submit()
    //     }
    // }
    function submitRegister() {

        console.log(document.getElementById('signUp'))



        // var firstName = document.getElementById('firstName').value.trim();
        // var lastName = document.getElementById('lastName').value.trim();
        // var birthday = document.getElementById('birthday').value.trim();
        // var city = document.getElementById('city').value.trim();
        // var country = document.getElementById('country').value.trim();
        // var email = document.getElementById('emailRegister').value.trim();
        // var mobileNumber = document.getElementById('mobileNumber').value.trim();
        // var password = document.getElementById('passwordRegister').value.trim();
        // var passwordConfirmation = document.getElementById('password_confirmation').value.trim();
        // var tnc = document.getElementById('tncRegister').checked;
        //
        // if (!firstName || !lastName || !birthday || !city || !country || !email || !mobileNumber || !password || !passwordConfirmation) {
        //
        //     return false;
        // }

        document.getElementById('signUp').submit();

        // if (!tnc) {
        //     $('#tncRegisterError').attr('hidden', false);
        //     return false;
        // } else {
        //     $('#tncRegisterError').attr('hidden', true);
        // }


        // if (password !== passwordConfirmation) {
        //     return false;
        // }

    }


    function submitLogin() {
        var email = document.getElementById('emailLogin').value.trim();
        var password = document.getElementById('passwordLogin').value.trim();

        // var emailPattern = /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

        if (email === "" || password === "") {
            return false;
        }
        // if (!emailPattern.test(email)) {
        //     return false;
        // }
        document.getElementById('formLogin').submit();
    }
</script>
@error('login')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
            backdrop: 'static',
            keyboard: false
        });
        loginModal.show();
    });
</script>
@enderror

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>


<script>
    // Initialize the plugin
    var input = document.querySelector("#mobileNumber");
    var iti = window.intlTelInput(input, {
        initialCountry: "auto",
        separateDialCode: true,
        geoIpLookup: function(callback) {
            fetch('https://ipinfo.io?token=57cb2c4f8d2e69', {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then((resp) => resp.json())
                .then((resp) => callback(resp.country))
                .catch(() => callback('PH'));
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    // Remove country names with parentheses
    input.addEventListener('open:countrydropdown', function() {
        const countryListItems = document.querySelectorAll(
            '.iti__country-list .iti__country');

        countryListItems.forEach(function(item) {
            const countryName = item.querySelector('.iti__country-name')
                .textContent;
            if (countryName.includes('(') && countryName.includes(')')) {
                item.remove(); // Remove the country from the dropdown list
            }
        });
    });
    var area = document.getElementsByClassName('iti__flag-container')
    area[0].addEventListener('click', function() {
        var areaCode = document.getElementsByClassName('iti__selected-dial-code')
        $('#countryCode').val(areaCode[0].textContent)

        var country = document.querySelector('.iti__active').getAttribute('data-country-code')
        $('#code').val(country)
    })
</script>
