<div class="row">
    <div class="col-md-7">
        <div class="tw-flex tw-pr-8">
            <div class="tw-flex tw-flex-col" style="height: 100%">
                @foreach([1, 2, 3, 4, 5] as $step)
                    <div
                        wire:click="step('{{$step}}')"
                        style="height: 46px"
                        class="tw-px-3 tw-py-1 tw-border-l-2 mb-2
                        @if($max >= $step)
                        tw-cursor-pointer
                        hover:tw-bg-[#f614cd]/5
                        @endif
                        @if($signup_step == $step)
                            tw-border-[#f614cd]
                            tw-text-gray-900
                        @else
                            tw-text-gray-300 tw-border-gray-300
                        @endif">
                        0{{$step}}
                    </div>
                @endforeach
            </div>
            <div style="width: 100%; height: 350px" class="tw-w-100">
                <img style="object-fit: cover" src="{{ asset('images/landingAssets/epicBanner.jpg') }}"
                     alt="epic rewards banner" class="reward-banner">
            </div>
        </div>
        @if($signup_step > 1)
            <div class="tw-mt-8">
                <button wire:click="back" class="tw-text-[#f614cd]">
                    <i class="fa fa-arrow-left"></i>
                    Back
                </button>
            </div>
        @endif
    </div>
    <div class="col-md-5 pl-5 ">
        <div class="tw-ml-8">

            @if($signup_step < 5)
                @if($signup_step === 1)
                    <x-membership::signup-step.step-1 :countries="$countries"/>
                @elseif($signup_step === 2)
                    <x-membership::signup-step.step-2 :titles="$title_options"/>
                @elseif($signup_step === 3)
                    <x-membership::signup-step.step-3/>
                @elseif($signup_step === 4)
                    <x-membership::signup-step.step-4/>
                @endif
            @endif
                <div class="{{ $signup_step !== 5 ? 'tw-hidden' : '' }}">
                    <x-membership::signup-step.final-step :code="$code" :phone="$phone"/>
                </div>

        </div>
    </div>
</div>
@section('customPageCSS')
    <style>
        .hidden {
            display: none;
        }

        input::placeholder {

            opacity: 0.5;

        }

        input::-ms-input-placeholder {
            opacity: 0.5;
        }

        .otp-input {
            width: 40px;
            aspect-ratio: 1 / 1;
            text-align: center;
            margin-right: 10px;
            font-size: 1.5rem;
        }
    </style>
@endsection
@section('customPageJS')
    <script>
        const otpInputs = document.querySelectorAll('.otp-input');

        otpInputs.forEach((element, index) => {
            element.addEventListener('input', function () {

                if (this.value.length === 1 && index < 5) {
                    otpInputs[index + 1].focus();
                }
                combineOtp();
            });


            element.addEventListener('paste', function (event) {
                const pastedData = event.clipboardData.getData('text').trim();

                // If pasted data length is 6, fill each input
                if (pastedData.length === 6) {
                    for (let i = 0; i < 6; i++) {
                        otpInputs[i].value = pastedData[i];
                    }
                    otpInputs[5].focus(); // Focus on the last input after pasting
                    combineOtp();
                }
                event.preventDefault();
            });
        });

        function combineOtp() {
            let otp = '';
            otpInputs.forEach(input => {
                otp += input.value;
            });
            @this.
            set('otp', otp);
        }

    </script>
@endsection
