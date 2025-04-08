<style>
    trix-editor{
        max-height: 300px;
        overflow-y: scroll;
    }
    trix-editor > ul {
        list-style: circle;
    }
</style>

<div class="card">
    <div class="card-body">
        <div class="row py-3">

            <div class="col-md-12 pb-3">
                <label for="accommodation">Accommodation <small><i>(leave blank if not applicable)</i></small></label>
                <div wire:ignore>
                    <trix-editor
                        x-on:trix-change="$dispatch('input', event.target.value)"
                        class="formatted-content"
                        x-data
                        wire:model.debounce.300ms="accommodation"
                        wire:key="{{now().'-accommodation'}}"
                    ></trix-editor>
                </div>
                @error('accommodation')
                <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-md-12 pb-3">
                <label for="transportation">Tranportation <small><i>(leave blank if not applicable)</i></small></label>
                <div wire:ignore>
                    <trix-editor
                        x-on:trix-change="$dispatch('input', event.target.value)"v
                        class="formatted-content"
                        x-data
                        wire:model.debounce.300ms="transportation"
                        wire:key="{{now().'-transportation'}}"
                    ></trix-editor>
                </div>
                @error('transportation')
                <small style="color:red">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>
    <div class="card-footer">
        <div class="mb-0 float-left">
            <button    wire:loading.attr="disabled" wire:click="back" class="btn btn-primary m-1"><i class="fa fa-arrow-left mr-2"></i><span>
                            Back</span></button>
        </div>
        <div class="mb-0 float-right">
            <button    wire:loading.attr="disabled" wire:click="next" class="btn btn-success m-1"><span>Next</span><i
                    class="fa fa-arrow-right ml-2"></i></button>
        </div>
    </div>
</div>

