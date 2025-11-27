<div class="card p-2">
    <div class="card-header">
        <h5>Inclusions</h5>
        <small>Select or create inclusions you want to highlight for this tour.</small>
    </div>
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-4">
                <div class="form-group mb-6">
                    <label for="icon" class="form-label">Icon</label>
                    <input type="text" name="icon" class="form-control icp icp-auto" id="icon">
                </div>
            </div>
            <div class="col-5">
                <label for="amenity" class="form-label">Inclusion</label>
                <input type="text" name="inclusion" class="form-control" id="inclusion">
            </div>
            <div class="col-3 mt-4">
                <a href="#inclusionDiv" class="btn btn-sm btn-success" id="saveInclusion">Save and Select</a>
            </div>
        </div>
        <div class="row" id="inclusionDiv">
            @for ($i = 0; $i < count($voucherInclusions); $i++)
            <div class="col-4 mb-2">
                <label class="container">
                    <input type="checkbox" name="inclusions[]" id="check{{ $voucherInclusions[$i]['id'] }}" value="{{ $voucherInclusions[$i]['id'] }}" class="input-sm inclusions" {{ $voucherInclusions[$i]['isSelected'] == 1 ? 'checked': ''}}>
                    <span class="checkmark"><i class="{{$voucherInclusions[$i]['icon']}}"></i> {{ $voucherInclusions[$i]['inclusion'] }}</span>
                </label>
            </div>
            @endfor
        </div>
    </div>
</div>

<div class="card p-2">
    <div class="card-header">
        <h5>Exclusions</h5>
        <small>Select or create exclusion you want to highlight for this tour.</small>
    </div>
    <div class="card-body-main">
        <div class="row py-3">
            <div class="col-md-4">
                <div class="form-group mb-6">
                    <label for="iconExclusion" class="form-label">Icon</label>
                    <input type="text" name="iconExclusion" class="form-control icp icp-auto" id="iconExclusion">
                </div>
            </div>
            <div class="col-5">
                <label for="exclusion" class="form-label">Inclusion</label>
                <input type="text" name="exclusion" class="form-control" id="exclusion">
            </div>
            <div class="col-3 mt-4">
                <a href="#exclusionDiv" class="btn btn-sm btn-success" id="saveExclusion">Save and Select</a>
            </div>
        </div>
        <div class="row" id="exclusionDiv">
            @for ($i = 0; $i < count($voucherExclusions); $i++)
            <div class="col-4 mb-2">
                <label class="container">
                    <input type="checkbox" name="exclusions[]" id="check{{ $voucherExclusions[$i]['id'] }}" value="{{ $voucherExclusions[$i]['id'] }}" class="input-sm inclusions" {{ $voucherExclusions[$i]['isSelected'] == 1 ? 'checked': ''}}>
                    <span class="checkmark"><i class="{{$voucherExclusions[$i]['icon']}}"></i> {{ $voucherExclusions[$i]['exclusion'] }}</span>
                </label>
            </div>
            @endfor
        </div>
    </div>
</div>

