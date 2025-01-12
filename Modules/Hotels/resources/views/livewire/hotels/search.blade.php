@inject('masaya', 'App\Services\MasayaServices')
<div>
    <form id="searchForm" >
        <div style="z-index: 8" class="container-fluid px-2 bg-dark headerBg ">
            <div class="container w-100 position-absolute top-50 start-50 translate-middle p-2">
                <div class="search-container p-4 shadow rounded">
                    <div class="row g-3 g-md-5 customSearch">
                        <div class="col-12">
                            
                            <div class="row g-2">
                                <div class="col">
                                    <input type="text" wire:model="destination" name="destination" id="destination" autocomplete="off" placeholder="{{ $masaya->translate('Where are you going?') }}">
                                    <div class=" w-100">
                                        <div style="z-index: 9999999" id="hotel-list"
                                        class="position-absolute rounded bg-white shadow border d-none animate__animated">
                                            @foreach ($masaya->hotels() as $hotel)
                                                <div class="border-bottom py-1 list-item"
                                                    data-search="{{ strtolower($hotel['hotelName']) }} {{ strtolower($hotel['address']) }} {{ strtolower($hotel['city']) }} {{ strtolower($hotel['country']) }}"
                                                    data-hotel="{{ $hotel['hotelName'] }}"
                                                    wire:click="$set('destination', '{{ $hotel['hotelName'] }}')">
                                                    <div class="text-dark one-truncated px-3">{{ $hotel['hotelName'] }}</div>
                                                    <p class="custom-font-h7 one-truncated px-3">{{ $hotel['address'] }} {{ $hotel['city'] }}
                                                        ,
                                                        {{ $hotel['country'] }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <input type="text" wire:model="dates" class="customInput" name="dates" id="date"
                                    placeholder="{{ $masaya->translate('Select dates') }}">
                                </div>
                                <div class="col">
                                    <button id="occupancy" class="btn occupancy-btn w-100 h-100">
                                        <span id="adults-value">{{ $adults }} adults</span> . <span id="children-value">{{ $childrens }}</span> children .  <span id="rooms-value">{{ $rooms }}</span> room  
                                    </button>

                                    <div style="min-width: 350px;" id="occupancy-popup"
                                    class="position-absolute rounded bg-white shadow border d-none animate__animated p-4 mt-1">
                                        <div class="d-flex flex-column gap-3">
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>{{ $masaya->translate('Adults') }}</div>
                                                <div>
                                                    <input type="number" min="1"  wire:model="adults" id="adults"  class="customInput">
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>{{ $masaya->translate('Children') }}</div>
                                                <div>
                                                    <input type="number"  wire:model="childrens" name="childrens" id="childrens"  class="customInput" >
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>{{ $masaya->translate('Rooms') }}</div>
                                                <div>
                                                    <input type="number" min="1" wire:model="rooms"  id="rooms" class="customInput">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                <div class="col-2">
                                    
                                        <button type="button"
                                                class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center"
                                                style="height: 48.1px; margin-bottom: 1px;"
                                                wire:click="$refresh">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                 stroke-width="2" stroke="currentColor" style="width: 1rem">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                            </svg>
                                            <div>{{ $masaya->translate('Search') }}</div>
                                        </button>
                                    
                                </div>
                            </div>
                        </div>

                            {{-- <div class="position-relative">
                                <label for="destination"
                                       class="text-dark custom-label">{{ $masaya->translate('Destination') }} </label>
                                        <input type="text" wire:model="search_destination" name="search_destination" id="destination" autocomplete="off" placeholder="{{ $masaya->translate('Where are you going?') }}">

                                <div style="z-index: 9999999" id="hotel-list"
                                     class="position-absolute w-100 rounded bg-white shadow border d-none animate__animated">
                                    @foreach ($masaya->hotels() as $hotel)
                                        <div class="border-bottom py-1 list-item"
                                             data-search="{{ strtolower($hotel['hotelName']) }} {{ strtolower($hotel['address']) }} {{ strtolower($hotel['city']) }} {{ strtolower($hotel['country']) }}"
                                             data-hotel="{{ $hotel['hotelName'] }}"
                                             wire:click="$set('search_destination', '{{ $hotel['hotelName'] }}')">
                                            <div class="text-dark one-truncated px-3">{{ $hotel['hotelName'] }}</div>
                                            <p class="custom-font-h7 one-truncated px-3">{{ $hotel['address'] }} {{ $hotel['city'] }}
                                                ,
                                                {{ $hotel['country'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <label for="destination"
                                       class="text-dark custom-label">{{ $masaya->translate('Adults') }} </label>
                                        <input type="text" wire:model="search_destination" name="search_destination" id="destination" autocomplete="off" placeholder="{{ $masaya->translate('Where are you going?') }}">
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-6">
                            <label for="date" class="text-dark custom-label">
                                {{ $masaya->translate('Check In - Out') }}
                            </label>
                            <input type="text" wire:model.live.debounce.500="dateRange" class="customInput" name="dates" required id="date"
                                   placeholder="{{ $masaya->translate('Select date range') }}">
                        </div> --}}

                        {{-- <div class="col-md-3 col-lg-3">
                            <div class="d-flex align-items-end h-100">
                                <button type="button"
                                        class="py-1 btn bg-theme text-white w-100 d-flex justify-content-center align-items-center"
                                        style="height: 48.1px; margin-bottom: 1px;"
                                        wire:click="$refresh">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="2" stroke="currentColor" style="width: 1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                    </svg>
                                    <div>{{ $masaya->translate('Search') }}</div>
                                </button>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="row container mx-auto py-4" style="z-index: 1">
        <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pe-0 pe-lg-2 pt-2">
            <div class="w-100 bg-white border rounded" style="z-index: 1">
                <div class="w-100 p-3  border-b ">
                    <div class="custom-font-h1 text-start">{{ $masaya->translate('Filter by:') }} </div>
                </div>
                {{--PROPERTY TYPE--}}
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start">{{ $masaya->translate('Property Type') }} </div>
                    <div class="mt-2">
                        <div class="d-flex flex-column gap-2">
                            @foreach ($propertyTypes as $property)
                                <div class="d-flex align-items-center gap-2" wire:key="property-{{  $property['id'] }}">
                                    <input wire:loading.attr="disabled" wire:model.live="propertyType"
                                           type="checkbox" name="propertyType[]" value=" {{ $property['id'] }}"
                                    @if (in_array($property['id'],$propertyType))
                                        {{ 'checked' }}
                                        @endif />
                                    <small>{{ $masaya->translate($property['propertyType']) }}</small>
                                    <span class="ms-auto">{{ $property['hotel_count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                {{--BUDGET--}}
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start">{{ $masaya->translate('Your Budget (per night)') }} </div>
                    <div class="mt-2 pb-3">
                        <div class="wrapper">
                            <div class="values">
                                <span>From </span><span id="range1">
                                                    {{$masaya->convert(0)}}
                                                </span>
                                <span> to </span>
                                <span id="range2"> {{$masaya->convert(15000)}}</span>
                            </div>
                            <div class="container">
                                <div class="slider-track"></div>
                                <!-- The two range inputs for the slider -->
                                <input wire:loading.attr="disabled" name="minPrice"
                                       wire:model.live.debounce.1s="minPrice" type="range" min="0" max="20000"
                                       step="100" value="{{$minPrice ? $minPrice: '0'}}" id="slider-1"
                                       oninput="slideOne()">
                                <input wire:loading.attr="disabled" name="maxPrice"
                                       wire:model.live.debounce.1s="maxPrice" type="range" min="0" max="20000"
                                       step="100" value="{{ $maxPrice ?$maxPrice : '15000'}}" id="slider-2"
                                       oninput="slideTwo()">
                            </div>
                        </div>
                    </div>
                </div>
                {{--RATING--}}
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start">{{ $masaya->translate('Star Rating') }} </div>
                    <div class="mt-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <div class="d-flex gap-2 mb-1">
                                <input wire:loading.attr="disabled" wire:model.live="rating" value="{{$i}}"
                                       name="rating[]"
                                       type="checkbox" class="mr-1"
                                       @if (!empty(Request::get('rating')) && in_array($i, $rating)))
                                    {{ 'checked' }}
                                    @endif
                                />
                                @for ($j = 1; $j <= 5; $j++)
                                    <span class="fa fa-star {{$i >= $j ? 'checked' : ''}}"></span>
                                @endfor
                            </div>
                        @endfor
                    </div>
                </div>
                {{--REVIEW SCORE--}}
                {{-- <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start">{{ $masaya->translate('Review Score') }} </div>
                    <div class="mt-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <div class="d-flex gap-2 mb-1">
                                <input wire:loading.attr="disabled" wire:model.live="rating" value="{{$i}}"
                                       name="rating[]"
                                       type="checkbox" class="mr-1"
                                       @if (!empty(Request::get('rating')) && in_array($i, $rating)))
                                    {{ 'checked' }}
                                    @endif
                                />
                                {{$i.'.0'}}
                            </div>
                        @endfor
                    </div>
                </div> --}}
                {{--HOTEL AMENITY--}}
                <div class="w-100 p-3 border-b">
                    <div
                        class="custom-font-h2 text-start">{{ $masaya->translate('Hotel Amenity') }} </div>
                    <div class="mt-2 filter_section">
                        <div class="d-flex flex-column gap-2">
                            @foreach ($facilities as $category)
                                <div>
                                    <div class="d-flex align-items-start gap-2">
                                        <input
                                            style="margin-top: 5px"
                                            type="checkbox"
                                            class="category-checkbox"
                                            data-target="facility-group-{{ $category['id'] }}"
                                        />
                                        <strong>
                                            <small>{{ $masaya->translate($category['category']) }}</small>
                                        </strong>
                                    </div>

                                    <div id="facility-group-{{ $category['id'] }}"
                                         style="padding-left: 20px; display: none;" class="facility-group pl-4">
                                        @foreach ($category['facility'] as $facility)
                                            <div class="d-flex align-items-start gap-2">
                                                <input
                                                    wire:model="search_facility"
                                                    style="margin-top: 3px"
                                                    type="checkbox"
                                                    name="$search_facility[]"
                                                    value="{{ $facility['id'] }}"
                                                >
                                                <small>{{ $facility['facility'] }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--        CONTENT--}}
        <div class="col-sm-12 col-lg-9 p-2" wire:loading>
            <div class="w-100 h-100 d-flex justify-content-center mt-5">
                <div class="d-flex flex-column text-center align-items-center">
                   
                    <div class="spinner-border theme" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="fs-5 lh-1 theme my-3">Searching hotels, please wait ....</div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-lg-9 p-2" wire:loading.remove>


            <div class="row" >

                @foreach ($hotels ?? [] as $hotel)
                    <div class="col-md-4  col-xl-4 p-1">
                        <div wire:loading.class="bg-gray" class="trend-item  rounded border overflow-hidden box-shadow">
                            <a href="/hotels/{{ Crypt::encryptString($hotel['id']) }}?destination={{ Request::get('destination') }}&startDate={{ session('startDate') }}&endDate={{ session('endDate') }}&adults={{ $adults }}&children={{ $childrens }}&rooms={{ $rooms }}">
                                <div class="trend-image position-relative">

                                    <div class="card-bg-img "
                                         style="background-image: url('{{ Storage::url($hotel->image_thumbnail()) }}')">
                                    </div>

                                    <div class="color-overlay"></div>

                                </div>
                            </a>
                            <div class="trend-content p-3 position-relative">

                                <div class=" d-flex flex-column">
                                    <small class="theme text-truncate"> {{ $hotel['city'] }}
                                        , {{ $hotel['country'] }}</small>
                                    <a class="text-truncate w-100 fs-5" style="font-weight:550;"
                                       href="/hotels/{{ Crypt::encryptString($hotel['id']) }}?destination={{ Request::get('destination') }}&startDate={{ session('startDate') }}&endDate={{ session('endDate') }}&adults={{ $adults }}&children={{ $childrens }}&rooms={{ $rooms }}">{{ $hotel['hotelName'] }}
                                    </a>
                                </div>

                                <div class="tooltip-main d-flex align-items-center mb-1">
                                    <div class="rating">
                                    <span
                                        class="fa fa-star @if ($hotel['starRating'] >= 1) {{ 'checked' }} @endif"></span>
                                        <span
                                            class="fa fa-star @if ($hotel['starRating'] >= 2) {{ 'checked' }} @endif"></span>
                                        <span
                                            class="fa fa-star @if ($hotel['starRating'] >= 3) {{ 'checked' }} @endif"></span>
                                        <span
                                            class="fa fa-star @if ($hotel['starRating'] >= 4) {{ 'checked' }} @endif"></span>
                                        <span
                                            class="fa fa-star @if ($hotel['starRating'] >= 5) {{ 'checked' }} @endif"></span>
                                    </div>
                                    <div class="tooltip-content-auto border">
                                        {{ $hotel['starRating'] }}-star property.
                                    </div>
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <small class="mt-3" style="font-size:12px">From</small>
                                    <div class="tooltip-main d-flex flex-column gap-1">
                                        <div
                                            class="fs-6 lh-1 fw-bold theme"> {{ $masaya->convert($hotel['room_price']) }}
                                            /
                                            {{ number_format($hotel['room_point']) }}pts
                                        </div>

                                        <div class="tooltip-content border">
                                            Use <b>0</b> Masaya points
                                            to book this hotel!
                                            @if (Auth::user())
                                                <a href="/masayaPoints" class="fw-bold theme">Buy masaya points here</a>
                                                .
                                            @else
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"
                                                   class="fw-bold theme">Log in to purchase Masaya points!</a>.
                                            @endif
                                        </div>
                                    </div>
                                    <small class="" style="font-size:12px">Per Night</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="d-flex align-items-center justify-content-center mt-2">
                @if($hotels && $hotels->links() !== null)
                    {{ $hotels->links() }}
                @endif
            </div>
        </div>
    </div>
</div>

