<div class="card">
    <div class="card-body">
        <div class="card p-2">
            <div class="card-header">
                <h5>Inclusions</h5>
                <small>Select or create inclusions you want to highlight for this tour.</small>
            </div>
            <div class="card-body-main pt-4">
                {{-- <div class="row" id="inclusionDiv">
                    @foreach ($voucherInclusions as $inclusion)
                        <div class="col-4 mb-2">
                            <label class="container">
                                <input type="checkbox"
                                       wire:model="inclusions"
                                       value="{{ $inclusion['id'] }}"
                                       class="input-sm inclusions">
                                <span class="checkmark">
                                <i class="{{ $inclusion['icon'] }}"></i> {{ $inclusion['inclusion'] }}
                            </span>
                            </label>
                        </div>
                    @endforeach
                </div> --}}
                <div class="row">
                    <div class="col-12 mb-2">
                      <label for="custom_inclusions" class="form-label required">Additonal Inclusions<span class="text-danger"></span></label>
                        <textarea wire:model="custom_inclusions" name="custom_inclusions" id="custom_inclusions"
                            placeholder="Enter inclusions" class="form-control mb-3"
                            value=""></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        @error('inclusions')
                        <small style="color:red">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-2">
            <div class="card-header">
                <h5>Exclusions</h5>
                <small>Select or create exclusion you want to highlight for this tour.</small>
            </div>
            <div class="card-body-main pt-4">
                {{-- <div class="row" id="exclusionDiv">
                    @foreach ($voucherExclusions as $exclusion)
                        <div class="col-4 mb-2">
                            <label class="container">
                                <input type="checkbox"
                                       wire:model="exclusions"
                                       value="{{ $exclusion['id'] }}"
                                       class="input-sm exclusions">
                                <span class="checkmark">
                                <i class="{{ $exclusion['icon'] }}"></i> {{ $exclusion['exclusion'] }}
                            </span>
                            </label>
                        </div>
                    @endforeach
                </div> --}}
                 <div class="row">
                    <div class="col-12 mb-2">
                      <label for="custom_exclusions" class="form-label required">Additional Exclusions<span class="text-danger"></span></label>
                        <textarea wire:model="custom_exclusions" name="custom_exclusions" id="custom_exclusions"
                            placeholder="Enter exclusions" class="form-control mb-3"
                            value=""></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        @error('exclusions')
                        <small style="color:red">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <div class="mb-0 float-left">
            <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1 mr-2"><i
                    class="fa fa-arrow-left"></i><span> Back</span></button>
        </div>
        <div class="mb-0 float-right">
            <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>{{$id ? 'Submit' : 'Submit'}}</span><i
                    class="fa fa-arrow-right ml-2"></i></button>
        </div>
    </div>
</div>


