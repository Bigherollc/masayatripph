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
            Personal and account information
        </div>
        <p style="max-width: 40rem">Keep us posted by managing your profile here.</p>
    </div>
    @if (!count(auth()->user()->membership_plan))
        <div class="col-6 mb-8">
            <div class="col-md-6">
                <button wire:confirm="Are you sure you want to upgrade to member?" wire:click="updateMembership"
                    class="nir-btn w-100" id="btnUpdateMembership">Upgrade to Member</button>
            </div>
        </div>
    @endif

    <div class="col-md-12 pb-2">
        <x-form.toggleinput name="otp" label="OTP Auth" wire:model.live="otp" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput wire:model.live="firstName" name="firstName" label="First Name"
            placeholder="Enter first name" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="lastName" label="Last Name" placeholder="Enter last name" />
    </div>

    <div class="col-md-6 pb-2">
        <label class="form-label">Birthday</label>
        <input type="text" class="form-control" value="{{ date('d-m-Y', strtotime($birthday)) }}" readonly>
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="passport" label="Passport Number" placeholder="Enter passport number" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="email" label="Email Address" placeholder="Enter email address" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="mobileNumber" label="Mobile Number" placeholder="Enter mobile number" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.textinput name="city" label="City" placeholder="Enter city" />
    </div>

    <div class="col-md-6 pb-2">
        <x-form.selectinput :options="$countries" :selected="$country" name="country" label="Country"
            placeholder="Select country" />
    </div>

    <div class="col mt-4">
        <div class="col-md-4 float-end">
            <button wire:click="submit" class="nir-btn w-100" id="btnUpdateProfile">Update Profile</button>
        </div>
    </div>

</div>
