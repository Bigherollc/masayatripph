<form action="/profile/update/{{ Crypt::encryptString($profile['id']) }}" method="POST" id="formProfile">
    @csrf
    <div class="row ">
        <div class="col-12">
            <div class="px-5 rounded">
                <div class="fs-3  text-dark">
                    {{ __('messages.personal_account_info') }}
                </div>
                <p style="max-width: 40rem">{{ __('messages.keep_us_posted') }}</p>

                <div class="card-body">
                    <div class="row ">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="firstName">{{ __('messages.first_name') }}</label>
                                <input type="text" name="firstName" class="form-control" id="firstName" placeholder="{{ __('messages.first_name') }}" value="{{ $profile['firstName'] }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="lastName">{{ __('messages.last_name') }}</label>
                                <input type="text" name="lastName" class="form-control" id="lastName" placeholder="{{ __('messages.last_name') }}" value="{{ $profile['lastName'] }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="city">{{ __('messages.city') }}</label>
                                <input type="text" name="city" class="form-control" id="city" placeholder="{{ __('messages.city') }}" value="{{ count($profile['customer']) ?$profile['customer'][0]['city'] : '' }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="country">{{ __('messages.country') }}</label>
                                <input type="text" name="country" class="form-control" id="country" placeholder="{{ __('messages.country') }}" value="{{ count($profile['customer']) ? $profile['customer'][0]['country'] : '' }}" required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="birthday">{{ __('messages.birthday') }}</label>
                                <input type="date" name="birthday" class="form-control" id="birthday" placeholder="{{ __('messages.birthday') }}" value="{{ count($profile['customer']) ? $profile['customer'][0]['birthday'] : '' }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="passport">{{ __('messages.passport') }}</label>
                                <input type="text" name="passport" class="form-control" id="passport" placeholder="{{ __('messages.passport_number') }}" value="{{ count($profile['customer']) ? $profile['customer'][0]['passport'] : '' }}">
                            </div>
                            <div class="form-group mb-3">
                                <label for="mobileNumber">{{ __('messages.mobile_number') }}</label>
                                <input type="text" name="mobileNumber" class="form-control" id="mobileNumber" placeholder="{{ __('messages.mobile_number_placeholder') }}" value="{{ $profile['mobileNumber'] }}"
                                    required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">{{ __('messages.email_address') }}</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="{{ __('messages.email_address') }}" value="{{ $profile['email'] }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 float-end">
                        <button type="submit" class="nir-btn w-100" id="btnUpdateProfile">{{ __('messages.update_profile') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
{{-- </div> --}}
