<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col d-flex justify-content-end">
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
                <div class="row mt-4">
                    <div class="col">
{{--                        {{json_encode($data['dates'],JSON_PRETTY_PRINT)}}--}}
                       <div style="max-height: 400px" id="{!! $chartId !!}" wire:key="chart-{{ $chartKey }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@section('customPageJS')
    <script>
        // Chart initialization
        var chart;

        document.addEventListener("DOMContentLoaded", function () {
            const options = {
                chart: {
                    type: 'line',
                    height: 400,
                },
                series: [{
                    name: 'sales',
                    data: @json($data['sales'])
                }],
                xaxis: {
                    categories: @json($data['dates'])
                }
            };

            chart = new ApexCharts(document.querySelector({!! $chartId !!}), options);
            chart.render();

            Livewire.on('updateChartData', (data) => {
                console.log(data[0]['dates'])
                chart.updateOptions({
                    series: [{
                        name: 'sales',
                        data: data[0]['sales']
                    }],
                    xaxis: {
                        categories: data[0]['dates']
                    }
                });
            });
        });



    </script>
@endsection
