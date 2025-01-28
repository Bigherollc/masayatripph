<style>
    .form-control:focus {
        border-color: rgba(246, 20, 205, 0.44) !important;
        box-shadow: none;
    }
</style>

<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="col-12 mb-8">
        <div class="fs-5  text-dark">
            Change Password
        </div>
        <p style="max-width: 40rem">For your security, it's recommended to change your password regularly. Update your password now to ensure your account remains protected.</p>
    </div>

    <div class="col-md-6 pb-2">
        <input wire:model="old_password">
        <x-form.textinput  name="old_password" label="Old Password" placeholder="Enter old password"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="password" label="New Password" placeholder="Enter new password"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="password_confirmation" label="Confirm Password" placeholder="Confirm password"/>
    </div>

    <div class="col-12 mt-4">
        <div class="col-md-4 float-end">
            <button type="submit" class="nir-btn w-100" id="btnUpdateProfile">Change Password</button>
        </div>
    </div>

</div>
