@php
$password_checks = [
    'At least 1 number (0-9)',
    'At least 1 uppercase letter (A-Z)',
    'Between 8-20 characters',
    'Allowed symbols: !#$^*',
]
 @endphp

<div>
    <p class="tw-text-3xl mb-2">Create your password</p>
    <p>Your account security is important to us. Please create a secure password that meets the below criteria.</p>
    <div class="mt-4">
        <div class="row">
            <div class="mb-3 col-md-12">
                <x-form.passwordinput wire:model="password"  placeholder="Password" name="password"/>
            </div>
            <div class="mb-3 col-md-12">
                @foreach($password_checks as $check)
                    <div class="tw-flex tw-items-start">
                        <i class="fa fa-check tw-text-[#f614cd]"></i>
                        <div class="tw-ml-2">
                            <p>
                                {{$check}}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mb-3 col-md-12">
                <div class="tw-flex tw-items-start">
                    <input wire:model="agree" class="tw-mt-1 mr-2" type="checkbox">
                    <div class="tw-ml-2">
                        <p>
                            <span class="mpos_richtext">I agree to the <a href="#" target="_blank" class="mpo_content-link tw-text-[#f614cd]" rel="noopener noreferrer"><span role="text">Terms and Conditions<span class="sr-only">Open in new Window</span><i class="mpo_link-icon mpo_link-icon--new-window" aria-hidden="true"></i></span></a> and understand that Cathay may use my personal data in line with the stated <a href="#" target="_blank" class="mpo_content-link tw-text-[#f614cd]" rel="noopener noreferrer"><span role="text">Privacy Notice<span class="sr-only">Open in new Window</span><i class="mpo_link-icon mpo_link-icon--new-window" aria-hidden="true"></i></span></a> and may contact me to service my account.</span>
                        </p>
                    </div>
                </div>
                @error('agree')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="mb-3 mt-2">
            <button type="button"
                    wire:loading.attr="disabled"
                    wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                    wire:click="step(5)"
               class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                {{config('app.enable_otp') ? 'Verify mobile number' : 'Complete sign up'}}
            </button>
        </div>
    </div>
</div>
