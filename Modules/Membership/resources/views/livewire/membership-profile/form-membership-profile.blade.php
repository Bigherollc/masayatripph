@inject('masaya', 'App\Services\MasayaServices')
@section('customPageCSS')
    <style>
        .form-control:focus {
            border-color: rgba(246, 20, 205, 0.44) !important;
            box-shadow: none;
        }

        .alert {
            margin-bottom: 10px;
            border-radius: 0px;
            color: #033a13 !important;
            padding: 0;
        }
    </style>
@endsection

<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div style="color: #026e22 !important" class="alert alert-success alert-dismissible p-3 fade show"
                role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="col-6 mb-8">
        <div class="fs-5  text-dark">
            {{ $masaya->translate('Personal and account information', 'membership') }}
        </div>
        <p style="max-width: 40rem">
            {{ $masaya->translate('Keep us posted by managing your profile here.', 'membership') }}</p>
    </div>
    @if (!count(auth()->user()->membership_plan))
        <div class="col-6 mb-8">
            <div class="col-md-6">
                <button
                    wire:confirm="{{ $masaya->translate('Are you sure you want to upgrade to member?', 'membership') }}"
                    wire:click="updateMembership" class="nir-btn w-100"
                    id="btnUpdateMembership">{{ $masaya->translate('Upgrade to Member', 'membership') }}</button>
            </div>
        </div>
    @endif

    <div class="col-md-12 pb-2">
        <x-form.toggleinput name="otp" label="{{ $masaya->translate('OTP Auth', 'auth') }}" wire:model.live="otp" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput wire:model.live="firstName" name="firstName"
            label="{{ $masaya->translate('First Name', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter first name', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="lastName" label="{{ $masaya->translate('Last Name', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter last name', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.dateinput name="birthday" label="{{ $masaya->translate('Birthday', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter birthday', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="passport" label="{{ $masaya->translate('Passport Number', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter passport number', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="email" label="{{ $masaya->translate('Email Address', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter email address', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="mobileNumber" label="{{ $masaya->translate('Mobile Number', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter mobile number', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="city" label="{{ $masaya->translate('City', 'utility') }}"
            placeholder="{{ $masaya->translate('Enter city', 'utility') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.selectinput :options="$countries" :selected="$country" name="country"
            label="{{ $masaya->translate('Country', 'utility') }}"
            placeholder="{{ $masaya->translate('Select country', 'utility') }}" />
    </div>

    <div class="col mt-4">
        <div class="col-md-4 float-end">
            <button wire:click="submit" class="nir-btn w-100"
                id="btnUpdateProfile">{{ $masaya->translate('Update Profile', 'membership') }}</button>
        </div>
    </div>

</div>
