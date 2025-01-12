<div>
    <p class="tw-text-3xl mb-2">Enter your verification code</p>
    <p>
        We've sent a sms one-time verification code to {{$code.ltrim($phone,"0")}}.
    </p>
    <div class="mt-4">
        <div class="row">
            <div class="mb-3 col-md-12 tw-flex tw-justify-content-between tw-gap-4">
{{--                @foreach([0,1,2,3,4,5] as $index)--}}
{{--                    <div class="">--}}
{{--                        <input wire:model.lazy="otp.{{ $index }}" type="text"--}}
{{--                               class="text-center tw-text-xl tw-border-b-2 tw-rounded-none">--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--                @error('otp')--}}
{{--                    <small class="text-danger">{{ $message }}</small>--}}
{{--                @enderror--}}
            </div>
{{--            <div class="mb-3 col-md-12">--}}
{{--                <span>Code can be resent in (03:12)</span>--}}
{{--            </div>--}}
            <div class="mb-3">
                <a href="#" class="tw-text-[#f614cd]">
                    I didn't receive a code
                </a>
            </div>
        </div>
        <div class="mb-3 mt-2">
            <button type="button"
                    wire:loading.attr="disabled"
                    wire:loading.class="tw-bg-[#f614cd]/50 tw-cursor-not-allowed"
                    wire:click="completeSighUp"
                    class="tw-bg-[#f614cd] tw-text-white hover:tw-underline hover:tw-text-white tw-px-16 tw-py-5 ">
                Complete sign up
            </button>
        </div>
    </div>
</div>
