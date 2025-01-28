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
            Personal and account information
        </div>
        <p style="max-width: 40rem">Keep us posted by managing your profile here.</p>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput wire:model.live="firstName" name="firstName" label="First Name" placeholder="Enter first name"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="lastName" label="Last Name" placeholder="Enter last name"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.dateinput name="birthdate" label="Birthday" placeholder="Enter birthday"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="passport" label="Passport Number" placeholder="Enter passport number"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="email" label="Email Address" placeholder="Enter email address"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="mobileNumber" label="Mobile Number" placeholder="Enter mobile number"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="city" label="City" placeholder="Enter city"/>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="country" label="Country" placeholder="Enter country"/>
    </div>




    <div class="col mt-4">
        <div class="col-md-4 float-end">
            <button type="submit" class="nir-btn w-100" id="btnUpdateProfile">Update Profile</button>
        </div>
    </div>

</div>
