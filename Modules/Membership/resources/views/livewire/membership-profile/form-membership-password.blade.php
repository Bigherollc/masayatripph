@inject('masaya', 'App\Services\MasayaServices')
@section('customPageCSS')
    <style>
        .form-control:focus {
            border-color: rgba(246, 20, 205, 0.44) !important;
            box-shadow: none;
        }

        .alert.alert-success {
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

    <div class="col-12 mb-8">
        <div class="fs-5  text-dark">
            {{ $masaya->translate('Change Password', 'auth') }}
        </div>
        <p style="max-width: 40rem">
            {{ $masaya->translate("For your security, it's recommended to change your password regularly. Update your password now to ensure your account remains protected.", 'auth') }}
        </p>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="old_password" label="{{ $masaya->translate('Old Password', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter old password', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="password" label="{{ $masaya->translate('New Password', 'auth') }}"
            placeholder="{{ $masaya->translate('Enter new password', 'auth') }}" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="password_confirmation" label="{{ $masaya->translate('Confirm Password', 'auth') }}"
            placeholder="{{ $masaya->translate('Confirm password', 'auth') }}" />
    </div>

    <div class="col-12 mt-4">
        <div class="col-md-4 float-end">
            <button wire:click="updatePassword" class="nir-btn w-100"
                id="btnUpdateProfile">{{ $masaya->translate('Change Password', 'auth') }}</button>
        </div>
    </div>

</div>
