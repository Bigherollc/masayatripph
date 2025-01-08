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

            @switch((int) $signup_step)
                @case(1)
                    <x-membership::signup-step.step-1 :countries="$countries"/>
                    @break
                @case(2)
                    <x-membership::signup-step.step-2 :titles="$title_options"/>
                    @break
                @case(3)
                    <x-membership::signup-step.step-3/>
                    @break
                @case(4)
                    <x-membership::signup-step.step-4/>
                    @break
                @case(5)
                    <x-membership::signup-step.step-5/>
                    @break
            @endswitch
        </div>
    </div>
</div>
