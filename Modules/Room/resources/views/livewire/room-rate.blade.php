@section('customPageCSS')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection
<div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="card" id="bulkUpdate">
        <div class="card-header">
            <h5>Bulk Update</h5>
            <small>
                <ul>
                    <li>Updates will be made to selected dates only.</li>
                    <li>Please tick checkbox to edit.</li>
                    <li>Discount Rate Plan will be applied exclusively on the dates included in its validility period.
                    </li>
                    <li>Deactivated Rooms you can change rates/points but this cannot be viewed on the customer side
                    </li>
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
                    <input type="text" name="rateDate" id="rateDate" class="form-control rates-filter"
                           wire:model="dateRange" wire:change="updateDateRange">
                </div>
                <div class="col-6">
                    {{--                    <label for="ratePlan">Select Rate Plan</label>--}}
                    {{--                    <select name="ratePlan" id="ratePlan" class="form-control rates-filter" required>--}}
                    {{--                        --}}{{-- <option value="" hidden>Select Rate Plan</option> --}}
                    {{--                        @foreach ($ratePlans as $ratePlan)--}}
                    {{--                            <option class="rates-rate-plan" value="{{ $ratePlan['id'] }}" @if ((!empty(Request::get('ratePlan')) && Request::get('ratePlan') == $ratePlan['id']) || old('ratePlan') == $ratePlan['id']) {{ "selected" }} @endif>{{ $ratePlan['planName'] }}</option>--}}
                    {{--                        @endforeach--}}
                    {{--                    </select>--}}
                </div>
            </div>
            <br>

            {{-- <div class="row"> --}}

            @php $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; @endphp
            {{--            <table class="table">--}}
            {{--                <tr>--}}
            {{--                    <td>--}}
            {{--                        <label class="container-rates">--}}
            {{--                            <input type="radio" name="bulkDay[]" id="allDays" value="" class="input-sm" checked>--}}
            {{--                            <span class="checkmark-rates text-center" id="checkmark-rates">All Days </span>--}}
            {{--                        </label>--}}
            {{--                    </td>--}}
            {{--                    <td>--}}
            {{--                        <label class="container-rates">--}}
            {{--                            <input type="radio" name="bulkDay[]" id="weekdaysOnly" value="" class="input-sm">--}}
            {{--                            <span class="checkmark-rates text-center" id="checkmark-rates">Weekdays Only</span>--}}
            {{--                        </label>--}}
            {{--                    </td>--}}
            {{--                    <td>--}}
            {{--                        <label class="container-rates">--}}
            {{--                            <input type="radio" name="bulkDay[]" id="weekendsOnly" value="" class="input-sm">--}}
            {{--                            <span class="checkmark-rates text-center" id="checkmark-rates">Weekends Only</span>--}}
            {{--                        </label>--}}
            {{--                    </td>--}}
            {{--                    <td>--}}
            {{--                        <label class="container-rates">--}}
            {{--                            <input type="radio" name="bulkDay[]" id="random" value="" class="input-sm">--}}
            {{--                            <span class="checkmark-rates text-center" id="checkmark-rates">Random</span>--}}
            {{--                        </label>--}}
            {{--                    </td>--}}
            {{--                </tr>--}}
            {{--                <tr>--}}
            {{--                    @foreach ($days as $day)--}}
            {{--                        <td>--}}
            {{--                            <label class="container-rates">--}}
            {{--                                <input type="checkbox" name="enabledDays[]" id="enabledDay{{ $day }}" value="{{ $day }}" class="input-sm days" checked>--}}
            {{--                                <span class="checkmark-rates text-center" id="checkmark-rates{{ $day }}">{{ $day }}</span>--}}
            {{--                            </label>--}}
            {{--                        </td>--}}
            {{--                    @endforeach--}}
            {{--                </tr>--}}
            {{--            </table>--}}

            {{-- </div> --}}
            <table style="table-layout: fixed" class="table table-striped table-bordered" wire:key="rate-table-price-{{now()->timestamp}}">
                <tr>
                    <td>
                        <x-form.selectinput label="Room Type" :options="$roomTypeOption" name="selectedRoomType"/>
                    </td>
                    <td>
                        <x-form.selectinput label="Currency" :options="$currencies" name="currency"/>
                    </td>
                    <td>
                        <x-form.textinput label="Contract Price" name="contractPrice"/>
                    </td>
                    <td>
                        <x-form.textinput label="Markup Percentage" name="markupPercentage"/>
                    </td>
                    <td>
                        <x-form.textinput label="Selling Price" name="sellingPrice"/>
                    </td>
                    <td>
                        <x-form.textinput label="Masaya Points" name="masayaPoints" readonly/>
                    </td>
                </tr>
            </table>
            <div>
                <button class="btn btn-primary" wire:click="saveRoomRate">Update</button>
            </div>
        </div>
    </div>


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
{{--            <div class="row">--}}
{{--                <div class="col-md-6 mb-4">--}}
{{--                    <input type="text" name="rateDate" id="rateDate" class="form-control rates-filter"--}}
{{--                           wire:model="dateRange" wire:change="updateDateRange">--}}
{{--                </div>--}}
{{--                <div class="col-md-6 mb-4">--}}
{{--                    <x-form.selectinput :options="[]" type="text" name="dates" id="datesTable"--}}
{{--                                        class="form-control rates-filter" wire:model.live="dateRange"/>--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="row">
                <div style="overflow: auto" class="col">
                    <table class="table table-striped table-bordered" wire:key="rate-table-price-{{now()->timestamp}}">
                        <thead class="tw-bg-gray-50">
                        <th style="width: 15rem;min-width: 15rem" class="text-center">
                            <a href="#" class="btn btn-default" title="Previous" id="prev" onclick="clickPrev()"><i
                                    class="fa fa-angle-left"></i></a>
                            <a href="#" class="btn btn-default" title="Date" id="btnDate"><i class="fa fa-calendar"></i></a>
                            <a href="#" class="btn btn-default" title="Next" id="next" onclick="clickNext()"><i
                                    class="fa fa-angle-right"></i></a>
                        </th>
                        @foreach($dates as $date)
                            <th style="min-width: 5rem">
                                <div class="text-center">
                                    <small
                                        class="tw-text-gray-400">{{\Carbon\Carbon::parse($date)->format('D')}}</small>
                                    <p>{{\Carbon\Carbon::parse($date)->format('M d')}}</p>
                                </div>
                            </th>
                        @endforeach

                        </thead>
                        <tbody>
                        @foreach($roomTypes as $roomType)
                            <tr>
                                <td>
                                    <div>
                                        <p>{{$roomType['type']}}</p>
                                        <small>({{$roomType['bedConfiguration']}})</small>
                                    </div>
                                </td>
                                @if(isset($roomType['dates'] ))
                                    @foreach($roomType['dates'] as $date)
                                        <td style="height: 3rem">
                                            @if($editable)
                                                <input type="text" value="{{$date['sellingPrice'] ?? null }}"
                                                       class="tw-w-full tw-h-full text-center tw-bg-transparent">
                                            @else
                                                <p class="text-center">{{isset($date['sellingPrice']) ? Number::format($date['sellingPrice'],2) : 'N/A' }}</p>
                                            @endif
                                        </td>
                                    @endforeach
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@section('customPageJS')
    <script>
        $('[name="contractPrice"]').on('keyup', function () {
            console.log('dd');
            var contract =  $('#contractPrice').val();
            var markup =  $('#markupPercentage').val();
            if(markup > 0){
                let masayaPoints = Math.round((contract + (markup/100) * contract )/1.2);
                $('#masayaPoints').val(masayaPoints);
                @this.set('masayaPoints',masayaPoints)
            }else{
                $('#sellingPrice').val(contract);
                @this.set('sellingPrice',contract)
            }


        })
        $('.markupPercentage').on('keyup', function () {
            var contract = parseFloat($('#contractPrice').val()) || 0;
            var markup = parseFloat($('#markupPercentage').val()) || 0;

            var sellingPrice = contract + (markup / 100) * contract;

            $('#sellingPrice').val(sellingPrice);

            let masayaPoints = Math.round((contract + (markup/100) * contract )/1.2);
            $('#masayaPoints').val(masayaPoints);
            @this.set('sellingPrice',sellingPrice)
            @this.set('masayaPoints',masayaPoints)
        });

    </script>
{{--     Required datatable js --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>

        $(document).ready(function () {
            var date = $('input[name="rateDate"]').val().toString().split(',')
            var dates = date[0]+' - '+date[1];
            $('input[name="rateDate"]').val(dates)

        });

        $('input[name="rateDate"]').daterangepicker();
        $('input[name="rateDate"]').on('change', function () {
            Livewire.dispatch('changeDateRange', [$('input[name="rateDate"]').val()]);
        });

    </script>


@endsection
