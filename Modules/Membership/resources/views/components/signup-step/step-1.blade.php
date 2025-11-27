<div>
    <p class="tw-text-3xl mb-2">Enter your mobile phone number</p>
    <p>This mobile phone number will be used as your sign-in ID.</p>
    <p>
        * If you were already an Asia Miles/Marco Polo Club member, simply  <button class="tw-text-[#f614cd]"  data-bs-toggle="modal" data-bs-target="#loginModal">
            sign in
        </button>
        in to unlock a world
        of Masaya member benefits and rewards.
    </p>
    <div class="mt-4">
        <div class="row">
            <div class="mb-3 col-md-3">
                <x-form.phonecodeinput :options="$countries" wire:model="code" placeholder="" name="code"/>
            </div>
            <div class="mb-3 col-md-9">
                <x-form.textinput wire:model="phone" placeholder="Mobile Number" name="phone"/>
            </div>
        </div>
        <div class="mb-3">
            <a href="#" class="tw-text-[#f614cd]">
                I don't have a mobile phone number
            </a>
        </div>

        <div class="mb-3 mt-6">
            <button type="button"
                    wire:click="step(2)"
                    wire:loading.attr="disabled"
                    wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                    class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                Sign up now
            </button>
        </div>
    </div>
</div>
