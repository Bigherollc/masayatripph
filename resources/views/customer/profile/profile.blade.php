<form action="/profile/update/{{ Crypt::encryptString($profile['id']) }}" method="POST" id="formProfile">
    @csrf
    <div class="row ">
        <div class="col-12">
            <div class="px-5 rounded">
                <div class="fs-3  text-dark">
                    Personal and account information
                </div>
                <p style="max-width: 40rem">Keep us posted by managing your profile here.</p>

                <div class="card-body">
                    <div class="row ">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="firstName">{{ $masaya->translate('First Name') }}</label>
                                <input type="text" name="firstName" class="form-control" id="firstName" placeholder="First Name" value="{{ $profile['firstName'] }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="lastName">{{ $masaya->translate('Last Name') }}</label>
                                <input type="text" name="lastName" class="form-control" id="lastName" placeholder="Last Name" value="{{ $profile['lastName'] }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="city">{{ $masaya->translate('City') }}</label>
                                <input type="text" name="city" class="form-control" id="city" placeholder="City" value="{{ count($profile['customer']) ?$profile['customer'][0]['city'] : '' }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="country">{{ $masaya->translate('Country') }}</label>
                                <input type="text" name="country" class="form-control" id="country" placeholder="Country" value="{{ count($profile['customer']) ? $profile['customer'][0]['country'] : '' }}" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="birthday">{{ $masaya->translate('Birthday') }}</label>
                                <input type="date" name="birthday" class="form-control" id="birthday" placeholder="Birthday" value="{{ count($profile['customer']) ? $profile['customer'][0]['birthday'] : '' }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="passport">{{ $masaya->translate('Passport') }}</label>
                                <input type="text" name="passport" class="form-control" id="passport" placeholder="Passport Number" value="{{ count($profile['customer']) ? $profile['customer'][0]['passport'] : '' }}">
                            </div>
                            <div class="form-group mb-3">
                                <label for="mobileNumber">{{ $masaya->translate('Mobile Number') }}</label>
                                <input type="text" name="mobileNumber" class="form-control" id="mobileNumber" placeholder="Mobile No. (11 Digit Number)" value="{{ $profile['mobileNumber'] }}"
                                    required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">{{ $masaya->translate('Email Address') }}</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Email Address" value="{{ $profile['email'] }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 float-end">
                        <button type="submit" class="nir-btn w-100" id="btnUpdateProfile">{{ $masaya->translate('Update Profile') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
{{-- </div> --}}
