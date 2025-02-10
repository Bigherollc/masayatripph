<div class="row">
    <div class="col">
        <div class="row pb-4">
            <div class="col d-flex justify-content-end ">
                <div class="d-flex align-items-center mx-3">
                    <input
                        {{ $filter['duration'] != 'custom' ? 'disabled' : '' }}
                        type="text"
                        style="width: 220px;"
                        name="range-date-picker"
                        placeholder="Custom date range"
                        id="range-date-picker"
                        value="{{$dateRange}}"
                        class="form-control "
                    >
                </div>
                <div class="btn-group  btn-group-toggle" data-toggle="buttons">
                    @foreach($filterDuration as $duration)
                        <label
                            wire:click="setFilterDuration('{{$duration['value']}}')"
                            class="btn  btn-outline-primary @if($filter['duration'] == $duration['value']) active @endif">
                            <input
                                type="radio"
                                name="options"
                                id="{{$duration['value']}}"
                                autocomplete="off"
                                @if($filter['duration'] == $duration['value']) checked @endif>
                            {{$duration['label']}}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <x-dashboard::stat-cards :data="$data['stat_cards']"/>
        <x-dashboard::report-cards :data="$data['report_cards']"/>
{{--        <x-dashboard::sale-card/>--}}

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row pb-4">
                            <div class="col-md-2">
                                <div>
                                    <label for="filter">Filter By</label>
                                    <input
                                        type="text"
                                        name="graph-dates"
                                        id="graph-dates"
                                        class="form-control dates rates-filter"
                                        value="{{ $graphDateRange }}">
                                </div>
                            </div>
                        </div>
                        <h4 class="header-title mt-0">Daily Revenue</h4>
                        <small>Shows overall daily revenue which divided into 3 payment methods: Credit/Debit, Epic Points and Masaya Points.</small>
                        <div class="mb-4">
                            <div id="daily_revenue" class="apex-charts"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>

</script>
@section('customPageJS')

    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript"
            src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="{{ URL::asset('assets/pages/overallHotelDashboard.js') }}"></script>



    <script>
        const date = new Date();
        $('input[id="range-date-picker"]').daterangepicker().on("change", function (e) {
            @this.
            set("dateRange", e.target.value)
        });


        $('input[id="graph-dates"]').daterangepicker({
            maxDate: date,
            maxSpan: 14
        }).val(<?php echo json_encode($graphDateRange); ?>).on("change", function (e) {
            var tempDate = $('#graph-dates').val().split(' - ')
            var ogStart = new Date(tempDate[0])
            var ogEnd = new Date(tempDate[1])
            var diff = Math.floor((ogEnd - ogStart) / (1000 * 60 * 60 * 24));
            if (diff > 14) {
                alert("You can only select a range of up to 14 days.")
                event.preventDefault()
            } else {
                @this.
                set("graphDateRange", e.target.value)
            }
        });

    </script>

@endsection

