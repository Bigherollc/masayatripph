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
            @if (empty($dining['voucher']['package_inclusion']))
                @foreach ($voucherInclusions as $voucherInclusion)
                    <div class="col-4 mb-2">
                        <label class="container">
                            <input type="checkbox" name="inclusions[]" id="check{{ $voucherInclusion['id'] }}" value="{{ $voucherInclusion['id'] }}" class="input-sm inclusions">
                            <span class="checkmark"><i class="{{$voucherInclusion['icon']}}"></i> {{ $voucherInclusion['inclusion'] }}</span>
                        </label>
                    </div>
                @endforeach
            @else
                @foreach ($voucherInclusions as $voucherInclusion)
                <div class="col-4 mb-2">
                    <label class="container">
                        <input type="checkbox" name="inclusions[]" id="check{{ $voucherInclusion['id'] }}" value="{{ $voucherInclusion['id'] }}" class="input-sm inclusions highlight"
                            @foreach ($dining['voucher']['package_inclusion'] as $diningInclusion)
                                @if ($diningInclusion['voucherInclusionId'] == $voucherInclusion['id']) checked @endif
                            @endforeach>
                        <span class="checkmark"><i class="{{$voucherInclusion['icon']}}"></i> {{ $voucherInclusion['inclusion'] }}</span>
                    </label>
                </div>
                @endforeach
            @endif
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
            @foreach ($voucherExclusions as $voucherExclusion)
                <div class="col-4 mb-2">
                    <label class="container">
                        @if (empty($dining['voucher']['package_exclusion']))
                            <input type="checkbox" name="exclusions[]" id="check{{ $voucherExclusion['id'] }}" value="{{ $voucherExclusion['id'] }}" class="input-sm exclusions">
                            <span class="checkmark"><i class="{{$voucherExclusion['icon']}}"></i> {{ $voucherExclusion['exclusion'] }}</span>
                        @else
                            @foreach ($dining['voucher']['package_exclusion'] as $diningExclusion)
                                @if ($diningExclusion['voucherExclusionId'] == $voucherExclusion['id'])
                                    <input type="checkbox" name="exclusions[]" id="check{{ $voucherExclusion['id'] }}" value="{{ $voucherExclusion['id'] }}" class="input-sm exclusions highlight" checked>
                                    <span class="checkmark"><i class="{{$voucherExclusion['icon']}}"></i> {{ $voucherExclusion['exclusion'] }}</span>
                                @else
                                    <input type="checkbox" name="exclusions[]" id="check{{ $voucherExclusion['id'] }}" value="{{ $voucherExclusion['id'] }}" class="input-sm exclusions">
                                    <span class="checkmark"><i class="{{$voucherExclusion['icon']}}"></i> {{ $voucherExclusion['exclusion'] }}</span>
                                @endif
                            @endforeach
                        @endif
                    </label>
                </div>
            @endforeach
        </div>
    </div>
</div>
