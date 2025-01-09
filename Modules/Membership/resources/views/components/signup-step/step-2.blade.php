<div>
    <p class="tw-text-3xl mb-2">Enter your information</p>
    <p>We'll save your details so you can speed through online bookings and purchases. Please enter your name in English as it appears on your passport.</p>
    <div class="mt-4">
        <div class="mb-3">
            <x-form.selectinput :options="$titles" wire:model="title" placeholder="Title" name="title"/>
        </div>
        <div class="mb-3">
            <x-form.textinput wire:model="last_name" placeholder="Family Name" name="last_name"/>
        </div>
        <div class="mb-3">
            <x-form.textinput wire:model="first_name" placeholder="Given Name" name="first_name"/>
        </div>
        <div class="mb-3 tw-bg-gray-100 tw-p-3 tw-border-l-2 tw-border-gray-400 tw-flex">
            <div class="tw-pr-2">
                <i class="fa fa-exclamation-circle"></i>
            </div>
            <small>It's crucial to provide an accurate date of birth, as it is used for account authentication,
                flight bookings, Asia Miles earnings and award redemptions.</small>
        </div>
        <div class="mb-3">
            <x-form.dateinput wire:model="birthday" placeholder="Date of Birth" name="birthday"/>
        </div>
        <div class="mb-3 mt-6">
            <button type="button"
                    wire:loading.attr="disabled"
                    wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                    wire:click="step(3)" class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                Continue
            </button>
        </div>
    </div>
</div>
