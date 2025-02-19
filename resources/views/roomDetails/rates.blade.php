<style>
    .fade:not(.show) {
        opacity: 100;
    }

    /* .card-body {
        height: 1000px;
        overflow-y: scroll;
    } */
    /* The container */
    .container-rates {
        display: block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 5px;
        cursor: pointer;
        font-size: 22px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Hide the browser's default checkbox */
    .container-rates input {
        position: relative;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    /* Create a custom checkbox */
    .checkmark-rates {
        position: absolute;
        top: 0;
        left: 0;
        height: 30px;
        width: 100%;
        background-color: #f5f6f5;
        font-size: 12px;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 5px;
        border: 1px solid #2ddab5;
        color: rgb(105, 105, 105)
    }

    /* On mouse-over, add a grey background color */
    .container-rates:hover input ~ .checkmark-rates {
        background-color: #2ddab5;
    }

    .container-rates:hover input:disabled ~ .checkmark-rates {
        background-color: lightgray;
    }

    .container-rates:hover input:checked ~ .checkmark-rates {
        background-color: #2ddab5;
    }

    /* When the checkbox is checked, add a blue background */
    .container-rates input:checked ~ .checkmark-rates {
        background-color: #2ddab5;
        color: white;
    }

    /* .highlight ~ .checkmark-rates{
        background-color: #4a31ee;
        color: white;
    } */

    /* Create the checkmark-rates/indicator (hidden when not checked) */
    .checkmark-rates:after {
        content: "";
        position: relative;
        display: none;
    }

    /* Show the checkmark-rates when checked */
    .container-rates input:checked ~ .checkmark-rates:after {
        display: block;
        content: "";
        width: 0.65em;
        height: 0.65em;
        transform: scale(0);
        transition: 120ms transform ease-in-out;
        box-shadow: inset 1em 1em var(--form-control-color);
    }

    /* Style the checkmark-rates/indicator */
    .container-rates .checkmark-rates:after {
        left: 9px;
        top: 5px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 3px 3px 0;
        -webkit-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        transform: rotate(45deg);
    }
    ul{
        list-style-type: none
    }

    .logs {
        position: relative;
        cursor: pointer;
        display: inline-block;
    }

    .logs:hover .tooltip-content {
        visibility: visible;
        opacity: 1;
    }
    .tooltip-content {
        visibility: hidden;
        width: 200px;
        background-color: white;
        color: black;
        text-align: center;
        border-radius: 5px;
        font-size: 12px;
        padding: 16px;
        position: absolute;
        z-index: 1;
        text-align: start;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.3s;
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;

    }
</style>
<div class="row">
    <div class="col-12">
            {{-- RESPONSE MESSAGE STARTS HERE --}}
            @if (session('response') !== null)
                @if (session('response')['message'] != 'Error')
                    <div class="alert alert-success mb-5" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i>
                        {{ session('response')['message'] }}
                    </div>
                @else
                    <div class="alert alert-danger" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                        <ul>
                            @foreach (session('response')['errors'] as $error)
                                <li> {{ $error[0] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
            {{-- ENDS HERE --}}
            @if ($errors!=null)
                <div class="alert alert-danger" role="alert">
                    <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Errors: </span><br>
                    <ul>
                        @foreach ($errors as $error)
                            <li> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        <form action="/hotel/room/store/{{Crypt::encryptString($hotel['id'])}}" method="post" id="filterForm">
            @csrf
            {{-- <div class="card">
                <div class="card-header">
                    <h5>Select Date Range</h5>
                    <small class="mt-3">Please click filter button to view results.</small>
                </div>
                <div class="card-body filter">
                    <div class="row">
                        <div class="col-6">
                            <label for="dates">Select Date</label>
                            <input type="text" name="dates" id="dates" class="form-control dates rates-filter" value="{{$dateRange}}">
                        </div>
                        <div class="col-6">
                            <label for="ratePlan">Select Rate Plan</label>
                            <select name="ratePlan" id="ratePlan" class="form-control rates-filter" required>
                                @foreach ($ratePlans as $ratePlan)
                                    <option class="rates-rate-plan" value="{{ $ratePlan['id'] }}" @if ((!empty(Request::get('ratePlan')) && Request::get('ratePlan') == $ratePlan['id']) || old('ratePlan') == $ratePlan['id']) {{ "selected" }} @endif>{{ $ratePlan['planName'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div><br>
                </div>
            </div> --}}
            <div class="card" id="bulkUpdate">
                <div class="card-header">
                    <h5>Bulk Update</h5>
                    <small>
                        <ul>
                            <li>Updates will be made to selected dates only.</li>
                            <li>Please tick checkbox to edit.</li>
                            <li>Discount Rate Plan will be applied exclusively on the dates included in its validility period.</li>
                            <li>Deactivated Rooms you can change rates/points but this cannot be viewed on the customer side</li>
                            <li class="text-warning">Minimum Rate: ₱ {{ number_format($hotel['minimumRate']) }}</li>
                        </ul>
                    </small>
                </div>
                <div class="card-body">
                    {{-- <form action="/hotel/room/store/{{Crypt::encryptString($hotel['id'])}}" method="POST">
                        @csrf --}}
                        <div class="row">
                            <div class="col-6">
                                <label for="dates">Select Date</label>
                                <input type="text" name="dates" id="dates" class="form-control dates rates-filter" value="{{$dateRange}}">
                            </div>
                            <div class="col-6">
                                <label for="ratePlan">Select Rate Plan</label>
                                <select name="ratePlan" id="ratePlan" class="form-control rates-filter" required>
                                    {{-- <option value="" hidden>Select Rate Plan</option> --}}
                                    @foreach ($ratePlans as $ratePlan)
                                        <option class="rates-rate-plan" value="{{ $ratePlan['id'] }}" @if ((!empty(Request::get('ratePlan')) && Request::get('ratePlan') == $ratePlan['id']) || old('ratePlan') == $ratePlan['id']) {{ "selected" }} @endif>{{ $ratePlan['planName'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div><br>
                        <div class="col-12">
                            <div class="form-group mb-6" id="discountDiv">
                                <label for="discountRateId">Discount Rate</label>
                                <select name="discountRateId" id="discountRateId" class="form-control">
                                    @if (count($activeDiscountRates['discountRates']) == 0)
                                        <option value="0" class="discountOpt">No Discount Rates Available for Selected Dates</option>
                                    @else
                                        <option value="0" class="discountOpt">-- I do not wish to apply discount rates --</option>
                                        @foreach ($activeDiscountRates['discountRates'] as $rate)
                                            <option value="{{ $rate['id'] }}" class="discountOpt">{{ $rate['discountName'] }} - {{ $rate['rate'] }}%</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        {{-- <div class="row"> --}}

                            @php $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
                            <table class="table">
                                <tr>
                                    <td>
                                        <label class="container-rates">
                                            <input type="radio" name="bulkDay[]" id="allDays" value="" class="input-sm" checked>
                                            <span class="checkmark-rates text-center" id="checkmark-rates">All Days </span>
                                        </label>
                                    </td>
                                    <td>
                                        <label class="container-rates">
                                            <input type="radio" name="bulkDay[]" id="weekdaysOnly" value="" class="input-sm">
                                            <span class="checkmark-rates text-center" id="checkmark-rates">Weekdays Only</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label class="container-rates">
                                            <input type="radio" name="bulkDay[]" id="weekendsOnly" value="" class="input-sm">
                                            <span class="checkmark-rates text-center" id="checkmark-rates">Weekends Only</span>
                                        </label>
                                    </td>
                                    <td>
                                        <label class="container-rates">
                                            <input type="radio" name="bulkDay[]" id="random" value="" class="input-sm">
                                            <span class="checkmark-rates text-center" id="checkmark-rates">Random</span>
                                        </label>
                                    </td>
                                </tr>
                                <tr>
                                    @foreach ($days as $day)
                                    <td>
                                        <label class="container-rates">
                                            <input type="checkbox" name="enabledDays[]" id="enabledDay{{ $day }}" value="{{ $day }}" class="input-sm days" checked>
                                            <span class="checkmark-rates text-center" id="checkmark-rates{{ $day }}">{{ $day }}</span>
                                        </label>
                                    </td>
                                    @endforeach
                                </tr>
                            </table>

                        {{-- </div> --}}

                        @for($i=0; $i<count($roomTypes);$i++)
                            <div class="row" style="background-color: @if($i%2==0) {{ '#f4eff8' }} @endif; padding: 15px">
                                <div class="col-2" id="bulkRoomType{{$roomTypes[$i]['id']}}">
                                    <div class="d-flex">
                                        <div style="padding-right: 10px; padding-top: 3px">
                                            <input type="checkbox" name="check{{$i}}" id="checkRates{{$i}}" class="check-rates">
                                        </div>
                                        <div >
                                            <span><b>{{ $roomTypes[$i]['type'] }} - {{ $roomTypes[$i]['bedConfiguration'] }}</b></span><br>
                                            @if ($roomTypes[$i]['status'] == 0)
                                                <small class="text-danger">(Deactivated)</small>
                                            @endif
                                            @if (!empty($roomActionHistory[$roomTypes[$i]['id']]))
                                                <div class="logs">
                                                    <small>View Logs</small>
                                                    <div class="tooltip-content border">
                                                        <small>List of dates with rates:</small> <br>
                                                        <ul style="text-align: start; list-style-type: disc !important" id="dates{{$roomTypes[$i]['id']}}">
                                                            @for ($y=0; $y < count($months[$roomTypes[$i]['id']]); $y++)
                                                                <li><small> {{ !empty($actionHistory) ?  $actionHistory[$roomTypes[$i]['id']][$y] : '' }} </small></li>
                                                            @endfor
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @php
                                    // $currencies = [
                                    //     'USD',
                                    //     'PHP',
                                    //     'AUD',
                                    //     'BGN',
                                    //     'BRL',
                                    //     'CAD',
                                    //     'CHF',
                                    //     'CNY',
                                    //     'CZK',
                                    //     'DKK',
                                    //     'EUR',
                                    //     'GBP',
                                    //     'HKD',
                                    //     'HUF',
                                    //     'IDR',
                                    //     'ILS',
                                    //     'INR',
                                    //     'ISK',
                                    //     'JPY',
                                    //     'KRW',
                                    //     'MXN',
                                    //     'MYR',
                                    //     'NOK',
                                    //     'NZD',
                                    //     'PLN',
                                    //     'RON',
                                    //     'SEK',
                                    //     'SGD',
                                    //     'THB',
                                    //     'TRY',
                                    //     'ZAR',
                                    // ];
                                    $currencies = \Modules\Preference\Models\Currency::where('is_active',1)->orderBy('code')->pluck('code')

                                @endphp
                                <div class="col-2">
                                    <label for="curency{{$i}}">Currency</label>
                                    <select required disabled type="number" name="currency{{$i}}" id="currency{{$i}}" class="form-control price input-rates{{$i}}" min="{{ $hotel['minimumRate'] }}" step="0.01">
                                        <option value="" style="display: none"></option>
                                        @foreach($currencies as $currency)
                                            <option value="{{$currency}}">{{$currency}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if (Auth::user()->isSuperAdmin())
                                    <div class="col-2">
                                        <label for="contractPrice{{$i}}">Contract Price</label>
                                        <input type="number" name="contractPrice{{$i}}" id="contractPrice{{$i}}" class="form-control computeable price input-rates{{$i}}" min="{{ $hotel['minimumRate'] }}" step="0.01" disabled>
                                    </div>
                                    <div class="col-2">
                                        <label for="markupPercentage{{$i}}">Markup Percentage</label>
                                        <input type="text" name="markupPercentage{{$i}}" id="markupPercentage{{$i}}" class="form-control computeable input-rates{{$i}}" disabled>
                                    </div>
                                @endif
                                <div class="col-2">
                                    <label for="sellingPrice{{$i}}">Selling Price</label>
                                    <input type="number" name="sellingPrice{{$i}}" id="sellingPrice{{$i}}" class="form-control price input-rates{{$i}}" min="{{ $hotel['minimumRate'] }}" step="0.01" disabled required>
                                </div>
                                <div class="col-2">
                                    <label for="masayaPoints{{$i}}">Masaya Points</label>
                                    <input type="number" name="masayaPoints{{$i}}" id="masayaPoints{{$i}}" class="form-control input-rates{{$i}}" disabled required>
                                </div>
                                <input type="hidden" name="roomTypeId{{$i}}" id="roomTypeId{{$i}}" value="{{ $roomTypes[$i]['id'] }}">
                            </div>
                        @endfor
                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                        <div class="row mt-3">
                            <div class="float-right col-12 offset-9">
                                {{-- <input type="hidden" name="dateRange" id="dateRange" value="{{ $dateRange }}">
                                <input type="hidden" name="ratePlan" id="ratePlan" value="{{ Request::get('ratePlan') }}"> --}}
                                <button class="btn btn-primary mt-1" id="bulk" type="submit" style="width: 20%" @if (count($roomTypes) == 0 || count($ratePlans) == 0) {{ 'disabled' }}  @endif value="filterForm">Bulk Update</button>
                            </div>
                        </div>
                        @endif
                    {{-- </form> --}}
                </div>
            </div>
        </form>
        <div class="card" id="rates">
            <div class="card-header">
                <h4 class="header-title mt-0">{{ $hotel['hotelName'] }} Room Rates</h4>
                <small>
                    <ul>
                        <li>Selling Price should be greater than or equal to the minimum rate.</li>
                        <li class="text-warning">Minimum Rate: ₱ {{ number_format($hotel['minimumRate']) }}</li>
                    </ul>
                </small>
            </div>
            <div class="card-body">

                <form action="/hotel/room/update/{{Crypt::encryptString($hotel['id'])}}" method="POST" id="ratesForm">
                    @csrf
                    <div class="row mb-6">
                        <div class="col-5">
                            <input type="text" name="dates" id="datesTable" class="form-control rates-filter" value="{{$dateRange}}">
                        </div>
                        <div class="col-5 float-left">
                            <select name="ratePlan" id="ratePlanTable" class="form-control rates-filter">
                                {{-- <option value="" hidden>Select Rate Plan</option> --}}
                                @foreach ($ratePlans as $ratePlan)
                                    <option class="rates-rate-plan" value="{{ $ratePlan['id'] }}" @if ((!empty(Request::get('ratePlan')) && Request::get('ratePlan') == $ratePlan['id']) || old('ratePlan') == $ratePlan['id']) {{ "selected" }} @endif>{{ $ratePlan['planName'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                        <div class="col-2 float-right">
                            <a href="#rates" class="btn btn-primary px-4 mt-0 mb-3" id="add"><i class="fa fa-edit mr-2" @if (count($roomTypes) == 0 || count($ratePlans) == 0) {{ 'disabled' }}  @endif></i>Edit Prices</a>
                        </div>
                        @endif
                    </div>
                    <div class="table-responsive dash-social"  style="overflow-x: auto;" id="ratesDiv">
                        <table class="table table-bordered" data-sort="false" id="ratesTable" width="100%">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th class="header-roomType">
                                        <div class="row" style="display: inline-block">
                                            <a href="#rates" class="btn btn-default" title="Previous" id="prev" onclick="clickPrev()"><i class="fa fa-angle-left"></i></a>
                                            <a href="#rates" class="btn btn-default" title="Date" id="btnDate"><i class="fa fa-calendar"></i></a>
                                            <a href="#rates" class="btn btn-default" title="Next" id="next" onclick="clickNext()"><i class="fa fa-angle-right"></i></a>
                                        </div>
                                    </th>
                                    @for($i=0; $i<=$noOfDays; $i++)
                                        <th>
                                            <small style="color: darkgrey">{{ date('D', strtotime($dates[$i])) }}</small> <br>
                                            <small>{{ date('M d', strtotime($dates[$i])) }}</small>
                                        </th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($roomTypes as $roomType)
                                <tr>
                                    <td class="data-roomType text-center" scope="row">
                                        {{ htmlspecialchars($roomType['type'], ENT_QUOTES, 'UTF-8') }}
                                        <br>
                                        <small>({{ htmlspecialchars($roomType['bedConfiguration'], ENT_QUOTES, 'UTF-8') }})</small>
                                        <br>
                                        @if ($roomType['status'] == 0)
                                            <small class="text-danger">Deactivated</small>
                                        @endif
                                    </td>

                                    @for ($x = 0; $x <= $noOfDays; $x++)
                                        <td class="text-center">
                                            <input
                                                type="number"
                                                name="rate[{{ (int) $roomType['id'] }}][]"
                                                class="form-control input-sm rates"
                                                disabled
                                                value="{{ isset($price[$roomType['id']][$x]) ? (float) $price[$roomType['id']][$x] : 0 }}"
                                                step="0.01"
                                                style="display: none"
                                            >
                                            <small class="view-rates">
                                                {{ isset($price[$roomType['id']][$x]) ? (float) $price[$roomType['id']][$x] : 0 }}
                                            </small>
                                            <br>

                                            @if (!empty($discount[$roomType['id']][$x]) && $discount[$roomType['id']][$x] > 0)
                                                <small>
                                                    {{ isset($discountedPrice[$roomType['id']][$x]) ? (float) $discountedPrice[$roomType['id']][$x] : 0 }}
                                                    ({{ (int) $discount[$roomType['id']][$x] }}% OFF)
                                                </small>
                                            @endif
                                        </td>
                                    @endfor

                                    <input type="hidden" name="roomTypeId[]" value="{{ (int) $roomType['id'] }}">
                                </tr>
                            @endforeach
                            </tbody>

                        </table>
                    </div>
                    <pre>{{json_encode($roomTypes,JSON_PRETTY_PRINT)}}</pre>

                    <div class="row text-center mt-4">
                        <input type="hidden" name="dateRange" value="{{ $dateRange }}">
                        <div class="col-6">
                            <button class="btn btn-danger mt-1" id="cancel" type="button" style="width:50%; display: none">Cancel Edit</button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-success mt-1" id="update" type="submit" style="width:50%; display: none" value="ratesForm">Update</button>
                        </div>
                    </div>
                </form>
            </div><!--end card-body-->
        </div><!--end card-->
    </div> <!--end col-->
</div><!--end row-->
