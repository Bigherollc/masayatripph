<div>
    @if (count(auth()->user()->membership_plan))
        @php
            $fileLocation = asset(
                '/assets/images/plans/' . trim(strtolower(auth()->user()->membership_plan[0]->name)) . '.png',
            );
            $headers = @get_headers($fileLocation);
        @endphp
        @if ($headers && strpos($headers[0], '200'))
            <img style="height: 100px;"
                src="{{ asset('/assets/images/plans/' . trim(strtolower(auth()->user()->membership_plan[0]->name)) . '.png') }}">
        @else
            <div style="height: 100px;"></div>
        @endif
        <div class="mt-4">
            <h3>
                {{ ucfirst(strtolower(auth()->user()->membership_plan[0]->label_display)) }}
            </h3>
        </div>
        <div>

        </div>
        <div style="" class="md:tw-mt-10 text-left text-black tw-pb-8">
            @foreach (auth()->user()->membership_plan[0]->privileges as $feature)
                <div class="d-flex mb-3">
                    @if ($feature['icon'])
                        <span style="font-size: 22px;margin-right: 15px; margin-top: 4px"
                            class="{{ $feature['icon'] }} mr-2"></span>
                    @else
                        <span style="font-size: 6px;margin-right: 25px; margin-top: 8px"
                            class="fa fa-circle mr-2"></span>
                    @endif
                    <p style="font-size: 15px">{{ $feature['name'] }}</p>
                </div>
            @endforeach
        </div>
        <hr>
    @endif
    <div>
        @if (count(auth()->user()->membership_plan))
            <div class="row tw-pt-24">
                @foreach ($plans as $plan)
                    <div class="col-md-3 ">
                        <div>
                            <div
                                class="tw-flex tw-flex-col tw-justify-content-center tw-rounded tw-px-6 tw-overflow-hidden text-center tw-mb-2">
                                <h4 class="text-center">
                                    {{ $plan['name'] }}
                                    @if (count(auth()->user()->membership_plan) && (int) auth()->user()->membership_plan[0]->id == (int) $plan['id'])
                                        <div class="tw-mt-2">
                                            <span class="badge badge-success"
                                                style="font-size: 0.6em; background-color: #28a745; color: white; padding: 5px 10px; border-radius: 20px;">Current
                                                Plan</span>
                                        </div>
                                    @endif
                                </h4>
                                @php
                                    $fileLocation = asset(
                                        '/assets/images/plans/' . trim(strtoupper($plan['name'])) . '_GLOSSY.png',
                                    );
                                    $headers = @get_headers($fileLocation);
                                @endphp
                                @if ($headers && strpos($headers[0], '200'))
                                    <img style="height: 100px; object-fit: contain"
                                        src="{{ asset('/assets/images/plans/' . trim(strtoupper($plan['name'])) . '_GLOSSY.png') }}">
                                @else
                                    <div style="height: 100px;"></div>
                                @endif
                                @if ($plan['annual_threshold'])
                                    <div class="tw-mt-4 tw-h-100 tw-w-100">
                                        <div
                                            class="d-flex justify-content-center align-bottom align-content-end align-items-end">
                                            <p class="text-center  tw-text-3xl ">
                                                {{ $plan['annual_spending_amount_display'] }}</p>
                                            <span
                                                style="margin-bottom: 10px; margin-left: 5px">{{ session('currency') ?? 'PHP' }}</span>
                                        </div>
                                        <p class="text-center ">Minimum spend</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if (count(auth()->user()->membership_plan))
                            @if (count(auth()->user()->membership_plan) && (int) auth()->user()->membership_plan[0]->id != (int) $plan['id'])
                                {{-- @if ($plan['is_range'])
                                @if ($plan['annual_threshold'] >= auth()->user()->annual_spending && $plan['to_annual_threshold'] >= auth()->user()->annual_spending)
                                    <div class="px-6">
                                        <a
                                            onclick="return confirmChangePlan(event, '{{ (int) auth()->user()->membership_plan[0]->id > (int) $plan['id'] ? 'downgrade' : 'upgrade' }}');"
                                            href="/membership/my-account/{{\Illuminate\Support\Facades\Crypt::encryptString($plan['id'])}}/change-plan">
                                            <button style="background-color: #f614cd !important;border-color:  #f614cd !important;"
                                                    class="btn btn-primary w-100" id="btnUpdateProfile">
                                                @if ((int) auth()->user()->membership_plan[0]->annual_threshold > (int) $plan['annual_threshold'])
                                                    Downgrade
                                                @else
                                                    Upgrade
                                                @endif
                                            </button>
                                        </a>
                                    </div>
                                @else
                                    <button style="background-color: #f614cd !important;border-color:  #f614cd !important;" class="btn btn-primary disabled w-100">
                                        Upgrade
                                    </button>
                                @endif
                            @else --}}
                                @if (
                                    $plan['id'] === config('GeneralSetting.settings.default_plan') ||
                                        ($plan['annual_threshold'] == 0 && $plan['is_range'] == 0))
                                    {{-- <div class="px-6 py-3"></div> --}}
                                @elseif(auth()->user()->annual_spending >= $plan['annual_threshold'])
                                    {{-- <div class="px-6"> --}}
                                    {{-- <a
                                            onclick="return confirmChangePlan(event, '{{ (int) auth()->user()->membership_plan[0]->annual_threshold > (int) $plan['annual_threshold'] ? 'downgrade' : 'upgrade' }}');"
                                            href="/membership/my-account/{{\Illuminate\Support\Facades\Crypt::encryptString($plan['id'])}}/change-plan">
                                            <button style="background-color: #f614cd !important;border-color:  #f614cd !important;"
                                                    class="btn btn-primary w-100" id="btnUpdateProfile">
                                                @if ((int) auth()->user()->membership_plan[0]->annual_threshold > (int) $plan['annual_threshold'])
                                                    Downgrade
                                                @else
                                                    Upgrade
                                                @endif
                                            </button>
                                        </a> --}}
                                    {{-- </div> --}}
                                @else
                                    {{-- <button
                                        style="background-color: #f614cd !important;border-color:  #f614cd !important;"
                                        class="btn btn-primary disabled w-100">
                                        Upgrade
                                    </button> --}}
                                @endif
                                {{-- @endif --}}
                            @else
                                {{-- Current button removed --}}
                            @endif
                        @else
                            {{-- <div class="px-6 py-3"></div> --}}
                        @endif
                        {{-- @if ((int) $plan['id'] > (int) auth()->user()->membership_plan[0]->id)
                        <div class="px-6">
                            @if (!count(auth()->user()->membership_plan))
                                <a
                                    onclick="return confirmBuyPlan(event, 'buy');"
                                    href="/membership/my-account/{{\Illuminate\Support\Facades\Crypt::encryptString($plan['id'])}}/buy-plan">
                                    <button class="btn btn-primary  w-100" id="btnUpdateProfile">
                                        Buy
                                    </button>
                                </a>
                            @elseif(count(auth()->user()->membership_plan) &&(int) auth()->user()->membership_plan[0]->id != (int)$plan['id'])
                                <a
                                    onclick="return confirmChangePlan(event, '{{ (int) auth()->user()->membership_plan[0]->id > (int) $plan['id'] ? 'downgrade' : 'upgrade' }}');"
                                    href="/membership/my-account/{{\Illuminate\Support\Facades\Crypt::encryptString($plan['id'])}}/change-plan">
                                    <button style="background-color: #f614cd !important;border-color:  #f614cd !important;"
                                            class="btn btn-primary w-100" id="btnUpdateProfile">
                                        @if ((int) auth()->user()->membership_plan[0]->id > (int) $plan['id'])
                                            Downgrade
                                        @else
                                            Upgrade
                                        @endif
                                    </button>
                                </a>
                                <div class="py-2">
                                </div>
                            @else
                                <button class="btn btn-secondary  w-100" id="btnUpdateProfile">
                                    Current
                                </button>
                            @endif
                        </div>
                    @elseif( (int)$plan['id'] === (int) auth()->user()->membership_plan[0]->id)
                      <div class="px-6">
                          <button class="btn btn-secondary  w-100" id="btnUpdateProfile">
                              Current
                          </button>
                      </div>
                    @else
                        <div class="px-6 py-3"></div>
                    @endif
                    --}}

                        <div class="text-left text-black tw-mt-2">
                            @foreach ($plan['privileges'] as $feature)
                                <div class="d-flex mb-3">
                                    @if ($feature['icon'])
                                        <span style="font-size: 22px;margin-right: 15px; margin-top: 4px"
                                            class="{{ $feature['icon'] }} mr-2"></span>
                                    @else
                                        <span style="font-size: 6px;margin-right: 25px; margin-top: 8px"
                                            class="fa fa-circle mr-2"></span>
                                    @endif
                                    <p style="font-size: 15px">{{ $feature['name'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="row">
                <div class="col d-flex justify-content-center p-8 align-items-center">
                    No membership are currently available.
                </div>
            </div>
        @endif
    </div>
</div>
