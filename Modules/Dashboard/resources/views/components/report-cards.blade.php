<div class="row">
    @foreach($data as $report)
        <div class="col-md-6">
            <div class="card report-card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12">
                            <p class="text-dark font-weight-semibold font-16">{{$report['label']}}</p>
                            <div class="mt-4">
                                @foreach($report['data'] as $report_data)
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="text-dark  font-14">{{$report_data['label']}}</p>
                                        <p  class="text-dark font-weight-semibold font-14">{{$report_data['value']}}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
