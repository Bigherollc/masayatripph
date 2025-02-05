<div class="row">
    @foreach($data as $stat)
        <div class="col-md-4">
            <div class="card report-card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-12">
                            <p class="text-dark font-weight-semibold font-16">{{$stat['label']}}</p>
                            <h3 class="my-3 text-primary">{{$stat['value']}}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
