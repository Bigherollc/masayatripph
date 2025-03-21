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
        <div class="row">
            <div style="overflow: auto" class="col-md-8">
                <div class="row">
                    <div class="col">
                        <x-form.selectinput :options="[]" name="month" label="Select Month"/>
                    </div>
                    <div class="col">
                        <x-form.selectinput :options="$roomTypeOption" name="month" label="Select Room Type"/>
                    </div>
                </div>
                <table class="table table-striped table-bordered" style="table-layout: fixed">
                    <thead class="tw-bg-gray-50">
                        @foreach ($weekDays as $day)
                            <th class="border border-gray-300 text-center">{{ $day }}</th>
                        @endforeach
                    </thead>
                    <tbody>
                        @foreach ($weeks as $week)
                            <tr>
                                @foreach ($week as $day)
                                    <td class="border border-gray-300 text-center {{ $day ? '' : 'bg-gray-100' }}">
                                       <div style="text-align: left; vertical-align: top; height: 5rem; width: 100%; ">
                                          <p>
                                               @if ($day)
                                                  {{ $day->format('j') }}
                                              @endif
                                          </p>
                                       </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="col-md-4">

            </div>
        </div>
    </div>
</div>
