<div>
    <p class="tw-text-3xl mb-2">Enter your email address</p>
    <p>We'll send you important updates on your bookings and purchases, as well as Masaya news and offers.</p>
    <p>
        To use your email as your sign-in ID, visit the Profile page to verify your email after signing up.
    </p>
    <div class="mt-4">
        <div class="row">
            <div class="mb-3 col-md-12">
                <x-form.textinput wire:model="email" placeholder="Email address" name="email"/>
            </div>
            <div class="mb-3 col-md-12">
               <div class="tw-flex tw-items-start">
                   <input wire:model="subscribe" class="tw-mt-1 mr-2" type="checkbox">
                   <div class="tw-ml-2">
                       <p>
                           Yes, I’d like to receive exclusive offers, news and promotions via email
                       </p>
                       <p>
                           Your Personal Data will be processed in alignment with the
                           <a href="#" target="_blank" style="" class="mpo_content-link tw-text-[#f614cd]" rel="noopener noreferrer"><span role="text">CPA Customer Privacy Policy<span class="sr-only">Open in new Window</span><i class="mpo_link-icon mpo_link-icon--new-window tw-text-[#f614cd]" aria-hidden="true"></i></span></a>
                       </p>
                   </div>
               </div>
            </div>
        </div>

        <div class="mb-3 mt-2">
            <button type="button"
                    wire:loading.attr="disabled"
                    wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                    wire:click="step(4)"
               class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                Continue
            </button>
        </div>
    </div>
</div>
